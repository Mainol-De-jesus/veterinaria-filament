<?php

namespace App\Models;

use App\Models\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Cirugia extends Model
{
    use HasFactory, LogsActivity;

    protected $table = 'cirugias';

    protected $primaryKey = 'id_cirugia';

    protected $fillable = [
        'id_mascota',
        'id_hospitalizacion',
        'id_empleado',
        'fecha_cirugia',
        'duracion_minutos',
        'tipo_cirugia',
        'diagnostico_preoperatorio',
        'diagnostico_postoperatorio',
        'anestesia_utilizada',
        'medicacion_postoperatoria',
        'complicaciones',
        'estado',
        'costo',
        'consentimiento_firmado',
        'observaciones',
    ];

    protected $casts = [
        'fecha_cirugia' => 'datetime',
        'consentimiento_firmado' => 'boolean',
        'costo' => 'decimal:2',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELACIONES
    |--------------------------------------------------------------------------
    */

    public function mascota()
    {
        return $this->belongsTo(Mascota::class, 'id_mascota');
    }

    public function hospitalizacion()
    {
        return $this->belongsTo(Hospitalizacion::class, 'id_hospitalizacion');
    }

    public function empleado()
    {
        return $this->belongsTo(Empleado::class, 'id_empleado');
    }

    public function cirujano()
    {
        return $this->belongsTo(Empleado::class, 'id_empleado');
    }

    /*
    |--------------------------------------------------------------------------
    | SCOPES PROFESIONALES
    |--------------------------------------------------------------------------
    */

    public function scopeProgramadas($query)
    {
        return $query->where('estado', 'programada');
    }

    public function scopeEnProceso($query)
    {
        return $query->where('estado', 'en_proceso');
    }

    public function scopeFinalizadas($query)
    {
        return $query->where('estado', 'finalizada');
    }

    /*
    |--------------------------------------------------------------------------
    | HELPERS
    |--------------------------------------------------------------------------
    */

    public function estaFinalizada(): bool
    {
        return $this->estado === 'finalizada';
    }

    public function estaEnProceso(): bool
    {
        return $this->estado === 'en_proceso';
    }

    public function estaProgramada(): bool
    {
        return $this->estado === 'programada';
    }
}
