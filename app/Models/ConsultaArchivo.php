<?php

namespace App\Models;

use App\Models\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ConsultaArchivo extends Model
{
    use SoftDeletes, LogsActivity;

    protected $table = 'consulta_archivos';
    protected $primaryKey = 'id_archivo';

    protected $fillable = [
        'id_consulta',
        'tipo',
        'archivo',
        'nombre_original',
        'tamano',
        'mime_type',
        'descripcion',
        'fecha_estudio',
        'created_by',
        'deleted_by',
    ];

    protected $casts = [
        'fecha_estudio' => 'date',
        'tamano' => 'integer',
    ];

    /*
    |--------------------------------------------------------------------------
    | Auditoría automática
    |--------------------------------------------------------------------------
    */
    protected static function booted()
    {
        static::creating(function ($model) {
            if (Auth::check()) {
                $model->created_by = Auth::id();
            }
        });

        static::deleting(function ($model) {
            if (Auth::check() && ! $model->isForceDeleting()) {
                $model->deleted_by = Auth::id();
                $model->saveQuietly();
            }
        });
    }

    /*
    |--------------------------------------------------------------------------
    | RELACIONES
    |--------------------------------------------------------------------------
    */

    public function consulta(): BelongsTo
    {
        return $this->belongsTo(Consulta::class, 'id_consulta', 'id_consulta');
    }

    public function creador(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function eliminador(): BelongsTo
    {
        return $this->belongsTo(User::class, 'deleted_by');
    }

    /*
    |--------------------------------------------------------------------------
    | ACCESSORS CLÍNICOS
    |--------------------------------------------------------------------------
    */

    /**
     * URL pública del archivo
     */
    public function getUrlAttribute(): ?string
    {
        return $this->archivo
            ? Storage::disk('public')->url($this->archivo)
            : null;
    }

    /**
     * Tamaño legible (KB / MB)
     */
    public function getTamanoHumanoAttribute(): ?string
    {
        if (! $this->tamano) {
            return null;
        }

        $kb = $this->tamano / 1024;

        if ($kb < 1024) {
            return round($kb, 2) . ' KB';
        }

        return round($kb / 1024, 2) . ' MB';
    }

    /**
     * Ícono clínico según tipo
     */
    public function getIconoTipoAttribute(): string
    {
        return match ($this->tipo) {
            'laboratorio'             => 'heroicon-o-beaker',
            'rayos_x'                 => 'heroicon-o-photo',
            'ecografia'               => 'heroicon-o-signal',
            'foto', 'fotos'           => 'heroicon-o-camera',
            'pdf'                     => 'heroicon-o-document',
            'resultado', 'resultados' => 'heroicon-o-clipboard-document',
            default                   => 'heroicon-o-document',
        };
    }
}
