<?php

namespace App\Models;

use App\Models\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Empresa extends Model
{
    use HasFactory, LogsActivity;

    protected $table = 'empresas';

    protected $fillable = [
        'nombre_comercial',
        'razon_social',
        'rnc',
        'registro_mercantil',
        'eslogan',
        'logo',
        'telefono',
        'telefono_secundario',
        'celular_whatsapp',
        'correo',
        'correo_facturacion',
        'sitio_web',
        'direccion',
        'sector',
        'ciudad',
        'provincia',
        'codigo_postal',
        'pais',
        'moneda_simbolo',
        'moneda_codigo',
        'impuesto_nombre',
        'impuesto_porcentaje',
        'pie_factura',
        'horario_atencion',
        'facebook',
        'instagram',
        'tiktok',
        'activo',
    ];

    protected $casts = [
        'impuesto_porcentaje' => 'decimal:2',
        'activo' => 'boolean',
    ];

    /**
     * Obtiene la empresa principal o crea una instancia con valores por defecto
     */
    public static function current(): self
    {
        return static::firstOrNew([], [
            'nombre_comercial' => 'Clínica Veterinaria PetHealth',
            'razon_social' => 'Servicios Veterinarios Integrales SRL',
            'rnc' => '131-99887-1',
            'eslogan' => 'Cuidado y Salud para tus Mascotas',
            'telefono' => '(809) 555-0199',
            'correo' => 'contacto@pethealth.com',
            'direccion' => 'Av. Principal #123',
            'ciudad' => 'Santo Domingo',
            'pais' => 'República Dominicana',
            'moneda_simbolo' => 'RD$',
            'moneda_codigo' => 'DOP',
            'impuesto_nombre' => 'ITBIS',
            'impuesto_porcentaje' => 18.00,
            'activo' => true,
        ]);
    }

    /**
     * URL completa del logotipo
     */
    public function getLogoUrlAttribute(): ?string
    {
        if (! $this->logo) {
            return null;
        }

        if (str_starts_with($this->logo, 'http://') || str_starts_with($this->logo, 'https://')) {
            return $this->logo;
        }

        $basePath = function_exists('request') && request() ? request()->getBasePath() : '';

        return $basePath . '/storage/' . ltrim($this->logo, '/');
    }
}
