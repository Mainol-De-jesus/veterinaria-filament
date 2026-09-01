<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Empleado extends Model
{
      protected $table = 'empleados';
    protected $primaryKey = 'id_empleado';

    protected $fillable = [
        'user_id',
        'id_puesto',
        'cedula',
        'nombre',
        'apellido',
        'telefono',
        'email',
        'fecha_ingreso',
        'activo',
    ];

    /** Empleado pertenece a un puesto */
    public function puesto(): BelongsTo
    {
        return $this->belongsTo(Puesto::class, 'id_puesto', 'id_puesto');
    }

    /** Empleado se vincula con un Usuario de sistema */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /** Nombre completo útil para selects */
    public function getNombreCompletoAttribute(): string
    {
        return "{$this->nombre} {$this->apellido}";
    }
}
