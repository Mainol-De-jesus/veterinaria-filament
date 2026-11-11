<?php

namespace App\Filament\Resources\Consultas\Pages;

use App\Filament\Resources\Consultas\ConsultaResource;
use Filament\Resources\Pages\CreateRecord;

class CreateConsulta extends CreateRecord
{
    protected static string $resource = ConsultaResource::class;

    protected function beforeCreate(): void
    {
        abort_unless(
            ($this->data['estado'] ?? 'abierta') !== 'cerrada'
                || auth()->user()?->can('cerrar_consultas'),
            403
        );
    }
}
