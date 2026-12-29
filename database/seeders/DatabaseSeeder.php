<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            SportCategorySeeder::class,
            CatalogueSeeder::class,
            ProductRangeSeeder::class,
            CategoryCoverSeeder::class,
            BannerSeeder::class,
            KitBuilderSeeder::class,
            KitBuilderProductSeeder::class,
        ]);

        // Optional first administrator from the environment. Without these
        // variables, create one with: php artisan admin:create
        if (env('ADMIN_EMAIL') && env('ADMIN_PASSWORD')) {
            User::query()->firstOrCreate(
                ['email' => env('ADMIN_EMAIL')],
                [
                    'name' => env('ADMIN_NAME', 'Administrator'),
                    'password' => env('ADMIN_PASSWORD'),
                    'role_id' => Role::where('slug', 'super-admin')->value('id'),
                    'is_active' => true,
                ]
            );
        }
    }
}
