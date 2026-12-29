<?php

use App\Models\KitOption;
use Database\Seeders\KitBuilderProductSeeder;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        // Runs after the tank top rename. A new install is filled by the seeders instead.
        if (KitOption::exists()) {
            (new KitBuilderProductSeeder)->run();
        }
    }

    public function down(): void
    {
        // Switch cards off in Admin → Kit builder → Kit options.
    }
};
