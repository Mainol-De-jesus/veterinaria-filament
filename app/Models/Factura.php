<?php

namespace App\Models;

use App\Models\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Factura extends Model
{
    use SoftDeletes, LogsActivity;

    protected $table = 'facturas';
    protected $primaryKey = 'id_factura';

    protected $fillable = [
        'numero_factura',
        'id_cliente',
        'id_mascota',
        'id_consulta',
        'fecha_emision',
        'subtotal',
        'impuesto',
        'total',
        'estado',
        'observaciones',
    ];

    protected $casts = [
        'fecha_emision' => 'date',
        'subtotal'      => 'decimal:2',
        'impuesto'      => 'decimal:2',
        'total'         => 'decimal:2',
    ];

    protected static function booted(): void
    {
        static::creating(function (self $factura) {
            if (!$factura->numero_factura) {
                $factura->numero_factura = 'FAC-' . str_pad(
                    (static::withTrashed()->max('id_factura') ?? 0) + 1,
                    5,
                    '0',
                    STR_PAD_LEFT
                );
            }
        });
    }

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class, 'id_cliente', 'id_cliente');
    }

    public function mascota(): BelongsTo
    {
        return $this->belongsTo(Mascota::class, 'id_mascota', 'id_mascota');
    }

    public function consulta(): BelongsTo
    {
        return $this->belongsTo(Consulta::class, 'id_consulta', 'id_consulta');
    }

    public function detalles(): HasMany
    {
        return $this->hasMany(FacturaDetalle::class, 'id_factura', 'id_factura');
    }

    public function pagos(): HasMany
    {
        return $this->hasMany(FacturaPago::class, 'id_factura', 'id_factura')->orderBy('id_pago', 'desc');
    }

    public function getMontoPagadoAttribute(): float
    {
        return (float) $this->pagos()->sum('monto');
    }

    public function getSaldoPendienteAttribute(): float
    {
        return max(0.0, round((float) $this->total - $this->monto_pagado, 2));
    }

    public function actualizarEstadoSegunPagos(): void
    {
        if ($this->estado === 'anulada') {
            return;
        }

        $montoPagado = $this->monto_pagado;
        $total = (float) $this->total;

        if ($montoPagado >= $total && $total > 0) {
            $this->estado = 'pagada';
        } elseif ($montoPagado > 0 && $montoPagado < $total) {
            $this->estado = 'parcial';
        } elseif ($montoPagado == 0) {
            $this->estado = 'pendiente';
        }

        $this->saveQuietly();
    }

    public function registrarPago(
        float $monto,
        string $metodoPago,
        ?string $referencia = null,
        ?string $bancoOrigen = null,
        ?string $observaciones = null,
        ?int $userId = null,
        ?string $fechaPago = null
    ): FacturaPago {
        $pago = FacturaPago::create([
            'id_factura'    => $this->id_factura,
            'fecha_pago'    => $fechaPago ?? now()->toDateString(),
            'monto'         => $monto,
            'metodo_pago'   => $metodoPago,
            'referencia'    => $referencia,
            'banco_origen'  => $bancoOrigen,
            'user_id'       => $userId ?? auth()->id(),
            'observaciones' => $observaciones,
        ]);

        $this->actualizarEstadoSegunPagos();

        return $pago;
    }
}
