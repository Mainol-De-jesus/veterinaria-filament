<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Producto extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'productos';
    protected $primaryKey = 'id_producto';

    protected $fillable = [
        'codigo',
        'nombre',
        'id_categoria',
        'descripcion',
        'stock_actual',
        'stock_minimo',
        'precio_venta',
        'lote',
        'fecha_vencimiento',
        'activo',
    ];

    protected $casts = [
        'stock_actual'      => 'integer',
        'stock_minimo'      => 'integer',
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
}
