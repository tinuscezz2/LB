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
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('name');
            $table->string('category'); // Menampung 'Kamar Atas Laut' atau 'Kamar Darat'
            $table->string('type');     // Menampung 'Deluxe Room', 'Executive Suite', dll
            $table->decimal('price', 12, 2);
            $table->string('status')->default('Available');
            $table->text('description')->nullable();
            $table->json('features')->nullable();
            $table->string('image');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rooms');
    }
};
