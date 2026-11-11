<?php

namespace Tests\Feature;

use App\Models\Categoria;
use App\Models\Cliente;
use App\Models\Consulta;
use App\Models\Empleado;
use App\Models\Empresa;
use App\Models\Especie;
use App\Models\Mascota;
use App\Models\Producto;
use App\Models\Puesto;
use App\Models\Raza;
use App\Models\Receta;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportesModulo6Test extends TestCase
{
    use RefreshDatabase;

    protected Consulta $consulta;
    protected Producto $productoNormal;
    protected Producto $productoBajoStock;
    protected Producto $productoPorVencer;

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

        $puesto = Puesto::create(['nombre' => 'Médico Farmacólogo']);
        $user = $this->actingAsAdministrator();
        $empleado = Empleado::create([
            'user_id' => $user->id,
            'id_puesto' => $puesto->id_puesto,
            'cedula' => '001-1234567-8',
            'nombre' => 'Dr. Roberto',
            'apellido' => 'Castillo',
            'email' => 'roberto@vet.com',
            'fecha_ingreso' => now()->toDateString(),
            'activo' => true,
        ]);

        $cliente = Cliente::create([
            'cedula' => '001-8765432-1',
            'nombre' => 'Ana',
            'apellido' => 'Guerrero',
            'telefono' => '809-555-4321',
            'email' => 'ana.guerrero@email.com',
            'direccion' => 'Calle Naco #5, D.N.',
        ]);

        $especie = Especie::create(['nombre' => 'Canino']);
        $raza = Raza::create(['id_especie' => $especie->id_especie, 'nombre' => 'Beagle']);

        $mascota = Mascota::create([
            'id_cliente' => $cliente->id_cliente,
            'id_raza' => $raza->id_raza,
            'nombre' => 'Rocky',
            'sexo' => 'M',
            'color' => 'Tricolor',
            'fecha_nacimiento' => '2022-01-15',
            'peso' => 12.5,
        ]);

        $this->consulta = Consulta::create([
            'id_mascota' => $mascota->id_mascota,
            'id_empleado' => $empleado->id_empleado,
            'peso' => 12.5,
            'temperatura' => 38.8,
            'frecuencia_cardiaca' => 100,
            'frecuencia_respiratoria' => 24,
            'anamnesis' => 'Paciente presenta prurito intenso y eritema en pabellones auriculares.',
            'examen_fisico' => 'Exudado ceruminoso bilateral marrón oscuro, dolor leve a la palpación.',
            'diagnostico_presuntivo' => 'Otitis externa bacteriana/fúngica',
            'diagnostico_definitivo' => 'Otitis externa por Malassezia pachydermatis',
            'tratamiento' => 'Limpieza ótica + Gotas antibióticas/antifúngicas óticas',
            'observaciones' => 'Revisión en 10 días.',
            'estado' => 'cerrada',
        ]);

        $categoriaFarmacia = Categoria::create([
            'nombre' => 'Farmacia y Antibióticos',
            'color' => 'primary',
            'activo' => true,
        ]);

        $this->productoNormal = Producto::create([
            'codigo' => 'MED-001',
            'nombre' => 'Amoxicilina + Ácido Clavulánico 250mg',
            'id_categoria' => $categoriaFarmacia->id_categoria,
            'descripcion' => 'Antibiótico de amplio espectro para caninos.',
            'stock_actual' => 50,
            'stock_minimo' => 10,
            'precio_venta' => 850.00,
            'lote' => 'LOT-AMX24',
            'fecha_vencimiento' => now()->addMonths(12)->toDateString(),
            'activo' => true,
        ]);

        $this->productoBajoStock = Producto::create([
            'codigo' => 'MED-002',
            'nombre' => 'Meloxicam Gotas 1.5mg/ml',
            'id_categoria' => $categoriaFarmacia->id_categoria,
            'descripcion' => 'Antiinflamatorio no esteroideo analgésico.',
            'stock_actual' => 3,
            'stock_minimo' => 15,
            'precio_venta' => 620.00,
            'lote' => 'LOT-MLX23',
            'fecha_vencimiento' => now()->addMonths(8)->toDateString(),
            'activo' => true,
        ]);

        $this->productoPorVencer = Producto::create([
            'codigo' => 'MED-003',
            'nombre' => 'Gotas Óticas Posatex Suspensión',
            'id_categoria' => $categoriaFarmacia->id_categoria,
            'descripcion' => 'Tratamiento de otitis externa canina aguda.',
            'stock_actual' => 8,
            'stock_minimo' => 5,
            'precio_venta' => 1200.00,
            'lote' => 'LOT-PST22',
            'fecha_vencimiento' => now()->addDays(20)->toDateString(),
            'activo' => true,
        ]);

        Receta::create([
            'id_consulta' => $this->consulta->id_consulta,
            'id_producto' => $this->productoPorVencer->id_producto,
            'medicamento' => 'Posatex Gotas Óticas',
            'dosis' => '4 gotas',
            'unidad_medida' => 'gotas',
            'via_administracion' => 'otica',
            'frecuencia_valor' => '24',
            'frecuencia_tipo' => 'horas',
            'fecha_inicio' => now()->toDateString(),
            'fecha_fin' => now()->addDays(7)->toDateString(),
            'duracion_dias' => 7,
            'indicaciones' => 'Aplicar 4 gotas en cada oído previa limpieza con solución ótica.',
            'created_by' => $user->id,
        ]);
    }

    public function test_consulta_receta_medica_pdf_generates_successfully(): void
    {
        $response = $this->get(route('consultas.receta-pdf', $this->consulta));

        $response->assertStatus(200);
        $this->assertStringContainsString('application/pdf', $response->headers->get('Content-Type'));
    }

    public function test_reporte_inventario_stock_pdf_generates_successfully(): void
    {
        $response = $this->get(route('reportes.inventario.stock.pdf'));

        $response->assertStatus(200);
        $this->assertStringContainsString('application/pdf', $response->headers->get('Content-Type'));
    }

    public function test_reporte_inventario_stock_minimo_pdf_generates_successfully(): void
    {
        $response = $this->get(route('reportes.inventario.stock-minimo.pdf'));

        $response->assertStatus(200);
        $this->assertStringContainsString('application/pdf', $response->headers->get('Content-Type'));
    }

    public function test_reporte_inventario_vencimientos_pdf_generates_successfully(): void
    {
        $response = $this->get(route('reportes.inventario.vencimientos.pdf', [
            'dias_anticipacion' => 60,
        ]));

        $response->assertStatus(200);
        $this->assertStringContainsString('application/pdf', $response->headers->get('Content-Type'));
    }
}
