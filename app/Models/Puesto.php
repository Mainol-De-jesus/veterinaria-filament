<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Puesto extends Model
{
        protected $table = 'puestos';
    protected $primaryKey = 'id_puesto';

    protected $fillable = [
        'nombre',
        'descripcion',
        'activo',
    ];

    /** Un puesto tiene muchos empleados */
    public function empleados(): HasMany
    {
        return $this->hasMany(Empleado::class, 'id_puesto', 'id_puesto');
    }
}
