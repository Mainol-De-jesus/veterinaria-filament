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
    return view('welcome');
});

Route::get('/consultas/{consulta}/pdf', [ConsultaPdfController::class, 'show'])
    ->name('consultas.pdf');

Route::get('/consultas/{consulta}/receta-pdf', [RecetaPdfController::class, 'show'])
    ->name('consultas.receta-pdf');

Route::get('/facturas/{factura}/pdf', [FacturaPdfController::class, 'show'])
    ->name('facturas.pdf');

Route::get('/mascotas/{mascota}/carnet-vacunas-pdf', [MascotaPdfController::class, 'carnetVacunas'])
    ->name('mascotas.carnet-vacunas-pdf');

Route::get('/mascotas/{mascota}/ficha-clinica-pdf', [MascotaPdfController::class, 'fichaClinica'])
    ->name('mascotas.ficha-clinica-pdf');

/*
|--------------------------------------------------------------------------
| PROTOCOLOS Y DOCUMENTOS QUIRÚRGICOS INDIVIDUALES (PDF)
|--------------------------------------------------------------------------
*/
Route::get('/cirugias/{cirugia}/protocolo-pdf', [CirugiaPdfController::class, 'protocolo'])
    ->name('cirugias.protocolo-pdf');

Route::get('/cirugias/{cirugia}/consentimiento-pdf', [CirugiaPdfController::class, 'consentimiento'])
    ->name('cirugias.consentimiento-pdf');

/*
|--------------------------------------------------------------------------
| DOCUMENTOS HOSPITALARIOS INDIVIDUALES (PDF)
|--------------------------------------------------------------------------
*/
Route::get('/hospitalizaciones/{hospitalizacion}/hoja-ingreso-pdf', [HospitalizacionPdfController::class, 'hojaIngreso'])
    ->name('hospitalizaciones.hoja-ingreso-pdf');

Route::get('/hospitalizaciones/{hospitalizacion}/epicrisis-pdf', [HospitalizacionPdfController::class, 'epicrisis'])
    ->name('hospitalizaciones.epicrisis-pdf');

/*
|--------------------------------------------------------------------------
| DOCUMENTOS DE VACUNACIÓN INDIVIDUALES (PDF)
|--------------------------------------------------------------------------
*/
Route::get('/vacunaciones/{vacunacion}/certificado-pdf', [VacunacionPdfController::class, 'certificado'])
    ->name('vacunaciones.certificado-pdf');

/*
|--------------------------------------------------------------------------
| REPORTES CLÍNICOS Y GERENCIALES (PDF)
|--------------------------------------------------------------------------
*/
Route::get('/reportes/citas/pdf', [CitasReporteController::class, 'exportPdf'])
    ->name('reportes.citas.pdf');

Route::get('/reportes/morbilidad/pdf', [MorbilidadReporteController::class, 'exportPdf'])
    ->name('reportes.morbilidad.pdf');

Route::get('/reportes/productividad/pdf', [ProductividadReporteController::class, 'exportPdf'])
    ->name('reportes.productividad.pdf');

Route::get('/reportes/cirugias/pdf', [CirugiaReporteController::class, 'exportPdf'])
    ->name('reportes.cirugias.pdf');

Route::get('/reportes/cirugias/estadisticas/pdf', [CirugiaReporteController::class, 'estadisticasPdf'])
    ->name('reportes.cirugias.estadisticas.pdf');

Route::get('/reportes/hospitalizaciones/pdf', [HospitalizacionReporteController::class, 'exportPdf'])
    ->name('reportes.hospitalizaciones.pdf');

Route::get('/reportes/hospitalizaciones/estadisticas/pdf', [HospitalizacionReporteController::class, 'estadisticasPdf'])
    ->name('reportes.hospitalizaciones.estadisticas.pdf');

Route::get('/reportes/vacunaciones/pdf', [VacunacionReporteController::class, 'exportPdf'])
    ->name('reportes.vacunaciones.pdf');

Route::get('/reportes/vacunaciones/pendientes/pdf', [VacunacionReporteController::class, 'refuerzosPendientesPdf'])
    ->name('reportes.vacunaciones.pendientes.pdf');

Route::get('/reportes/facturacion/ventas/pdf', [FacturacionReporteController::class, 'exportPdf'])
    ->name('reportes.facturacion.ventas.pdf');

Route::get('/reportes/facturacion/cuentas-por-cobrar/pdf', [FacturacionReporteController::class, 'cuentasPorCobrarPdf'])
    ->name('reportes.facturacion.cuentas-por-cobrar.pdf');

Route::get('/reportes/facturacion/rentabilidad/pdf', [FacturacionReporteController::class, 'rentabilidadServiciosPdf'])
    ->name('reportes.facturacion.rentabilidad.pdf');

Route::get('/reportes/inventario/stock/pdf', [InventarioReporteController::class, 'exportPdf'])
    ->name('reportes.inventario.stock.pdf');

Route::get('/reportes/inventario/stock-minimo/pdf', [InventarioReporteController::class, 'stockMinimoPdf'])
    ->name('reportes.inventario.stock-minimo.pdf');

Route::get('/reportes/inventario/vencimientos/pdf', [InventarioReporteController::class, 'vencimientosPdf'])
    ->name('reportes.inventario.vencimientos.pdf');

Route::get('/reportes/pacientes/censo/pdf', [PacienteReporteController::class, 'exportPdf'])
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

