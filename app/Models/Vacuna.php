<?php

namespace App\Models;

use App\Models\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Vacuna extends Model
{
    use LogsActivity;

     use HasFactory;

       protected $table = 'vacunas';

    protected $primaryKey = 'id_vacuna';

    protected $fillable = [
        'nombre',
        'descripcion',
        'id_especie',
        'dosis',
        'edad_recomendada',
        'intervalo_refuerzo_dias',
        'estado',
    ];

    protected $casts = [
        'estado' => 'boolean',
    ];

    // Relaciones
    public function vacunaciones()
    {
        return $this->hasMany(Vacunacion::class, 'id_vacuna');
    }

    public function especie()
        {
            return $this->belongsTo(Especie::class, 'id_especie');
        }
}
