<?php

namespace Tests\Feature;

use App\Models\Cirugia;
use App\Models\Cliente;
use App\Models\Empleado;
use App\Models\Empresa;
use App\Models\Especie;
use App\Models\Mascota;
use App\Models\Puesto;
use App\Models\Raza;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportesModulo2Test extends TestCase
{
    use RefreshDatabase;

    protected Cirugia $cirugia;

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

        $puesto = Puesto::create(['nombre' => 'Cirujano Veterinario']);
        $user = $this->actingAsAdministrator();
        $empleado = Empleado::create([
            'user_id' => $user->id,
            'id_puesto' => $puesto->id_puesto,
            'cedula' => '001-9988776-5',
            'nombre' => 'Dra. Laura',
            'apellido' => 'Méndez',
            'email' => 'laura@vet.com',
            'fecha_ingreso' => now()->toDateString(),
            'activo' => true,
        ]);

        $cliente = Cliente::create([
            'cedula' => '402-1122334-5',
            'nombre' => 'Roberto',
            'apellido' => 'Guzmán',
            'telefono' => '809-555-8899',
            'email' => 'roberto@cliente.com',
            'direccion' => 'Av. Sarasota 45',
        ]);

        $especie = Especie::create(['nombre' => 'Canino']);
        $raza = Raza::create(['id_especie' => $especie->id_especie, 'nombre' => 'Golden Retriever']);

        $mascota = Mascota::create([
            'id_cliente' => $cliente->id_cliente,
            'id_raza' => $raza->id_raza,
            'nombre' => 'Rocky',
            'sexo' => 'M',
            'color' => 'Dorado',
            'fecha_nacimiento' => '2021-05-10',
            'peso' => 28.4,
        ]);

        $this->cirugia = Cirugia::create([
            'id_mascota' => $mascota->id_mascota,
            'id_empleado' => $empleado->id_empleado,
            'fecha_cirugia' => now(),
            'duracion_minutos' => 75,
            'tipo_cirugia' => 'Castración / Orquiectomía',
            'diagnostico_preoperatorio' => 'Paciente programado para esterilización electiva',
            'diagnostico_postoperatorio' => 'Orquiectomía bilateral sin complicaciones',
            'anestesia_utilizada' => 'Isoflurano + Propofol TIVA',
            'medicacion_postoperatoria' => 'Meloxicam 0.1mg/kg + Cefalexina 20mg/kg',
            'complicaciones' => null,
            'estado' => 'finalizada',
            'costo' => 7500.00,
            'consentimiento_firmado' => true,
        ]);
    }

    public function test_cirugia_protocolo_pdf_generates_successfully(): void
    {
        $response = $this->get(route('cirugias.protocolo-pdf', $this->cirugia));

        $response->assertStatus(200);
        $this->assertStringContainsString('application/pdf', $response->headers->get('Content-Type'));
    }

    public function test_cirugia_consentimiento_pdf_generates_successfully(): void
    {
        $response = $this->get(route('cirugias.consentimiento-pdf', $this->cirugia));

        $response->assertStatus(200);
        $this->assertStringContainsString('application/pdf', $response->headers->get('Content-Type'));
    }

    public function test_reporte_quirofano_pdf_generates_successfully(): void
    {
        $response = $this->get(route('reportes.cirugias.pdf', [
            'fecha_inicio' => now()->startOfYear()->toDateString(),
            'fecha_fin' => now()->endOfYear()->toDateString(),
        ]));

        $response->assertStatus(200);
        $this->assertStringContainsString('application/pdf', $response->headers->get('Content-Type'));
    }

    public function test_reporte_cirugias_estadisticas_pdf_generates_successfully(): void
    {
        $response = $this->get(route('reportes.cirugias.estadisticas.pdf', [
            'fecha_inicio' => now()->startOfYear()->toDateString(),
            'fecha_fin' => now()->endOfYear()->toDateString(),
        ]));

        $response->assertStatus(200);
        $this->assertStringContainsString('application/pdf', $response->headers->get('Content-Type'));
    }
}
