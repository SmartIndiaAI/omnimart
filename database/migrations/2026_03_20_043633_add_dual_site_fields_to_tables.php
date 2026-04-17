<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->string('tjori_logo')->nullable();
            $table->string('saagah_logo')->nullable();
            $table->string('tjori_primary_color')->default('#000000');
            $table->string('saagah_primary_color')->default('#e1d5a7');
        });

        Schema::table('items', function (Blueprint $table) {
            $table->string('site_mode')->default('both'); // options: tjori, saagah, both
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn(['tjori_logo', 'saagah_logo', 'tjori_primary_color', 'saagah_primary_color']);
        });

        Schema::table('items', function (Blueprint $table) {
            $table->dropColumn('site_mode');
        });
    }
};
