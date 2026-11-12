<?php

namespace App\Models;

use App\Models\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Evolucion extends Model
{
    use SoftDeletes, LogsActivity;

    protected $primaryKey = 'id_evolucion';

    protected $fillable = [
        'id_consulta',
        'fecha_hora',
        'descripcion',
        'cambios_tratamiento',
        'respuesta_paciente',
        'peso',
        'temperatura',
        'frecuencia_cardiaca',
        'frecuencia_respiratoria',
        'estado_clinico',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    public function consulta()
    {
        return $this->belongsTo(Consulta::class, 'id_consulta');
    }

    public function creador()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
