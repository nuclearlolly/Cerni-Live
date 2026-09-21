<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('pets', function (Blueprint $table) {
            $table->unsignedInteger('rarity_id')->nullable()->after('pet_category_id');
        });
    }

    public function down()
    {
        if (Schema::hasColumn('pets', 'rarity_id')) {
            Schema::table('pets', function (Blueprint $table) {
                $table->dropColumn('rarity_id');
            });
        }
    }
};
