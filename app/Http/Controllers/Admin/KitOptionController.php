<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KitGroup;
use App\Models\KitOption;
use App\Models\SportCategory;
use App\Support\Activity;
use App\Support\Media;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class KitOptionController extends Controller
{
    public function index(Request $request): View
    {
        $options = KitOption::with(['group', 'sports'])
            ->when($request->filled('group'), fn ($q) => $q->where('kit_group_id', $request->integer('group')))
            ->when($request->filled('sport'), fn ($q) => $q->forSport($request->integer('sport')))
            ->when($request->filled('status'), fn ($q) => $q->where('is_active', $request->input('status') === 'active'))
            ->when($request->filled('q'), fn ($q) => $q->where('name', 'like', '%'.str_replace(['%', '_'], ['\%', '\_'], $request->input('q')).'%'))
            ->leftJoin('kit_groups', 'kit_groups.id', '=', 'kit_options.kit_group_id')
            ->orderBy('kit_groups.sort_order')->orderBy('kit_options.sort_order')->orderBy('kit_options.id')
            ->select('kit_options.*')
            ->get();

        return view('admin.kit-builder.options.index', [
            'options' => $options,
            'groups' => KitGroup::ordered()->get(),
            'sports' => SportCategory::orderBy('sort_order')->get(),
        ]);
    }

    public function create(Request $request): View
    {
        return $this->form(new KitOption([
            'is_active' => true,
            'style' => 'standard',
            'badge' => 'Bespoke Designs',
            'kit_group_id' => $request->integer('group') ?: null,
        ]));
    }

    public function store(Request $request): RedirectResponse
    {
        [$data, $sports] = $this->validated($request);
        $data['sort_order'] = (int) KitOption::where('kit_group_id', $data['kit_group_id'])->max('sort_order') + 1;
        $option = KitOption::create($data);
        $option->sports()->sync($sports);
        Activity::log('kit_option.created', "Created kit option “{$option->name}”", $option);

        return redirect()->route('admin.kit-builder.options.edit', $option)->with('success', 'Kit option created.');
    }

    public function edit(KitOption $option): View
    {
        return $this->form($option->load('sports'));
    }

    public function update(Request $request, KitOption $option): RedirectResponse
    {
        [$data, $sports] = $this->validated($request, $option);
        $option->update($data);
        $option->sports()->sync($sports);
        Activity::log('kit_option.updated', "Updated kit option “{$option->name}”", $option);

        return redirect()->route('admin.kit-builder.options.edit', $option)->with('success', 'Kit option saved.');
    }

    public function duplicate(KitOption $option): RedirectResponse
    {
        $copy = $option->replicate(['slug']);
        $copy->name = $option->name.' (copy)';
        $copy->slug = KitOption::uniqueSlug($copy->name);
        $copy->is_active = false;
        $copy->sort_order = $option->sort_order + 1;
        // The copy shares the image file only until either one is replaced.
        if ($option->image_path && ! Media::isBundled($option->image_path) && Storage::disk('public')->exists($option->image_path)) {
            $ext = pathinfo($option->image_path, PATHINFO_EXTENSION);
            $path = 'kit-options/'.Str::slug($copy->name).'-'.Str::lower(Str::random(6)).'.'.$ext;
            Storage::disk('public')->copy($option->image_path, $path);
            $copy->image_path = $path;
        }
        $copy->save();
        $copy->sports()->sync($option->sports()->pluck('sport_categories.id'));
        Activity::log('kit_option.duplicated', "Duplicated kit option “{$option->name}”", $copy);

        return redirect()->route('admin.kit-builder.options.edit', $copy)->with('success', 'Copy created (hidden until you publish it).');
    }

    public function destroy(KitOption $option): RedirectResponse
    {
        $name = $option->name;
        Media::delete($option->image_path);
        $option->delete();
        Activity::log('kit_option.deleted', "Deleted kit option “{$name}”");

        return redirect()->route('admin.kit-builder.options.index')->with('success', "“{$name}” deleted.");
    }

    public function reorder(Request $request): JsonResponse
    {
        $ids = $request->validate(['ids' => ['required', 'array'], 'ids.*' => ['integer']])['ids'];
        foreach (array_values($ids) as $i => $id) {
            KitOption::whereKey($id)->update(['sort_order' => $i + 1]);
        }
        Activity::log('kit_option.reordered', 'Reordered kit options');

        return response()->json(['ok' => true]);
    }

    protected function form(KitOption $option): View
    {
        return view('admin.kit-builder.options.form', [
            'option' => $option,
            'groups' => KitGroup::ordered()->get(),
            'sports' => SportCategory::orderBy('sort_order')->get(),
        ]);
    }

    /**
     * @return array{0: array, 1: list<int>}
     */
    protected function validated(Request $request, ?KitOption $option = null): array
    {
        $request->merge(['slug' => $request->filled('slug') ? Str::slug($request->input('slug')) : null]);

        $data = $request->validate([
            'kit_group_id' => ['required', 'exists:kit_groups,id'],
            'name' => ['required', 'string', 'max:160'],
            'slug' => ['nullable', 'alpha_dash', 'max:180', Rule::unique('kit_options', 'slug')->ignore($option?->id)],
            'tagline' => ['nullable', 'string', 'max:80'],
            'badge' => ['nullable', 'string', 'max:60'],
            'description' => ['nullable', 'string', 'max:1000'],
            'style' => ['required', Rule::in(array_keys(KitOption::STYLES))],
            'kids_price' => ['nullable', 'numeric', 'min:0', 'max:99999'],
            'adult_price' => ['nullable', 'numeric', 'min:0', 'max:99999'],
            'min_quantity' => ['nullable', 'integer', 'min:1', 'max:100000'],
            'sports' => ['nullable', 'array'],
            'sports.*' => ['integer', 'exists:sport_categories,id'],
            'image' => Media::imageRules(),
            'is_active' => ['nullable', 'boolean'],
        ]);

        $values = [
            'kit_group_id' => (int) $data['kit_group_id'],
            'name' => $data['name'],
            'slug' => $data['slug'] ?: KitOption::uniqueSlug($data['name'], $option?->id),
            'tagline' => $data['tagline'] ?? null,
            'badge' => $data['badge'] ?? null,
            'description' => $data['description'] ?? null,
            'style' => $data['style'],
            'kids_price' => $data['kids_price'] ?? null,
            'adult_price' => $data['adult_price'] ?? null,
            'min_quantity' => $data['min_quantity'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ];

        if ($request->hasFile('image')) {
            Media::delete($option?->image_path);
            $values['image_path'] = Media::store($request->file('image'), 'kit-options');
        } elseif ($request->boolean('remove_image') && $option) {
            Media::delete($option->image_path);
            $values['image_path'] = null;
        }

        return [$values, array_map('intval', $data['sports'] ?? [])];
    }
}
