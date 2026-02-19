<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Videojuego extends Model
{
    use HasFactory;

    protected $guarded = [];

    /**
     *  Los géneros del videojuego (N:M)
     */
    public function generos(): BelongsToMany
    {
        return $this->belongsToMany(Genero::class);
    }

    /**
     *  Los usuarios que tienen este videojuego (N:M)
     */
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class)
                    ->withPivot('estado', 'puntuacion')
                    ->withTimestamps();
    }
}
