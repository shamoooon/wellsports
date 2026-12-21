<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class CategoryCoverSeeder extends Seeder
{
    /** The previous bundled cover and the new alt text for each category. */
    private const COVERS = [
        'rashguards' => ['images/products/rashguards.jpg', 'Black and charcoal long-sleeve rashguards'],
        'training-shirts' => ['images/products/training-shirts.jpg', 'Crimson and charcoal performance training shirts'],
        'training-shorts' => ['images/products/training-shorts.jpg', 'Black and crimson training shorts'],
        'polo-shirts' => ['images/products/polo-shirts.jpg', 'Charcoal and red short-sleeve polo shirts'],
        'training-pants' => ['images/products/training-pants.jpg', 'Black and grey tapered training pants'],
        'running-shorts' => ['images/products/running-shorts.jpg', 'Crimson and black split-hem running shorts'],
        'oversized-t-shirts' => ['images/products/oversized-tshirts.jpg', 'Off-white and charcoal oversized cotton T-shirts'],
        'sports-socks' => ['images/products/sports-socks.jpg', 'Crimson and black knee-high sports socks'],
        'team-uniforms' => ['images/products/basketball-uniform/1.jpg', 'Matching basketball and rugby team uniforms'],
        'football-kit' => ['images/products/soccer-jersey/1.jpg', 'Crimson football jersey with black shorts and socks'],
        'running-vests-singlets' => ['images/products/running-vest/1.jpg', 'Crimson racing singlet and grey running hydration vest'],
    ];

    public function run(): void
    {
        DB::transaction(function () {
            foreach (self::COVERS as $slug => [$previous, $alt]) {
                $path = "images/categories/{$slug}.webp";
                if (! is_file(public_path($path))) {
                    throw new RuntimeException("Missing category cover: {$path}");
                }

                Category::where('slug', $slug)
                    ->where(fn ($query) => $query->whereNull('image_path')->orWhere('image_path', '')->orWhere('image_path', $previous))
                    ->update(['image_path' => $path, 'image_alt' => $alt]);
            }
        });
    }
}
