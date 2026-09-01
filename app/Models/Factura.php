<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Factura extends Model
{
    use SoftDeletes;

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
}
