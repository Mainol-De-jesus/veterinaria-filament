<?php

namespace Tests\Feature;

use App\Models\Cliente;
use App\Models\Empleado;
use App\Models\Empresa;
use App\Models\Especie;
use App\Models\Hospitalizacion;
use App\Models\Mascota;
use App\Models\Puesto;
use App\Models\Raza;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportesModulo3Test extends TestCase
{
    use RefreshDatabase;

    protected Hospitalizacion $hospitalizacion;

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

        $puesto = Puesto::create(['nombre' => 'Veterinario Intensivista']);
        $user = $this->actingAsAdministrator();
        $empleado = Empleado::create([
            'user_id' => $user->id,
            'id_puesto' => $puesto->id_puesto,
            'cedula' => '001-5544332-1',
            'nombre' => 'Dra. Patricia',
            'apellido' => 'Sosa',
            'email' => 'patricia@vet.com',
            'fecha_ingreso' => now()->toDateString(),
            'activo' => true,
        ]);

        $cliente = Cliente::create([
            'cedula' => '402-8877665-4',
            'nombre' => 'Manuel',
            'apellido' => 'Peña',
            'telefono' => '809-555-7766',
            'email' => 'manuel@cliente.com',
            'direccion' => 'Calle Bella Vista 12',
        ]);

        $especie = Especie::create(['nombre' => 'Felino']);
        $raza = Raza::create(['id_especie' => $especie->id_especie, 'nombre' => 'Siamés']);

        $mascota = Mascota::create([
            'id_cliente' => $cliente->id_cliente,
            'id_raza' => $raza->id_raza,
            'nombre' => 'Milo',
            'sexo' => 'M',
            'color' => 'Crema',
            'fecha_nacimiento' => '2023-02-15',
            'peso' => 4.2,
        ]);

        $this->hospitalizacion = Hospitalizacion::create([
            'id_mascota' => $mascota->id_mascota,
            'id_cliente' => $cliente->id_cliente,
            'id_empleado' => $empleado->id_empleado,
            'fecha_ingreso' => now()->subDays(2),
            'fecha_alta' => now(),
            'motivo_ingreso' => 'Gastroenteritis aguda severa con deshidratación 8%',
            'diagnostico' => 'Gastroenteritis hemorrágica controlada',
            'tratamiento' => 'Fluidoterapia Ringer Lactato + Maropitant + Omeprazol',
            'peso_ingreso' => 4.2,
            'temperatura_ingreso' => 39.1,
            'sala' => 'UCI Felina',
            'jaula' => 'F-02',
            'tipo' => 'cuidados_intensivos',
            'estado' => 'alta',
            'costo_estimado' => 4500.00,
            'costo_final' => 4500.00,
            'autorizacion_firmada' => true,
            'observaciones' => 'Continuar dieta blanda gastrointestinal por 7 días.',
        ]);
    }

    public function test_hospitalizacion_hoja_ingreso_pdf_generates_successfully(): void
    {
        $response = $this->get(route('hospitalizaciones.hoja-ingreso-pdf', $this->hospitalizacion));

        $response->assertStatus(200);
        $this->assertStringContainsString('application/pdf', $response->headers->get('Content-Type'));
    }

    public function test_hospitalizacion_epicrisis_pdf_generates_successfully(): void
    {
        $response = $this->get(route('hospitalizaciones.epicrisis-pdf', $this->hospitalizacion));

        $response->assertStatus(200);
        $this->assertStringContainsString('application/pdf', $response->headers->get('Content-Type'));
    }

    public function test_reporte_hospitalizaciones_pdf_generates_successfully(): void
    {
        $response = $this->get(route('reportes.hospitalizaciones.pdf', [
            'fecha_inicio' => now()->startOfYear()->toDateString(),
            'fecha_fin' => now()->endOfYear()->toDateString(),
        ]));

        $response->assertStatus(200);
        $this->assertStringContainsString('application/pdf', $response->headers->get('Content-Type'));
    }

    public function test_reporte_hospitalizaciones_estadisticas_pdf_generates_successfully(): void
    {
        $response = $this->get(route('reportes.hospitalizaciones.estadisticas.pdf', [
            'fecha_inicio' => now()->startOfYear()->toDateString(),
            'fecha_fin' => now()->endOfYear()->toDateString(),
        ]));

        $response->assertStatus(200);
        $this->assertStringContainsString('application/pdf', $response->headers->get('Content-Type'));
    }
}
