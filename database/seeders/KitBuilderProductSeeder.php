<?php

namespace Database\Seeders;

use App\Models\KitGroup;
use App\Models\KitOption;
use App\Models\Product;
use Illuminate\Database\Seeder;

/**
 * Puts the rest of the product range in the kit builder, without prices.
 * Soccer Jersey, Football Shorts and Sports Socks are already there as the
 * Jersey, Shorts and Socks items. Safe to re-run: cards are matched by slug.
 */
class KitBuilderProductSeeder extends Seeder
{
    private const GROUPS = [
        'uniforms' => ['Uniforms', 2, [
            'soccer-uniform', 'basketball-uniform', 'cricket-uniform', 'rugby-uniform', 'netball-uniform', 'cheerleading-uniform',
        ]],
        'training-wear' => ['Training & teamwear', 3, [
            'training-shirts', 'training-t-shirts', 'training-shorts', 'training-pants', 'rashguard',
            'singlet', 'tank-top', 'running-shorts', 'polo-shirts', 'oversize-t-shirt',
        ]],
    ];

    public function run(): void
    {
        foreach (self::GROUPS as $groupSlug => [$name, $order, $slugs]) {
            $products = Product::published()->whereIn('slug', $slugs)->with('images')->get()->keyBy('slug');
            if ($products->isEmpty()) {
                continue;
            }

            $group = KitGroup::updateOrCreate(['slug' => $groupSlug], [
                'name' => $name,
                'description' => null,
                'sort_order' => $order,
                'is_active' => true,
            ]);

            foreach ($slugs as $position => $slug) {
                if (! $product = $products->get($slug)) {
                    continue;
                }

                $option = KitOption::firstOrCreate(['slug' => 'kit-'.$slug], [
                    'kit_group_id' => $group->id,
                    'name' => $product->name,
                    'image_path' => ($product->images->firstWhere('is_primary', true) ?? $product->images->first())?->path,
                    'sort_order' => $position + 1,
                    'is_active' => true,
                ]);

                // A sport uniform only shows for its own sport.
                if ($option->wasRecentlyCreated && $product->sport_category_id) {
                    $option->sports()->sync([$product->sport_category_id]);
                }
            }
        }
    }
}
