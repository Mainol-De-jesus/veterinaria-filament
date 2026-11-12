<?php

namespace App\Models;

use App\Models\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class VacunacionHistorial extends Model
{
    use LogsActivity;

        use HasFactory;

    protected $table = 'vacunacion_historial';

    protected $fillable = [
        'id_vacunacion',
        'fecha_anterior',
        'fecha_nueva',
        'motivo',
        'usuario_id',
    ];

    protected $casts = [
        'fecha_anterior' => 'date',
        'fecha_nueva' => 'date',
    ];

    // Relaciones
    public function vacunacion()
    {
        return $this->belongsTo(Vacunacion::class, 'id_vacunacion');
    }

    public function usuario()
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }
}
