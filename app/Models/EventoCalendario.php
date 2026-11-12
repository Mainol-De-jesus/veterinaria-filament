<?php

namespace App\Models;

use App\Models\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Model;

class EventoCalendario extends Model
{
    use LogsActivity;

    protected $fillable = [
        'mascota_id',
        'cliente_id',
        'usuario_id',
        'tipo',
        'titulo',
        'fecha',
        'hora',
        'estado',
        'observaciones'
    ];

    protected $casts = [
        'fecha' => 'date',
        'hora' => 'datetime:H:i'
    ];

    public function mascota()
    {
        return $this->belongsTo(Mascota::class);
    }

    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }

    public function usuario()
    {
        return $this->belongsTo(User::class);
    }
}

