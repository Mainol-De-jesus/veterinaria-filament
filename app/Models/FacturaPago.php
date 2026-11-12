<?php

namespace App\Models;

use App\Models\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class FacturaPago extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;

    protected $table = 'factura_pagos';
    protected $primaryKey = 'id_pago';

    protected $fillable = [
        'numero_pago',
        'id_factura',
        'fecha_pago',
        'monto',
        'metodo_pago',
        'referencia',
        'banco_origen',
        'user_id',
        'observaciones',
    ];

    protected $casts = [
        'fecha_pago' => 'date',
        'monto'      => 'decimal:2',
    ];

    protected static function booted(): void
    {
        static::creating(function (self $pago) {
            if (!$pago->numero_pago) {
                $pago->numero_pago = 'PAG-' . str_pad(
                    (static::withTrashed()->max('id_pago') ?? 0) + 1,
                    5,
                    '0',
                    STR_PAD_LEFT
                );
            }
        });

        static::saved(function (self $pago) {
            $pago->factura?->actualizarEstadoSegunPagos();
        });

        static::deleted(function (self $pago) {
            $pago->factura?->actualizarEstadoSegunPagos();
        });
    }

    public function factura(): BelongsTo
    {
        return $this->belongsTo(Factura::class, 'id_factura', 'id_factura');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function getMetodoPagoLabelAttribute(): string
    {
        return match ($this->metodo_pago) {
            'efectivo'        => '💵 Efectivo',
            'tarjeta_debito'  => '💳 Tarjeta de Débito',
            'tarjeta_credito' => '💳 Tarjeta de Crédito',
            'transferencia'   => '🏦 Transferencia Bancaria',
            'cheque'          => '📄 Cheque',
            default           => '🔄 ' . ucfirst($this->metodo_pago ?? 'Otro'),
        };
    }
}
