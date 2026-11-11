<?php

namespace App\Filament\Resources\Consultas\Tables;

use App\Filament\Resources\Facturas\FacturaResource;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Support\Enums\Width;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ConsultasTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id_consulta')
                    ->label('ID')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('mascota.nombre')
                    ->label('Mascota')
                    ->searchable()
                    ->weight('medium')
                    ->sortable(),

                TextColumn::make('veterinario.nombre')
                    ->label('Veterinario')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('estado')
                    ->badge()
                    ->color(fn ($state) => match ($state) {
                        'abierta' => 'warning',
                        'cerrada' => 'success',
                        default => 'gray',
                    })
                    ->sortable(),

                TextColumn::make('created_at')
                    ->label('Fecha')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('estado')
                    ->options([
                        'abierta' => 'Abierta',
                        'cerrada' => 'Cerrada',
                    ]),

                SelectFilter::make('id_empleado')
                    ->label('Veterinario')
                    ->relationship('veterinario', 'nombre'),

                Filter::make('fecha')
                    ->form([
                        DatePicker::make('desde')
                            ->label('Desde'),
                        DatePicker::make('hasta')
                            ->label('Hasta'),
                    ])
                    ->query(fn (Builder $query, array $data): Builder =>
                        $query
                            ->when(
                                $data['desde'] ?? null,
                                fn ($q, $date) => $q->whereDate('created_at', '>=', $date)
                            )
                            ->when(
                                $data['hasta'] ?? null,
                                fn ($q, $date) => $q->whereDate('created_at', '<=', $date)
                            )
                    ),
            ])
            ->recordActions([
                ViewAction::make()
                    ->modal()
                    ->modalWidth(Width::SixExtraLarge),

                EditAction::make()
                    ->modal()
                    ->modalWidth(Width::SixExtraLarge),

                Action::make('cerrar')
                    ->label('Cerrar')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->authorize(fn ($record) => auth()->user()?->can('cerrar_consultas')
                        && $record->estado === 'abierta')
                    ->visible(fn ($record) => auth()->user()?->can('cerrar_consultas') && $record->estado === 'abierta')
                    ->requiresConfirmation()
                    ->modalHeading('¿Cerrar consulta?')
                    ->modalDescription('Una vez cerrada, no se podrá modificar.')
                    ->form([
                        Textarea::make('diagnostico_definitivo')
                            ->label('Diagnóstico Definitivo')
                            ->required()
                            ->maxLength(2000)
                            ->rows(4),

                        Textarea::make('tratamiento')
                            ->label('Tratamiento')
                            ->required()
                            ->maxLength(2000)
                            ->rows(4),
                    ])
                    ->action(function ($record, array $data) {
                        $record->update([
                            'diagnostico_definitivo' => $data['diagnostico_definitivo'],
                            'tratamiento'            => $data['tratamiento'],
                            'estado'                 => 'cerrada',
                            'fecha_cierre'           => now(),
                        ]);

                        Notification::make()
                            ->title('Consulta cerrada correctamente')
                            ->success()
                            ->send();
                    }),

                Action::make('pdf')
                    ->label('PDF')
                    ->icon('heroicon-o-document-arrow-down')
                    ->color('info')
                    ->authorize('ver_consultas')
                    ->visible(fn () => auth()->user()?->can('ver_consultas') ?? false)
                    ->url(fn ($record) => route('consultas.pdf', $record))
                    ->openUrlInNewTab(),

                // 💊 RECETA MÉDICA VETERINARIA OFICIAL RX (PDF)
                Action::make('recetaPdf')
                    ->label('Receta Rx')
                    ->icon('heroicon-o-clipboard-document-list')
                    ->color('warning')
                    ->authorize('ver_recetas')
                    ->visible(fn () => auth()->user()?->can('ver_recetas') ?? false)
                    ->url(fn ($record) => route('consultas.receta-pdf', $record))
                    ->openUrlInNewTab(),

                // 💳 FACTURAR CONSULTA
                Action::make('facturarConsulta')
                    ->label('Facturar')
                    ->icon('heroicon-o-credit-card')
                    ->color('success')
                    ->authorize('crear_facturas')
                    ->visible(fn () => auth()->user()?->can('crear_facturas') ?? false)
                    ->url(fn ($record) => FacturaResource::getUrl('create') . '?' . http_build_query([
                        'id_cliente'  => $record->mascota?->id_cliente ?? '',
                        'id_mascota'  => $record->id_mascota,
                        'id_consulta' => $record->id_consulta,
                        'concepto'    => 'Consulta Médica #' . $record->id_consulta,
                        'precio'      => 0,
                        'cantidad'    => 1,
                    ]))
                    ->openUrlInNewTab(false),
            ]);
    }
}