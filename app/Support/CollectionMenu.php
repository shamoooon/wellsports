<?php

namespace App\Support;

use App\Models\Category;
use App\Models\Product;
use App\Models\SportCategory;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

/**
 * Builds the three-level Collection menu in the website header:
 * sports → categories → products, then main categories → subcategories → products.
 */
class CollectionMenu
{
    /** Products listed per column; the "View all" link covers the rest. */
    private const LIMIT = 10;

    /** Icon symbol per sport slug / category keyword. */
    private const SPORT_ICONS = ['soccer', 'basketball', 'cricket', 'rugby', 'netball', 'cheerleading'];

    private const CATEGORY_ICONS = ['short' => 'shorts', 'sock' => 'sock', 'pant' => 'pants', 'vest' => 'vest', 'singlet' => 'vest'];

    /**
     * @param  Collection<int, SportCategory>  $sports
     * @return array{sports: list<array>, categories: list<array>, min_order: ?int}
     */
    public static function build(Collection $sports): array
    {
        $products = Product::published()->ordered()->orderBy('id')
            ->get(['id', 'name', 'slug', 'category_id', 'sport_category_id', 'moq']);
        $categories = Category::active()->ordered()->get(['id', 'name', 'slug', 'parent_id']);

        return [
            'sports' => $sports->map(fn (SportCategory $sport) => static::sport($sport, $products, $categories))->values()->all(),
            'categories' => $categories->whereNull('parent_id')
                ->sortByDesc(fn (Category $category) => in_array($category->slug, ['sports-wear', 'sportswear', 'team-uniforms'], true) ? 1 : 0)
                ->map(fn (Category $category) => static::category($category, $products, $categories))
                ->filter(fn (array $item) => $item['children'] !== [])
                ->values()->all(),
            'min_order' => $products->whereNotNull('moq')->min('moq'),
        ];
    }

    private static function sport(SportCategory $sport, Collection $products, Collection $categories): array
    {
        $own = $products->where('sport_category_id', $sport->id);
        $groups = $categories
            ->filter(fn (Category $category) => $own->contains('category_id', $category->id))
            ->map(fn (Category $category) => static::item(
                $category->name,
                route('products.index', ['category' => $category->slug, 'sport' => $sport->slug]),
                static::products($own->where('category_id', $category->id)),
            ));

        return static::item(
            $sport->name,
            route('sports.show', $sport),
            $groups->concat(static::products($own->whereNull('category_id')))->values()->all(),
            in_array($sport->slug, self::SPORT_ICONS, true) ? $sport->slug : 'sport',
        );
    }

    private static function category(Category $category, Collection $products, Collection $categories): array
    {
        $subcategories = $categories->where('parent_id', $category->id)
            ->map(fn (Category $sub) => static::item($sub->name, $sub->url, static::products($products->where('category_id', $sub->id))));

        $icon = collect(self::CATEGORY_ICONS)->first(fn ($icon, $word) => Str::contains($category->name, $word, true), 'shirt');

        return static::item(
            $category->name,
            $category->url,
            $subcategories->concat(static::products($products->where('category_id', $category->id)))->values()->all(),
            $icon,
        );
    }

    private static function products(Collection $products): array
    {
        return $products->take(self::LIMIT)->map(fn (Product $product) => static::item($product->name, $product->url))->values()->all();
    }

    private static function item(string $label, string $url, array $children = [], ?string $icon = null): array
    {
        return compact('label', 'url', 'children', 'icon');
    }
}
