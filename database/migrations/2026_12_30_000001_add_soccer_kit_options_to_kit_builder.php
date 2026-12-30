<?php

use App\Models\KitGroup;
use App\Models\KitOption;
use App\Models\SportCategory;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    private const SOCCER_KITS = [
        'soccer-v-neck-kits' => ['V-Neck Uniform Kits', 'v-neck-kits.webp'],
        'soccer-crew-neck-kits' => ['Crew-Neck Uniform Kits', 'crew-neck-kits.webp'],
        'soccer-reversible-kits' => ['Reversible Uniform Kits', 'reversible-kits.webp'],
        'soccer-collared-kits' => ['Collared Uniform Kits', 'collared-kits.webp'],
        'soccer-crew-neck-jerseys' => ['Sublimated Crew-Neck Jerseys', 'crew-neck-jerseys.webp'],
        'soccer-v-neck-jerseys' => ['Contrast-Trim V-Neck Jerseys', 'v-neck-jerseys.webp'],
        'soccer-polo-collar-jerseys' => ['Polo-Collar Jerseys', 'polo-collar-jerseys.webp'],
        'soccer-uniform-shorts' => ['Uniform Shorts', 'uniform-shorts.webp'],
    ];

    public function up(): void
    {
        $soccer = SportCategory::where('slug', 'soccer')->first();
        $group = KitGroup::where('slug', 'uniforms')->first();

        if (! $soccer || ! $group) {
            return;
        }

        $order = 10;
        foreach (self::SOCCER_KITS as $slug => [$name, $file]) {
            $option = KitOption::updateOrCreate(['slug' => $slug], [
                'kit_group_id' => $group->id,
                'name' => $name,
                'image_path' => 'images/kit-builder/mockups/soccer/'.$file,
                'sort_order' => $order++,
                'is_active' => true,
            ]);
            $option->sports()->sync([$soccer->id]);
        }
    }

    public function down(): void
    {
        KitOption::whereIn('slug', array_keys(self::SOCCER_KITS))->delete();
    }
};
