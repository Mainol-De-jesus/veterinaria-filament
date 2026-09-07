<?php

namespace Database\Seeders;

use App\Models\Empresa;
use Illuminate\Database\Seeder;

class EmpresaSeeder extends Seeder
{
    public function run(): void
    {
        Empresa::updateOrCreate(
            ['rnc' => '131-99887-1'],
            [
                'nombre_comercial' => 'Veterinaria San Francisco',
                'razon_social' => 'Servicios Veterinarios San Francisco SRL',
                'rnc' => '131-99887-1',
                'registro_mercantil' => 'RM-45892-SD',
                'eslogan' => 'Cuidado, salud y bienestar integral para tus mascotas',
                'logo' => null,
                'telefono' => '(809) 567-8900',
                'telefono_secundario' => '(809) 567-8901',
                'celular_whatsapp' => '(829) 450-7788',
                'correo' => 'info@veterinariasanfrancisco.com',
                'correo_facturacion' => 'facturacion@veterinariasanfrancisco.com',
                'sitio_web' => 'https://veterinariasanfrancisco.com',
                'direccion' => 'Av. Abraham Lincoln #1052, Edif. Profesional Torre Azul, Suite 201',
                'sector' => 'Piantini',
                'ciudad' => 'Santo Domingo',
                'provincia' => 'Distrito Nacional',
                'codigo_postal' => '10148',
                'pais' => 'República Dominicana',
                'moneda_simbolo' => 'RD$',
                'moneda_codigo' => 'DOP',
                'impuesto_nombre' => 'ITBIS',
                'impuesto_porcentaje' => 18.00,
                'horario_atencion' => 'Lunes a Viernes: 8:00 AM - 7:00 PM | Sábados: 8:00 AM - 2:00 PM | Emergencias 24/7',
                'pie_factura' => 'Gracias por confiar la salud de su mascota a nuestro equipo médico. Medicamentos controlados requieren receta física.',
                'facebook' => 'https://facebook.com/veterinariasanfrancisco',
                'instagram' => 'https://instagram.com/vetsanfrancisco',
                'tiktok' => 'https://tiktok.com/@vetsanfrancisco',
                'activo' => true,
            ]
        );
    }
}
