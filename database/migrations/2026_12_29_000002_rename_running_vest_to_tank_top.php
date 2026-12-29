<?php

use App\Models\Banner;
use App\Models\Category;
use App\Models\Product;
use App\Models\Redirect;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    private const PHOTO = 'images/products/tank-top/1.jpg';

    public function up(): void
    {
        $product = Product::where('slug', 'running-vest')->first();
        if ($product && ! Product::where('slug', 'tank-top')->exists()) {
            // Name, text and photo change; price tiers stay as they are.
            $product->fill([
                'name' => 'Tank Top',
                'slug' => 'tank-top',
                'short_description' => 'Lightweight tank top for running and race days.',
                'description' => str_replace('Running Vest', 'Tank Top', (string) $product->description),
            ])->save();
            $product->images()->delete();
            $product->images()->create(['path' => self::PHOTO, 'alt' => 'Tank Top', 'sort_order' => 0, 'is_primary' => true]);

            Redirect::firstOrCreate(['from_path' => '/products/running-vest'], ['to_path' => '/products/tank-top', 'status_code' => 301]);
        }

        Category::where('slug', 'running-vests-singlets')->where('name', 'Running vests & singlets')
            ->update(['name' => 'Tank tops & singlets', 'description' => 'Tank tops & singlets made to order in your team colours, with your crest, names and numbers.', 'image_alt' => 'Tank tops and singlets']);
        Category::where('image_path', 'images/products/running-vest/1.jpg')->update(['image_path' => self::PHOTO]);

        // The banner photos for slides 1 and 3 are now product shots, so their alt text changes too.
        Banner::where('image_path', 'images/hero-slide-1.jpg')
            ->update(['image_alt' => 'Well Sports soccer, basketball and rugby uniforms']);
        Banner::where('image_path', 'images/hero-slide-3.jpg')
            ->update(['image_alt' => 'Well Sports cricket uniform, polo shirt and training T-shirts']);
    }

    public function down(): void
    {
        // Content change: edit in the admin panel to revert.
    }
};
