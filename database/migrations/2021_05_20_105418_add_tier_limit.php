<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTierLimit extends Migration {
    /**
     * Run the migrations.
     */
    public function up() {
        //
        Schema::table('patreon_rewards', function (Blueprint $table) {
            $table->boolean('lock_tier')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down() {
        //
        Schema::table('patreon_rewards', function (Blueprint $table) {
            $table->dropColumn('lock_tier');
        });
    }
}
