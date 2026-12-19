<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Moves the product range that was hard-coded in config/wellsports.php
 * ("Beyond match day") into the database as categories, each with its
 * base product, so the admin panel can manage them.
 */
class CatalogueSeeder extends Seeder
{
    public function run(): void
    {
        foreach (config('wellsports.categories', []) as $index => $item) {
            $slug = Str::slug($item['label']);

            $category = Category::firstOrCreate(['slug' => $slug], [
                'name' => $item['label'],
                'tag' => $item['tag'],
                'description' => $item['label'].' made to order in your team colours, with your crest, names and numbers. '.$item['tag'].'.',
                'image_path' => $item['image'],
                'image_alt' => $item['label'].' custom teamwear',
                'sort_order' => $index + 1,
                'is_active' => true,
                'show_on_home' => true,
            ]);

            if ($category->products()->exists()) {
                continue;
            }

            $product = Product::create([
                'category_id' => $category->id,
                'name' => 'Custom '.$item['label'],
                'slug' => Product::uniqueSlug('custom-'.$slug),
                'short_description' => $item['tag'].'. Built to order in your colours, with your crest, names and numbers.',
                'description' => "Custom {$item['label']} designed around your club and built to order.\n\n- {$item['tag']}\n- Your colours & crest\n- Names & numbers\n- UK team support",
                'specifications' => [['label' => 'Fit / feature', 'value' => $item['tag']]],
                'status' => 'published',
                'published_at' => now(),
                'sort_order' => $index + 1,
            ]);

            $product->images()->create([
                'path' => $item['image'],
                'alt' => $item['label'].' custom teamwear',
                'sort_order' => 0,
                'is_primary' => true,
            ]);
        }
    }
}
