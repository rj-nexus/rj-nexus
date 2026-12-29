<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Categories
        Schema::create('lb_menu_categories', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('icon')->nullable();
            $table->string('icon_type')->default('svg'); // svg, png, webp
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('lb_menu_category_translations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('lb_menu_categories')->cascadeOnDelete();
            $table->string('locale')->index();
            $table->string('name');
            $table->text('description')->nullable();
            $table->unique(['category_id', 'locale']);
        });

        // Tags
        Schema::create('lb_menu_tags', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('icon')->nullable();
            $table->string('icon_type')->default('svg');
            $table->string('color')->default('#c9a961');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('lb_menu_tag_translations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tag_id')->constrained('lb_menu_tags')->cascadeOnDelete();
            $table->string('locale')->index();
            $table->string('name');
            $table->unique(['tag_id', 'locale']);
        });

        // Menu Items
        Schema::create('lb_menu_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->nullable()->constrained('lb_menu_categories')->nullOnDelete();
            $table->string('slug')->unique();
            $table->string('image')->nullable();
            $table->decimal('price', 10, 2)->default(0);
            $table->decimal('old_price', 10, 2)->nullable();
            $table->integer('calories')->nullable();
            $table->integer('weight')->nullable(); // grams
            $table->text('ingredients')->nullable();
            $table->text('allergens')->nullable();
            $table->text('preparation')->nullable();
            $table->boolean('is_available')->default(true);
            $table->boolean('is_featured')->default(false);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('lb_menu_item_translations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('item_id')->constrained('lb_menu_items')->cascadeOnDelete();
            $table->string('locale')->index();
            $table->string('name');
            $table->text('description')->nullable();
            $table->unique(['item_id', 'locale']);
        });

        // Pivot: item <-> tag
        Schema::create('lb_menu_item_tag', function (Blueprint $table) {
            $table->id();
            $table->foreignId('item_id')->constrained('lb_menu_items')->cascadeOnDelete();
            $table->foreignId('tag_id')->constrained('lb_menu_tags')->cascadeOnDelete();
            $table->unique(['item_id', 'tag_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lb_menu_item_tag');
        Schema::dropIfExists('lb_menu_item_translations');
        Schema::dropIfExists('lb_menu_items');
        Schema::dropIfExists('lb_menu_tag_translations');
        Schema::dropIfExists('lb_menu_tags');
        Schema::dropIfExists('lb_menu_category_translations');
        Schema::dropIfExists('lb_menu_categories');
    }
};