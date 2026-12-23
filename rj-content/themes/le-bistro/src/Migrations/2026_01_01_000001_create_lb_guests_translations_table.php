<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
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

    public function down(): void
    {
        Schema::dropIfExists('lb_guests_translations');
    }
};