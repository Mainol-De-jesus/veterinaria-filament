<?php

namespace App\Filament\Resources\Cirugias\Tables;

use App\Filament\Resources\Facturas\FacturaResource;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Actions\CreateAction;
use Filament\Actions\ViewAction;
use Filament\Actions\EditAction;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Notifications\Notification;

class CirugiasTable
{
    public static function configure(Table $table): Table
    {
        return $table

            ->columns([
                TextColumn::make('mascota.nombre')->label('Mascota')->searchable(),

                TextColumn::make('empleado.nombre')->label('Cirujano'),

                TextColumn::make('tipo_cirugia')->searchable(),

                TextColumn::make('fecha_cirugia')
                    ->dateTime()
                    ->sortable(),

                TextColumn::make('estado')
                    ->badge()
                    ->color(fn ($state) => match ($state) {
                        'programada' => 'warning',
                        'en_proceso' => 'info',
                        'finalizada' => 'success',
                        'cancelada' => 'danger',
                    }),

                IconColumn::make('consentimiento_firmado')
                    ->boolean()
                    ->label('Consentimiento'),
            ])

            ->recordActions([

                ViewAction::make()->modal(),

                EditAction::make()->modal(),

                Action::make('iniciar')
                    ->authorize(fn ($record) => auth()->user()?->can('editar_cirugias')
                        && $record->estado === 'programada')
                    ->visible(fn ($record) => auth()->user()?->can('editar_cirugias') && $record->estado === 'programada')
                    ->color('info')
                    ->action(fn ($record) => $record->update(['estado' => 'en_proceso'])),

                Action::make('finalizar')
                    ->authorize(fn ($record) => auth()->user()?->can('editar_cirugias')
                        && $record->estado === 'en_proceso')
                    ->visible(fn ($record) => auth()->user()?->can('editar_cirugias') && $record->estado === 'en_proceso')
                    ->color('success')
                    ->action(fn ($record) => $record->update(['estado' => 'finalizada'])),

                Action::make('cancelar')
                    ->authorize(fn ($record) => auth()->user()?->can('editar_cirugias')
                        && in_array($record->estado, ['programada', 'en_proceso']))
                    ->visible(fn ($record) => auth()->user()?->can('editar_cirugias') && in_array($record->estado, ['programada','en_proceso']))
                    ->color('danger')
                    ->requiresConfirmation()
                    ->action(fn ($record) => $record->update(['estado' => 'cancelada'])),

                // 📄 PROTOCOLO QUIRÚRGICO PDF
                Action::make('protocolo')
                    ->label('Protocolo')
                    ->icon('heroicon-o-document-text')
                    ->color('info')
                    ->authorize(fn ($record) => auth()->user()?->can('ver_cirugias'))
                    ->visible(fn () => auth()->user()?->can('ver_cirugias') ?? false)
                    ->url(fn ($record) => route('cirugias.protocolo-pdf', $record))
                    ->openUrlInNewTab(),

                // ✍️ CONSENTIMIENTO INFORMADO PDF
                Action::make('consentimiento')
                    ->label('Consentimiento')
                    ->icon('heroicon-o-pencil-square')
                    ->color('gray')
                    ->authorize(fn ($record) => auth()->user()?->can('ver_cirugias'))
                    ->visible(fn () => auth()->user()?->can('ver_cirugias') ?? false)
                    ->url(fn ($record) => route('cirugias.consentimiento-pdf', $record))
                    ->openUrlInNewTab(),

                // 💳 FACTURAR CIRUGÍA
                Action::make('facturarCirugia')
                    ->label('Facturar')
                    ->icon('heroicon-o-credit-card')
                    ->color('success')
                    ->authorize(fn ($record) => auth()->user()?->can('crear_facturas')
                        && $record->estado === 'finalizada')
                    ->visible(fn ($record) => auth()->user()?->can('crear_facturas') && $record->estado === 'finalizada')
                    ->url(fn ($record) => FacturaResource::getUrl('create') . '?' . http_build_query([
                        'id_cliente' => $record->mascota?->id_cliente ?? '',
                        'id_mascota' => $record->id_mascota,
                        'concepto'   => 'Cirugía: ' . $record->tipo_cirugia,
                        'precio'     => 0,
                        'cantidad'   => 1,
                    ]))
                    ->openUrlInNewTab(false),
            ])

            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}