<?php

namespace App\Models;

use App\Models\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Producto extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;

    protected $table = 'productos';
    protected $primaryKey = 'id_producto';

    protected $fillable = [
        'codigo',
        'nombre',
        'id_categoria',
        'descripcion',
        'stock_actual',
        'stock_minimo',
        'precio_compra',
        'precio_venta',
        'lote',
        'fecha_vencimiento',
        'activo',
    ];

    protected $casts = [
        'stock_actual'      => 'integer',
        'stock_minimo'      => 'integer',
        'precio_compra'     => 'decimal:2',
        'precio_venta'      => 'decimal:2',
        'fecha_vencimiento' => 'date',
        'activo'            => 'boolean',
    ];

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class, 'id_categoria', 'id_categoria');
    }

    public function categoriaRelacion(): BelongsTo
    {
        return $this->belongsTo(Categoria::class, 'id_categoria', 'id_categoria');
    }

    public function getNombreCategoriaAttribute(): string
    {
        if (is_object($this->categoria) && isset($this->categoria->nombre)) {
            return $this->categoria->nombre;
        }
        if (is_string($this->attributes['categoria'] ?? null) && !empty($this->attributes['categoria'])) {
            return $this->attributes['categoria'];
        }
        if ($this->relationLoaded('categoriaRelacion') && $this->categoriaRelacion) {
            return $this->categoriaRelacion->nombre;
        }
        return 'General';
    }

    public function recetas(): HasMany
    {
        return $this->hasMany(Receta::class, 'id_producto', 'id_producto');
    }

    public function movimientos(): HasMany
    {
        return $this->hasMany(MovimientoInventario::class, 'id_producto', 'id_producto')->orderBy('id_movimiento', 'desc');
    }

    public function compraDetalles(): HasMany
    {
        return $this->hasMany(CompraDetalle::class, 'id_producto', 'id_producto');
    }

    public function facturaDetalles(): HasMany
    {
        return $this->hasMany(FacturaDetalle::class, 'id_producto', 'id_producto');
    }

    /**
     * Registra un movimiento en Kardex y actualiza las existencias del producto.
     */
    public function registrarMovimiento(
        string $tipo,
        int $cantidad,
        string $motivo,
        ?float $costoUnitario = null,
        ?Model $referencia = null,
        ?string $observaciones = null,
        ?int $userId = null
    ): MovimientoInventario {
        $stockAnterior = $this->stock_actual;

        if ($tipo === 'entrada') {
            $stockNuevo = $stockAnterior + abs($cantidad);
        } elseif ($tipo === 'salida') {
            $stockNuevo = max(0, $stockAnterior - abs($cantidad));
        } else { // 'ajuste'
            $stockNuevo = $cantidad;
        }

        $this->stock_actual = $stockNuevo;
        $this->save();

        return MovimientoInventario::create([
            'id_producto'     => $this->id_producto,
            'tipo_movimiento' => $tipo,
            'motivo'          => $motivo,
            'cantidad'        => abs($cantidad),
            'stock_anterior'  => $stockAnterior,
            'stock_nuevo'     => $stockNuevo,
            'costo_unitario'  => $costoUnitario ?? $this->precio_compra ?? $this->precio_venta,
            'referencia_tipo' => $referencia ? get_class($referencia) : null,
            'referencia_id'   => $referencia ? $referencia->getKey() : null,
            'user_id'         => $userId ?? auth()->id(),
            'observaciones'   => $observaciones,
        ]);
    }
}
