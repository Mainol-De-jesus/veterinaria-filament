<?php

namespace App\Models;

use App\Models\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Mascota extends Model
{
    use LogsActivity;

     protected $table = 'mascotas';

    protected $primaryKey = 'id_mascota';

    protected $fillable = [
        'id_cliente',
        'id_raza',
        'nombre',
        'sexo',
        'color',
        'fecha_nacimiento',
        'peso',
    ];

    /** Relación: mascota pertenece a cliente */
    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class, 'id_cliente', 'id_cliente');
    }

    /** Relación: mascota pertenece a raza */
    public function raza(): BelongsTo
    {
        return $this->belongsTo(Raza::class, 'id_raza', 'id_raza');
    }

    /** Relación: historial de consultas médicas */
    public function consultas(): HasMany
    {
        return $this->hasMany(Consulta::class, 'id_mascota', 'id_mascota');
    }

    /** Relación: historial de vacunaciones */
    public function vacunaciones(): HasMany
    {
        return $this->hasMany(Vacunacion::class, 'id_mascota', 'id_mascota');
    }

    /** Relación: historial de hospitalizaciones */
    public function hospitalizaciones(): HasMany
    {
        return $this->hasMany(Hospitalizacion::class, 'id_mascota', 'id_mascota');
    }

    /** Relación: historial de cirugías */
    public function cirugias(): HasMany
    {
        return $this->hasMany(Cirugia::class, 'id_mascota', 'id_mascota');
    }
}
