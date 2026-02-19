<?php

namespace App\Filament\Resources\Videojuegos\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;

class VideojuegoForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nombre')
                    ->required(),

                FileUpload::make('image')
                    ->image(),

                Select::make('generos')
                    ->relationship('generos', 'nombre') // relación N:M con el modelo Genero
                    ->multiple()                        // permite seleccionar varios
                    ->preload()                          // carga las opciones al abrir
                    ->searchable(),                      // buscable si hay muchos géneros
            ]);
    }
}
