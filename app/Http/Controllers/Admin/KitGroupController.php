<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KitGroup;
use App\Support\Activity;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class KitGroupController extends Controller
{
    public function index(): View
    {
        return view('admin.kit-builder.groups.index', [
            'groups' => KitGroup::withCount(['options', 'options as active_count' => fn ($q) => $q->where('is_active', true)])->ordered()->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.kit-builder.groups.form', ['group' => new KitGroup(['is_active' => true])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['sort_order'] = (int) KitGroup::max('sort_order') + 1;
        $group = KitGroup::create($data);
        Activity::log('kit_group.created', "Created kit group “{$group->name}”", $group);

        return redirect()->route('admin.kit-builder.groups.index')->with('success', 'Kit group created.');
    }

    public function edit(KitGroup $group): View
    {
        return view('admin.kit-builder.groups.form', compact('group'));
    }

    public function update(Request $request, KitGroup $group): RedirectResponse
    {
        $group->update($this->validated($request, $group));
        Activity::log('kit_group.updated', "Updated kit group “{$group->name}”", $group);

        return redirect()->route('admin.kit-builder.groups.edit', $group)->with('success', 'Kit group saved.');
    }

    public function destroy(KitGroup $group): RedirectResponse
    {
        if ($group->options()->exists()) {
            return back()->with('error', "“{$group->name}” still has kit options. Move or delete them first.");
        }
        $name = $group->name;
        $group->delete();
        Activity::log('kit_group.deleted', "Deleted kit group “{$name}”");

        return redirect()->route('admin.kit-builder.groups.index')->with('success', "“{$name}” deleted.");
    }

    public function reorder(Request $request): JsonResponse
    {
        $ids = $request->validate(['ids' => ['required', 'array'], 'ids.*' => ['integer']])['ids'];
        foreach (array_values($ids) as $i => $id) {
            KitGroup::whereKey($id)->update(['sort_order' => $i + 1]);
        }
        Activity::log('kit_group.reordered', 'Reordered kit groups');

        return response()->json(['ok' => true]);
    }

    protected function validated(Request $request, ?KitGroup $group = null): array
    {
        $request->merge(['slug' => $request->filled('slug') ? Str::slug($request->input('slug')) : null]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'slug' => ['nullable', 'alpha_dash', 'max:140', Rule::unique('kit_groups', 'slug')->ignore($group?->id)],
            'description' => ['nullable', 'string', 'max:500'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        return [
            'name' => $data['name'],
            'slug' => $data['slug'] ?: KitGroup::uniqueSlug($data['name'], $group?->id),
            'description' => $data['description'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ];
    }
}
