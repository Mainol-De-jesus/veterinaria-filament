<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Traits\Auditable;

class Consulta extends Model
{
    use SoftDeletes, Auditable;

    protected $table = 'consultas';
    protected $primaryKey = 'id_consulta';

    protected $fillable = [
        'id_cita',
        'id_mascota',
        'id_empleado',
        'peso',
        'temperatura',
        'frecuencia_cardiaca',
        'frecuencia_respiratoria',
        'anamnesis',
        'examen_fisico',
        'diagnostico_presuntivo',
        'diagnostico_definitivo',
        'tratamiento',
        'observaciones',
        'estado',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'peso' => 'decimal:2',
        'temperatura' => 'decimal:1',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELACIONES CLÍNICAS
    |--------------------------------------------------------------------------
    */

    public function cita(): BelongsTo
    {
        return $this->belongsTo(Cita::class, 'id_cita', 'id_cita');
    }

    public function mascota(): BelongsTo
    {
        return $this->belongsTo(Mascota::class, 'id_mascota', 'id_mascota');
    }

    public function veterinario(): BelongsTo
    {
        return $this->belongsTo(Empleado::class, 'id_empleado', 'id_empleado');
    }

  
public function recetas(): HasMany
{
    return $this->hasMany(Receta::class, 'id_consulta', 'id_consulta');
}

public function evoluciones(): HasMany
{
    return $this->hasMany(Evolucion::class, 'id_consulta', 'id_consulta');
}

public function archivos(): HasMany
{
    return $this->hasMany(ConsultaArchivo::class, 'id_consulta', 'id_consulta');
}

}
