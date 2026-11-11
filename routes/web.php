<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CirugiaPdfController;
use App\Http\Controllers\ConsultaPdfController;
use App\Http\Controllers\FacturaPdfController;
use App\Http\Controllers\HospitalizacionPdfController;
use App\Http\Controllers\MascotaPdfController;
use App\Http\Controllers\RecetaPdfController;
use App\Http\Controllers\VacunacionPdfController;
use App\Http\Controllers\Reportes\CitasReporteController;
use App\Http\Controllers\Reportes\CirugiaReporteController;
use App\Http\Controllers\Reportes\HospitalizacionReporteController;
use App\Http\Controllers\Reportes\MorbilidadReporteController;
use App\Http\Controllers\Reportes\ProductividadReporteController;
use App\Http\Controllers\Reportes\VacunacionReporteController;
use App\Http\Controllers\Reportes\FacturacionReporteController;
use App\Http\Controllers\Reportes\InventarioReporteController;
use App\Http\Controllers\Reportes\PacienteReporteController;
use App\Models\Vacunacion;

Route::get('/', function () {
    return redirect()->route('filament.admin.auth.login');
});

Route::get('/consultas/{consulta}/pdf', [ConsultaPdfController::class, 'show'])
    ->middleware(['auth', 'permission:ver_consultas'])
    ->name('consultas.pdf');

Route::get('/consultas/{consulta}/receta-pdf', [RecetaPdfController::class, 'show'])
    ->middleware(['auth', 'permission:ver_recetas'])
    ->name('consultas.receta-pdf');

Route::get('/facturas/{factura}/pdf', [FacturaPdfController::class, 'show'])
    ->middleware(['auth', 'permission:imprimir_facturas'])
    ->name('facturas.pdf');

Route::get('/mascotas/{mascota}/carnet-vacunas-pdf', [MascotaPdfController::class, 'carnetVacunas'])
    ->middleware(['auth', 'permission:imprimir_carnet'])
    ->name('mascotas.carnet-vacunas-pdf');

Route::get('/mascotas/{mascota}/ficha-clinica-pdf', [MascotaPdfController::class, 'fichaClinica'])
    ->middleware(['auth', 'permission:imprimir_carnet'])
    ->name('mascotas.ficha-clinica-pdf');

/*
|--------------------------------------------------------------------------
| PROTOCOLOS Y DOCUMENTOS QUIRÚRGICOS INDIVIDUALES (PDF)
|--------------------------------------------------------------------------
*/
Route::get('/cirugias/{cirugia}/protocolo-pdf', [CirugiaPdfController::class, 'protocolo'])
    ->middleware(['auth', 'permission:ver_cirugias'])
    ->name('cirugias.protocolo-pdf');

Route::get('/cirugias/{cirugia}/consentimiento-pdf', [CirugiaPdfController::class, 'consentimiento'])
    ->middleware(['auth', 'permission:ver_cirugias'])
    ->name('cirugias.consentimiento-pdf');

/*
|--------------------------------------------------------------------------
| DOCUMENTOS HOSPITALARIOS INDIVIDUALES (PDF)
|--------------------------------------------------------------------------
*/
Route::get('/hospitalizaciones/{hospitalizacion}/hoja-ingreso-pdf', [HospitalizacionPdfController::class, 'hojaIngreso'])
    ->middleware(['auth', 'permission:ver_hospitalizaciones'])
    ->name('hospitalizaciones.hoja-ingreso-pdf');

Route::get('/hospitalizaciones/{hospitalizacion}/epicrisis-pdf', [HospitalizacionPdfController::class, 'epicrisis'])
    ->middleware(['auth', 'permission:ver_hospitalizaciones'])
    ->name('hospitalizaciones.epicrisis-pdf');

/*
|--------------------------------------------------------------------------
| DOCUMENTOS DE VACUNACIÓN INDIVIDUALES (PDF)
|--------------------------------------------------------------------------
*/
Route::get('/vacunaciones/{vacunacion}/certificado-pdf', [VacunacionPdfController::class, 'certificado'])
    ->middleware(['auth', 'permission:ver_vacunaciones'])
    ->name('vacunaciones.certificado-pdf');

/*
|--------------------------------------------------------------------------
| REPORTES CLÍNICOS Y GERENCIALES (PDF)
|--------------------------------------------------------------------------
*/
Route::get('/reportes/citas/pdf', [CitasReporteController::class, 'exportPdf'])
    ->middleware(['auth', 'permission:ver_citas'])
    ->name('reportes.citas.pdf');

Route::get('/reportes/morbilidad/pdf', [MorbilidadReporteController::class, 'exportPdf'])
    ->middleware(['auth', 'permission:ver_consultas'])
    ->name('reportes.morbilidad.pdf');

Route::get('/reportes/productividad/pdf', [ProductividadReporteController::class, 'exportPdf'])
    ->middleware(['auth', 'permission:ver_empleados'])
    ->name('reportes.productividad.pdf');

Route::get('/reportes/cirugias/pdf', [CirugiaReporteController::class, 'exportPdf'])
    ->middleware(['auth', 'permission:ver_cirugias'])
    ->name('reportes.cirugias.pdf');

Route::get('/reportes/cirugias/estadisticas/pdf', [CirugiaReporteController::class, 'estadisticasPdf'])
    ->middleware(['auth', 'permission:ver_cirugias'])
    ->name('reportes.cirugias.estadisticas.pdf');

Route::get('/reportes/hospitalizaciones/pdf', [HospitalizacionReporteController::class, 'exportPdf'])
    ->middleware(['auth', 'permission:ver_hospitalizaciones'])
    ->name('reportes.hospitalizaciones.pdf');

Route::get('/reportes/hospitalizaciones/estadisticas/pdf', [HospitalizacionReporteController::class, 'estadisticasPdf'])
    ->middleware(['auth', 'permission:ver_hospitalizaciones'])
    ->name('reportes.hospitalizaciones.estadisticas.pdf');

Route::get('/reportes/vacunaciones/pdf', [VacunacionReporteController::class, 'exportPdf'])
    ->middleware(['auth', 'permission:ver_vacunaciones'])
    ->name('reportes.vacunaciones.pdf');

Route::get('/reportes/vacunaciones/pendientes/pdf', [VacunacionReporteController::class, 'refuerzosPendientesPdf'])
    ->middleware(['auth', 'permission:ver_vacunaciones'])
    ->name('reportes.vacunaciones.pendientes.pdf');

Route::get('/reportes/facturacion/ventas/pdf', [FacturacionReporteController::class, 'exportPdf'])
    ->middleware(['auth', 'permission:ver_facturas'])
    ->name('reportes.facturacion.ventas.pdf');

Route::get('/reportes/facturacion/cuentas-por-cobrar/pdf', [FacturacionReporteController::class, 'cuentasPorCobrarPdf'])
    ->middleware(['auth', 'permission:ver_facturas'])
    ->name('reportes.facturacion.cuentas-por-cobrar.pdf');

Route::get('/reportes/facturacion/rentabilidad/pdf', [FacturacionReporteController::class, 'rentabilidadServiciosPdf'])
    ->middleware(['auth', 'permission:ver_facturas'])
    ->name('reportes.facturacion.rentabilidad.pdf');

Route::get('/reportes/inventario/stock/pdf', [InventarioReporteController::class, 'exportPdf'])
    ->middleware(['auth', 'permission:ver_productos'])
    ->name('reportes.inventario.stock.pdf');

Route::get('/reportes/inventario/stock-minimo/pdf', [InventarioReporteController::class, 'stockMinimoPdf'])
    ->middleware(['auth', 'permission:ver_productos'])
    ->name('reportes.inventario.stock-minimo.pdf');

Route::get('/reportes/inventario/vencimientos/pdf', [InventarioReporteController::class, 'vencimientosPdf'])
    ->middleware(['auth', 'permission:ver_productos'])
    ->name('reportes.inventario.vencimientos.pdf');

Route::get('/reportes/pacientes/censo/pdf', [PacienteReporteController::class, 'exportPdf'])
    ->middleware(['auth', 'permission:ver_mascotas'])
    ->name('reportes.pacientes.censo.pdf');

    Route::get('/confirmar-vacuna/{token}', function ($token) {

            $vac = Vacunacion::where('token_confirmacion', $token)->firstOrFail();

            $vac->update([
                'confirmado' => true,
                'fecha_confirmacion' => now(),
                'metodo_confirmacion' => 'web',
                'estado_vacuna' => 'confirmada'
            ]);

            return view('confirmacion-exitosa');

        })->name('confirmar.vacuna');
