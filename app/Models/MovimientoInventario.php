<?php

namespace App\Models;

use App\Models\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class MovimientoInventario extends Model
{
    use LogsActivity;

    protected $table = 'movimientos_inventario';
    protected $primaryKey = 'id_movimiento';

    protected $fillable = [
        'id_producto',
        'tipo_movimiento',
        'motivo',
        'cantidad',
        'stock_anterior',
        'stock_nuevo',
        'costo_unitario',
        'referencia_tipo',
        'referencia_id',
        'user_id',
        'observaciones',
    ];

    protected $casts = [
        'cantidad'       => 'integer',
        'stock_anterior' => 'integer',
        'stock_nuevo'    => 'integer',
        'costo_unitario' => 'decimal:2',
    ];

    public function producto(): BelongsTo
    {
        return $this->belongsTo(Producto::class, 'id_producto', 'id_producto');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function referencia(): MorphTo
    {
        return $this->morphTo(__FUNCTION__, 'referencia_tipo', 'referencia_id');
    }
}
