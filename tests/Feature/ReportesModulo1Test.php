<?php

namespace Tests\Feature;

use App\Models\Cita;
use App\Models\Cliente;
use App\Models\Consulta;
use App\Models\Empleado;
use App\Models\Empresa;
use App\Models\Especie;
use App\Models\Mascota;
use App\Models\Puesto;
use App\Models\Raza;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportesModulo1Test extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Empresa::create([
            'nombre_comercial' => 'Veterinaria San Francisco',
            'razon_social' => 'Servicios Veterinarios San Francisco SRL',
            'rnc' => '131-99887-1',
            'telefono' => '(809) 567-8900',
            'correo' => 'info@veterinariasanfrancisco.com',
            'direccion' => 'Av. Abraham Lincoln #1052',
            'ciudad' => 'Santo Domingo',
            'pais' => 'República Dominicana',
            'activo' => true,
        ]);

        $puesto = Puesto::create(['nombre' => 'Médico Veterinario']);
        $user = $this->actingAsAdministrator();
        $empleado = Empleado::create([
            'user_id' => $user->id,
            'id_puesto' => $puesto->id_puesto,
            'cedula' => '001-1234567-8',
            'nombre' => 'Carlos',
            'apellido' => 'Gómez',
            'email' => 'carlos@vet.com',
            'fecha_ingreso' => now()->toDateString(),
            'activo' => true,
        ]);

        $cliente = Cliente::create([
            'cedula' => '402-9876543-2',
            'nombre' => 'Ana',
            'apellido' => 'Martínez',
            'telefono' => '809-555-0101',
            'email' => 'ana@cliente.com',
            'direccion' => 'Calle Principal 10',
        ]);

        $especie = Especie::create(['nombre' => 'Canino']);
        $raza = Raza::create(['id_especie' => $especie->id_especie, 'nombre' => 'Labrador']);

        $mascota = Mascota::create([
            'id_cliente' => $cliente->id_cliente,
            'id_raza' => $raza->id_raza,
            'nombre' => 'Max',
            'sexo' => 'M',
            'color' => 'Dorado',
            'fecha_nacimiento' => '2022-01-01',
            'peso' => 25.5,
        ]);

        $cita = Cita::create([
            'id_mascota' => $mascota->id_mascota,
            'id_empleado' => $empleado->id_empleado,
            'fecha_hora' => now(),
            'motivo' => 'Chequeo rutinario',
            'estado' => 'Atendida',
        ]);

        Consulta::create([
            'id_cita' => $cita->id_cita,
            'id_mascota' => $mascota->id_mascota,
            'id_empleado' => $empleado->id_empleado,
            'peso' => 25.5,
            'temperatura' => 38.5,
            'frecuencia_cardiaca' => 80,
            'frecuencia_respiratoria' => 20,
            'anamnesis' => 'Paciente viene a control anual.',
            'examen_fisico' => 'Condición corporal óptima.',
            'diagnostico_presuntivo' => 'Paciente sano',
            'diagnostico_definitivo' => 'Paciente clínicamente sano',
            'tratamiento' => 'Desparasitación preventiva',
            'estado' => 'cerrada',
        ]);
    }

    public function test_consulta_individual_pdf_generates_successfully(): void
    {
        $consulta = Consulta::first();
        if (!$consulta) {
            $this->markTestSkipped('No hay consultas registradas para la prueba.');
        }

        $response = $this->get(route('consultas.pdf', $consulta));

        $response->assertStatus(200);
        $this->assertStringContainsString('application/pdf', $response->headers->get('Content-Type'));
    }

    public function test_reporte_citas_pdf_generates_successfully(): void
    {
        $response = $this->get(route('reportes.citas.pdf', [
            'fecha_inicio' => now()->startOfYear()->toDateString(),
            'fecha_fin' => now()->endOfYear()->toDateString(),
        ]));

        $response->assertStatus(200);
        $this->assertStringContainsString('application/pdf', $response->headers->get('Content-Type'));
    }

    public function test_reporte_morbilidad_pdf_generates_successfully(): void
    {
        $response = $this->get(route('reportes.morbilidad.pdf', [
            'fecha_inicio' => now()->startOfYear()->toDateString(),
            'fecha_fin' => now()->endOfYear()->toDateString(),
        ]));

        $response->assertStatus(200);
        $this->assertStringContainsString('application/pdf', $response->headers->get('Content-Type'));
    }

    public function test_reporte_productividad_pdf_generates_successfully(): void
    {
        $response = $this->get(route('reportes.productividad.pdf', [
            'fecha_inicio' => now()->startOfYear()->toDateString(),
            'fecha_fin' => now()->endOfYear()->toDateString(),
        ]));

        $response->assertStatus(200);
        $this->assertStringContainsString('application/pdf', $response->headers->get('Content-Type'));
    }
}
