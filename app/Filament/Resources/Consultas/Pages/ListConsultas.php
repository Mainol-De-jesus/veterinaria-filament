<?php

namespace App\Filament\Resources\Consultas\Pages;

use App\Filament\Resources\Consultas\ConsultaResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Filament\Tables\Table;
use Filament\Tables;
use Filament\Notifications\Notification;
use Filament\Forms\Components\Textarea;

class ListConsultas extends ListRecords
{
    protected static string $resource = ConsultaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }

   public function table(Table $table): Table
{
    return parent::table($table)
        ->recordActions([

            Actions\ViewAction::make(),

            Actions\Action::make('cerrar')
                ->label('Cerrar')
                ->icon('heroicon-o-check-circle')
                ->color('success')
                ->visible(fn ($record) => $record->estado === 'abierta')
                ->requiresConfirmation()
                ->modalHeading('¿Cerrar consulta?')
                ->modalDescription('Una vez cerrada, no se podrá modificar.')
                ->form([
                    Textarea::make('diagnostico_definitivo')
                        ->label('Diagnóstico Definitivo')
                        ->required()
                        ->rows(4),

                    Textarea::make('tratamiento')
                        ->label('Tratamiento')
                        ->required()
                        ->rows(4),
                ])
                ->action(function ($record, array $data) {
                    $record->update([
                        'diagnostico_definitivo' => $data['diagnostico_definitivo'],
                        'tratamiento' => $data['tratamiento'],
                        'estado' => 'cerrada',
                        'fecha_cierre' => now(),
                    ]);

                    Notification::make()
                        ->title('Consulta cerrada correctamente')
                        ->success()
                        ->send();
                }),

            Actions\Action::make('pdf')
                ->label('PDF')
                ->icon('heroicon-o-printer')
                ->color('gray')
                ->url(fn ($record) => route('consultas.pdf', $record))
                ->openUrlInNewTab(),
        ]);
}

}

