<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('about_contents', function (Blueprint $table) {
            $table->id();
            // Brand History Section
            $table->text('story_narrative')->nullable();
            
            // Resort Philosophy Section
            $table->text('mission_statement')->nullable();
            
            // Visual Identity Section
            $table->string('hero_image')->nullable();
            $table->json('gallery_images')->nullable(); // Menampung list array foto galeri preview
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('about_contents');
    }
};
