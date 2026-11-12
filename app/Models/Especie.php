<?php

namespace App\Models;

use App\Models\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Especie extends Model
{
    use LogsActivity;

     protected $table = 'especies';

    protected $primaryKey = 'id_especie';

    public $timestamps = true;

    protected $fillable = [
        'nombre',
    ];

    /**
     * Relación: una especie tiene muchas razas
     */
    public function razas(): HasMany
    {
        return $this->hasMany(Raza::class, 'id_especie', 'id_especie');
    }

    public function vacunas()
{
    return $this->hasMany(Vacuna::class, 'id_especie');
}
}
