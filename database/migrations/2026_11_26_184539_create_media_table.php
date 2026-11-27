<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('media', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('genre');
            $table->decimal('score', 3, 2);
            $table->enum('type', ['anime', 'manga']);
            $table->integer('episodes')->nullable(); // Khusus Anime
            $table->integer('chapters')->nullable(); // Khusus Manga
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('media');
    }
};