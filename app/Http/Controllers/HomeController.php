<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Category;
use App\Models\SportCategory;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Schema;

class HomeController extends Controller
{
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
            'slides' => $slides,
        ]);
    }
}
