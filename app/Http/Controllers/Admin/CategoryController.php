<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesSeoFields;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Support\Activity;
use App\Support\Media;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    use HandlesSeoFields;

    public function index(Request $request): View
    {
        $counts = ['products', 'products as published_count' => fn ($q) => $q->where('status', 'published')];
        $filtered = $request->anyFilled(['q', 'status']);

        // Filtered results are a flat list; otherwise main categories with their subcategories nested.
        $categories = Category::withCount($counts)
            ->with(['parent', 'children' => fn ($q) => $q->withCount($counts)->with(['parent', 'children'])])
            ->unless($filtered, fn ($q) => $q->topLevel())
            ->when($request->filled('q'), fn ($q) => $q->where('name', 'like', '%'.$request->input('q').'%'))
            ->when($request->filled('status'), fn ($q) => $q->where('is_active', $request->input('status') === 'active'))
            ->ordered()->get();

        return view('admin.categories.index', compact('categories', 'filtered'));
    }

    public function create(Request $request): View
    {
        $parent = $request->filled('parent') ? Category::topLevel()->find($request->integer('parent')) : null;

        return view('admin.categories.form', $this->formData(new Category([
            'parent_id' => $parent?->id, 'is_active' => true, 'show_on_home' => true, 'is_indexable' => true,
        ])));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['sort_order'] = $this->nextPosition($data['parent_id']);
        $category = Category::create($data);

        Activity::log('category.created', "Created category “{$category->name}”", $category);

        return redirect()->route('admin.categories.index')->with('success', $category->parent_id ? 'Subcategory created.' : 'Category created.');
    }

    public function edit(Category $category): View
    {
        return view('admin.categories.form', $this->formData($category));
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $data = $this->validated($request, $category);
        if ($data['parent_id'] !== $category->parent_id) {
            $data['sort_order'] = $this->nextPosition($data['parent_id']);
        }
        $category->update($data);
        Activity::log('category.updated', "Updated category “{$category->name}”", $category);

        return redirect()->route('admin.categories.edit', $category)->with('success', 'Category saved.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        $count = $category->products()->count();
        $name = $category->name;
        $parent = $category->parent;

        // Products of a subcategory move up to its parent; subcategories of a deleted parent become main categories.
        DB::transaction(function () use ($category, $parent) {
            if ($parent) {
                $category->products()->update(['category_id' => $parent->id]);
            }
            foreach ($category->children as $child) {
                $child->update(['parent_id' => null, 'sort_order' => $this->nextPosition(null)]);
            }
            $category->delete();
        });
        Media::delete($category->image_path);

        $outcome = $count ? " {$count} product(s) ".($parent ? "moved to “{$parent->name}”." : 'are now uncategorised.') : '';
        Activity::log('category.deleted', "Deleted category “{$name}”.".$outcome);

        return redirect()->route('admin.categories.index')->with('success', "“{$name}” deleted.".$outcome);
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

    protected function formData(Category $category): array
    {
        return [
            'category' => $category,
            'parents' => Category::topLevel()->ordered()->when($category->exists, fn ($q) => $q->whereKeyNot($category->id))->get(),
            'childCount' => $category->exists ? $category->children()->count() : 0,
        ];
    }

    /**
     * Positions are counted among siblings, so a new entry goes last in its group.
     */
    protected function nextPosition(?int $parentId): int
    {
        return (int) Category::where('parent_id', $parentId)->max('sort_order') + 1;
    }

    protected function validated(Request $request, ?Category $category = null): array
    {
        $request->merge(['slug' => $request->filled('slug') ? Str::slug($request->input('slug')) : null]);

        $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'parent_id' => [
                'nullable', 'integer',
                Rule::exists('categories', 'id')->whereNull('parent_id'),
                function (string $attribute, mixed $value, Closure $fail) use ($category) {
                    if ($category && (int) $value === $category->id) {
                        $fail('A category cannot be its own parent.');
                    } elseif ($category?->children()->exists()) {
                        $fail('This category has subcategories of its own, so it must stay a main category.');
                    }
                },
            ],
            'slug' => ['nullable', 'alpha_dash', 'max:140', Rule::unique('categories', 'slug')->ignore($category?->id)],
            'tag' => ['nullable', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:5000'],
            'image' => Media::imageRules(),
            'image_alt' => ['nullable', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
            'show_on_home' => ['nullable', 'boolean'],
            ...$this->seoRules(),
        ], [
            'parent_id.exists' => 'Choose a main category as the parent.',
        ]);

        $parentId = $request->filled('parent_id') ? $request->integer('parent_id') : null;

        $data = [
            'parent_id' => $parentId,
            'name' => $request->input('name'),
            'slug' => $request->input('slug') ?: Category::uniqueSlug($request->input('name'), $category?->id),
            'tag' => $request->input('tag'),
            'description' => $request->input('description'),
            'image_alt' => $request->input('image_alt'),
            'is_active' => $request->boolean('is_active'),
            'show_on_home' => $parentId === null && $request->boolean('show_on_home'),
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
