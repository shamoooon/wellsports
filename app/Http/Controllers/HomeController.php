<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Category;
use App\Models\Product;
use App\Models\SportCategory;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;

class HomeController extends Controller
{
    private const HOME_PRODUCTS = 8;

    public function __invoke(): View
    {
        $sports = Schema::hasTable('sport_categories') && SportCategory::query()->exists()
            ? SportCategory::ordered()->get()
            : collect(config('wellsports.sports'))->map(
                fn (array $sport) => (object) [
                    'number' => $sport['number'],
                    'name' => $sport['name'],
                    'href' => $sport['href'],
                    'url' => $sport['href'],
                    'image_path' => $sport['image_path'] ?? null,
                    'image_url' => null,
                    'image_alt' => $sport['image_alt'] ?? $sport['name'],
                ]
            );

        // Product categories: database first, original config as fallback.
        $categories = Schema::hasTable('categories') && Category::query()->exists()
            ? Category::active()->topLevel()->where('show_on_home', true)->ordered()->get()->values()
                ->map(fn (Category $c, int $i) => (object) [
                    'number' => str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT),
                    'label' => $c->name,
                    'tag' => $c->tag,
                    'image_url' => $c->image_url,
                    'image_alt' => $c->image_alt ?: $c->name.' custom teamwear',
                    'href' => $c->url,
                ])
            : collect(config('wellsports.categories'))->map(fn (array $c) => (object) [
                'number' => $c['number'],
                'label' => $c['label'],
                'tag' => $c['tag'],
                'image_url' => asset($c['image']),
                'image_alt' => $c['label'].' custom teamwear',
                'href' => $c['href'],
            ]);

        // Hero slides: active banners first, original config as fallback.
        $slides = Schema::hasTable('banners') && Banner::query()->exists()
            ? Banner::where('is_active', true)->ordered()->get()->map->toSlide()->all()
            : config('wellsports.hero_slides');

        return view('pages.home', [
            'sports' => $sports,
            'categories' => $categories,
            'products' => $this->homeProducts(),
            'slides' => $slides,
        ]);
    }

    /**
     * Products for the homepage grid: featured first, then the leading product
     * of each homepage category for variety, then more from those categories.
     * Categories hidden from the homepage only appear through featured products.
     */
    private function homeProducts(): Collection
    {
        if (! Schema::hasTable('products')) {
            return collect();
        }

        $products = Product::published()->ordered()->orderBy('id')->with(['images', 'category'])->get();
        $families = Category::active()->topLevel()->where('show_on_home', true)->ordered()->get()
            ->map(fn (Category $category) => $products->whereIn('category_id', $category->familyIds())->values());

        return collect($products->where('is_featured', true)->all())
            ->concat($families->map->first()->filter())
            ->concat($families->collapse())
            ->unique('id')
            ->take(self::HOME_PRODUCTS)
            ->values();
    }
}
