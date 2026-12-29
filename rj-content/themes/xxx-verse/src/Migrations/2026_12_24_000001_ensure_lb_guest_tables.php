<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('lb_countries')) {
            Schema::create('lb_countries', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->text('flag')->nullable();
                $table->integer('sort_order')->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('lb_guests')) {
            Schema::create('lb_guests', function (Blueprint $table) {
                $table->id();
                $table->string('slug')->unique();
                $table->string('photo')->nullable();
                $table->foreignId('country_id')->nullable()->constrained('lb_countries')->nullOnDelete();
                $table->integer('sort_order')->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('lb_guests_translations')) {
            Schema::create('lb_guests_translations', function (Blueprint $table) {
                $table->id();
                $table->foreignId('guest_id')->constrained('lb_guests')->cascadeOnDelete();
                $table->string('locale', 10);
                $table->string('name');
                $table->string('role')->nullable();
                $table->text('quote')->nullable();
                $table->string('meta')->nullable();
                $table->timestamps();
                $table->unique(['guest_id', 'locale']);
            });
        }

        if (!Schema::hasTable('lb_guest_media')) {
            Schema::create('lb_guest_media', function (Blueprint $table) {
                $table->id();
                $table->foreignId('guest_id')->constrained('lb_guests')->cascadeOnDelete();
                $table->enum('type', ['image', 'video', 'youtube', 'vimeo']);
                $table->text('url');
                $table->integer('sort_order')->default(0);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('lb_guest_media');
        Schema::dropIfExists('lb_guests_translations');
        Schema::dropIfExists('lb_guests');
        Schema::dropIfExists('lb_countries');
    }
};