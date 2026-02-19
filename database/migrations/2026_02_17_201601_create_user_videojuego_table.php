<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_videojuego', function (Blueprint $table) {

            $table->foreignId('user_id')
                  ->constrained()
                  ->cascadeOnDelete();

            $table->foreignId('videojuego_id')
                  ->constrained()
                  ->cascadeOnDelete();

            $table->string('estado')->nullable();
            $table->integer('puntuacion')->nullable();

            $table->timestamps();

            $table->primary(['user_id', 'videojuego_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_videojuego');
    }
};
