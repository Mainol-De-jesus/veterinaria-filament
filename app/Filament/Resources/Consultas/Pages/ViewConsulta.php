<?php

namespace App\Filament\Resources\Consultas\Pages;

use App\Filament\Resources\Consultas\ConsultaResource;
use App\Filament\Resources\Facturas\FacturaResource;
use Filament\Actions\EditAction;
use Filament\Actions\Action;
use Filament\Resources\Pages\ViewRecord;

class ViewConsulta extends ViewRecord
{
    protected static string $resource = ConsultaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),

            Action::make('pdf')
                ->label('Exportar PDF')
                ->icon('heroicon-o-document-arrow-down')
                ->color('info')
                ->authorize('ver_consultas')
                ->visible(fn () => auth()->user()?->can('ver_consultas') ?? false)
                ->url(fn () => route('consultas.pdf', $this->record))
                ->openUrlInNewTab(),

            Action::make('facturar')
                ->label('Facturar Consulta')
                ->icon('heroicon-o-credit-card')
                ->color('success')
                ->authorize('crear_facturas')
                ->visible(fn () => auth()->user()?->can('crear_facturas') ?? false)
                ->url(fn () => FacturaResource::getUrl('create') . '?' . http_build_query([
                    'id_cliente'  => $this->record->mascota?->id_cliente ?? '',
                    'id_mascota'  => $this->record->id_mascota,
                    'id_consulta' => $this->record->id_consulta,
                    'concepto'    => 'Consulta Médica #' . $this->record->id_consulta,
                    'precio'      => 0,
                    'cantidad'    => 1,
                ])),
        ];
    }
}
