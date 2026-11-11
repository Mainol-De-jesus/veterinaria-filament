<?php

namespace Tests\Feature;

use App\Models\Categoria;
use App\Models\Cirugia;
use App\Models\Cliente;
use App\Models\Consulta;
use App\Models\Empleado;
use App\Models\Empresa;
use App\Models\Especie;
use App\Models\Hospitalizacion;
use App\Models\Mascota;
use App\Models\Producto;
use App\Models\Puesto;
use App\Models\Raza;
use App\Models\Receta;
use App\Models\User;
use App\Models\Vacuna;
use App\Models\Vacunacion;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportesModulo7Test extends TestCase
{
    use RefreshDatabase;

    protected Mascota $mascota;
    protected Especie $especie;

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

        $puesto = Puesto::create(['nombre' => 'Director Médico']);
        $user = $this->actingAsAdministrator();
        $empleado = Empleado::create([
            'user_id' => $user->id,
            'id_puesto' => $puesto->id_puesto,
            'cedula' => '001-9988776-5',
            'nombre' => 'Dr. Carlos',
            'apellido' => 'Martínez',
            'email' => 'cmartinez@vet.com',
            'fecha_ingreso' => now()->toDateString(),
            'activo' => true,
        ]);

        $cliente = Cliente::create([
            'cedula' => '001-5544332-1',
            'nombre' => 'Gabriela',
            'apellido' => 'Sosa',
            'telefono' => '809-555-9012',
            'email' => 'gabriela.sosa@email.com',
            'direccion' => 'Calle Bella Vista #12, D.N.',
        ]);

        $this->especie = Especie::create(['nombre' => 'Canino']);
        $raza = Raza::create(['id_especie' => $this->especie->id_especie, 'nombre' => 'Labrador Retriever']);

        $this->mascota = Mascota::create([
            'id_cliente' => $cliente->id_cliente,
            'id_raza' => $raza->id_raza,
            'nombre' => 'Bruno',
            'sexo' => 'M',
            'color' => 'Chocolate',
            'fecha_nacimiento' => '2021-08-20',
            'peso' => 31.5,
        ]);

        // Mascota 2 para filtros
        $mascotaHembra = Mascota::create([
            'id_cliente' => $cliente->id_cliente,
            'id_raza' => $raza->id_raza,
            'nombre' => 'Luna',
            'sexo' => 'H',
            'color' => 'Dorado',
            'fecha_nacimiento' => '2022-11-10',
            'peso' => 26.0,
        ]);

        // 1. Consulta Médica con Receta
        $consulta = Consulta::create([
            'id_mascota' => $this->mascota->id_mascota,
            'id_empleado' => $empleado->id_empleado,
            'peso' => 31.5,
            'temperatura' => 38.5,
            'frecuencia_cardiaca' => 92,
            'frecuencia_respiratoria' => 22,
            'anamnesis' => 'Revisión anual y control de peso.',
            'examen_fisico' => 'Condición corporal 3/5, mucosas rosadas y húmedas.',
            'diagnostico_presuntivo' => 'Paciente clínicamente sano',
            'diagnostico_definitivo' => 'Chequeo preventivo normal',
            'tratamiento' => 'Mantener dieta balanceada y ejercicio regular.',
            'observaciones' => 'Próxima cita en 6 meses.',
            'estado' => 'cerrada',
        ]);

        $categoria = Categoria::create(['nombre' => 'Suplementos', 'color' => 'primary', 'activo' => true]);
        $producto = Producto::create([
            'codigo' => 'SUP-001',
            'nombre' => 'Condroprotectores Caninos 500mg',
            'id_categoria' => $categoria->id_categoria,
            'stock_actual' => 40,
            'stock_minimo' => 10,
            'precio_venta' => 1500.00,
            'activo' => true,
        ]);

        Receta::create([
            'id_consulta' => $consulta->id_consulta,
            'id_producto' => $producto->id_producto,
            'medicamento' => 'Condroprotectores Caninos',
            'dosis' => '1 tableta',
            'unidad_medida' => 'tabletas',
            'via_administracion' => 'oral',
            'frecuencia_valor' => '24',
            'frecuencia_tipo' => 'horas',
            'duracion_dias' => 30,
            'indicaciones' => 'Administrar con el alimento.',
            'created_by' => $user->id,
        ]);

        // 2. Vacunación
        $vacuna = Vacuna::create([
            'nombre' => 'Nobivac DHPPi + L4',
            'descripcion' => 'Vacuna séxtuple canina',
            'id_especie' => $this->especie->id_especie,
            'dosis' => 1.0,
            'unidad_medida' => 'ml',
            'edad_recomendada' => 60,
            'intervalo_refuerzo_dias' => 365,
            'estado' => true,
        ]);

        Vacunacion::create([
            'id_mascota' => $this->mascota->id_mascota,
            'id_vacuna' => $vacuna->id_vacuna,
            'fecha_aplicacion' => now()->subMonths(2)->toDateString(),
            'hora_aplicacion' => '11:00:00',
            'proxima_fecha' => now()->addMonths(10)->toDateString(),
            'peso' => 31.5,
            'temperatura' => 38.5,
            'lote' => 'LOT-DHP24',
            'observaciones' => 'Inmunización anual sin incidencias.',
            'confirmado' => true,
            'estado' => true,
            'estado_vacuna' => 'confirmada',
        ]);

        // 3. Cirugía
        Cirugia::create([
            'id_mascota' => $this->mascota->id_mascota,
            'id_empleado' => $empleado->id_empleado,
            'fecha_cirugia' => now()->subMonths(6),
            'duracion_minutos' => 45,
            'tipo_cirugia' => 'Limpieza Dental por Ultrasonido',
            'diagnostico_preoperatorio' => 'Enfermedad periodontal grado II',
            'diagnostico_postoperatorio' => 'Profilaxis dental completa con pulido',
            'anestesia_utilizada' => 'Sedación profunda + Isoflurano',
            'medicacion_postoperatoria' => 'Antiséptico bucal + Clorhexidina',
            'asa' => 'I',
            'estado' => 'finalizada',
            'costo' => 3500.00,
            'consentimiento_firmado' => true,
        ]);

        // 4. Hospitalización
        Hospitalizacion::create([
            'id_mascota' => $this->mascota->id_mascota,
            'id_cliente' => $cliente->id_cliente,
            'id_empleado' => $empleado->id_empleado,
            'fecha_ingreso' => now()->subMonths(8),
            'fecha_alta' => now()->subMonths(8)->addDay(),
            'motivo_ingreso' => 'Monitoreo post-procedimiento ambulatorio',
            'diagnostico' => 'Recuperación favorable',
            'jaula' => 'Box C-01',
            'estado' => 'alta',
            'costo_final' => 2000.00,
            'autorizacion_firmada' => true,
        ]);
    }

    public function test_mascota_ficha_clinica_pdf_generates_successfully(): void
    {
        $response = $this->get(route('mascotas.ficha-clinica-pdf', $this->mascota));

        $response->assertStatus(200);
        $this->assertStringContainsString('application/pdf', $response->headers->get('Content-Type'));
    }

    public function test_mascota_carnet_vacunas_pdf_generates_successfully(): void
    {
        $response = $this->get(route('mascotas.carnet-vacunas-pdf', $this->mascota));

        $response->assertStatus(200);
        $this->assertStringContainsString('application/pdf', $response->headers->get('Content-Type'));
    }

    public function test_reporte_pacientes_censo_pdf_generates_successfully_without_filters(): void
    {
        $response = $this->get(route('reportes.pacientes.censo.pdf'));

        $response->assertStatus(200);
        $this->assertStringContainsString('application/pdf', $response->headers->get('Content-Type'));
    }

    public function test_reporte_pacientes_censo_pdf_generates_successfully_with_filters(): void
    {
        $response = $this->get(route('reportes.pacientes.censo.pdf', [
            'fecha_inicio' => now()->subYear()->toDateString(),
            'fecha_fin' => now()->addDay()->toDateString(),
            'id_especie' => $this->especie->id_especie,
            'sexo' => 'M',
        ]));

        $response->assertStatus(200);
        $this->assertStringContainsString('application/pdf', $response->headers->get('Content-Type'));
    }
}
