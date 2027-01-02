<?php

use App\Models\Category;
use App\Models\KitOption;
use App\Models\Product;
use App\Models\Redirect;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        Category::query()
            ->where('slug', 'running-vest')
            ->orWhereRaw('LOWER(name) = ?', ['running vest'])
            ->get()
            ->each(function (Category $category): void {
                $updates = ['name' => 'Tank Top'];

                if ($category->slug === 'running-vest' && ! Category::where('slug', 'tank-top')->whereKeyNot($category->id)->exists()) {
                    $updates['slug'] = 'tank-top';
                    Redirect::firstOrCreate(
                        ['from_path' => '/categories/running-vest'],
                        ['to_path' => '/categories/tank-top', 'status_code' => 301]
                    );
                }

                $category->update($updates);
            });

        Product::query()
            ->where('slug', 'running-vest')
            ->orWhereRaw('LOWER(name) = ?', ['running vest'])
            ->get()
            ->each(function (Product $product): void {
                $updates = [
                    'name' => 'Tank Top',
                    'description' => str_replace('Running Vest', 'Tank Top', (string) $product->description),
                ];

                if ($product->slug === 'running-vest' && ! Product::where('slug', 'tank-top')->whereKeyNot($product->id)->exists()) {
                    $updates['slug'] = 'tank-top';
                    Redirect::firstOrCreate(
                        ['from_path' => '/products/running-vest'],
                        ['to_path' => '/products/tank-top', 'status_code' => 301]
                    );
                }

                $product->update($updates);
            });

        KitOption::query()
            ->where('slug', 'running-vest')
            ->orWhereRaw('LOWER(name) = ?', ['running vest'])
            ->update(['name' => 'Tank Top']);
    }

    public function down(): void
    {
        // Content rename: edit in admin to revert.
    }
};
