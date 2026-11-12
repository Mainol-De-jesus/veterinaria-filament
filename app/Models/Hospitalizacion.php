<?php

namespace App\Models;

use App\Models\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Model;

class Hospitalizacion extends Model
{
    use LogsActivity;

    protected $table = 'hospitalizaciones';

    protected $primaryKey = 'id_hospitalizacion';

    protected $fillable = [
        'id_mascota',
        'id_cliente',
        'id_empleado',
        'fecha_ingreso',
        'fecha_alta',
        'motivo_ingreso',
        'diagnostico',
        'tratamiento',
        'peso_ingreso',
        'temperatura_ingreso',
        'sala',
        'jaula',
        'tipo',
        'estado',
        'costo_estimado',
        'costo_final',
        'autorizacion_firmada',
        'observaciones',
    ];

    public function mascota()
    {
        return $this->belongsTo(Mascota::class, 'id_mascota');
    }

    public function cliente()
    {
        return $this->belongsTo(Cliente::class, 'id_cliente');
    }

    public function empleado()
    {
        return $this->belongsTo(Empleado::class, 'id_empleado');
    }

    public function veterinario()
    {
        return $this->belongsTo(Empleado::class, 'id_empleado');
    }
}

