<?php

namespace Tests\Feature;

use App\Models\Cliente;
use App\Models\Empleado;
use App\Models\Empresa;
use App\Models\Especie;
use App\Models\Mascota;
use App\Models\Puesto;
use App\Models\Raza;
use App\Models\User;
use App\Models\Vacuna;
use App\Models\Vacunacion;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportesModulo4Test extends TestCase
{
    use RefreshDatabase;

    protected Mascota $mascota;
    protected Vacuna $vacuna;
    protected Vacunacion $vacunacion;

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

        $puesto = Puesto::create(['nombre' => 'Veterinario Epidemiólogo']);
        $user = $this->actingAsAdministrator();
        $empleado = Empleado::create([
            'user_id' => $user->id,
            'id_puesto' => $puesto->id_puesto,
            'cedula' => '001-4455667-8',
            'nombre' => 'Dr. Alejandro',
            'apellido' => 'Morales',
            'email' => 'amorales@vet.com',
            'fecha_ingreso' => now()->toDateString(),
            'activo' => true,
        ]);

        $cliente = Cliente::create([
            'cedula' => '001-2345678-9',
            'nombre' => 'Laura',
            'apellido' => 'Fernández',
            'telefono' => '809-555-8899',
            'email' => 'laura@gmail.com',
            'direccion' => 'Av. Enriquillo #45, Real',
        ]);

        $especie = Especie::create(['nombre' => 'Canino']);
        $raza = Raza::create(['id_especie' => $especie->id_especie, 'nombre' => 'Golden Retriever']);

        $this->mascota = Mascota::create([
            'id_cliente' => $cliente->id_cliente,
            'id_raza' => $raza->id_raza,
            'nombre' => 'Max',
            'sexo' => 'M',
            'color' => 'Dorado',
            'fecha_nacimiento' => '2022-05-10',
            'peso' => 28.5,
        ]);

        $this->vacuna = Vacuna::create([
            'nombre' => 'Vacuna Antirrábica Nobivac Rabies',
            'descripcion' => 'Inmunización activa contra el virus de la rabia.',
            'id_especie' => $especie->id_especie,
            'dosis' => 1.0,
            'unidad_medida' => 'ml',
            'edad_recomendada' => 90,
            'intervalo_refuerzo_dias' => 365,
            'estado' => true,
        ]);

        $this->vacunacion = Vacunacion::create([
            'id_mascota' => $this->mascota->id_mascota,
            'id_vacuna' => $this->vacuna->id_vacuna,
            'fecha_aplicacion' => now()->subMonths(1)->toDateString(),
            'hora_aplicacion' => '10:30:00',
            'proxima_fecha' => now()->addMonths(11)->toDateString(),
            'peso' => 28.5,
            'temperatura' => 38.6,
            'observaciones' => 'Paciente tolera inoculación sin signos adversos. Excelente condición.',
            'confirmado' => true,
            'fecha_confirmacion' => now()->subMonths(1),
            'metodo_confirmacion' => 'manual',
            'estado' => true,
            'estado_vacuna' => 'confirmada',
        ]);

        // Vacuna pendiente para probar reporte de refuerzos
        Vacunacion::create([
            'id_mascota' => $this->mascota->id_mascota,
            'id_vacuna' => $this->vacuna->id_vacuna,
            'fecha_aplicacion' => now()->subYears(1)->subDays(10)->toDateString(),
            'hora_aplicacion' => '09:00:00',
            'proxima_fecha' => now()->subDays(10)->toDateString(),
            'peso' => 27.0,
            'temperatura' => 38.5,
            'observaciones' => 'Refuerzo vencido pendiente de aplicación.',
            'confirmado' => false,
            'estado' => true,
            'estado_vacuna' => 'pendiente',
        ]);
    }

    public function test_mascota_carnet_vacunas_pdf_generates_successfully(): void
    {
        $response = $this->get(route('mascotas.carnet-vacunas-pdf', $this->mascota));

        $response->assertStatus(200);
        $this->assertStringContainsString('application/pdf', $response->headers->get('Content-Type'));
    }

    public function test_vacunacion_certificado_pdf_generates_successfully(): void
    {
        $response = $this->get(route('vacunaciones.certificado-pdf', $this->vacunacion));

        $response->assertStatus(200);
        $this->assertStringContainsString('application/pdf', $response->headers->get('Content-Type'));
    }

    public function test_reporte_vacunaciones_periodo_pdf_generates_successfully(): void
    {
        $response = $this->get(route('reportes.vacunaciones.pdf', [
            'fecha_inicio' => now()->subMonths(6)->toDateString(),
            'fecha_fin' => now()->addMonths(6)->toDateString(),
        ]));

        $response->assertStatus(200);
        $this->assertStringContainsString('application/pdf', $response->headers->get('Content-Type'));
    }

    public function test_reporte_refuerzos_pendientes_pdf_generates_successfully(): void
    {
        $response = $this->get(route('reportes.vacunaciones.pendientes.pdf', [
            'dias_anticipacion' => 30,
        ]));

        $response->assertStatus(200);
        $this->assertStringContainsString('application/pdf', $response->headers->get('Content-Type'));
    }
}
