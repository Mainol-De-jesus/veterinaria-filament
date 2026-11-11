<?php

namespace Tests\Feature;

use App\Models\Cliente;
use App\Models\Empresa;
use App\Models\Especie;
use App\Models\Factura;
use App\Models\FacturaDetalle;
use App\Models\Mascota;
use App\Models\Raza;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportesModulo5Test extends TestCase
{
    use RefreshDatabase;

    protected Factura $facturaPagada;
    protected Factura $facturaPendiente;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAsAdministrator();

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

        $cliente = Cliente::create([
            'cedula' => '001-9988776-5',
            'nombre' => 'Carlos',
            'apellido' => 'Mendoza',
            'telefono' => '809-555-1234',
            'email' => 'carlos.mendoza@email.com',
            'direccion' => 'Calle Los Prados #14, Santo Domingo',
        ]);

        $especie = Especie::create(['nombre' => 'Canino']);
        $raza = Raza::create(['id_especie' => $especie->id_especie, 'nombre' => 'Pastor Alemán']);

        $mascota = Mascota::create([
            'id_cliente' => $cliente->id_cliente,
            'id_raza' => $raza->id_raza,
            'nombre' => 'Thor',
            'sexo' => 'M',
            'color' => 'Negro con Fuego',
            'fecha_nacimiento' => '2021-08-20',
            'peso' => 34.0,
        ]);

        // Factura 1: Pagada
        $this->facturaPagada = Factura::create([
            'numero_factura' => 'FAC-00001',
            'id_cliente' => $cliente->id_cliente,
            'id_mascota' => $mascota->id_mascota,
            'fecha_emision' => now()->subDays(5)->toDateString(),
            'subtotal' => 3500.00,
            'impuesto' => 18.00,
            'total' => 4130.00,
            'estado' => 'pagada',
            'observaciones' => 'Pago recibido en efectivo en caja principal.',
        ]);

        FacturaDetalle::create([
            'id_factura' => $this->facturaPagada->id_factura,
            'concepto' => 'Consulta Médica General Especializada',
            'cantidad' => 1,
            'precio_unitario' => 1500.00,
            'subtotal' => 1500.00,
        ]);

        FacturaDetalle::create([
            'id_factura' => $this->facturaPagada->id_factura,
            'concepto' => 'Vacuna Antirrábica e Inmunización Anual',
            'cantidad' => 1,
            'precio_unitario' => 2000.00,
            'subtotal' => 2000.00,
        ]);

        // Factura 2: Pendiente (para cuentas por cobrar)
        $this->facturaPendiente = Factura::create([
            'numero_factura' => 'FAC-00002',
            'id_cliente' => $cliente->id_cliente,
            'id_mascota' => $mascota->id_mascota,
            'fecha_emision' => now()->subDays(45)->toDateString(),
            'subtotal' => 5000.00,
            'impuesto' => 18.00,
            'total' => 5900.00,
            'estado' => 'pendiente',
            'observaciones' => 'Cirugía menor ambulatoria con balance a crédito acordado a 30 días.',
        ]);

        FacturaDetalle::create([
            'id_factura' => $this->facturaPendiente->id_factura,
            'concepto' => 'Limpieza Dental Ultrasonido y Profilaxis Canina',
            'cantidad' => 1,
            'precio_unitario' => 5000.00,
            'subtotal' => 5000.00,
        ]);
    }

    public function test_factura_individual_pdf_generates_successfully(): void
    {
        $response = $this->get(route('facturas.pdf', $this->facturaPagada));

        $response->assertStatus(200);
        $this->assertStringContainsString('application/pdf', $response->headers->get('Content-Type'));
    }

    public function test_reporte_ventas_periodo_pdf_generates_successfully(): void
    {
        $response = $this->get(route('reportes.facturacion.ventas.pdf', [
            'fecha_inicio' => now()->subMonths(2)->toDateString(),
            'fecha_fin' => now()->toDateString(),
        ]));

        $response->assertStatus(200);
        $this->assertStringContainsString('application/pdf', $response->headers->get('Content-Type'));
    }

    public function test_reporte_cuentas_por_cobrar_pdf_generates_successfully(): void
    {
        $response = $this->get(route('reportes.facturacion.cuentas-por-cobrar.pdf'));

        $response->assertStatus(200);
        $this->assertStringContainsString('application/pdf', $response->headers->get('Content-Type'));
    }

    public function test_reporte_rentabilidad_servicios_pdf_generates_successfully(): void
    {
        $response = $this->get(route('reportes.facturacion.rentabilidad.pdf', [
            'fecha_inicio' => now()->subMonths(3)->toDateString(),
            'fecha_fin' => now()->toDateString(),
            'limite' => 10,
        ]));

        $response->assertStatus(200);
        $this->assertStringContainsString('application/pdf', $response->headers->get('Content-Type'));
    }
}
