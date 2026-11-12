<?php

namespace App\Models;

use App\Models\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Raza extends Model
{
    use LogsActivity;

     protected $table = 'razas';

    protected $primaryKey = 'id_raza';

    protected $fillable = [
        'id_especie',
        'nombre',
    ];

    /**
     * Relación: la raza pertenece a una especie
     */
    public function especie(): BelongsTo
    {
        return $this->belongsTo(Especie::class, 'id_especie', 'id_especie');
    }

    /**
     * Relación futura: una raza tendrá muchas mascotas
     */
    public function mascotas(): HasMany
    {
        return $this->hasMany(Mascota::class, 'id_raza', 'id_raza');
    }
}
