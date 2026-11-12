<?php

namespace App\Models;

use App\Models\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FacturaDetalle extends Model
{
    use LogsActivity;

    protected $table = 'factura_detalles';
    protected $primaryKey = 'id_detalle';

    protected $fillable = [
        'id_factura',
        'id_producto',
        'concepto',
        'cantidad',
        'precio_unitario',
        'subtotal',
    ];

    protected $casts = [
        'cantidad'        => 'integer',
        'precio_unitario' => 'decimal:2',
        'subtotal'        => 'decimal:2',
    ];

    protected static function booted(): void
    {
        static::created(function (self $detalle) {
            if ($detalle->id_producto && $detalle->cantidad > 0) {
                $producto = $detalle->producto;
                if ($producto) {
                    $producto->registrarMovimiento(
                        tipo: 'salida',
                        cantidad: $detalle->cantidad,
                        motivo: 'venta',
                        costoUnitario: (float) $detalle->precio_unitario,
                        referencia: $detalle->factura,
                        observaciones: "Salida por Facturación {$detalle->factura?->numero_factura} ({$detalle->concepto})"
                    );
                }
            }
        });

        static::deleted(function (self $detalle) {
            if ($detalle->id_producto && $detalle->cantidad > 0) {
                $producto = $detalle->producto;
                if ($producto) {
                    $producto->registrarMovimiento(
                        tipo: 'entrada',
                        cantidad: $detalle->cantidad,
                        motivo: 'devolucion',
                        costoUnitario: (float) $detalle->precio_unitario,
                        referencia: $detalle->factura,
                        observaciones: "Reingreso por anulación de ítem en Factura {$detalle->factura?->numero_factura}"
                    );
                }
            }
        });
    }

    public function factura(): BelongsTo
    {
        return $this->belongsTo(Factura::class, 'id_factura', 'id_factura');
    }

    public function producto(): BelongsTo
    {
        return $this->belongsTo(Producto::class, 'id_producto', 'id_producto');
    }
}
