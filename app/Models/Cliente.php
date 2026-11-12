<?php

namespace App\Models;

use App\Models\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Notifications\Notifiable;

class Cliente extends Model
{
    use Notifiable, LogsActivity;
     protected $table = 'clientes';

    protected $primaryKey = 'id_cliente';

    protected $fillable = [
        'cedula',
        'nombre',
        'apellido',
        'telefono',
        'email',
        'direccion',
    ];

    public function mascotas(): HasMany
    {
        return $this->hasMany(Mascota::class, 'id_cliente', 'id_cliente');
    }

    public function citas(): \Illuminate\Database\Eloquent\Relations\HasManyThrough
    {
        return $this->hasManyThrough(Cita::class, Mascota::class, 'id_cliente', 'id_mascota', 'id_cliente', 'id_mascota');
    }

    public function getNombreCompletoAttribute(): string
    {
        return "{$this->nombre} {$this->apellido}";
    }
}
