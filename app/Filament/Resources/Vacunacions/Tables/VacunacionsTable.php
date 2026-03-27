<?php


namespace App\Filament\Resources\Vacunacions\Tables;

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

                // Reemplazo de BadgeColumn (Filament 5)
                TextColumn::make('estado')
                    ->label('Estado')
                    ->formatStateUsing(fn ($record) =>
                        $record->proxima_fecha < now() ? 'Vencida' : 'Vigente'
                    )
                    ->badge()
                    ->color(fn ($record) =>
                        $record->proxima_fecha < now() ? 'danger' : 'success'
                    ),

                IconColumn::make('confirmado')
                    ->boolean()
                    ->label('Confirmado'),
            ])

            ->recordActions([

                ViewAction::make(),
                EditAction::make(),

                Action::make('confirmar')
                    ->label('Confirmar')
                    ->icon('heroicon-o-check')
                    ->visible(fn ($record) => ! $record->confirmado)
                    ->action(fn ($record) =>
                        $record->update([
                            'confirmado' => true,
                            'fecha_confirmacion' => now(),
                            'metodo_confirmacion' => 'manual',
                        ])
                    )
                    ->color('success'),

                Action::make('reagendar')
                    ->icon('heroicon-o-calendar')
                    ->schema([
                        DatePicker::make('nueva_fecha')->required(),
                        Textarea::make('motivo')->required(),
                    ])
                    ->action(function ($record, $data) {

                        VacunacionHistorial::create([
                            'id_vacunacion'   => $record->id_vacunacion,
                            'fecha_anterior'  => $record->proxima_fecha,
                            'fecha_nueva'     => $data['nueva_fecha'],
                            'motivo'          => $data['motivo'],
                            'usuario_id' => Auth::id(),
                        ]);

                        $record->update([
                            'proxima_fecha' => $data['nueva_fecha'],
                            'confirmado'    => false,
                        ]);
                    })
                    ->color('warning'),
            ])

            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
