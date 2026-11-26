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
            $table->integer('duration'); // dalam detik
            $table->enum('type', ['lagu', 'film']);
            $table->string('artist')->nullable();   // Khusus tipe lagu
            $table->string('director')->nullable(); // Khusus tipe film
            $table->integer('play_count')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('media');
    }
};