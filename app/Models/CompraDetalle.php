<?php

namespace App\Models;

use App\Models\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CompraDetalle extends Model
{
    use LogsActivity;

    protected $table = 'compra_detalles';
    protected $primaryKey = 'id_compra_detalle';

    protected $fillable = [
        'id_compra',
        'id_producto',
        'cantidad',
        'precio_unitario',
        'subtotal',
        'lote',
        'fecha_vencimiento',
    ];

    protected $casts = [
        'cantidad'          => 'integer',
        'precio_unitario'   => 'decimal:2',
        'subtotal'          => 'decimal:2',
        'fecha_vencimiento' => 'date',
    ];

    public function compra(): BelongsTo
    {
        return $this->belongsTo(Compra::class, 'id_compra', 'id_compra');
    }

    public function producto(): BelongsTo
    {
        return $this->belongsTo(Producto::class, 'id_producto', 'id_producto');
    }
}
