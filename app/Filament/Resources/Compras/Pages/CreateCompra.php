<?php

namespace App\Filament\Resources\Compras\Pages;

use App\Filament\Resources\Compras\CompraResource;
use Filament\Resources\Pages\CreateRecord;

class CreateCompra extends CreateRecord
{
    protected static string $resource = CompraResource::class;

    protected function beforeCreate(): void
    {
        abort_unless(in_array($this->data['estado'] ?? null, ['pendiente', 'recibida'], true), 403);
    }

    protected function afterCreate(): void
    {
        if ($this->record->estado === 'recibida') {
            $this->record->procesarIngresoStock();
        }
    }
}
