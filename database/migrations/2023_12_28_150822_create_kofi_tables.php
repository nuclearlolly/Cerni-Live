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
        // rename patreon_rewards to supporter_rewards
        if (Schema::hasTable('patreon_rewards')) {
            Schema::table('patreon_rewards', function (Blueprint $table) {
                // make tier nullable & decimal
                $table->decimal('tier', 13, 2)->nullable()->default(null)->change();
            });
            Schema::rename('patreon_rewards', 'supporter_rewards');
        }

        Schema::table('user_patreons', function (Blueprint $table) {
            $table->integer('user_id')->nullable()->change();
        });

        // modify supporter_rewards to support kofi
        Schema::table('supporter_rewards', function (Blueprint $table) {
            $table->id();
            // make month nullable
            $table->integer('month')->nullable()->default(null)->change();
            // add reward type
            $table->enum('type', ['Subscription', 'Donation', 'Shop Order'])->default('Subscription')->after('id');

            $table->string('direct_link_code')->nullable()->default(null);
        });

        Schema::create('kofi_logs', function (Blueprint $table) {
            $table->id();
            $table->enum('type', ['Donation', 'Subscription', 'Shop Order'])->default('Donation');
            $table->integer('user_id')->nullable()->default(null);
            $table->json('data');
            $table->boolean('has_claimed')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // make tier nullable & decimal is permanent
        Schema::table('user_patreons', function (Blueprint $table) {
            $table->integer('user_id')->nullable(false)->change();
        });

        Schema::table('supporter_rewards', function (Blueprint $table) {
            $table->dropColumn('type');
            $table->dropColumn('data');
        });

        Schema::dropIfExists('kofi_logs');
    }
};
