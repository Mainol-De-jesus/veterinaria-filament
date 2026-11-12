<?php

namespace App\Models;

use App\Models\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Receta extends Model
{
    use SoftDeletes, LogsActivity;

    protected $primaryKey = 'id_receta';

    protected $fillable = [
        'id_consulta',
        'id_producto',
        'medicamento',
        'dosis',
        'unidad_medida',
        'via_administracion',
        'frecuencia_valor',
        'frecuencia_tipo',
        'fecha_inicio',
        'fecha_fin',
        'duracion_dias',
        'indicaciones',
        'observaciones',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    /*
    | Relaciones
    */

    public function consulta()
    {
        return $this->belongsTo(Consulta::class, 'id_consulta');
    }

    public function producto()
    {
        return $this->belongsTo(Producto::class, 'id_producto');
    }

    public function creador()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}

