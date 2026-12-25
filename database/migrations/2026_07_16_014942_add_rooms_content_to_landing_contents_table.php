<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('landing_contents', function (Blueprint $table) {
            // Data Kamar 1
            $table->string('room1_name')->nullable();
            $table->string('room1_type')->nullable();
            $table->string('room1_price')->nullable();
            $table->string('room1_features')->nullable(); // Disimpan dalam string terpisah koma, misal: "Wifi, AC"
            $table->string('room1_image')->nullable();

            // Data Kamar 2
            $table->string('room2_name')->nullable();
            $table->string('room2_type')->nullable();
            $table->string('room2_price')->nullable();
            $table->string('room2_features')->nullable();
            $table->string('room2_image')->nullable();

            // Data Kamar 3
            $table->string('room3_name')->nullable();
            $table->string('room3_type')->nullable();
            $table->string('room3_price')->nullable();
            $table->string('room3_features')->nullable();
            $table->string('room3_image')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('landing_contents', function (Blueprint $table) {
            $table->dropColumn([
                'room1_name', 'room1_type', 'room1_price', 'room1_features', 'room1_image',
                'room2_name', 'room2_type', 'room2_price', 'room2_features', 'room2_image',
                'room3_name', 'room3_type', 'room3_price', 'room3_features', 'room3_image'
            ]);
        });
    }
};
