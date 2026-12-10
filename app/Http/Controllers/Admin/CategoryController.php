<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesSeoFields;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Support\Activity;
use App\Support\Media;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    use HandlesSeoFields;

    public function index(Request $request): View
    {
        $categories = Category::withCount(['products', 'products as published_count' => fn ($q) => $q->where('status', 'published')])
            ->when($request->filled('q'), fn ($q) => $q->where('name', 'like', '%'.$request->input('q').'%'))
            ->when($request->filled('status'), fn ($q) => $q->where('is_active', $request->input('status') === 'active'))
            ->ordered()->get();

        return view('admin.categories.index', compact('categories'));
    }

    public function create(): View
    {
        return view('admin.categories.form', ['category' => new Category(['is_active' => true, 'show_on_home' => true, 'is_indexable' => true])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['sort_order'] = (int) Category::max('sort_order') + 1;
        $category = Category::create($data);

        Activity::log('category.created', "Created category “{$category->name}”", $category);

        return redirect()->route('admin.categories.index')->with('success', 'Category created.');
    }

    public function edit(Category $category): View
    {
        return view('admin.categories.form', compact('category'));
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $category->update($this->validated($request, $category));
        Activity::log('category.updated', "Updated category “{$category->name}”", $category);

        return redirect()->route('admin.categories.edit', $category)->with('success', 'Category saved.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        $count = $category->products()->count();
        $name = $category->name;
        Media::delete($category->image_path);
        $category->delete();

        Activity::log('category.deleted', "Deleted category “{$name}”".($count ? " ({$count} product(s) now uncategorised)" : ''));

        return redirect()->route('admin.categories.index')->with('success', "“{$name}” deleted.".($count ? " {$count} product(s) are now uncategorised." : ''));
    }

    public function reorder(Request $request): JsonResponse
    {
        $ids = $request->validate(['ids' => ['required', 'array'], 'ids.*' => ['integer']])['ids'];
        foreach (array_values($ids) as $i => $id) {
            Category::whereKey($id)->update(['sort_order' => $i + 1]);
        }
        Activity::log('category.reordered', 'Reordered product categories');

        return response()->json(['ok' => true]);
    }

    protected function validated(Request $request, ?Category $category = null): array
    {
        $request->merge(['slug' => $request->filled('slug') ? Str::slug($request->input('slug')) : null]);

        $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'slug' => ['nullable', 'alpha_dash', 'max:140', Rule::unique('categories', 'slug')->ignore($category?->id)],
            'tag' => ['nullable', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:5000'],
            'image' => Media::imageRules(),
            'image_alt' => ['nullable', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
            'show_on_home' => ['nullable', 'boolean'],
            ...$this->seoRules(),
        ]);

        $data = [
            'name' => $request->input('name'),
            'slug' => $request->input('slug') ?: Category::uniqueSlug($request->input('name'), $category?->id),
            'tag' => $request->input('tag'),
            'description' => $request->input('description'),
            'image_alt' => $request->input('image_alt'),
            'is_active' => $request->boolean('is_active'),
            'show_on_home' => $request->boolean('show_on_home'),
            ...$this->seoData($request),
        ];

        if ($request->hasFile('image')) {
            Media::delete($category?->image_path);
            $data['image_path'] = Media::store($request->file('image'), 'categories');
        } elseif ($request->boolean('remove_image') && $category) {
            Media::delete($category->image_path);
            $data['image_path'] = null;
        }

        return $data;
    }
}
