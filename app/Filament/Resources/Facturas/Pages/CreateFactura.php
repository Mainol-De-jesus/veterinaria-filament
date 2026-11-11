<?php

namespace App\Filament\Resources\Facturas\Pages;

use App\Filament\Resources\Facturas\FacturaResource;
use Filament\Resources\Pages\CreateRecord;

class CreateFactura extends CreateRecord
{
    protected static string $resource = FacturaResource::class;

    protected function beforeCreate(): void
    {
        abort_unless(($this->data['estado'] ?? 'pendiente') === 'pendiente', 403);
    }

    public function mount(): void
    {
        parent::mount();

        $clienteId = request()->query('id_cliente');
        $mascotaId = request()->query('id_mascota');
        $consultaId = request()->query('id_consulta');
        $concepto = request()->query('concepto');
        $precio = floatval(request()->query('precio') ?? 0);
        $cantidad = intval(request()->query('cantidad') ?? 1);

        if ($clienteId || $mascotaId || $concepto) {
            $detalles = [];
            if ($concepto) {
                $subtotal = $cantidad * $precio;
                $detalles[] = [
                    'concepto'        => $concepto,
                    'cantidad'        => $cantidad,
                    'precio_unitario' => $precio,
                    'subtotal'        => $subtotal,
                ];
            }

            $this->form->fill([
                'id_cliente'    => $clienteId,
                'id_mascota'    => $mascotaId,
                'id_consulta'   => $consultaId,
                'fecha_emision' => now()->toDateString(),
                'estado'        => 'pendiente',
                'detalles'      => $detalles,
                'subtotal'      => $precio * $cantidad,
                'impuesto'      => 0,
                'total'         => $precio * $cantidad,
            ]);
        }
    }
}
