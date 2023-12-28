<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateKofiTables extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('patreon_rewards', function (Blueprint $table) {
            // make tier nullable & decimal
            $table->decimal('tier', 13, 2)->nullable()->default(null)->change();
        });
        Schema::table('user_patreons', function (Blueprint $table) {
            $table->integer('user_id')->nullable()->change();
        });
        Schema::create('user_kofis', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('patreon_rewards', function (Blueprint $table) {
            // make tier nullable & decimal
            $table->integer('tier')->unsigned()->default(0)->change();
        });
        Schema::dropIfExists('kofi_tables');
    }
};
