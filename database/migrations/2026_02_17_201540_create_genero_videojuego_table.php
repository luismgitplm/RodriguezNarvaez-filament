<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('genero_videojuego', function (Blueprint $table) {

            $table->foreignId('videojuego_id')
                  ->constrained()
                  ->cascadeOnDelete();

            $table->foreignId('genero_id')
                  ->constrained()
                  ->cascadeOnDelete();

            $table->primary(['videojuego_id', 'genero_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('genero_videojuego');
    }
};
