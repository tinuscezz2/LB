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
        Schema::table('landing_contents', function (Blueprint $table) {
            // Menambahkan kolom untuk menyimpan judul seksi akomodasi
            $table->string('accommodation_title')->nullable()->after('hero_subtitle');
        });
    }

    public function down(): void
    {
        Schema::table('landing_contents', function (Blueprint $table) {
            $table->dropColumn('accommodation_title');
        });
    }
};
