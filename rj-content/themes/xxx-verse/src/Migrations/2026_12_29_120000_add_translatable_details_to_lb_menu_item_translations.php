<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('lb_menu_item_translations', function (Blueprint $table) {
            $table->text('ingredients')->nullable()->after('description');
            $table->text('allergens')->nullable()->after('ingredients');
            $table->text('preparation')->nullable()->after('allergens');
        });

        $baseLocale = config('app.base_locale', config('app.locale', 'en'));

        DB::table('lb_menu_items')
            ->where(function ($q) {
                $q->whereNotNull('ingredients')
                  ->orWhereNotNull('allergens')
                  ->orWhereNotNull('preparation');
            })
            ->orderBy('id')
            ->chunk(200, function ($items) use ($baseLocale) {
                foreach ($items as $item) {
                    DB::table('lb_menu_item_translations')
                        ->where('item_id', $item->id)
                        ->where('locale', $baseLocale)
                        ->update([
                            'ingredients' => $item->ingredients,
                            'allergens' => $item->allergens,
                            'preparation' => $item->preparation,
                        ]);
                }
            });
    }

    public function down(): void
    {
        Schema::table('lb_menu_item_translations', function (Blueprint $table) {
            $table->dropColumn(['ingredients', 'allergens', 'preparation']);
        });
    }
};