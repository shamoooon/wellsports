<?php

namespace Database\Seeders;

use App\Models\KitGroup;
use App\Models\KitOption;
use App\Models\SportCategory;
use Illuminate\Database\Seeder;

/**
 * Starter kit builder content. Safe to run again: rows are matched by slug
 * and existing ones are left as the admin last saved them.
 */
class KitBuilderSeeder extends Seeder
{
    public function run(): void
    {
        $groups = [
            'playing-kit' => ['name' => 'Playing kit', 'description' => 'Includes shirt numbers, names, unlimited sponsors and unlimited logos.'],
            'goalkeeper' => ['name' => 'Goalkeeper', 'description' => 'Matching goalkeeper kit in a contrasting colour, with the same unlimited logos.'],
            'training-wear' => ['name' => 'Training & teamwear', 'description' => 'Training tops and jackets to match your playing kit.'],
        ];

        $order = 0;
        foreach ($groups as $slug => $group) {
            KitGroup::firstOrCreate(['slug' => $slug], $group + ['sort_order' => ++$order, 'is_active' => true]);
        }

        $soccer = SportCategory::where('slug', 'soccer')->value('id');
        $img = 'images/kit-builder/';

        $options = [
            ['playing-kit', 'Full Football Playing Kits', 'full-kit', 'Best value', 'standard', 28.30, 34.00, $soccer],
            ['playing-kit', 'Eco Full Football Playing Kits', 'full-kit', 'Best value', 'eco', 33.10, 39.80, $soccer],
            ['playing-kit', 'Football Shirt', 'shirt', null, 'standard', 19.50, 23.50, $soccer],
            ['playing-kit', 'Eco Football Shirt', 'shirt', null, 'eco', 23.50, 28.20, $soccer],
            ['playing-kit', 'Football Shorts', 'shorts', null, 'standard', 9.50, 11.50, $soccer],
            ['playing-kit', 'Eco Football Shorts', 'shorts', null, 'eco', 11.40, 13.80, $soccer],
            ['playing-kit', 'Football Socks', 'socks', null, 'standard', 5.50, 6.50, $soccer],
            ['goalkeeper', 'Goalkeeper Shirt', 'goalkeeper-shirt', null, 'standard', 21.00, 25.50, $soccer],
            ['training-wear', 'Training Top', 'training-top', 'Quarter zip', 'standard', 18.50, 22.00, null],
            ['training-wear', 'Team Jacket', 'jacket', 'Showerproof', 'standard', 26.00, 32.00, null],
        ];

        $sort = [];
        foreach ($options as [$group, $name, $image, $tagline, $style, $kids, $adult, $sportId]) {
            $groupId = KitGroup::where('slug', $group)->value('id');
            $sort[$groupId] = ($sort[$groupId] ?? 0) + 1;
            $option = KitOption::firstOrCreate(['slug' => \Illuminate\Support\Str::slug($name)], [
                'kit_group_id' => $groupId,
                'name' => $name,
                'tagline' => $tagline,
                'badge' => 'Bespoke Designs',
                'image_path' => $img.$image.'.svg',
                'style' => $style,
                'kids_price' => $kids,
                'adult_price' => $adult,
                'sort_order' => $sort[$groupId],
                'is_active' => true,
            ]);
            if ($option->wasRecentlyCreated && $sportId) {
                $option->sports()->sync([$sportId]);
            }
        }
    }
}
