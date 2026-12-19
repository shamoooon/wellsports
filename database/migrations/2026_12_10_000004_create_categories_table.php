<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->string('slug', 140)->unique();
            $table->string('tag', 120)->nullable();
            $table->text('description')->nullable();
            $table->string('image_path')->nullable();
            $table->string('image_alt')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->boolean('show_on_home')->default(true);
            $table->string('meta_title')->nullable();
            $table->string('meta_description', 320)->nullable();
            $table->string('canonical_url')->nullable();
            $table->boolean('is_indexable')->default(true);
            $table->timestamps();
        });

        Schema::table('sport_categories', function (Blueprint $table) {
            $table->text('description')->nullable()->after('name');
            $table->string('meta_title')->nullable()->after('is_active');
            $table->string('meta_description', 320)->nullable()->after('meta_title');
            $table->string('canonical_url')->nullable()->after('meta_description');
            $table->boolean('is_indexable')->default(true)->after('canonical_url');
        });
    }

    public function down(): void
    {
        Schema::table('sport_categories', function (Blueprint $table) {
            $table->dropColumn(['description', 'meta_title', 'meta_description', 'canonical_url', 'is_indexable']);
        });
        Schema::dropIfExists('categories');
    }
};
