<?php

namespace App\Models;

use App\Models\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\DB;

class Compra extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;

    protected $table = 'compras';
    protected $primaryKey = 'id_compra';

    protected $fillable = [
        'numero_compra',
        'numero_factura_proveedor',
        'id_proveedor',
        'id_empleado',
        'fecha_compra',
        'subtotal',
        'impuesto',
        'total',
        'estado',
        'metodo_pago',
        'observaciones',
    ];

    protected $casts = [
        'fecha_compra' => 'date',
        'subtotal'     => 'decimal:2',
        'impuesto'     => 'decimal:2',
        'total'        => 'decimal:2',
    ];

    protected static function booted(): void
    {
        static::creating(function (self $compra) {
            if (!$compra->numero_compra) {
                $compra->numero_compra = 'COM-' . str_pad(
                    (static::withTrashed()->max('id_compra') ?? 0) + 1,
                    5,
                    '0',
                    STR_PAD_LEFT
                );
            }
        });
    }

    public function proveedor(): BelongsTo
    {
        return $this->belongsTo(Proveedor::class, 'id_proveedor', 'id_proveedor');
    }

    public function empleado(): BelongsTo
    {
        return $this->belongsTo(Empleado::class, 'id_empleado', 'id_empleado');
    }

    public function detalles(): HasMany
    {
        return $this->hasMany(CompraDetalle::class, 'id_compra', 'id_compra');
    }

    /**
     * Procesa el ingreso formal de stock en Kardex al recibir la compra.
     */
    public function procesarIngresoStock(): void
    {
        DB::transaction(function () {
            foreach ($this->detalles as $detalle) {
                $producto = $detalle->producto;
                if (!$producto) {
                    continue;
                }

                $stockAnterior = $producto->stock_actual;
                $stockNuevo = $stockAnterior + $detalle->cantidad;

                $producto->stock_actual = $stockNuevo;
                if ($detalle->precio_unitario > 0) {
                    $producto->precio_compra = $detalle->precio_unitario;
                }
                if ($detalle->lote) {
                    $producto->lote = $detalle->lote;
                }
                if ($detalle->fecha_vencimiento) {
                    $producto->fecha_vencimiento = $detalle->fecha_vencimiento;
                }
                $producto->save();

                MovimientoInventario::create([
                    'id_producto'     => $producto->id_producto,
                    'tipo_movimiento' => 'entrada',
                    'motivo'          => 'compra',
                    'cantidad'        => $detalle->cantidad,
                    'stock_anterior'  => $stockAnterior,
                    'stock_nuevo'     => $stockNuevo,
                    'costo_unitario'  => $detalle->precio_unitario,
                    'referencia_tipo' => self::class,
                    'referencia_id'   => $this->id_compra,
                    'user_id'         => auth()->id(),
                    'observaciones'   => "Entrada por Compra {$this->numero_compra} a {$this->proveedor?->nombre_razon_social}",
                ]);
            }
        });
    }

    /**
     * Revierte el stock ingresado si la compra es anulada.
     */
    public function revertirStock(): void
    {
        DB::transaction(function () {
            foreach ($this->detalles as $detalle) {
                $producto = $detalle->producto;
                if (!$producto) {
                    continue;
                }

                $stockAnterior = $producto->stock_actual;
                $stockNuevo = max(0, $stockAnterior - $detalle->cantidad);

                $producto->stock_actual = $stockNuevo;
                $producto->save();

                MovimientoInventario::create([
                    'id_producto'     => $producto->id_producto,
                    'tipo_movimiento' => 'salida',
                    'motivo'          => 'anulacion_compra',
                    'cantidad'        => $detalle->cantidad,
                    'stock_anterior'  => $stockAnterior,
                    'stock_nuevo'     => $stockNuevo,
                    'costo_unitario'  => $detalle->precio_unitario,
                    'referencia_tipo' => self::class,
                    'referencia_id'   => $this->id_compra,
                    'user_id'         => auth()->id(),
                    'observaciones'   => "Reversión por anulación de Compra {$this->numero_compra}",
                ]);
            }
        });
    }
}
