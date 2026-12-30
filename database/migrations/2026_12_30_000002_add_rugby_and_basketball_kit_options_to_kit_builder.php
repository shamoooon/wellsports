<?php

use App\Models\KitGroup;
use App\Models\KitOption;
use App\Models\SportCategory;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    private const RUGBY_KITS = [
        'rugby-hooped-crew-neck-jerseys' => ['Hooped Crew-Neck Jerseys', 'hooped-crew-neck-jerseys.webp'],
        'rugby-reinforced-v-neck-jerseys' => ['Reinforced V-Neck Jerseys', 'reinforced-v-neck-jerseys.webp'],
        'rugby-practice-jerseys' => ['Practice Jerseys', 'practice-jerseys.webp'],
        'rugby-workout-shorts' => ['Workout Shorts', 'workout-shorts.webp'],
        'rugby-raglan-t-shirts' => ['Raglan T-Shirts', 'raglan-t-shirts.webp'],
        'rugby-long-sleeve-t-shirts' => ['Long-Sleeve T-Shirts', 'long-sleeve-t-shirts.webp'],
    ];

    private const BASKETBALL_KITS = [
        'basketball-crew-neck-uniform-sets' => ['Crew-Neck Uniform Sets', 'crew-neck-uniform-sets.webp'],
        'basketball-v-neck-uniform-sets' => ['V-Neck Uniform Sets', 'v-neck-uniform-sets.webp'],
        'basketball-reversible-uniform-sets' => ['Reversible Uniform Sets', 'reversible-uniform-sets.webp'],
        'basketball-uniform-shorts' => ['Uniform Shorts', 'uniform-shorts.webp'],
        'basketball-compression-arm-sleeves' => ['Compression Arm Sleeves', 'compression-arm-sleeves.webp'],
        'basketball-crew-socks' => ['Crew Socks', 'crew-socks.webp'],
    ];

    public function up(): void
    {
        $group = KitGroup::where('slug', 'uniforms')->first();
        if (! $group) {
            return;
        }

        $this->seedSport('rugby', self::RUGBY_KITS, $group->id, 20);
        $this->seedSport('basketball', self::BASKETBALL_KITS, $group->id, 30);
    }

    private function seedSport(string $sportSlug, array $items, int $groupId, int $order): void
    {
        $sport = SportCategory::where('slug', $sportSlug)->first();
        if (! $sport) {
            return;
        }

        foreach ($items as $slug => [$name, $file]) {
            $option = KitOption::updateOrCreate(['slug' => $slug], [
                'kit_group_id' => $groupId,
                'name' => $name,
                'image_path' => "images/kit-builder/mockups/{$sportSlug}/{$file}",
                'sort_order' => $order++,
                'is_active' => true,
            ]);
            $option->sports()->sync([$sport->id]);
        }
    }

    public function down(): void
    {
        KitOption::whereIn('slug', [
            ...array_keys(self::RUGBY_KITS),
            ...array_keys(self::BASKETBALL_KITS),
        ])->delete();
    }
};
