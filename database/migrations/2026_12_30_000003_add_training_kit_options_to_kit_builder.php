<?php

use App\Models\KitGroup;
use App\Models\KitOption;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    private const TRAINING_UPDATES = [
        'kit-training-shorts' => 'images/kit-builder/mockups/training/practice-shorts.webp',
        'kit-training-pants' => 'images/kit-builder/mockups/training/joggers.webp',
        'kit-training-shirts' => 'images/kit-builder/mockups/training/raglan-training-shirts.webp',
    ];

    private const TRAINING_ADDITIONS = [
        'training-reversible-jerseys' => ['Reversible Training Jerseys', 'reversible-training-jerseys.webp'],
        'training-long-sleeve-tops' => ['Long-Sleeve Practice Tops', 'long-sleeve-practice-tops.webp'],
        'training-crew-neck-jerseys' => ['Sublimated Crew-Neck Jerseys', 'crew-neck-jerseys.webp'],
        'training-v-neck-jerseys' => ['Contrast-Trim V-Neck Jerseys', 'v-neck-jerseys.webp'],
        'training-polo-collar-jerseys' => ['Polo-Collar Jerseys', 'polo-collar-jerseys.webp'],
    ];

    public function up(): void
    {
        $group = KitGroup::where('slug', 'training-wear')->first();
        if (! $group) {
            return;
        }

        foreach (self::TRAINING_UPDATES as $slug => $path) {
            KitOption::where('slug', $slug)->update(['image_path' => $path]);
        }

        $order = 20;
        foreach (self::TRAINING_ADDITIONS as $slug => [$name, $file]) {
            KitOption::updateOrCreate(['slug' => $slug], [
                'kit_group_id' => $group->id,
                'name' => $name,
                'image_path' => 'images/kit-builder/mockups/training/'.$file,
                'sort_order' => $order++,
                'is_active' => true,
            ]);
        }
    }

    public function down(): void
    {
        KitOption::whereIn('slug', array_keys(self::TRAINING_ADDITIONS))->delete();
    }
};
