<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Notifications\Notifiable;

class Cliente extends Model
{
    use Notifiable;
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

    public function getNombreCompletoAttribute(): string
    {
        return "{$this->nombre} {$this->apellido}";
    }
}
