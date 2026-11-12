<?php

namespace App\Models;

use App\Models\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Empleado extends Model
{
    use LogsActivity;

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

    public function consultas(): HasMany
    {
        return $this->hasMany(Consulta::class, 'id_empleado', 'id_empleado');
    }

    public function citas(): HasMany
    {
        return $this->hasMany(Cita::class, 'id_empleado', 'id_empleado');
    }

    public function cirugias(): HasMany
    {
        return $this->hasMany(Cirugia::class, 'id_empleado', 'id_empleado');
    }

    public function hospitalizaciones(): HasMany
    {
        return $this->hasMany(Hospitalizacion::class, 'id_empleado', 'id_empleado');
    }

    public function vacunaciones(): HasMany
    {
        return $this->hasMany(Vacunacion::class, 'id_empleado', 'id_empleado');
    }

    /** Nombre completo útil para selects */
    public function getNombreCompletoAttribute(): string
    {
        return "{$this->nombre} {$this->apellido}";
    }
}
