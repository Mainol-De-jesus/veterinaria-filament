<?php

namespace App\Filament\Resources\Consultas\Tables;

use App\Filament\Resources\Facturas\FacturaResource;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\Filter;
use Filament\Forms\Components\DatePicker;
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
                \Filament\Actions\ViewAction::make(),
                \Filament\Actions\EditAction::make(),
                \Filament\Actions\Action::make('pdf')
                    ->label('PDF')
                    ->icon('heroicon-o-document-arrow-down')
                    ->color('info')
                    ->url(fn ($record) => route('consultas.pdf', $record))
                    ->openUrlInNewTab(),

                // 💳 FACTURAR CONSULTA
                \Filament\Actions\Action::make('facturarConsulta')
                    ->label('Facturar')
                    ->icon('heroicon-o-credit-card')
                    ->color('success')
                    ->url(fn ($record) => FacturaResource::getUrl('create') . '?' . http_build_query([
                        'id_cliente' => $record->mascota?->id_cliente ?? '',
                        'id_mascota' => $record->id_mascota,
                        'id_consulta' => $record->id_consulta,
                        'concepto'   => 'Consulta Médica #' . $record->id_consulta,
                        'precio'     => 0,
                        'cantidad'   => 1,
                    ]))
                    ->openUrlInNewTab(false),
            ]);
    }
}