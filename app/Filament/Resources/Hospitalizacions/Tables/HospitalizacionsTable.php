<?php

namespace App\Filament\Resources\Hospitalizacions\Tables;

use App\Filament\Resources\Facturas\FacturaResource;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;

use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Enums\FiltersLayout;

use Filament\Actions\ViewAction;
use Filament\Actions\EditAction;
use Filament\Actions\CreateAction;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;

use Filament\Notifications\Notification;

use Illuminate\Support\Carbon;
use App\Models\Hospitalizacion;

class HospitalizacionsTable
{
    public static function configure(Table $table): Table
    {
        return $table

            /*
            |--------------------------------------------------------------------------
            | COLUMNAS
            |--------------------------------------------------------------------------
            */
            ->columns([

                TextColumn::make('mascota.nombre')
                    ->label('Mascota')
                    ->searchable(),

                TextColumn::make('cliente.nombre')
                    ->label('Propietario')
                    ->searchable(),

                TextColumn::make('empleado.nombre')
                    ->label('Veterinario'),

                TextColumn::make('estado')
                    ->badge()
                    ->color(fn (string $state) => match ($state) {
                        'activa' => 'warning',
                        'alta' => 'success',
                        'cancelada' => 'danger',
                        default => 'gray',
                    }),

                TextColumn::make('fecha_ingreso')
                    ->dateTime()
                    ->sortable(),

                /*
                |--------------------------------------------------------------------------
                | DÍAS HOSPITALIZADO (CORREGIDO)
                |--------------------------------------------------------------------------
                */
                TextColumn::make('dias_hospitalizado')
                    ->label('Días')
                    ->state(function ($record) {

                        if (!$record->fecha_ingreso) {
                            return 0;
                        }

                        $inicio = Carbon::parse($record->fecha_ingreso);
                        $fin = $record->fecha_alta
                            ? Carbon::parse($record->fecha_alta)
                            : now();

                        return $inicio->diffInDays($fin);
                    })
                    ->badge()
                    ->color('primary'),
            ])

            /*
            |--------------------------------------------------------------------------
            | FILTROS PROFESIONALES HOSPITALARIOS
            |--------------------------------------------------------------------------
            */
            ->filters([

    SelectFilter::make('estado')
        ->label('Estado')
        ->options([
            'activa' => 'Activas',
            'alta' => 'Dadas de alta',
            'cancelada' => 'Canceladas',
        ])
        ->placeholder('Todos'),

    Filter::make('rango_fechas')
        ->label('Rango de ingreso')
        ->schema([
            DatePicker::make('desde')->label('Desde'),
            DatePicker::make('hasta')->label('Hasta'),
        ])
        ->query(function ($query, array $data) {
            return $query
                ->when(
                    $data['desde'] ?? null,
                    fn ($query, $date) => $query->whereDate('fecha_ingreso', '>=', $date)
                )
                ->when(
                    $data['hasta'] ?? null,
                    fn ($query, $date) => $query->whereDate('fecha_ingreso', '<=', $date)
                );
        }),

    SelectFilter::make('sala')
        ->label('Sala')
        ->options(
            Hospitalizacion::query()
                ->whereNotNull('sala')
                ->distinct()
                ->pluck('sala', 'sala')
                ->toArray()
        ),

    SelectFilter::make('id_empleado')
        ->label('Veterinario')
        ->relationship('empleado', 'nombre'),

    Filter::make('estancia_prolongada')
        ->label('Más de 3 días hospitalizado')
        ->toggle()
        ->query(fn ($query) =>
            $query->whereNull('fecha_alta')
                  ->whereRaw('DATEDIFF(NOW(), fecha_ingreso) > 3')
        ),

])

->filtersLayout(FiltersLayout::Modal)
->filtersFormColumns(2)

            /*
            |--------------------------------------------------------------------------
            | ACCIONES POR FILA
            |--------------------------------------------------------------------------
            */
            ->recordActions([

                ViewAction::make()->modal(),

                EditAction::make()
                    ->visible(fn ($record) => $record->estado === 'activa')
                    ->modal(),

                Action::make('darAlta')
                    ->label('Dar Alta')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->authorize(fn ($record) => auth()->user()?->can('editar_hospitalizaciones')
                        && $record->estado === 'activa')
                    ->visible(fn ($record) => auth()->user()?->can('editar_hospitalizaciones') && $record->estado === 'activa')
                    ->requiresConfirmation()
                    ->action(function ($record) {

                        $record->update([
                            'estado' => 'alta',
                            'fecha_alta' => now(),
                        ]);

                        Notification::make()
                            ->title('Paciente dado de alta correctamente')
                            ->success()
                            ->send();
                    }),

                Action::make('cancelar')
                    ->label('Cancelar')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->authorize(fn ($record) => auth()->user()?->can('editar_hospitalizaciones')
                        && $record->estado === 'activa')
                    ->visible(fn ($record) => auth()->user()?->can('editar_hospitalizaciones') && $record->estado === 'activa')
                    ->requiresConfirmation()
                    ->action(function ($record) {

                        $record->update([
                            'estado' => 'cancelada',
                        ]);

                        Notification::make()
                            ->title('Hospitalización cancelada')
                            ->danger()
                            ->send();
                    }),

                Action::make('reabrir')
                    ->label('Reabrir')
                    ->icon('heroicon-o-arrow-path')
                    ->color('info')
                    ->authorize(fn ($record) => auth()->user()?->can('editar_hospitalizaciones')
                        && in_array($record->estado, ['alta', 'cancelada']))
                    ->visible(fn ($record) => auth()->user()?->can('editar_hospitalizaciones') && in_array($record->estado, ['alta', 'cancelada']))
                    ->requiresConfirmation()
                    ->action(function ($record) {

                        $record->update([
                            'estado'     => 'activa',
                            'fecha_alta' => null,
                        ]);

                        Notification::make()
                            ->title('Hospitalización reabierta')
                            ->success()
                            ->send();
                    }),

                // 📄 HOJA DE INGRESO Y MONITOREO HOSPITALARIO PDF
                Action::make('hojaIngreso')
                    ->label('Hoja Hosp.')
                    ->icon('heroicon-o-document-text')
                    ->color('info')
                    ->authorize(fn ($record) => auth()->user()?->can('ver_hospitalizaciones'))
                    ->visible(fn () => auth()->user()?->can('ver_hospitalizaciones') ?? false)
                    ->url(fn ($record) => route('hospitalizaciones.hoja-ingreso-pdf', $record))
                    ->openUrlInNewTab(),

                // 🏁 EPICRISIS Y RESUMEN DE ALTA PDF
                Action::make('epicrisis')
                    ->label('Epicrisis')
                    ->icon('heroicon-o-arrow-up-tray')
                    ->color('success')
                    ->authorize(fn ($record) => auth()->user()?->can('ver_hospitalizaciones')
                        && $record->estado === 'alta')
                    ->visible(fn ($record) => auth()->user()?->can('ver_hospitalizaciones') && $record->estado === 'alta')
                    ->url(fn ($record) => route('hospitalizaciones.epicrisis-pdf', $record))
                    ->openUrlInNewTab(),

                // 💳 FACTURAR HOSPITALIZACIÓN
                Action::make('facturarHospitalizacion')
                    ->label('Facturar')
                    ->icon('heroicon-o-credit-card')
                    ->color('success')
                    ->authorize(fn ($record) => auth()->user()?->can('crear_facturas')
                        && $record->estado === 'alta')
                    ->visible(fn ($record) => auth()->user()?->can('crear_facturas') && $record->estado === 'alta')
                    ->url(function ($record) {
                        $inicio = Carbon::parse($record->fecha_ingreso);
                        $fin = $record->fecha_alta ? Carbon::parse($record->fecha_alta) : now();
                        $dias = max(1, $inicio->diffInDays($fin));
                        $jaula = $record->sala ?? 'N/A';
                        $concepto = "Hospitalización - Jaula #{$jaula} ({$dias} días)";
                        return FacturaResource::getUrl('create') . '?' . http_build_query([
                            'id_cliente' => $record->mascota?->id_cliente ?? '',
                            'id_mascota' => $record->id_mascota,
                            'concepto'   => $concepto,
                            'precio'     => 0,
                            'cantidad'   => $dias,
                        ]);
                    })
                    ->openUrlInNewTab(false),
            ])

            /*
            |--------------------------------------------------------------------------
            | ACCIONES SUPERIORES
            |--------------------------------------------------------------------------
            */
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}