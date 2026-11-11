<?php

namespace App\Filament\Resources\Facturas\Pages;

use App\Filament\Resources\Facturas\FacturaResource;
use Filament\Actions\EditAction;
use Filament\Actions\Action;
use Filament\Resources\Pages\ViewRecord;

class ViewFactura extends ViewRecord
{
    protected static string $resource = FacturaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
            Action::make('pdf')
                ->label('Imprimir / PDF')
                ->icon('heroicon-o-document-arrow-down')
                ->color('info')
                ->authorize('imprimir_facturas')
                ->visible(fn () => auth()->user()?->can('imprimir_facturas') ?? false)
                ->url(fn ($record) => route('facturas.pdf', $record))
                ->openUrlInNewTab(),
        ];
    }
}
