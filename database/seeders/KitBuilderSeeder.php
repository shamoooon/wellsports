<?php

namespace Database\Seeders;

use App\Models\KitGroup;
use App\Models\KitOption;
use Illuminate\Database\Seeder;

/**
 * Starter kit builder content. Safe to run again: rows are matched by slug
 * and existing ones are left as the admin last saved them.
 */
class KitBuilderSeeder extends Seeder
{
    public function run(): void
    {
        $group = KitGroup::firstOrCreate(['slug' => 'playing-kit'], [
            'name' => 'Your kit',
            'description' => 'Choose the items you want: jersey, shorts, socks, or all three.',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        // No sport rows = offered for every sport. No prices: they live on the product pages.
        foreach (['jersey' => 'soccer-jersey', 'shorts' => 'football-shorts', 'socks' => 'sports-socks'] as $item => $photos) {
            KitOption::firstOrCreate(['slug' => 'kit-'.$item], [
                'kit_group_id' => $group->id,
                'name' => ucfirst($item),
                'image_path' => 'images/products/'.$photos.'/1.jpg',
                'sort_order' => array_search($item, ['jersey', 'shorts', 'socks'], true) + 1,
                'is_active' => true,
            ]);
        }
    }
}
