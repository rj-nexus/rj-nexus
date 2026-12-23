<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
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
    }
};