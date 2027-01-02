<?php

use App\Models\KitGroup;
use App\Models\KitOption;
use App\Models\SportCategory;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    private const CRICKET_KITS = [
        'cricket-sublimated-match-kits' => ['Sublimated Match Kits', 'images/products/cricket-uniform/1.jpg'],
        'cricket-v-neck-kits' => ['Contrast-Trim V-Neck Kits', 'images/products/cricket-uniform/2.jpg'],
        'cricket-polo-shirts' => ['Test & Club Polo Shirts', 'images/kit-builder/mockups/polo-shirts.jpg'],
        'cricket-playing-trousers' => ['Cricket Playing Trousers', 'images/kit-builder/mockups/training/joggers.webp'],
        'cricket-long-sleeve-tops' => ['Long-Sleeve Practice Tops', 'images/kit-builder/mockups/training/long-sleeve-practice-tops.webp'],
    ];

    private const NETBALL_KITS = [
        'netball-a-line-dresses' => ['A-Line Netball Dresses', 'images/products/netball-uniform/2.jpg'],
        'netball-sublimated-dresses' => ['Sublimated Netball Dresses', 'images/products/netball-uniform/3.jpg'],
        'netball-panel-dresses' => ['Contrast-Panel Dresses', 'images/products/netball-uniform/1.jpg'],
        'netball-training-shirts' => ['Warm-Up Training Tops', 'images/kit-builder/mockups/training/raglan-training-shirts.webp'],
        'netball-practice-shorts' => ['Netball Shorts & Skorts', 'images/kit-builder/mockups/training/practice-shorts.webp'],
    ];

    private const CHEERLEADING_KITS = [
        'cheerleading-shell-top-skirt-sets' => ['Shell Top & Pleated Skirt Sets', 'images/kit-builder/mockups/cheerleading/shell-top-skirt-sets.jpg'],
        'cheerleading-long-sleeve-sets' => ['Long-Sleeve Crop & Skirt Sets', 'images/kit-builder/mockups/cheerleading/long-sleeve-sets.jpg'],
        'cheerleading-full-length-uniforms' => ['Full-Length Cheer Uniforms', 'images/products/cheerleading-uniform/2.jpg'],
        'cheerleading-chevron-sets' => ['Chevron Two-Piece Sets', 'images/products/cheerleading-uniform/3.jpg'],
        'cheerleading-classic-sets' => ['Classic V-Neck Uniform Sets', 'images/products/cheerleading-uniform/6.jpg'],
    ];

    public function up(): void
    {
        $group = KitGroup::where('slug', 'uniforms')->first();
        if (! $group) {
            return;
        }

        $this->seedSport('cricket', self::CRICKET_KITS, $group->id, 40);
        $this->seedSport('netball', self::NETBALL_KITS, $group->id, 50);
        $this->seedSport('cheerleading', self::CHEERLEADING_KITS, $group->id, 60);
    }

    private function seedSport(string $sportSlug, array $items, int $groupId, int $order): void
    {
        $sport = SportCategory::where('slug', $sportSlug)->first();
        if (! $sport) {
            return;
        }

        foreach ($items as $slug => [$name, $path]) {
            $option = KitOption::updateOrCreate(['slug' => $slug], [
                'kit_group_id' => $groupId,
                'name' => $name,
                'image_path' => $path,
                'sort_order' => $order++,
                'is_active' => true,
            ]);
            $option->sports()->sync([$sport->id]);
        }
    }

    public function down(): void
    {
        KitOption::whereIn('slug', [
            ...array_keys(self::CRICKET_KITS),
            ...array_keys(self::NETBALL_KITS),
            ...array_keys(self::CHEERLEADING_KITS),
        ])->delete();
    }
};
