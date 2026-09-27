<?php

namespace App\Filament\Resources\Especies\Schemas;

use App\Support\FormValidation;
use Filament\Schemas\Schema;

class EspecieForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                FormValidation::soloLetras('nombre', 'Nombre de la Especie', true, 100, false, 'Ej: Canino, Felino, Ave')
                    ->unique('especies', 'nombre', ignoreRecord: true),
            ]);
    }
}
