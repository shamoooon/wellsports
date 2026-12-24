<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\SportCategory;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function index(Request $request): View
    {
        $category = $request->filled('category') ? Category::active()->where('slug', $request->string('category'))->first() : null;
        $sport = $request->filled('sport') ? SportCategory::ordered()->where('slug', $request->string('sport'))->first() : null;

        return view('pages.catalog', [
            'title' => 'All products',
            'eyebrow' => 'The collection',
            'intro' => config('wellsports.sections.categories.intro'),
            'products' => $this->listing($request, $category, $sport),
            'categories' => $this->categoryTree(),
            'sports' => SportCategory::ordered()->get(),
            'activeCategory' => $category,
            'activeSport' => $sport,
            'heroImage' => null,
            'seo' => [
                'title' => 'Custom Teamwear Products'.config('wellsports.seo.title_suffix'),
                'description' => config('wellsports.sections.categories.intro'),
                'canonical' => route('products.index'),
                'robots' => $request->query() ? 'noindex, follow' : null,
            ],
        ]);
    }

    public function category(Request $request, Category $category): View
    {
        abort_unless($category->isVisible(), 404);

        return view('pages.catalog', [
            'title' => $category->name,
            'eyebrow' => $category->tag ?: ($category->parent?->name ?? 'Product category'),
            'intro' => $category->description,
            'products' => $this->listing($request, $category, null),
            'categories' => $this->categoryTree(),
            'sports' => SportCategory::ordered()->get(),
            'activeCategory' => $category,
            'activeSport' => null,
            'heroImage' => $category->image_url,
            'heroAlt' => $category->image_alt ?: $category->name,
            'seo' => [
                'title' => $category->seoTitle(),
                'description' => $category->seoDescription(),
                'canonical' => $category->seoCanonical(),
                'robots' => $category->seoRobots(),
                'image' => $category->image_url,
            ],
        ]);
    }

    public function sport(Request $request, SportCategory $sport): View
    {
        abort_unless($sport->is_active, 404);

        return view('pages.catalog', [
            'title' => $sport->name,
            'eyebrow' => 'Sport',
            'intro' => $sport->description ?: 'Custom '.$sport->name.' teamwear and match kits, made to order in your club colours.',
            'products' => $this->listing($request, null, $sport),
            'categories' => $this->categoryTree(),
            'sports' => SportCategory::ordered()->get(),
            'activeCategory' => null,
            'activeSport' => $sport,
            'heroImage' => $sport->image_url,
            'heroAlt' => $sport->image_alt ?: $sport->name,
            'seo' => [
                'title' => $sport->seoTitle(),
                'description' => $sport->seoDescription(),
                'canonical' => $sport->seoCanonical(),
                'robots' => $sport->seoRobots(),
                'image' => $sport->image_url,
            ],
        ]);
    }

    public function show(Product $product): View
    {
        abort_unless($product->isPublished() && (! $product->category || $product->category->isVisible()), 404);

        $product->load(['images', 'category.parent', 'sport']);

        $related = Product::published()->ordered()->with('images')
            ->whereKeyNot($product->id)
            ->when($product->category_id, fn ($q) => $q->where('category_id', $product->category_id))
            ->limit(4)->get();

        if ($related->count() < 4) {
            $related = $related->merge(
                Product::published()->ordered()->with('images')->whereKeyNot($product->id)
                    ->whereNotIn('id', $related->pluck('id'))->limit(4 - $related->count())->get()
            );
        }

        // Neighbours within the same category, in catalogue order.
        $siblings = Product::published()->ordered()->orderBy('id')
            ->where('category_id', $product->category_id)
            ->get(['id', 'name', 'slug']);
        $position = $siblings->search(fn (Product $sibling) => $sibling->is($product));

        return view('pages.product', [
            'product' => $product,
            'previous' => $position > 0 ? $siblings[$position - 1] : null,
            'next' => $position !== false ? $siblings->get($position + 1) : null,
            'related' => $related,
            'seo' => [
                'title' => $product->seoTitle(),
                'description' => $product->seoDescription(),
                'canonical' => $product->seoCanonical(),
                'robots' => $product->seoRobots(),
                'image' => $product->image_url,
                'type' => 'product',
                'schema' => $product->schemaJson(),
            ],
        ]);
    }

    /**
     * Visible main categories with their visible subcategories. A main
     * category's products_count includes its subcategories' products.
     */
    protected function categoryTree(): Collection
    {
        $count = ['products' => fn ($q) => $q->published()];

        return Category::active()->topLevel()->ordered()->withCount($count)
            ->with(['children' => fn ($q) => $q->where('is_active', true)->withCount($count)])
            ->get()
            ->each(function (Category $category) {
                $category->products_count += $category->children->sum('products_count');
            });
    }

    protected function listing(Request $request, ?Category $category, ?SportCategory $sport)
    {
        return Product::published()->ordered()->with(['images', 'category'])
            ->when($category, fn ($q) => $q->whereIn('category_id', $category->familyIds()))
            ->when($sport, fn ($q) => $q->where('sport_category_id', $sport->id))
            ->when($request->filled('q'), function ($q) use ($request) {
                $term = '%'.str_replace(['%', '_'], ['\%', '\_'], $request->string('q')).'%';
                $q->where(fn ($w) => $w->where('name', 'like', $term)->orWhere('short_description', 'like', $term)->orWhere('sku', 'like', $term));
            })
            ->paginate((int) config('wellsports.catalogue.products_per_page', 12))
            ->withQueryString();
    }
}
