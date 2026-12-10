<?php

namespace Database\Seeders;

use App\Models\Banner;
use Illuminate\Database\Seeder;

/**
 * Moves the homepage hero slides from config into the banners table.
 */
class BannerSeeder extends Seeder
{
    public function run(): void
    {
        if (Banner::exists()) {
            return;
        }

        foreach (config('wellsports.hero_slides', []) as $index => $slide) {
            Banner::create([
                'eyebrow' => $slide['eyebrow'] ?? null,
                'title_lines' => implode("\n", $slide['title_lines'] ?? []),
                'title_accent' => $slide['title_accent'] ?? null,
                'subtitle' => $slide['subtitle'] ?? null,
                'primary_label' => $slide['primary_cta']['label'] ?? null,
                'primary_href' => $slide['primary_cta']['href'] ?? null,
                'secondary_label' => $slide['secondary_cta']['label'] ?? null,
                'secondary_href' => $slide['secondary_cta']['href'] ?? null,
                'image_path' => $slide['image'] ?? null,
                'image_alt' => $slide['image_alt'] ?? null,
                'sort_order' => $index + 1,
                'is_active' => true,
            ]);
        }
    }
}
