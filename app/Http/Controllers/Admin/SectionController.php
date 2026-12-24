<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\Activity;
use App\Support\Media;
use App\Support\Settings;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;

/**
 * Edits the homepage sections. Each field maps to a config('wellsports.*')
 * path; saved values are stored as settings and override the defaults.
 */
class SectionController extends Controller
{
    public static function schema(): array
    {
        $heading = fn (string $s, bool $cta = false) => array_values(array_filter([
            ['key' => "sections.$s.eyebrow", 'type' => 'text', 'label' => 'Eyebrow label'],
            ['key' => "sections.$s.title", 'type' => 'textarea', 'label' => 'Heading', 'rows' => 2, 'help' => 'Each new line becomes a line break.'],
            ['key' => "sections.$s.intro", 'type' => 'textarea', 'label' => 'Intro text', 'rows' => 3],
            $cta ? ['key' => "sections.$s.cta_label", 'type' => 'text', 'label' => 'Button label', 'half' => true] : null,
            $cta ? ['key' => "sections.$s.cta_href", 'type' => 'text', 'label' => 'Button link', 'half' => true, 'help' => 'A URL or a homepage anchor like #enquiry.'] : null,
        ]));

        return [
            'trust' => [
                'title' => 'Trust strip', 'icon' => 'shield', 'description' => 'The four promises under the hero slider.',
                'fields' => [
                    ['key' => 'trust_items', 'type' => 'repeater', 'label' => 'Items', 'max' => 8, 'fields' => [
                        ['name' => 'icon', 'type' => 'select', 'label' => 'Icon', 'options' => ['crest' => 'Crest', 'numbers' => 'Shirt with numbers', 'support' => 'Headset', 'factory' => 'Factory']],
                        ['name' => 'label', 'type' => 'text', 'label' => 'Label'],
                    ]],
                ],
            ],
            'sports' => [
                'title' => 'Find your sport', 'icon' => 'trophy', 'description' => 'Heading for the sport tiles. The tiles are managed under Catalogue → Sports.',
                'fields' => $heading('sports', true),
            ],
            'identity_band' => [
                'title' => 'Team uniforms band', 'icon' => 'layers', 'description' => 'The grey band with the kit photo and check list.',
                'fields' => [
                    ['key' => 'identity_band.eyebrow', 'type' => 'text', 'label' => 'Eyebrow label'],
                    ['key' => 'identity_band.title_lines', 'type' => 'lines', 'label' => 'Heading lines', 'rows' => 2, 'help' => 'One line per row.'],
                    ['key' => 'identity_band.description', 'type' => 'textarea', 'label' => 'Description', 'rows' => 3],
                    ['key' => 'identity_band.checks', 'type' => 'lines', 'label' => 'Check list', 'rows' => 3, 'help' => 'One item per line.'],
                    ['key' => 'identity_band.cta_label', 'type' => 'text', 'label' => 'Button label', 'half' => true],
                    ['key' => 'identity_band.cta_href', 'type' => 'text', 'label' => 'Button link', 'half' => true],
                    ['key' => 'identity_band.image', 'type' => 'image', 'label' => 'Kit photo', 'help' => 'Optional. Without a photo the styled placeholder is shown.'],
                    ['key' => 'identity_band.photo_tag', 'type' => 'text', 'label' => 'Placeholder caption'],
                ],
            ],
            'kit' => [
                'title' => 'Sectors we serve', 'icon' => 'users', 'description' => 'Heading, sector cards and the red banner strip.',
                'fields' => [
                    ...$heading('kit'),
                    ['key' => 'sections.kit.strip', 'type' => 'text', 'label' => 'Red banner strip text'],
                    ['key' => 'kit_cards', 'type' => 'repeater', 'label' => 'Sector cards', 'max' => 12, 'numbered' => true, 'fields' => [
                        ['name' => 'title', 'type' => 'text', 'label' => 'Title'],
                        ['name' => 'description', 'type' => 'text', 'label' => 'Description'],
                        ['name' => 'bullets', 'type' => 'lines', 'label' => 'Bullet points (one per line)'],
                        ['name' => 'link_label', 'type' => 'text', 'label' => 'Link label'],
                        ['name' => 'href', 'type' => 'text', 'label' => 'Link'],
                        ['name' => 'image', 'type' => 'image', 'label' => 'Photo'],
                        ['name' => 'tag', 'type' => 'text', 'label' => 'Placeholder caption (when no photo)'],
                    ]],
                ],
            ],
            'process' => [
                'title' => 'How it works', 'icon' => 'list', 'description' => 'The numbered process steps.',
                'fields' => [
                    ...$heading('process'),
                    ['key' => 'process_steps', 'type' => 'repeater', 'label' => 'Steps', 'max' => 8, 'numbered' => true, 'fields' => [
                        ['name' => 'title', 'type' => 'text', 'label' => 'Title'],
                        ['name' => 'description', 'type' => 'textarea', 'label' => 'Description'],
                    ]],
                ],
            ],
            'categories' => [
                'title' => 'Beyond match day', 'icon' => 'grid', 'description' => 'Homepage product cards. Products come from Catalogue → Products; mark a product as featured to show it first.',
                'fields' => [...$heading('categories', true)],
            ],
            'media' => [
                'title' => 'Inside Well Sports', 'icon' => 'film', 'description' => 'Brand film and gallery tiles.',
                'fields' => [
                    ...$heading('media'),
                    ['key' => 'sections.media.items', 'type' => 'repeater', 'label' => 'Tiles', 'max' => 3, 'min' => 3, 'fixed' => true, 'fields' => [
                        ['name' => 'image', 'type' => 'image', 'label' => 'Photo'],
                        ['name' => 'caption', 'type' => 'text', 'label' => 'Caption'],
                        ['name' => 'video_url', 'type' => 'text', 'label' => 'Video link (shows a play button)'],
                        ['name' => 'tag', 'type' => 'text', 'label' => 'Placeholder caption (when no photo)'],
                    ]],
                ],
            ],
            'story' => [
                'title' => 'Our Story (How we work page)', 'icon' => 'file', 'description' => 'Your story for the “How we work” page. Once the story text is filled in, it replaces the default content of that page.',
                'fields' => [
                    ['key' => 'sections.story.eyebrow', 'type' => 'text', 'label' => 'Eyebrow label'],
                    ['key' => 'sections.story.title', 'type' => 'textarea', 'label' => 'Heading', 'rows' => 2, 'help' => 'Each new line becomes a line break.'],
                    ['key' => 'sections.story.body', 'type' => 'textarea', 'label' => 'Story', 'rows' => 16, 'max' => 20000, 'help' => 'Leave a blank line between paragraphs. Markdown is supported, e.g. ## for a sub-heading. Leave empty to show the default page.'],
                    ['key' => 'sections.story.image', 'type' => 'image', 'label' => 'Photo', 'help' => 'Optional. Shown beside the story.'],
                ],
            ],
            'size' => [
                'title' => 'Size guide strip', 'icon' => 'ruler', 'description' => 'The size guide call-out. The link opens the “size-guide” page when published.',
                'fields' => [
                    ['key' => 'sections.size.title', 'type' => 'text', 'label' => 'Heading'],
                    ['key' => 'sections.size.text', 'type' => 'text', 'label' => 'Text'],
                    ['key' => 'sections.size.link_label', 'type' => 'text', 'label' => 'Link label', 'half' => true],
                    ['key' => 'sections.size.link_href', 'type' => 'text', 'label' => 'Custom link', 'half' => true, 'help' => 'Leave blank to use the published “size-guide” page.'],
                ],
            ],
            'enquiry' => [
                'title' => 'Enquiry form', 'icon' => 'inbox', 'description' => 'Form heading, sport options, shipping charges and success message.',
                'fields' => [
                    ...$heading('enquiry'),
                    ['key' => 'sections.enquiry.success_message', 'type' => 'text', 'label' => 'Success message'],
                    ['key' => 'enquiry_sports', 'type' => 'lines', 'label' => 'Sport / product options', 'rows' => 8, 'help' => 'One option per line.'],
                    ['key' => 'shipping_options.single_product', 'type' => 'group', 'label' => 'Shipping — single product', 'fields' => [
                        ['name' => 'label', 'type' => 'text', 'label' => 'Label'],
                        ['name' => 'description', 'type' => 'text', 'label' => 'Description'],
                        ['name' => 'sale_price', 'type' => 'number', 'label' => 'Sale price'],
                        ['name' => 'regular_price', 'type' => 'number', 'label' => 'Regular price'],
                        ['name' => 'currency', 'type' => 'text', 'label' => 'Currency symbol'],
                    ]],
                    ['key' => 'shipping_options.complete_uniform', 'type' => 'group', 'label' => 'Shipping — complete uniform', 'fields' => [
                        ['name' => 'label', 'type' => 'text', 'label' => 'Label'],
                        ['name' => 'description', 'type' => 'text', 'label' => 'Description'],
                        ['name' => 'sale_price', 'type' => 'number', 'label' => 'Sale price'],
                        ['name' => 'regular_price', 'type' => 'number', 'label' => 'Regular price'],
                        ['name' => 'currency', 'type' => 'text', 'label' => 'Currency symbol'],
                    ]],
                ],
            ],
            'navigation' => [
                'title' => 'Navigation & footer links', 'icon' => 'menu', 'description' => 'Header drop-down and footer link lists.',
                'fields' => [
                    ['key' => 'nav.who_we_serve', 'type' => 'repeater', 'label' => 'Header — Who we serve', 'max' => 12, 'fields' => [
                        ['name' => 'label', 'type' => 'text', 'label' => 'Label'], ['name' => 'href', 'type' => 'text', 'label' => 'Link'],
                    ]],
                    ['key' => 'nav.about', 'type' => 'repeater', 'label' => 'Header — Our Story', 'max' => 10, 'fields' => [
                        ['name' => 'label', 'type' => 'text', 'label' => 'Label'], ['name' => 'href', 'type' => 'text', 'label' => 'Link'],
                    ]],
                    ['key' => 'nav.contact', 'type' => 'repeater', 'label' => 'Header — Let’s Connect', 'max' => 10, 'fields' => [
                        ['name' => 'label', 'type' => 'text', 'label' => 'Label'], ['name' => 'href', 'type' => 'text', 'label' => 'Link'],
                    ]],
                    ['key' => 'footer_columns.explore', 'type' => 'repeater', 'label' => 'Footer — Explore', 'max' => 10, 'fields' => [
                        ['name' => 'label', 'type' => 'text', 'label' => 'Label'], ['name' => 'href', 'type' => 'text', 'label' => 'Link'],
                    ]],
                    ['key' => 'footer_columns.help', 'type' => 'repeater', 'label' => 'Footer — Help', 'max' => 10, 'fields' => [
                        ['name' => 'label', 'type' => 'text', 'label' => 'Label'], ['name' => 'href', 'type' => 'text', 'label' => 'Link'],
                    ]],
                ],
            ],
        ];
    }

    public static function inputName(string $key): string
    {
        return str_replace('.', '__', $key);
    }

    public function index(): View
    {
        return view('admin.sections.index', ['sections' => static::schema()]);
    }

    public function edit(string $section): View
    {
        $schema = static::schema()[$section] ?? abort(404);

        return view('admin.sections.edit', ['key' => $section, 'section' => $schema]);
    }

    public function update(Request $request, string $section): RedirectResponse
    {
        $schema = static::schema()[$section] ?? abort(404);
        $values = [];

        $request->validate($this->rules($schema['fields']), [], $this->attributes($schema['fields']));

        foreach ($schema['fields'] as $field) {
            $name = static::inputName($field['key']);
            $current = config('wellsports.'.$field['key']);

            $values[$field['key']] = match ($field['type']) {
                'lines' => $this->lines($request->input($name)),
                'image' => $this->image($request->file($name.'__file'), $request->input($name), $request->boolean($name.'__remove'), $current, 'sections'),
                'group' => $this->group($field, (array) $request->input($name, []), (array) $current),
                'repeater' => $this->repeater($field, $request, $name, (array) $current),
                default => (string) $request->input($name, ''),
            };
        }

        Settings::set($values);
        Activity::log('content.section_updated', "Updated homepage section “{$schema['title']}”");

        return redirect()->route('admin.sections.edit', $section)->with('success', $schema['title'].' saved — live on the website now.');
    }

    protected function rules(array $fields): array
    {
        $rules = [];
        foreach ($fields as $field) {
            $name = static::inputName($field['key']);
            match ($field['type']) {
                'image' => $rules[$name.'__file'] = Media::imageRules(),
                'repeater' => (function () use (&$rules, $name, $field) {
                    $rules[$name] = ['nullable', 'array', 'max:'.($field['max'] ?? 20)];
                    foreach ($field['fields'] as $sub) {
                        $rules["$name.*.{$sub['name']}".($sub['type'] === 'image' ? '_file' : '')] = $sub['type'] === 'image'
                            ? Media::imageRules()
                            : ['nullable', 'string', 'max:2000'];
                    }
                })(),
                'group' => (function () use (&$rules, $name, $field) {
                    foreach ($field['fields'] as $sub) {
                        $rules["$name.{$sub['name']}"] = $sub['type'] === 'number' ? ['required', 'integer', 'min:0', 'max:65000'] : ['required', 'string', 'max:255'];
                    }
                })(),
                'lines' => $rules[$name] = ['nullable', 'string', 'max:5000'],
                default => $rules[$name] = ['nullable', 'string', 'max:'.($field['max'] ?? 2000)],
            };
        }

        return $rules;
    }

    protected function attributes(array $fields): array
    {
        $attrs = [];
        foreach ($fields as $field) {
            $name = static::inputName($field['key']);
            $attrs[$name] = strtolower($field['label']);
            foreach ($field['fields'] ?? [] as $sub) {
                $attrs["$name.*.{$sub['name']}"] = strtolower($sub['label']);
                $attrs["$name.*.{$sub['name']}_file"] = strtolower($sub['label']);
                $attrs["$name.{$sub['name']}"] = strtolower($sub['label']);
            }
        }

        return $attrs;
    }

    protected function lines(?string $value): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\r?\n/', (string) $value)), fn ($l) => $l !== ''));
    }

    protected function image(?UploadedFile $file, ?string $existing, bool $remove, ?string $current, string $dir): ?string
    {
        if ($file) {
            Media::delete($current);

            return Media::store($file, $dir);
        }
        if ($remove) {
            Media::delete($existing);

            return null;
        }

        return $existing ?: null;
    }

    protected function group(array $field, array $input, array $current): array
    {
        $out = $current;
        foreach ($field['fields'] as $sub) {
            $value = $input[$sub['name']] ?? null;
            $out[$sub['name']] = $sub['type'] === 'number' ? (int) $value : (string) $value;
        }

        return $out;
    }

    protected function repeater(array $field, Request $request, string $name, array $current): array
    {
        $rows = [];
        $files = $request->file($name, []);
        $keptImages = [];

        foreach (array_values((array) $request->input($name, [])) as $i => $row) {
            $originalIndex = array_keys((array) $request->input($name, []))[$i];
            $item = [];
            foreach ($field['fields'] as $sub) {
                $key = $sub['name'];
                $item[$key] = match ($sub['type']) {
                    'lines' => $this->lines($row[$key] ?? ''),
                    'image' => (function () use ($files, $originalIndex, $key, $row) {
                        $file = $files[$originalIndex][$key.'_file'] ?? null;
                        if ($file instanceof UploadedFile) {
                            return Media::store($file, 'sections');
                        }

                        return ! empty($row[$key.'_remove']) ? null : (($row[$key] ?? '') ?: null);
                    })(),
                    default => trim((string) ($row[$key] ?? '')),
                };
                if ($sub['type'] === 'image' && $item[$key]) {
                    $keptImages[] = $item[$key];
                }
            }

            $hasContent = collect($item)->filter(fn ($v) => filled($v))->isNotEmpty();
            if (! $hasContent && empty($field['fixed'])) {
                continue;
            }
            if (! empty($field['numbered'])) {
                $item = ['number' => str_pad((string) (count($rows) + 1), 2, '0', STR_PAD_LEFT)] + $item;
            }
            $rows[] = $item;
        }

        // Remove uploaded images that are no longer referenced.
        foreach ($field['fields'] as $sub) {
            if ($sub['type'] !== 'image') {
                continue;
            }
            foreach (Arr::pluck($current, $sub['name']) as $old) {
                if ($old && ! in_array($old, $keptImages, true)) {
                    Media::delete($old);
                }
            }
        }

        return $rows;
    }
}
