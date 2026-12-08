<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddDiscloseLootsToLootTablesTable extends Migration {
    /**
     * Run the migrations.
     */
    public function up() {
        Schema::table('loot_tables', function (Blueprint $table) {
            $table->smallInteger('disclose_loots')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down() {
        Schema::table('loot_tables', function (Blueprint $table) {
            $table->dropColumn('disclose_loots');
        });
    }
}
