<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\SportCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use RuntimeException;

/**
 * The Well Sports product range with photos (public/images/products/{slug})
 * and quantity rates: 10–50, 51–200, 201–500, then 501+ at an exclusive
 * price on request. Safe to re-run: products are matched by slug and updated.
 */
class ProductRangeSeeder extends Seeder
{
    /** Quantity bands shared by every product. */
    protected const BANDS = [[10, 50], [51, 200], [201, 500]];

    /**
     * [name, slug, category slug, sport slug, rates for each band, short description]
     */
    protected function range(): array
    {
        return [
            ['Basketball Uniform', 'basketball-uniform', 'team-uniforms', 'basketball', [14.67, 13.45, 12.25], 'Sublimated basketball jersey and shorts set in your club colours.'],
            ['Soccer Uniform', 'soccer-uniform', 'team-uniforms', 'soccer', [16.78, 15.67, 14.25], 'Full soccer kit — shirt and shorts — built to order for your team.'],
            ['Netball Uniform', 'netball-uniform', 'team-uniforms', 'netball', [17.67, 16.56, 15.19], 'Netball dress with bibs-ready fit, made in your colours.'],
            ['Cricket Uniform', 'cricket-uniform', 'team-uniforms', 'cricket', [17.78, 16.56, 15.25], 'Coloured cricket shirt and trousers for club and league play.'],
            ['Rugby Uniform', 'rugby-uniform', 'team-uniforms', 'rugby', [16.25, 15.36, 13.75], 'Hard-wearing rugby jersey and shorts built for contact.'],
            ['Cheerleading Uniform', 'cheerleading-uniform', 'team-uniforms', 'cheerleading', [19.67, 18.25, 16.67], 'Stretch cheer uniform designed for movement and stunts.'],
            ['Rashguard', 'rashguard', 'rashguards', null, [13.78, 12.89, 11.56], 'Compression rashguard for training, grappling and base layers.'],
            ['Soccer Jersey', 'soccer-jersey', 'football-kit', 'soccer', [7.56, 6.89, 6.25], 'Lightweight sublimated soccer jersey with names and numbers.'],
            ['Football Shorts', 'football-shorts', 'football-kit', 'soccer', [7.45, 6.79, 6.25], 'Breathable football shorts to match your team kit.'],
            ['Training Shirts', 'training-shirts', 'training-shirts', null, [8.67, 7.89, 7.25], 'Moisture-wicking training shirt for sessions and warm-ups.'],
            ['Training Shorts', 'training-shorts', 'training-shorts', null, [8.56, 7.79, 7.25], 'Quick-dry training shorts with your club branding.'],
            ['Training Pants', 'training-pants', 'training-pants', null, [9.56, 8.79, 8.36], 'Tapered training pants for warm-ups and travel days.'],
            ['Training T-Shirts', 'training-t-shirts', 'training-shirts', null, [7.95, 7.25, 6.67], 'Everyday training tee in performance fabric.'],
            ['Singlet', 'singlet', 'running-vests-singlets', null, [5.56, 5.25, 4.79], 'Lightweight singlet for athletics, running and gym training. The image shows an example design.'],
            ['Polo Shirts', 'polo-shirts', 'polo-shirts', null, [8.89, 8.25, 7.79], 'Club polo for coaches, staff and match days.'],
            ['Running Shorts', 'running-shorts', 'running-shorts', null, [10.56, 9.67, 8.89], 'Split-leg running shorts built for speed.'],
            ['Oversize T-Shirt', 'oversize-t-shirt', 'oversized-t-shirts', null, [8.89, 8.25, 7.79], 'Relaxed oversized tee for teamwear and merch.'],
            ['Sports Socks', 'sports-socks', 'sports-socks', null, [3.39, 2.99, 2.67], 'Cushioned sports socks in your team colours.'],
            ['Running Vest', 'running-vest', 'running-vests-singlets', null, [5.95, 5.45, 4.95], 'Hydration vest for running and race days.'],
        ];
    }

    /** Categories this range needs that the base catalogue does not have. */
    protected function newCategories(): array
    {
        return [
            'team-uniforms' => ['Team uniforms', 'Full kits for every sport', 'basketball-uniform'],
            'football-kit' => ['Football kit', 'Jerseys & shorts', 'soccer-jersey'],
            'running-vests-singlets' => ['Running vests & singlets', 'Light, breathable race wear', 'running-vest'],
        ];
    }

    public function run(): void
    {
        $images = [];
        foreach ($this->range() as [, $slug]) {
            $images[$slug] = $this->images($slug);
        }

        DB::transaction(fn () => $this->import($images), 3);
    }

    protected function import(array $images): void
    {
        $sortBase = (int) Category::max('sort_order');
        foreach ($this->newCategories() as $slug => [$name, $tag, $imageFrom]) {
            Category::firstOrCreate(['slug' => $slug], [
                'name' => $name,
                'tag' => $tag,
                'description' => $name.' made to order in your team colours, with your crest, names and numbers.',
                'image_path' => $images[$imageFrom][0],
                'image_alt' => $name.' custom teamwear',
                'sort_order' => ++$sortBase,
                'is_active' => true,
                'show_on_home' => true,
            ]);
        }

        $categories = Category::pluck('id', 'slug');
        $sports = SportCategory::pluck('id', 'slug');

        foreach ($this->range() as $i => [$name, $slug, $categorySlug, $sportSlug, $rates, $summary]) {
            $tiers = collect(self::BANDS)->map(fn ($band, $b) => [
                'min_qty' => $band[0], 'max_qty' => $band[1], 'price' => $rates[$b],
            ])->all();

            $product = Product::where('slug', $slug)->lockForUpdate()->firstOrNew(['slug' => $slug]);
            $product->category_id ??= $categories[$categorySlug] ?? throw new RuntimeException("Missing category: {$categorySlug}. Run CatalogueSeeder first.");
            $product->fill([
                'name' => $name,
                'sport_category_id' => $sportSlug === null ? null : ($sports[$sportSlug] ?? throw new RuntimeException("Missing sport: {$sportSlug}. Run SportCategorySeeder first.")),
                'short_description' => $summary,
                'description' => "Custom {$name} designed around your club and built to order.\n\n- Your colours & crest\n- Names & numbers\n- Minimum order 10 pieces",
                'price' => $rates[0],
                'price_unit' => 'piece',
                'price_tiers' => $tiers,
                'moq' => 10,
                'status' => 'published',
                'sort_order' => $i + 1,
            ]);
            if (! $product->exists || $product->published_at?->isFuture()) {
                $product->published_at = now();
            }
            $product->save();

            $this->syncImages($product, $images[$slug]);
        }

        // Retire the old placeholder products ("Custom Rashguards" etc.) that this range replaces.
        Product::whereIn('slug', [
            'custom-rashguards', 'custom-training-shirts', 'custom-training-shorts', 'custom-polo-shirts',
            'custom-training-pants', 'custom-running-shorts', 'custom-oversized-t-shirts', 'custom-sports-socks',
        ])->update(['status' => 'draft']);
    }

    /** Find bundled photos in gallery order, using the existing training shirt image when needed. */
    protected function images(string $slug): array
    {
        $directory = 'images/products/'.$slug;
        $paths = collect(File::glob(public_path($directory.'/*.jpg')))
            ->map(fn (string $path) => $directory.'/'.basename($path))
            ->sort(SORT_NATURAL)
            ->values()
            ->all();

        if ($paths === [] && $slug === 'training-shirts' && File::isFile(public_path($directory.'.jpg'))) {
            return [$directory.'.jpg'];
        }

        if ($paths === []) {
            throw new RuntimeException("Missing bundled product images for {$slug}.");
        }

        return $paths;
    }

    protected function syncImages(Product $product, array $paths): void
    {
        $directory = 'images/products/'.$product->slug;
        $product->images()
            ->where(fn ($query) => $query->where('path', 'like', $directory.'/%')->orWhere('path', $directory.'.jpg'))
            ->whereNotIn('path', $paths)
            ->delete();

        $primaryPath = $product->images()->where('is_primary', true)->value('path') ?? $paths[0];

        foreach ($paths as $n => $path) {
            $image = $product->images()->firstOrNew(['path' => $path]);
            $image->alt ??= $product->slug === 'singlet'
                ? 'Example Well Sports running singlet design'
                : $product->name.($n ? ' (view '.($n + 1).')' : '');
            $image->fill([
                'sort_order' => $n,
                'is_primary' => $path === $primaryPath,
            ])->save();
        }
    }
}
