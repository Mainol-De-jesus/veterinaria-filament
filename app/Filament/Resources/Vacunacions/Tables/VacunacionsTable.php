<?php


namespace App\Filament\Resources\Vacunacions\Tables;

use App\Filament\Resources\Facturas\FacturaResource;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;

use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Illuminate\Support\Facades\Auth;


use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Textarea;

use App\Models\VacunacionHistorial;

class VacunacionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([

                TextColumn::make('mascota.nombre')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('vacuna.nombre')
                    ->sortable(),

                TextColumn::make('fecha_aplicacion')
                    ->date('d/m/Y'),

                TextColumn::make('proxima_fecha')
                    ->date('d/m/Y')
                    ->color(fn ($record) =>
                        $record->proxima_fecha < now() ? 'danger' : 'success'
                    ),

                TextColumn::make('estado_vacuna')
                    ->label('Estado Vacuna')
                    ->badge()
                    ->formatStateUsing(fn ($state, $record) => 
                        ($record->proxima_fecha && $record->proxima_fecha < now() && $state !== 'confirmada')
                            ? 'Vencida'
                            : ucfirst($state ?? 'pendiente')
                    )
                    ->color(fn ($state, $record) => 
                        ($record->proxima_fecha && $record->proxima_fecha < now() && $state !== 'confirmada')
                            ? 'danger'
                            : match ($state) {
                                'confirmada' => 'success',
                                'reagendada' => 'primary',
                                'cancelada'  => 'gray',
                                default      => 'warning',
                            }
                    ),

                IconColumn::make('confirmado')
                    ->boolean()
                    ->label('Confirmado'),
            ])

            ->recordActions([

                ViewAction::make()->modal(),
                EditAction::make()->modal(),

                Action::make('confirmar')
                    ->label('Confirmar')
                    ->icon('heroicon-o-check')
                    ->authorize(fn ($record) => auth()->user()?->can('editar_vacunaciones')
                        && ! $record->confirmado)
                    ->visible(fn ($record) => auth()->user()?->can('editar_vacunaciones') && ! $record->confirmado)
                    ->action(fn ($record) =>
                        $record->update([
                            'confirmado' => true,
                            'fecha_confirmacion' => now(),
                            'metodo_confirmacion' => 'manual',
                            'estado_vacuna' => 'confirmada',
                        ])
                    )
                    ->color('success'),

                Action::make('reagendar')
                    ->icon('heroicon-o-calendar')
                    ->authorize(fn ($record) => auth()->user()?->can('editar_vacunaciones'))
                    ->visible(fn () => auth()->user()?->can('editar_vacunaciones') ?? false)
                    ->schema([
                        DatePicker::make('nueva_fecha')->required(),
                        Textarea::make('motivo')->required()->maxLength(500),
                    ])
                    ->action(function ($record, $data) {

                        VacunacionHistorial::create([
                            'id_vacunacion'   => $record->id_vacunacion,
                            'fecha_anterior'  => $record->proxima_fecha,
                            'fecha_nueva'     => $data['nueva_fecha'],
                            'motivo'          => $data['motivo'],
                            'usuario_id'      => Auth::id(),
                        ]);

                        $record->update([
                            'proxima_fecha' => $data['nueva_fecha'],
                            'confirmado'    => false,
                            'estado_vacuna' => 'reagendada',
                        ]);
                    })
                    ->color('warning'),

                // 📄 CERTIFICADO OFICIAL DE VACUNACIÓN (PDF)
                Action::make('certificadoPdf')
                    ->label('Certificado')
                    ->icon('heroicon-o-document-check')
                    ->color('info')
                    ->authorize(fn ($record) => auth()->user()?->can('ver_vacunaciones'))
                    ->visible(fn () => auth()->user()?->can('ver_vacunaciones') ?? false)
                    ->url(fn ($record) => route('vacunaciones.certificado-pdf', $record))
                    ->openUrlInNewTab(),

                // 💉 CARNET INTEGRAL DE LA MASCOTA (PDF)
                Action::make('carnetPdf')
                    ->label('Carnet')
                    ->icon('heroicon-o-identification')
                    ->color('success')
                    ->authorize(fn ($record) => auth()->user()?->can('imprimir_carnet'))
                    ->visible(fn () => auth()->user()?->can('imprimir_carnet') ?? false)
                    ->url(fn ($record) => route('mascotas.carnet-vacunas-pdf', $record->id_mascota))
                    ->openUrlInNewTab(),

                // 💳 FACTURAR VACUNACIÓN
                Action::make('facturarVacunacion')
                    ->label('Facturar')
                    ->icon('heroicon-o-credit-card')
                    ->color('success')
                    ->authorize(fn ($record) => auth()->user()?->can('crear_facturas')
                        && $record->confirmado)
                    ->visible(fn ($record) => auth()->user()?->can('crear_facturas') && $record->confirmado)
                    ->url(fn ($record) => FacturaResource::getUrl('create') . '?' . http_build_query([
                        'id_cliente' => $record->mascota?->id_cliente ?? '',
                        'id_mascota' => $record->id_mascota,
                        'concepto'   => 'Vacunación: ' . ($record->vacuna?->nombre ?? 'Vacuna #' . $record->id_vacunacion),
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
