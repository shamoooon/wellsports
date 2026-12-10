<?php

namespace Database\Seeders;

use App\Models\SportCategory;
use Illuminate\Database\Seeder;

class SportCategorySeeder extends Seeder
{
    /**
     * Seed the six featured sport category banners in display order.
     */
    public function run(): void
    {
        $categories = [
            [
                'number' => '01',
                'slug' => 'soccer',
                'name' => 'Soccer',
                'image_path' => 'images/sports/soccer.jpg',
                'image_alt' => 'Soccer player in custom crimson, black and white Well Sports match kit controlling a football',
                'href' => '#enquiry',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'number' => '02',
                'slug' => 'basketball',
                'name' => 'Basketball',
                'image_path' => 'images/sports/basketball.jpg',
                'image_alt' => 'Basketball player leaping mid-air in a custom crimson and black Well Sports jersey',
                'href' => '#enquiry',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'number' => '03',
                'slug' => 'cricket',
                'name' => 'Cricket',
                'image_path' => 'images/sports/cricket.jpg',
                'image_alt' => 'Cricket batter in custom crimson and white Well Sports kit holding a cricket bat',
                'href' => '#enquiry',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'number' => '04',
                'slug' => 'rugby',
                'name' => 'Rugby',
                'image_path' => 'images/sports/rugby.jpg',
                'image_alt' => 'Rugby player sprinting with a rugby ball in custom crimson and black Well Sports kit',
                'href' => '#enquiry',
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'number' => '05',
                'slug' => 'netball',
                'name' => 'Netball',
                'image_path' => 'images/sports/netball.jpg',
                'image_alt' => 'Netball player reaching for a ball in a custom crimson, black and white Well Sports dress',
                'href' => '#enquiry',
                'sort_order' => 5,
                'is_active' => true,
            ],
            [
                'number' => '06',
                'slug' => 'cheerleading',
                'name' => 'Cheerleading',
                'image_path' => 'images/sports/cheerleading.jpg',
                'image_alt' => 'Cheerleading athlete with pom-poms wearing a custom crimson and white Well Sports uniform',
                'href' => '#enquiry',
                'sort_order' => 6,
                'is_active' => true,
            ],
        ];

        foreach ($categories as $category) {
            SportCategory::updateOrCreate(
                ['slug' => $category['slug']],
                $category
            );
        }
    }
}
