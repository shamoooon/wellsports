<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesSeoFields;
use App\Http\Controllers\Controller;
use App\Models\SportCategory;
use App\Support\Activity;
use App\Support\Media;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class SportController extends Controller
{
    use HandlesSeoFields;

    public function index(): View
    {
        return view('admin.sports.index', [
            'sports' => SportCategory::withCount('products')->orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.sports.form', ['sport' => new SportCategory(['is_active' => true, 'is_indexable' => true])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['sort_order'] = min(255, (int) SportCategory::max('sort_order') + 1);
        $sport = SportCategory::create($data);
        $this->renumber();

        Activity::log('sport.created', "Created sport “{$sport->name}”", $sport);

        return redirect()->route('admin.sports.index')->with('success', 'Sport created.');
    }

    public function edit(SportCategory $sport): View
    {
        return view('admin.sports.form', compact('sport'));
    }

    public function update(Request $request, SportCategory $sport): RedirectResponse
    {
        $sport->update($this->validated($request, $sport));
        Activity::log('sport.updated', "Updated sport “{$sport->name}”", $sport);

        return redirect()->route('admin.sports.edit', $sport)->with('success', 'Sport saved.');
    }

    public function destroy(SportCategory $sport): RedirectResponse
    {
        $name = $sport->name;
        Media::delete($sport->image_path);
        $sport->delete();
        $this->renumber();
        Activity::log('sport.deleted', "Deleted sport “{$name}”");

        return redirect()->route('admin.sports.index')->with('success', "“{$name}” deleted.");
    }

    public function reorder(Request $request): JsonResponse
    {
        $ids = $request->validate(['ids' => ['required', 'array'], 'ids.*' => ['integer']])['ids'];
        foreach (array_values($ids) as $i => $id) {
            SportCategory::whereKey($id)->update(['sort_order' => min(255, $i + 1)]);
        }
        $this->renumber();
        Activity::log('sport.reordered', 'Reordered sports');

        return response()->json(['ok' => true]);
    }

    /**
     * Keep the "01, 02 …" display numbers in step with the order.
     */
    protected function renumber(): void
    {
        SportCategory::orderBy('sort_order')->orderBy('id')->get()->values()
            ->each(fn ($s, $i) => $s->updateQuietly(['number' => str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT)]));
    }

    protected function validated(Request $request, ?SportCategory $sport = null): array
    {
        $request->merge(['slug' => $request->filled('slug') ? Str::slug($request->input('slug')) : null]);

        $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'slug' => ['nullable', 'alpha_dash', 'max:80', Rule::unique('sport_categories', 'slug')->ignore($sport?->id)],
            'description' => ['nullable', 'string', 'max:5000'],
            'href' => ['nullable', 'string', 'max:160'],
            'image' => Media::imageRules(),
            'image_alt' => ['nullable', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
            ...$this->seoRules(),
        ]);

        $data = [
            'name' => $request->input('name'),
            'slug' => $request->input('slug') ?: SportCategory::uniqueSlug($request->input('name'), $sport?->id),
            'description' => $request->input('description'),
            'href' => $request->input('href') ?: '#enquiry',
            'image_alt' => $request->input('image_alt'),
            'is_active' => $request->boolean('is_active'),
            'number' => $sport?->number ?? '00',
            ...$this->seoData($request),
        ];

        if ($request->hasFile('image')) {
            Media::delete($sport?->image_path);
            $data['image_path'] = Media::store($request->file('image'), 'sports');
        } elseif ($request->boolean('remove_image') && $sport) {
            Media::delete($sport->image_path);
            $data['image_path'] = null;
        }

        return $data;
    }
}
