<?php

use App\Models\KitGroup;
use App\Models\KitOption;
use Database\Seeders\KitBuilderSeeder;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        // A new install has no kits yet: the seeder creates them.
        if (! KitOption::exists()) {
            return;
        }

        // Old cards are switched off, not deleted, so they can be re-enabled in the admin.
        KitOption::query()->update(['is_active' => false]);
        (new KitBuilderSeeder)->run();

        KitGroup::where('slug', 'playing-kit')->update([
            'name' => 'Your kit',
            'description' => 'Choose the items you want: jersey, shorts, socks, or all three.',
            'is_active' => true,
        ]);
    }

    public function down(): void
    {
        KitOption::where('slug', 'like', 'kit-%')->delete();
        KitOption::query()->update(['is_active' => true]);
    }
};
