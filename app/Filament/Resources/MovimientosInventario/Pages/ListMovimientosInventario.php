<?php

namespace App\Filament\Resources\MovimientosInventario\Pages;

use App\Filament\Resources\MovimientosInventario\MovimientoInventarioResource;
use App\Models\Producto;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;

class ListMovimientosInventario extends ListRecords
{
    protected static string $resource = MovimientoInventarioResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('ajuste_manual')
                ->label('Registrar Ajuste Manual')
                ->icon('heroicon-o-plus-circle')
                ->color('warning')
                ->modalHeading('Ajuste Manual de Existencias en Inventario')
                ->modalDescription('Registre correcciones de stock físico, mermas, caducidades o hallazgos con trazabilidad completa en Kardex.')
                ->modalSubmitActionLabel('Guardar Movimiento')
                ->form([
                    Select::make('id_producto')
                        ->label('Producto o Medicamento')
                        ->options(Producto::all()->pluck('nombre', 'id_producto'))
                        ->searchable()
                        ->preload()
                        ->required(),

                    Select::make('tipo_movimiento')
                        ->label('Tipo de Movimiento')
                        ->options([
                            'entrada' => '➕ Entrada manual (Hallazgo de stock)',
                            'salida'  => '➖ Salida manual (Merma / Daño / Vencimiento)',
                            'ajuste'  => '🎯 Fijar Conteo Físico (Nuevo stock exacto)',
                        ])
                        ->default('ajuste')
                        ->required(),

                    TextInput::make('cantidad')
                        ->label('Cantidad / Nuevo Stock')
                        ->helperText('En Entrada/Salida indique las unidades a mover. En Conteo Físico indique el total de existencias reales.')
                        ->numeric()
                        ->minValue(0)
                        ->required(),

                    Select::make('motivo')
                        ->label('Causa / Motivo del Ajuste')
                        ->options([
                            'ajuste_manual'      => 'Ajuste Manual Administrativo',
                            'conteo_fisico'      => 'Conteo Físico de Inventario',
                            'merma'              => 'Merma / Rotura / Daño',
                            'vencimiento'        => 'Caducidad / Vencimiento',
                            'inventario_inicial' => 'Inventario Inicial',
                        ])
                        ->default('ajuste_manual')
                        ->required(),

                    Textarea::make('observaciones')
                        ->label('Justificación / Observaciones')
                        ->placeholder('Explique la justificación del ajuste físico...')
                        ->required()
                        ->maxLength(500)
                        ->rows(3),
                ])
                ->action(function (array $data) {
                    $producto = Producto::findOrFail($data['id_producto']);
                    $movimiento = $producto->registrarMovimiento(
                        tipo: $data['tipo_movimiento'],
                        cantidad: (int) $data['cantidad'],
                        motivo: $data['motivo'],
                        costoUnitario: (float) ($producto->precio_compra > 0 ? $producto->precio_compra : $producto->precio_venta),
                        referencia: null,
                        observaciones: $data['observaciones'],
                        userId: auth()->id()
                    );

                    Notification::make()
                        ->title('Ajuste de Stock Asentado')
                        ->success()
                        ->body("Se actualizó el producto {$producto->nombre}. Stock anterior: {$movimiento->stock_anterior}, Nuevo stock: {$movimiento->stock_nuevo}.")
                        ->send();
                }),
        ];
    }
}
