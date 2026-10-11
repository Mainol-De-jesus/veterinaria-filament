<?php

namespace App\Filament\Resources\Citas\Tables;

use App\Filament\Resources\Facturas\FacturaResource;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Filters\Filter;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;

use Filament\Notifications\Notification;

use Illuminate\Database\Eloquent\Builder;

class CitasTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('mascota.nombre')
                    ->label('Mascota')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('empleado.nombre')
                    ->label('Veterinario')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('fecha_hora')
                    ->label('Fecha y hora')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),

                TextColumn::make('estado')
                    ->badge()
                    ->color(fn ($state) => match ($state) {
                        'pendiente'   => 'warning',
                        'confirmada'  => 'info',
                        'atendida'    => 'success',
                        'cancelada'   => 'danger',
                        default       => 'gray',
                    }),
            ])

            ->filters([
                SelectFilter::make('estado')
                    ->options([
                        'pendiente'  => 'Pendiente',
                        'confirmada' => 'Confirmada',
                        'atendida'   => 'Atendida',
                        'cancelada'  => 'Cancelada',
                    ]),

                SelectFilter::make('id_empleado')
                    ->relationship('empleado', 'nombre')
                    ->label('Veterinario')
                    ->searchable()
                    ->preload(),

                Filter::make('fecha_hora')
                    ->schema([
                        DatePicker::make('desde')->label('Desde'),
                        DatePicker::make('hasta')->label('Hasta'),
                    ])
                    ->query(function (Builder $query, array $data) {
                        return $query
                            ->when(
                                $data['desde'],
                                fn ($query, $date) =>
                                    $query->whereDate('fecha_hora', '>=', $date)
                            )
                            ->when(
                                $data['hasta'],
                                fn ($query, $date) =>
                                    $query->whereDate('fecha_hora', '<=', $date)
                            );
                    }),

                TrashedFilter::make(),
            ])

            ->recordActions([

                ViewAction::make()->modal(),

                EditAction::make()->modal(),

                // 🔄 CAMBIAR ESTADO
                Action::make('cambiarEstado')
                    ->label('Cambiar estado')
                    ->icon('heroicon-o-arrow-path')
                    ->color(fn ($record) => match ($record->estado) {
                        'pendiente'  => 'warning',
                        'confirmada' => 'info',
                        default      => 'gray',
                    })
                    ->visible(fn ($record) => $record->estado !== 'atendida')
                    ->schema([
                        Select::make('estado')
                            ->label('Nuevo estado')
                            ->options([
                                'pendiente'  => 'Pendiente',
                                'confirmada' => 'Confirmada',
                                'atendida'   => 'Atendida',
                                'cancelada'  => 'Cancelada',
                            ])
                            ->required(),
                    ])
                    ->action(function ($record, array $data) {

                        if ($record->estado === 'atendida') {
                            Notification::make()
                                ->title('Esta cita ya fue atendida')
                                ->danger()
                                ->send();
                            return;
                        }

                        $record->update([
                            'estado' => $data['estado'],
                        ]);

                        Notification::make()
                            ->title('Estado actualizado correctamente')
                            ->success()
                            ->send();
                    })
                    ->requiresConfirmation()
                    ->modalHeading('Cambiar estado de la cita')
                    ->modalSubmitActionLabel('Confirmar'),

                // 📅 REAGENDAR
                Action::make('reagendar')
                    ->label('Reagendar')
                    ->icon('heroicon-o-calendar')
                    ->color('info')
                    ->visible(fn ($record) => $record->estado !== 'cancelada')
                    ->schema([
                        DateTimePicker::make('fecha_hora')
                            ->label('Nueva fecha y hora')
                            ->seconds(false)
                            ->required(),
                    ])
                    ->action(function ($record, array $data) {

                        $record->update([
                            'fecha_hora' => $data['fecha_hora'],
                            'estado'     => 'confirmada',
                        ]);

                        Notification::make()
                            ->title('Cita reagendada correctamente')
                            ->success()
                            ->send();
                    })
                    ->requiresConfirmation()
                    ->modalHeading('Reagendar cita')
                    ->modalSubmitActionLabel('Reagendar'),

                // 💳 FACTURAR CITA
                Action::make('facturarCita')
                    ->label('Facturar')
                    ->icon('heroicon-o-credit-card')
                    ->color('success')
                    ->url(fn ($record) => FacturaResource::getUrl('create') . '?' . http_build_query([
                        'id_cliente' => $record->mascota?->id_cliente ?? '',
                        'id_mascota' => $record->id_mascota,
                        'concepto'   => 'Consulta: ' . ($record->motivo ?? 'Cita #' . $record->id_cita),
                        'precio'     => 0,
                        'cantidad'   => 1,
                    ]))
                    ->openUrlInNewTab(false),
            ])

            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ])

            ->defaultSort('fecha_hora', 'desc');
    }
}