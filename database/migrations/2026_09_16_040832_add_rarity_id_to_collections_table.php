<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('collections', function (Blueprint $table) {
            $table->unsignedInteger('rarity_id')->nullable()->after('collection_category_id');
        });
    }

    public function down()
    {
        if (Schema::hasColumn('collections', 'rarity_id')) {
            Schema::table('collections', function (Blueprint $table) {
                $table->dropColumn('rarity_id');
            });
        }
    }
};
