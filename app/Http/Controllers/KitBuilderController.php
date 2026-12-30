<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Enquiry;
use App\Models\KitGroup;
use App\Models\KitOption;
use App\Models\SportCategory;
use App\Support\InquiryNotifier;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/**
 * The public "Design your kit" page: a five-step kit builder ("Design
 * Yourself") and a design request form. Every
 * submission becomes an enquiry in the admin panel.
 */
class KitBuilderController extends Controller
{
    public const MODES = [
        'design' => 'kit_builder',
        'request' => 'design_request',
    ];

    protected const FILE_RULE = ['file', 'mimes:jpg,jpeg,png,webp,svg,pdf,ai,eps', 'max:10240'];

    public function show(Request $request): View
    {
        $settings = config('wellsports.kit_builder');
        abort_unless($settings['enabled'] ?? true, 404);

        $groups = KitGroup::active()->ordered()
            ->with(['options' => fn ($q) => $q->active()->with('sports:id')])
            ->get()
            ->filter(fn (KitGroup $g) => $g->options->isNotEmpty())
            ->values();

        $options = $groups->flatMap->options;
        $sports = SportCategory::ordered()->get()
            ->filter(fn (SportCategory $s) => $options->contains(fn (KitOption $o) => $o->availableFor($s->id)))
            ->values();

        // Only known tabs: settings saved in the admin before a tab was removed are ignored.
        $tabs = collect($settings['tabs'] ?? [])->only(array_keys(self::MODES))->filter(fn ($t) => $t['enabled'] ?? false);
        abort_if($tabs->isEmpty(), 404);

        $mode = old('mode', $request->query('mode'));
        $mode = $tabs->has($mode) ? $mode : $tabs->keys()->first();

        $preSport = old('sport_id') ?: $sports->firstWhere('slug', $request->query('sport'))?->id;

        return view('pages.kit-builder', [
            'kb' => $settings,
            'tabs' => $tabs,
            'mode' => $mode,
            'sports' => $sports,
            'groups' => $groups,
            'preSport' => $preSport ? (int) $preSport : null,
            'seo' => [
                'title' => ($settings['page_title'] ?? 'Design your kit').config('wellsports.seo.title_suffix'),
                'description' => $settings['meta_description'] ?? null,
                'canonical' => route('kit-builder'),
            ],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $settings = config('wellsports.kit_builder');
        abort_unless($settings['enabled'] ?? true, 404);

        $mode = (string) $request->input('mode');
        if (! array_key_exists($mode, self::MODES) || ! ($settings['tabs'][$mode]['enabled'] ?? false)) {
            throw ValidationException::withMessages(['mode' => 'Please choose how you would like to design your kit.']);
        }

        $data = $request->validate($this->rules($mode, $settings), $this->messages(), $this->attributes());

        $sportLabels = [
            'training_wear' => 'Training Wear',
            'rashguard' => 'Rashguard',
            'singlet' => 'Singlet',
            'tank_top' => 'Tank Top',
            'running_shorts' => 'Running Shorts',
            'polo_shirts' => 'Polo Shirts',
            'oversize_t_shirt' => 'Oversize T-Shirt',
            'sports_socks' => 'Sports Socks',
        ];
        if ($mode === 'request' && isset($sportLabels[$data['sport_id']])) {
            $sport = new SportCategory(['name' => $sportLabels[$data['sport_id']]]);
            $sport->id = 0;
        } else {
            $sport = SportCategory::where('is_active', true)->findOrFail($data['sport_id']);
        }
        $kits = $this->selectedKits($data['kits'] ?? [], $sport);

        if ($mode === 'design' && $kits->isEmpty()) {
            throw ValidationException::withMessages(['kits' => 'Please choose at least one kit for '.$sport->name.'.']);
        }

        [$config, $total, $quantity] = match ($mode) {
            'design' => $this->designConfig($data, $kits, $settings),
            'request' => $this->requestConfig($data, $kits, $settings),
        };

        $config = [
            'mode' => $mode,
            'mode_label' => $settings['tabs'][$mode]['label'] ?? ucfirst($mode),
            'sport' => ['id' => $sport->id, 'name' => $sport->name],
            'currency' => $settings['currency'] ?? '£',
            ...$config,
            'files' => $this->storeFiles($request, $mode),
        ];

        $customer = Customer::fromSubmission([
            'name' => $data['name'],
            'email' => $data['email'],
            'company' => $data['club'],
            'phone' => $data['phone'] ?? null,
        ]);

        $enquiry = Enquiry::create([
            'type' => self::MODES[$mode],
            'status' => 'new',
            'customer_id' => $customer->id,
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'club' => $data['club'],
            'sport' => $sport->name,
            'quantity' => $quantity,
            'details' => $this->detailsText($mode, $data, $config),
            'consent_accepted' => true,
            'kit_config' => $config,
            'estimated_total' => $total,
        ]);

        InquiryNotifier::received($enquiry);

        return redirect()->route('kit-builder', ['mode' => $mode])
            ->with('kit_submitted', [
                'message' => $settings['success_message'] ?? 'Thank you — your request has been received.',
                'reference' => $enquiry->reference(),
            ]);
    }

    protected function rules(string $mode, array $settings): array
    {
        $contact = [
            'sport_id' => ['required', 'integer', Rule::exists('sport_categories', 'id')->where('is_active', true)],
            'kits' => ['nullable', 'array', 'max:30'],
            'kits.*' => ['integer', 'distinct'],
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160'],
            'phone' => ['nullable', 'string', 'max:40'],
            'club' => ['required', 'string', 'max:160'],
            'consent' => ['accepted'],
        ];
        $colour = ['nullable', 'string', 'regex:/^#[0-9a-fA-F]{6}$/'];

        return match ($mode) {
            'design' => $contact + [
                'kits' => ['required', 'array', 'min:1', 'max:30'],
                'crest' => ['nullable', ...self::FILE_RULE],
                'sponsors' => ['nullable', 'array', 'max:8'],
                'sponsors.*' => self::FILE_RULE,
                'design_crest' => ['nullable', 'boolean'],
                'logo_positions' => ['nullable', 'array'],
                'logo_positions.*' => ['string', Rule::in($settings['logo_positions'] ?? [])],
                'logo_notes' => ['nullable', 'string', 'max:1000'],
                'primary_colour' => ['required', ...array_slice($colour, 1)],
                'secondary_colour' => $colour,
                'accent_colour' => $colour,
                'pattern' => ['nullable', 'string', Rule::in($settings['patterns'] ?? [])],
                'player_names' => ['nullable', 'boolean'],
                'player_numbers' => ['nullable', 'boolean'],
                'qty' => ['required', 'array'],
                'qty.*.kids' => ['nullable', 'integer', 'min:0', 'max:5000'],
                'qty.*.adult' => ['nullable', 'integer', 'min:0', 'max:5000'],
                'required_by' => ['nullable', 'date', 'after:today'],
                'notes' => ['nullable', 'string', 'max:3000'],
            ],
            'request' => array_merge($contact, [
                'sport_id' => ['required', function (string $attr, mixed $value, \Closure $fail) {
                    if (in_array($value, ['training_wear', 'rashguard', 'singlet', 'tank_top', 'running_shorts', 'polo_shirts', 'oversize_t_shirt', 'sports_socks'], true)) {
                        return;
                    }
                    if (! is_numeric($value) || ! SportCategory::where('is_active', true)->where('id', (int) $value)->exists()) {
                        $fail('Please choose a valid sport.');
                    }
                }],
                'primary_colour' => $colour,
                'secondary_colour' => $colour,
                'quantity' => ['required', 'string', 'max:80'],
                'ideas' => ['required', 'string', 'max:3000'],
                'inspiration' => ['nullable', 'array', 'max:6'],
                'inspiration.*' => self::FILE_RULE,
                'required_by' => ['nullable', 'date', 'after:today'],
            ]),
        };
    }

    protected function messages(): array
    {
        return [
            'sport_id.required' => 'Please choose your sport.',
            'kits.required' => 'Please choose at least one kit.',
            'kits.min' => 'Please choose at least one kit.',
            'primary_colour.required' => 'Please choose your main colour.',
            '*.regex' => 'Please choose a valid colour.',
            'consent.accepted' => 'Please agree to be contacted about your request.',
        ];
    }

    protected function attributes(): array
    {
        return [
            'sport_id' => 'sport', 'club' => 'club / organisation', 'sponsors.*' => 'sponsor logo',
            'inspiration.*' => 'inspiration file', 'qty.*.kids' => 'kids quantity', 'qty.*.adult' => 'adult quantity',
        ];
    }

    /**
     * Active kit options the customer ticked that are offered for the sport.
     */
    protected function selectedKits(array $ids, SportCategory $sport): Collection
    {
        if ($ids === []) {
            return collect();
        }

        return KitOption::active()->whereIn('id', $ids)->with(['group', 'sports:id'])->get()
            ->filter(fn (KitOption $o) => $o->group?->is_active && $o->availableFor($sport->id))
            ->sortBy(fn (KitOption $o) => [$o->group->sort_order, $o->sort_order, $o->id])
            ->values();
    }

    protected function designConfig(array $data, Collection $kits, array $settings): array
    {
        $lines = [];
        $total = 0.0;
        $priced = false;
        $kidsTotal = $adultTotal = 0;
        $errors = [];

        foreach ($kits as $kit) {
            $kids = (int) ($data['qty'][$kit->id]['kids'] ?? 0);
            $adult = (int) ($data['qty'][$kit->id]['adult'] ?? 0);
            if ($kids + $adult === 0) {
                $errors["qty.{$kit->id}.adult"] = "Enter how many {$kit->name} you need.";
            } elseif ($kit->min_quantity && $kids + $adult < $kit->min_quantity) {
                $errors["qty.{$kit->id}.adult"] = "{$kit->name} has a minimum order of {$kit->min_quantity}.";
            }

            $line = null;
            if ($kit->kids_price !== null || $kit->adult_price !== null) {
                $line = round($kids * (float) $kit->kids_price + $adult * (float) $kit->adult_price, 2);
                $total += $line;
                $priced = true;
            }
            $kidsTotal += $kids;
            $adultTotal += $adult;

            $lines[] = [
                'id' => $kit->id,
                'name' => $kit->name,
                'group' => $kit->group->name,
                'style' => $kit->style,
                'image' => $kit->image_path,
                'kids_qty' => $kids,
                'adult_qty' => $adult,
                'kids_price' => $kit->kids_price !== null ? (float) $kit->kids_price : null,
                'adult_price' => $kit->adult_price !== null ? (float) $kit->adult_price : null,
                'line_total' => $line,
            ];
        }

        if ($errors) {
            throw ValidationException::withMessages($errors);
        }

        $config = [
            'kits' => $lines,
            'logos' => [
                'positions' => array_values($data['logo_positions'] ?? []),
                'design_crest' => (bool) ($data['design_crest'] ?? false),
                'notes' => $data['logo_notes'] ?? null,
            ],
            'design' => [
                'primary' => $this->colour($data['primary_colour'] ?? null, $settings),
                'secondary' => $this->colour($data['secondary_colour'] ?? null, $settings),
                'accent' => $this->colour($data['accent_colour'] ?? null, $settings),
                'pattern' => $data['pattern'] ?? null,
                'player_names' => (bool) ($data['player_names'] ?? false),
                'player_numbers' => (bool) ($data['player_numbers'] ?? false),
            ],
            'quantities' => ['kids' => $kidsTotal, 'adult' => $adultTotal, 'total' => $kidsTotal + $adultTotal],
            'required_by' => $data['required_by'] ?? null,
            'notes' => $data['notes'] ?? null,
        ];

        $quantity = ($kidsTotal + $adultTotal).' items ('.$kidsTotal.' '.strtolower($settings['kids_label'] ?? 'kids').', '.$adultTotal.' '.strtolower($settings['adult_label'] ?? 'adult').')';

        return [$config, $priced ? round($total, 2) : null, $quantity];
    }

    protected function requestConfig(array $data, Collection $kits, array $settings): array
    {
        return [[
            'kits' => $kits->map(fn (KitOption $k) => ['id' => $k->id, 'name' => $k->name, 'group' => $k->group->name, 'style' => $k->style, 'image' => $k->image_path])->all(),
            'design' => [
                'primary' => $this->colour($data['primary_colour'] ?? null, $settings),
                'secondary' => $this->colour($data['secondary_colour'] ?? null, $settings),
            ],
            'request' => ['quantity' => $data['quantity'], 'ideas' => $data['ideas']],
            'required_by' => $data['required_by'] ?? null,
        ], null, $data['quantity']];
    }

    /**
     * @return array{hex: string, name: ?string}|null
     */
    protected function colour(?string $hex, array $settings): ?array
    {
        if (blank($hex)) {
            return null;
        }
        $hex = strtolower($hex);
        $name = collect($settings['colours'] ?? [])->first(fn ($c) => strtolower($c['hex'] ?? '') === $hex)['name'] ?? null;

        return ['hex' => $hex, 'name' => $name];
    }

    /**
     * @return list<array{path: string, name: string, kind: string}>
     */
    protected function storeFiles(Request $request, string $mode): array
    {
        $files = [];
        $add = function (?UploadedFile $file, string $kind) use (&$files) {
            if ($file && $file->isValid()) {
                $files[] = [
                    'path' => $file->store('kit-requests', 'public'),
                    'name' => mb_substr($file->getClientOriginalName(), 0, 160),
                    'kind' => $kind,
                ];
            }
        };

        if ($mode === 'design') {
            $add($request->file('crest'), 'Club crest');
            foreach ((array) $request->file('sponsors', []) as $file) {
                $add($file, 'Sponsor logo');
            }
        } elseif ($mode === 'request') {
            foreach ((array) $request->file('inspiration', []) as $file) {
                $add($file, 'Inspiration');
            }
        }

        return $files;
    }

    /**
     * A plain-text summary stored in the enquiry message, so the request reads
     * well in lists, CSV exports and notification emails.
     */
    protected function detailsText(string $mode, array $data, array $config): string
    {
        $cur = $config['currency'];
        $lines = [($config['mode_label'] ?? 'Kit builder').' — '.$config['sport']['name']];

        foreach ($config['kits'] ?? [] as $kit) {
            $qty = isset($kit['kids_qty']) ? " — kids {$kit['kids_qty']}, adult {$kit['adult_qty']}" : '';
            $price = isset($kit['line_total']) ? ' = '.$cur.number_format($kit['line_total'], 2) : '';
            $lines[] = '• '.$kit['name'].$qty.$price;
        }

        $design = $config['design'] ?? [];
        $colours = collect(['Main' => $design['primary'] ?? null, 'Second' => $design['secondary'] ?? null, 'Accent' => $design['accent'] ?? null])
            ->filter()->map(fn ($c, $k) => $k.': '.($c['name'] ? $c['name'].' ' : '').$c['hex'])->implode(', ');
        if ($colours) {
            $lines[] = 'Colours: '.$colours;
        }
        if (! empty($design['pattern'])) {
            $lines[] = 'Style: '.$design['pattern'];
        }
        if (! empty($config['logos']['positions'])) {
            $lines[] = 'Logo positions: '.implode(', ', $config['logos']['positions']);
        }
        if (! empty($config['required_by'])) {
            $lines[] = 'Needed by: '.$config['required_by'];
        }

        $message = $data['notes'] ?? $data['ideas'] ?? null;
        if (filled($message)) {
            $lines[] = '';
            $lines[] = $message;
        }

        return implode("\n", $lines);
    }
}
