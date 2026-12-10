<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\TestEmail;
use App\Support\Activity;
use App\Support\Media;
use App\Support\Settings;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Throwable;

class SettingController extends Controller
{
    public const GROUPS = [
        'general' => ['label' => 'General', 'icon' => 'globe'],
        'contact' => ['label' => 'Contact details', 'icon' => 'phone'],
        'social' => ['label' => 'Social links', 'icon' => 'share'],
        'email' => ['label' => 'Email & notifications', 'icon' => 'mail'],
        'catalogue' => ['label' => 'Catalogue', 'icon' => 'tag'],
    ];

    public function edit(string $group = 'general'): View
    {
        abort_unless(array_key_exists($group, self::GROUPS), 404);

        return view('admin.settings.edit', [
            'group' => $group,
            'groups' => self::GROUPS,
            'mail' => [
                'mailer' => Settings::get('mail.mailer', config('mail.default')),
                'host' => Settings::get('mail.host'),
                'port' => Settings::get('mail.port', 587),
                'username' => Settings::get('mail.username'),
                'has_password' => filled(Settings::get('mail.password')),
                'encryption' => Settings::get('mail.encryption', 'tls'),
                'from_address' => Settings::get('mail.from_address', config('mail.from.address')),
                'from_name' => Settings::get('mail.from_name', config('mail.from.name')),
            ],
        ]);
    }

    public function update(Request $request, string $group): RedirectResponse
    {
        abort_unless(array_key_exists($group, self::GROUPS), 404);

        $values = match ($group) {
            'general' => $this->general($request),
            'contact' => $this->contact($request),
            'social' => $this->social($request),
            'email' => $this->email($request),
            'catalogue' => $this->catalogue($request),
        };

        Settings::set($values);
        Activity::log('settings.updated', 'Updated '.strtolower(self::GROUPS[$group]['label']).' settings', null, ['keys' => array_keys($values)]);

        return redirect()->route('admin.settings.edit', $group)->with('success', self::GROUPS[$group]['label'].' saved.');
    }

    public function testEmail(Request $request): RedirectResponse
    {
        $data = $request->validate(['to' => ['required', 'email']]);

        try {
            Mail::to($data['to'])->send(new TestEmail);
        } catch (Throwable $e) {
            return back()->with('error', 'Test email failed: '.$e->getMessage());
        }

        Activity::log('settings.test_email', 'Sent a test email to '.$data['to']);

        $note = config('mail.default') === 'log' ? ' (mailer is “log”: the message was written to storage/logs instead of being delivered)' : '';

        return back()->with('success', 'Test email sent to '.$data['to'].$note.'.');
    }

    protected function general(Request $request): array
    {
        $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'legal_entity' => ['required', 'string', 'max:120'],
            'topbar_tagline' => ['nullable', 'string', 'max:160'],
            'footer_tagline' => ['nullable', 'string', 'max:300'],
            'copyright' => ['nullable', 'string', 'max:200'],
            'logo' => Media::imageRules(),
            'logo_white' => Media::imageRules(),
            'favicon' => ['nullable', 'file', 'mimes:ico,png,svg', 'max:512'],
        ]);

        $values = [
            'brand.name' => $request->input('name'),
            'brand.legal_entity' => $request->input('legal_entity'),
            'brand.topbar_tagline' => (string) $request->input('topbar_tagline'),
            'brand.footer_tagline' => (string) $request->input('footer_tagline'),
            'brand.copyright' => (string) $request->input('copyright'),
        ];

        foreach (['logo', 'logo_white', 'favicon'] as $file) {
            if ($request->hasFile($file)) {
                Media::delete(config('wellsports.brand.'.$file));
                $values['brand.'.$file] = Media::store($request->file($file), 'branding');
            }
        }

        return $values;
    }

    protected function contact(Request $request): array
    {
        $request->validate([
            'phone' => ['required', 'string', 'max:40'],
            'whatsapp' => ['nullable', 'string', 'max:40'],
            'email' => ['required', 'email', 'max:160'],
            'address_line_1' => ['nullable', 'string', 'max:160'],
            'address_line_2' => ['nullable', 'string', 'max:160'],
            'website' => ['nullable', 'url', 'max:160'],
        ]);

        $digits = fn (?string $v) => preg_replace('/[^0-9]/', '', (string) $v);
        $phone = $request->input('phone');
        $whatsapp = $request->input('whatsapp') ?: $phone;
        $website = $request->input('website');

        return [
            'brand.phone' => $phone,
            'brand.phone_href' => 'tel:'.(str_starts_with(trim($phone), '+') ? '+' : '').$digits($phone),
            'brand.whatsapp' => $request->input('whatsapp'),
            'brand.whatsapp_href' => 'https://wa.me/'.$digits($whatsapp),
            'brand.email' => $request->input('email'),
            'brand.address_lines' => array_values(array_filter([$request->input('address_line_1'), $request->input('address_line_2')])),
            'brand.website_url' => $website,
            'brand.website' => $website ? preg_replace('#^https?://#', '', rtrim($website, '/')) : null,
        ];
    }

    protected function social(Request $request): array
    {
        $keys = array_keys(config('wellsports.social'));
        $request->validate(collect($keys)->mapWithKeys(fn ($k) => [$k => ['nullable', 'url', 'max:255']])->all());

        return collect($keys)->mapWithKeys(fn ($k) => ['social.'.$k => $request->input($k) ?: null])->all();
    }

    protected function email(Request $request): array
    {
        $request->validate([
            'notify_email' => ['nullable', 'email', 'max:160'],
            'mailer' => ['required', Rule::in(['log', 'smtp', 'sendmail'])],
            'host' => ['nullable', 'required_if:mailer,smtp', 'string', 'max:160'],
            'port' => ['nullable', 'required_if:mailer,smtp', 'integer', 'min:1', 'max:65535'],
            'username' => ['nullable', 'string', 'max:160'],
            'password' => ['nullable', 'string', 'max:255'],
            'encryption' => ['nullable', Rule::in(['tls', 'ssl', 'none'])],
            'from_address' => ['required', 'email', 'max:160'],
            'from_name' => ['required', 'string', 'max:120'],
        ]);

        $values = [
            'notifications.notify_email' => $request->input('notify_email'),
            'notifications.notify_on_inquiry' => $request->boolean('notify_on_inquiry'),
            'mail.mailer' => $request->input('mailer'),
            'mail.host' => $request->input('host'),
            'mail.port' => $request->input('port') ? (int) $request->input('port') : null,
            'mail.username' => $request->input('username'),
            'mail.encryption' => $request->input('encryption'),
            'mail.from_address' => $request->input('from_address'),
            'mail.from_name' => $request->input('from_name'),
        ];

        // Keep the stored password unless a new one is entered or it is cleared.
        if ($request->filled('password')) {
            $values['mail.password'] = $request->input('password');
        } elseif ($request->boolean('clear_password')) {
            $values['mail.password'] = null;
        }

        return $values;
    }

    protected function catalogue(Request $request): array
    {
        $request->validate([
            'currency' => ['required', 'string', 'max:5'],
            'currency_code' => ['required', 'string', 'size:3'],
            'products_per_page' => ['required', 'integer', 'min:4', 'max:60'],
        ]);

        return [
            'catalogue.currency' => $request->input('currency'),
            'catalogue.currency_code' => strtoupper($request->input('currency_code')),
            'catalogue.show_prices' => $request->boolean('show_prices'),
            'catalogue.products_per_page' => (int) $request->input('products_per_page'),
        ];
    }
}
