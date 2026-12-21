<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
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

    /** Product slug, with the existing child slugs, previous default group and new cover. */
    private const SPORTS_WEAR = [
        'soccer-uniform' => [['soccer-uniform'], 'team-uniforms', 'soccer-uniform', 'Crimson soccer jersey and matching football shorts'],
        'basketball-uniform' => [['basketball-uniform'], 'team-uniforms', 'basketball-uniform', 'Crimson sleeveless basketball jersey and matching shorts'],
        'netball-uniform' => [['netball-uniform'], 'team-uniforms', 'netball-uniform', 'Crimson sleeveless netball dress'],
        'cricket-uniform' => [['cricket-uniform'], 'team-uniforms', 'cricket-uniform', 'Crimson cricket shirt and charcoal trousers'],
        'cheerleading-uniform' => [['cheerleading-uniform'], 'team-uniforms', 'cheerleading-uniform', 'Crimson cheerleading shell top and pleated skirt'],
        'rugby-uniform' => [['rugby-uniform'], 'team-uniforms', 'rugby-uniform', 'Crimson and charcoal rugby shirt with matching shorts'],
        'rashguard' => [['rashguard'], 'rashguards', 'rashguards', 'Black and charcoal long-sleeve rashguards'],
        'soccer-jersey' => [['soccer-jersey'], 'football-kit', 'soccer-jersey', 'Crimson and charcoal short-sleeve soccer jersey'],
        'football-shorts' => [['football-shorts'], 'football-kit', 'football-shorts', 'Black football shorts with crimson side panels'],
        'singlet' => [['singlet'], 'running-vests-singlets', 'singlet', 'Crimson racing singlet with charcoal side panels'],
        'training-t-shirts' => [['training-tshirts', 'training-t-shirts'], 'training-shirts', 'training-t-shirts', 'Charcoal and crimson training T-shirts'],
        'oversize-t-shirt' => [['oversize-tshirt', 'oversize-t-shirt'], 'oversized-t-shirts', 'oversized-t-shirts', 'Off-white and charcoal oversized T-shirts'],
    ];

    public function run(): void
    {
        DB::transaction(function () {
            foreach (self::COVERS as $slug => [$previous, $alt]) {
                Category::where('slug', $slug)
                    ->where(fn ($query) => $query->whereNull('image_path')->orWhere('image_path', '')->orWhere('image_path', $previous))
                    ->update($this->cover($slug, $alt));
            }

            $parent = Category::topLevel()->where('slug', 'sports-wear')->first();
            if ($parent) {
                $this->updateSportsWear($parent);
            }
        });
    }

    private function updateSportsWear(Category $parent): void
    {
        Category::whereKey($parent->id)->where(fn ($query) => $query->whereNull('image_path')->orWhere('image_path', ''))
            ->update($this->cover('sports-wear', 'Jersey, shorts and a racing singlet from the sportswear collection'));

        $children = $parent->children()->get()->toBase()->keyBy('slug');
        $defaults = Category::pluck('id', 'slug');

        foreach (self::SPORTS_WEAR as $productSlug => [$slugs, $defaultSlug, $coverSlug, $alt]) {
            $matches = $children->only($slugs);
            foreach ($matches as $child) {
                Category::whereKey($child->id)->where(fn ($query) => $query->whereNull('image_path')->orWhere('image_path', ''))
                    ->update($this->cover($coverSlug, $alt));
            }

            $target = $parent->is_active ? $matches->firstWhere('is_active', true) : null;
            if ($target) {
                Product::where('slug', $productSlug)
                    ->where(fn ($query) => $query->whereNull('category_id')->orWhereIn('category_id', array_filter([$defaults[$defaultSlug] ?? null, $parent->id])))
                    ->update(['category_id' => $target->id]);
            }
        }
    }

    private function cover(string $slug, string $alt): array
    {
        $path = "images/categories/{$slug}.webp";
        if (! is_file(public_path($path))) {
            throw new RuntimeException("Missing category cover: {$path}");
        }

        return ['image_path' => $path, 'image_alt' => $alt];
    }
}
