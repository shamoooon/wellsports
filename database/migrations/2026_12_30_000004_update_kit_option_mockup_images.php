<?php

use App\Models\KitOption;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    private const MAP = [
        'Socks' => 'images/kit-builder/mockups/sports-socks.jpg',
        'Soccer Uniform' => 'images/kit-builder/mockups/soccer-uniform.webp',
        'Basketball Uniform' => 'images/kit-builder/mockups/basketball-uniform.jpg',
        'Cricket Uniform' => 'images/kit-builder/mockups/cricket-uniform.jpg',
        'Rugby Uniform' => 'images/kit-builder/mockups/rugby-uniform.webp',
        'Netball Uniform' => 'images/kit-builder/mockups/netball-uniform.jpg',
        'Cheerleading Uniform' => 'images/kit-builder/mockups/cheerleading-uniform.jpg',
        'Rashguard' => 'images/kit-builder/mockups/rashguard.jpg',
        'Singlet' => 'images/kit-builder/mockups/singlet.jpg',
        'Tank Top' => 'images/kit-builder/mockups/tank-top.jpg',
        'Running Shorts' => 'images/kit-builder/mockups/running-shorts.jpg',
        'Polo Shirts' => 'images/kit-builder/mockups/polo-shirts.jpg',
        'Oversize T-Shirt' => 'images/kit-builder/mockups/oversize-t-shirt.jpg',
    ];

    public function up(): void
    {
        foreach (self::MAP as $name => $path) {
            KitOption::where('name', $name)->where('is_active', true)->update(['image_path' => $path]);
        }
    }

    public function down(): void
    {
        // Non-destructive: keeps current mockup paths.
    }
};
