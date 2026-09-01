<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class CategoriasSeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();

        $categorias = [
            [
                'nombre'      => 'Medicamento',
                'icono'       => '💊',
                'color'       => 'danger',
                'descripcion' => 'Fármacos, antibióticos, analgésicos, antiparasitarios y demás medicamentos de uso veterinario.',
                'activo'      => true,
            ],
            [
                'nombre'      => 'Vacuna',
                'icono'       => '💉',
                'color'       => 'info',
                'descripcion' => 'Biológicos para prevención de enfermedades virales y bacterianas en animales de compañía.',
                'activo'      => true,
            ],
            [
                'nombre'      => 'Servicio Médico',
                'icono'       => '🩺',
                'color'       => 'primary',
                'descripcion' => 'Consultas, cirugías, hospitalizaciones, procedimientos clínicos y servicios veterinarios en general.',
                'activo'      => true,
            ],
            [
                'nombre'      => 'Laboratorio / Imagen',
                'icono'       => '🧪',
                'color'       => 'warning',
                'descripcion' => 'Análisis clínicos, pruebas rápidas, radiografías, ecografías y estudios de diagnóstico por imagen.',
                'activo'      => true,
            ],
            [
                'nombre'      => 'Alimento',
                'icono'       => '🥩',
                'color'       => 'success',
                'descripcion' => 'Alimentos balanceados, dietas terapéuticas y suplementos nutricionales para mascotas.',
                'activo'      => true,
            ],
            [
                'nombre'      => 'Insumo',
                'icono'       => '🩹',
                'color'       => 'gray',
                'descripcion' => 'Material médico desechable: jeringas, catéteres, gasas, suturas, sueros y antisépticos.',
                'activo'      => true,
            ],
            [
                'nombre'      => 'Accesorio',
                'icono'       => '✂️',
                'color'       => 'gray',
                'descripcion' => 'Servicios de estética, peluquería, higiene y accesorios para mascotas.',
                'activo'      => true,
            ],
        ];

        foreach ($categorias as $cat) {
            DB::table('categorias')->insertOrIgnore([
                'nombre'      => $cat['nombre'],
                'icono'       => $cat['icono'],
                'color'       => $cat['color'],
                'descripcion' => $cat['descripcion'],
                'activo'      => $cat['activo'],
                'created_at'  => $now,
                'updated_at'  => $now,
            ]);
        }

        // Vincular productos existentes con sus categorías
        $map = [
            'Medicamento'          => DB::table('categorias')->where('nombre', 'Medicamento')->value('id_categoria'),
            'Vacuna'               => DB::table('categorias')->where('nombre', 'Vacuna')->value('id_categoria'),
            'Servicio Médico'      => DB::table('categorias')->where('nombre', 'Servicio Médico')->value('id_categoria'),
            'Laboratorio / Imagen' => DB::table('categorias')->where('nombre', 'Laboratorio / Imagen')->value('id_categoria'),
            'Alimento'             => DB::table('categorias')->where('nombre', 'Alimento')->value('id_categoria'),
            'Insumo'               => DB::table('categorias')->where('nombre', 'Insumo')->value('id_categoria'),
            'Accesorio'            => DB::table('categorias')->where('nombre', 'Accesorio')->value('id_categoria'),
        ];

        // Actualiza los productos que aún tienen el campo 'categoria' (texto) sin id_categoria
        foreach ($map as $nombre => $id) {
            if ($id) {
                DB::table('productos')
                    ->where('categoria', $nombre)
                    ->whereNull('id_categoria')
                    ->update(['id_categoria' => $id]);
            }
        }

        $this->command->info('✅ Categorías insertadas y productos vinculados correctamente.');
    }
}
