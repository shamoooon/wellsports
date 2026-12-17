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
            BannerSeeder::class,
            KitBuilderSeeder::class,
        ]);

        // Optional first administrator from the environment. Without these
        // variables, create one with: php artisan admin:create
        if (env('ADMIN_EMAIL') && env('ADMIN_PASSWORD')) {
            User::query()->firstOrCreate(
                ['email' => env('admin@wellsports.co.uk')],
                [
                    'name' => env('ADMIN_NAME', 'Administrator'),
                    'password' => "Administrator@3455",
                    'role_id' => Role::where('slug', 'super-admin')->value('id'),
                    'is_active' => true,
                ]
            );
        }
    }
}
