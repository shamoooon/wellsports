<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\Activity;
use App\Support\Settings;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Text, tabs, steps and option lists of the public kit builder. Values are
 * stored as "kit_builder.*" settings, which override config/wellsports.php.
 */
class KitBuilderSettingController extends Controller
{
    public const TABS = ['design', 'request'];

    public const STEPS = ['sport', 'kit', 'logos', 'playing_kit', 'confirm'];

    public function edit(): View
    {
        return view('admin.kit-builder.settings', ['kb' => config('wellsports.kit_builder')]);
    }

    public function update(Request $request): RedirectResponse
    {
        $hex = ['required', 'regex:/^#[0-9a-fA-F]{6}$/'];
        $data = $request->validate([
            'nav_label' => ['required', 'string', 'max:40'],
            'page_title' => ['required', 'string', 'max:120'],
            'meta_description' => ['nullable', 'string', 'max:320'],
            'accent_color' => $hex,
            'eco_color' => $hex,
            'currency' => ['required', 'string', 'max:4'],
            'kids_label' => ['required', 'string', 'max:20'],
            'adult_label' => ['required', 'string', 'max:20'],
            'success_message' => ['required', 'string', 'max:500'],
            'tabs' => ['required', 'array'],
            'tabs.*.label' => ['required', 'string', 'max:40'],
            'tabs.*.badge' => ['nullable', 'string', 'max:12'],
            'steps' => ['required', 'array'],
            'steps.*.label' => ['required', 'string', 'max:30'],
            'steps.*.title' => ['required', 'string', 'max:120'],
            'steps.*.intro' => ['nullable', 'string', 'max:500'],
            'colours' => ['nullable', 'array', 'max:40'],
            'colours.*.name' => ['nullable', 'string', 'max:40'],
            'colours.*.hex' => ['nullable', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'request_title' => ['required', 'string', 'max:120'],
            'request_intro' => ['nullable', 'string', 'max:600'],
        ], [
            'accent_color.regex' => 'Use a 6-digit hex colour, e.g. #2453c7.',
            'eco_color.regex' => 'Use a 6-digit hex colour, e.g. #3d7a1c.',
        ]);

        $tabs = [];
        foreach (self::TABS as $key) {
            $tabs[$key] = [
                'enabled' => $request->boolean("tabs.$key.enabled"),
                'label' => $data['tabs'][$key]['label'] ?? ucfirst($key),
                'badge' => $data['tabs'][$key]['badge'] ?? '',
            ];
        }
        if (! collect($tabs)->contains('enabled', true)) {
            return back()->withInput()->withErrors(['tabs' => 'Keep at least one tab switched on.']);
        }

        $steps = [];
        foreach (self::STEPS as $key) {
            $steps[$key] = [
                'label' => $data['steps'][$key]['label'] ?? $key,
                'title' => $data['steps'][$key]['title'] ?? $key,
                'intro' => $data['steps'][$key]['intro'] ?? '',
            ];
        }

        $lines = fn (?string $text) => collect(preg_split('/\r\n|\r|\n/', (string) $text))
            ->map(fn ($l) => trim($l))->filter()->unique()->values()->all();

        $colours = collect($data['colours'] ?? [])
            ->filter(fn ($c) => filled($c['name'] ?? null) && filled($c['hex'] ?? null))
            ->map(fn ($c) => ['name' => trim($c['name']), 'hex' => strtolower($c['hex'])])
            ->values()->all();

        $values = [
            'kit_builder.enabled' => $request->boolean('enabled'),
            'kit_builder.nav_label' => $data['nav_label'],
            'kit_builder.page_title' => $data['page_title'],
            'kit_builder.meta_description' => $data['meta_description'] ?? '',
            'kit_builder.accent_color' => strtolower($data['accent_color']),
            'kit_builder.eco_color' => strtolower($data['eco_color']),
            'kit_builder.currency' => $data['currency'],
            'kit_builder.kids_label' => $data['kids_label'],
            'kit_builder.adult_label' => $data['adult_label'],
            'kit_builder.success_message' => $data['success_message'],
            'kit_builder.tabs' => $tabs,
            'kit_builder.steps' => $steps,
            'kit_builder.colours' => $colours,
            'kit_builder.request' => ['title' => $data['request_title'], 'intro' => $data['request_intro'] ?? ''],
        ];

        Settings::set($values);
        Activity::log('settings.updated', 'Updated kit builder settings', null, ['keys' => array_keys($values)]);

        return redirect()->route('admin.kit-builder.settings.edit')->with('success', 'Kit builder settings saved.');
    }
}
