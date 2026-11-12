<?php

namespace App\Models;

use App\Models\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;
use Carbon\Carbon;


class Vacunacion extends Model
{
    use LogsActivity;

      use HasFactory;
    protected $table = 'vacunaciones';
    protected $primaryKey = 'id_vacunacion';

    protected $fillable = [
    'id_mascota',
    'id_vacuna',
    'id_consulta',
    'fecha_aplicacion',
    'hora_aplicacion',
    'duracion_minutos',
    'proxima_fecha',
    'peso',
    'temperatura',
    'observaciones',
    'confirmado',
    'fecha_confirmacion',
    'metodo_confirmacion',
    'estado',
    'estado_vacuna',
    'recordatorio_3_dias',
    'recordatorio_1_dia',
    'recordatorio_mismo_dia',
    'ultimo_recordatorio',
    'token_confirmacion',
    ];

    protected $casts = [
        'fecha_aplicacion' => 'date',
        'proxima_fecha' => 'date',
        'fecha_confirmacion' => 'datetime',
        'confirmado' => 'boolean',
        'estado' => 'boolean',
        'peso' => 'decimal:2',
        'temperatura' => 'decimal:1',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELACIONES
    |--------------------------------------------------------------------------
    */

    public function mascota()
    {
        return $this->belongsTo(Mascota::class, 'id_mascota');
    }

    public function vacuna()
    {
        return $this->belongsTo(Vacuna::class, 'id_vacuna');
    }

    public function consulta()
    {
        return $this->belongsTo(Consulta::class, 'id_consulta');
    }

    public function historial()
    {
        return $this->hasMany(VacunacionHistorial::class, 'id_vacunacion');
    }
    /*
    |--------------------------------------------------------------------------
    | LÓGICA AUTOMÁTICA
    |--------------------------------------------------------------------------
    */

   protected static function booted()
        {
            static::creating(function ($vacunacion) {

                // Token único
                $vacunacion->token_confirmacion = Str::uuid();

                // Próxima fecha automática
                if (
                    !$vacunacion->proxima_fecha &&
                    $vacunacion->vacuna &&
                    $vacunacion->vacuna->intervalo_refuerzo_dias
                ) {
                    $vacunacion->proxima_fecha =
                        Carbon::parse($vacunacion->fecha_aplicacion)
                        ->addDays($vacunacion->vacuna->intervalo_refuerzo_dias);
                }
            });
        }
}
