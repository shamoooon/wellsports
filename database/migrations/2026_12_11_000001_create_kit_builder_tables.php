<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Headings in the "Choose your kit" step, e.g. "Playing kit".
        Schema::create('kit_groups', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->string('slug', 140)->unique();
            $table->string('description', 500)->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // The selectable kit cards.
        Schema::create('kit_options', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kit_group_id')->constrained()->cascadeOnDelete();
            $table->string('name', 160);
            $table->string('slug', 180)->unique();
            $table->string('tagline', 80)->nullable();
            $table->string('badge', 60)->nullable();
            $table->string('description', 1000)->nullable();
            $table->string('image_path')->nullable();
            $table->string('style', 20)->default('standard');
            $table->decimal('kids_price', 10, 2)->nullable();
            $table->decimal('adult_price', 10, 2)->nullable();
            $table->unsignedInteger('min_quantity')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Which sports a kit card is offered for. No rows = every sport.
        Schema::create('kit_option_sport', function (Blueprint $table) {
            $table->foreignId('kit_option_id')->constrained()->cascadeOnDelete();
            $table->foreignId('sport_category_id')->constrained('sport_categories')->cascadeOnDelete();
            $table->primary(['kit_option_id', 'sport_category_id']);
        });

        Schema::table('enquiries', function (Blueprint $table) {
            $table->json('kit_config')->nullable();
            $table->decimal('estimated_total', 12, 2)->nullable();
        });

        // Roles that already manage sports and categories also get the kit builder.
        if (Schema::hasTable('roles')) {
            foreach (DB::table('roles')->get() as $role) {
                $perms = json_decode($role->permissions ?? '[]', true) ?: [];
                if (in_array('categories.manage', $perms, true) && ! in_array('kit_builder.manage', $perms, true)) {
                    $perms[] = 'kit_builder.manage';
                    DB::table('roles')->where('id', $role->id)->update(['permissions' => json_encode(array_values($perms))]);
                }
            }
        }
    }

    public function down(): void
    {
        Schema::table('enquiries', function (Blueprint $table) {
            $table->dropColumn(['kit_config', 'estimated_total']);
        });
        Schema::dropIfExists('kit_option_sport');
        Schema::dropIfExists('kit_options');
        Schema::dropIfExists('kit_groups');
    }
};
