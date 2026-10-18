<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de Quirófano y Cirugías - {{ $empresa->nombre_comercial }}</title>
    <style>
        @page {
            margin: 10mm 12mm 12mm 12mm;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 8.5px;
            color: #1e293b;
            line-height: 1.4;
            background-color: #ffffff;
            margin: 0;
            padding: 0;
        }

        /* Utilidades */
        .w-100 { width: 100%; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .text-left { text-align: left; }
        .font-bold { font-weight: bold; }
        .text-muted { color: #64748b; }
        .text-primary { color: #1e3a8a; }
        .uppercase { text-transform: uppercase; }

        /* Cabecera Principal */
        .header-table {
            width: 100%;
            border-bottom: 2px solid #1e3a8a;
            padding-bottom: 8px;
            margin-bottom: 8px;
        }

        .header-table td {
            vertical-align: middle;
        }

        .company-name {
            font-size: 16px;
            font-weight: bold;
            color: #1e3a8a;
            margin-bottom: 2px;
        }

        .company-legal {
            font-size: 8.5px;
            color: #475569;
        }

        .company-contact {
            font-size: 8px;
            color: #64748b;
            margin-top: 2px;
        }

        .report-title-container {
            text-align: right;
        }

        .report-title {
            font-size: 13px;
            font-weight: bold;
            color: #0f172a;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        .report-subtitle {
            font-size: 9px;
            color: #1e3a8a;
            font-weight: bold;
            margin-top: 2px;
        }

        .report-meta {
            font-size: 8px;
            color: #64748b;
            margin-top: 2px;
        }

        /* Banner de Filtros Aplicados */
        .filter-badge-bar {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 4px;
            padding: 5px 8px;
            margin-bottom: 8px;
            font-size: 8px;
        }

        .filter-tag {
            display: inline-block;
            background-color: #e2e8f0;
            color: #334155;
            padding: 2px 6px;
            border-radius: 3px;
            font-weight: bold;
            margin-right: 8px;
        }

        /* Tarjetas de Métricas KPI */
        .kpi-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }

        .kpi-card {
            border: 1px solid #cbd5e1;
            border-radius: 4px;
            padding: 5px 6px;
            text-align: center;
            background-color: #ffffff;
        }

        .kpi-primary { border-top: 3px solid #1e3a8a; }
        .kpi-success { border-top: 3px solid #16a34a; }
        .kpi-info    { border-top: 3px solid #0284c7; }
        .kpi-warning { border-top: 3px solid #d97706; }
        .kpi-purple  { border-top: 3px solid #7c3aed; }

        .kpi-label {
            font-size: 7.5px;
            font-weight: bold;
            color: #64748b;
            text-transform: uppercase;
            margin-bottom: 2px;
        }

        .kpi-value {
            font-size: 12px;
            font-weight: bold;
            color: #0f172a;
        }

        .kpi-sub {
            font-size: 7px;
            color: #64748b;
        }

        /* Tablas de Contenido */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
            font-size: 7.5px;
        }

        .data-table th {
            background-color: #1e3a8a;
            color: #ffffff;
            font-weight: bold;
            text-align: left;
            padding: 5px 6px;
            font-size: 7.5px;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            border: 1px solid #1e3a8a;
        }

        .data-table td {
            border: 1px solid #e2e8f0;
            padding: 4px 6px;
            color: #1e293b;
            vertical-align: middle;
        }

        .data-table tr:nth-child(even) td {
            background-color: #f8fafc;
        }

        /* Badges de Estado */
        .badge {
            display: inline-block;
            padding: 2px 5px;
            border-radius: 3px;
            font-size: 7px;
            font-weight: bold;
            text-transform: uppercase;
            text-align: center;
        }

        .badge-finalizada { background-color: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
        .badge-en_proceso { background-color: #e0f2fe; color: #0369a1; border: 1px solid #bae6fd; }
        .badge-programada { background-color: #fef3c7; color: #92400e; border: 1px solid #fde68a; }
        .badge-cancelada  { background-color: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }

        .section-header {
            font-size: 8.5px;
            font-weight: bold;
            color: #1e3a8a;
            text-transform: uppercase;
            margin-bottom: 4px;
            border-bottom: 1px solid #cbd5e1;
            padding-bottom: 2px;
        }

        /* Pie */
        .footer-table {
            width: 100%;
            border-top: 1px solid #cbd5e1;
            margin-top: 8px;
            padding-top: 4px;
            font-size: 7px;
            color: #64748b;
        }
    </style>
</head>
<body>

    {{-- ================= ENCABEZADO INSTITUCIONAL ================= --}}
    <table class="header-table">
        <tr>
            <td style="width: 55%;">
                <div class="company-name">{{ $empresa->nombre_comercial }}</div>
                <div class="company-legal">
                    {{ $empresa->razon_social }} &bull; RNC: <strong>{{ $empresa->rnc }}</strong>
                    @if($empresa->registro_mercantil) &bull; RM: <strong>{{ $empresa->registro_mercantil }}</strong> @endif
                </div>
                <div class="company-contact">
                    {{ $empresa->direccion }}@if($empresa->sector), {{ $empresa->sector }}@endif, {{ $empresa->ciudad }}<br>
                    Tel: <strong>{{ $empresa->telefono }}</strong>
                    @if($empresa->celular_whatsapp) &bull; Emergencias: <strong>{{ $empresa->celular_whatsapp }}</strong> @endif
                    &bull; Correo: <strong>{{ $empresa->correo }}</strong>
                </div>
            </td>
            <td style="width: 45%;" class="report-title-container">
                <div class="report-title">Libro de Quirófano e Intervenciones</div>
                <div class="report-subtitle">
                    Período: {{ \Carbon\Carbon::parse($fechaInicio)->format('d/m/Y') }} al {{ \Carbon\Carbon::parse($fechaFin)->format('d/m/Y') }}
                </div>
                <div class="report-meta">
                    Emisión: {{ now()->format('d/m/Y h:i A') }} &bull; Unidad Quirúrgica Veterinaria
                </div>
            </td>
        </tr>
    </table>

    {{-- ================= FILTROS APLICADOS ================= --}}
    <div class="filter-badge-bar">
        <strong>Filtros aplicados:</strong>
        <span class="filter-tag">Rango: {{ \Carbon\Carbon::parse($fechaInicio)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($fechaFin)->format('d/m/Y') }}</span>
        <span class="filter-tag">Cirujano: {{ $cirujanoFiltro ? $cirujanoFiltro->nombre_completo : 'Todos los Cirujanos' }}</span>
        <span class="filter-tag">Estado: {{ !empty($estado) ? ucfirst(str_replace('_', ' ', $estado)) : 'Todos los Estados' }}</span>
        <span class="filter-tag" style="background-color: #eff6ff; color: #1e40af;">Total Cirugías: {{ $totalCirugias }}</span>
    </div>

    {{-- ================= TARJETAS KPI ================= --}}
    <table class="kpi-table">
        <tr>
            <td style="width: 20%; padding-right: 3px;">
                <div class="kpi-card kpi-primary">
                    <div class="kpi-label">Total Quirúrgico</div>
                    <div class="kpi-value">{{ $totalCirugias }}</div>
                    <div class="kpi-sub">Intervenciones</div>
                </div>
            </td>
            <td style="width: 20%; padding-left: 2px; padding-right: 2px;">
                <div class="kpi-card kpi-success">
                    <div class="kpi-label">Finalizadas</div>
                    <div class="kpi-value" style="color: #166534;">{{ $finalizadas }}</div>
                    <div class="kpi-sub">{{ $tasaExito }}% tasa de éxito</div>
                </div>
            </td>
            <td style="width: 20%; padding-left: 2px; padding-right: 2px;">
                <div class="kpi-card kpi-info">
                    <div class="kpi-label">En Proceso / Prog.</div>
                    <div class="kpi-value" style="color: #0369a1;">{{ $enProceso + $programadas }}</div>
                    <div class="kpi-sub">{{ $enProceso }} en curso, {{ $programadas }} prog.</div>
                </div>
            </td>
            <td style="width: 20%; padding-left: 2px; padding-right: 2px;">
                <div class="kpi-card kpi-warning">
                    <div class="kpi-label">Tiempo Quirúrgico</div>
                    <div class="kpi-value" style="color: #92400e;">{{ $duracionPromedio }} <span style="font-size: 7px;">min</span></div>
                    <div class="kpi-sub">Total: {{ round($tiempoTotalMinutos / 60, 1) }} hrs</div>
                </div>
            </td>
            <td style="width: 20%; padding-left: 3px;">
                <div class="kpi-card kpi-purple">
                    <div class="kpi-label">Total Facturado</div>
                    <div class="kpi-value" style="color: #6b21a8; font-size: 11px;">
                        {{ $empresa->moneda_simbolo ?? 'RD$' }} {{ number_format($totalCosto, 2) }}
                    </div>
                    <div class="kpi-sub">Costo de intervenciones</div>
                </div>
            </td>
        </tr>
    </table>

    {{-- ================= TABLA DETALLADA DE CIRUGÍAS ================= --}}
    <div class="section-header">Registro General de Intervenciones Quirúrgicas</div>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 6%;"># Folio</th>
                <th style="width: 12%;">Fecha y Hora</th>
                <th style="width: 16%;">Paciente (Especie/Raza)</th>
                <th style="width: 17%;">Propietario / Contacto</th>
                <th style="width: 15%;">Cirujano Principal</th>
                <th style="width: 14%;">Procedimiento</th>
                <th style="width: 7%; text-align: center;">Duración</th>
                <th style="width: 8%; text-align: right;">Costo</th>
                <th style="width: 5%; text-align: center;">Estado</th>
            </tr>
        </thead>
        <tbody>
            @forelse($cirugias as $c)
                <tr>
                    <td class="font-bold text-center">#QX-{{ str_pad($c->id_cirugia, 4, '0', STR_PAD_LEFT) }}</td>
                    <td>
                        <strong>{{ $c->fecha_cirugia?->format('d/m/Y') ?? 'N/D' }}</strong><br>
                        <span class="text-muted">{{ $c->fecha_cirugia?->format('h:i A') }}</span>
                    </td>
                    <td>
                        <strong style="color: #1e3a8a;">{{ $c->mascota?->nombre ?? 'N/D' }}</strong><br>
                        <span class="text-muted">
                            {{ $c->mascota?->raza?->especie?->nombre ?? 'N/D' }} &bull; {{ $c->mascota?->raza?->nombre ?? 'Mestizo' }}
                            @if($c->mascota?->peso) ({{ $c->mascota->peso }} kg) @endif
                        </span>
                    </td>
                    <td>
                        <strong>{{ $c->mascota?->cliente?->nombre_completo ?? 'N/D' }}</strong><br>
                        <span class="text-muted">Tel: {{ $c->mascota?->cliente?->telefono ?? 'N/D' }}</span>
                    </td>
                    <td>
                        <strong>Dr(a). {{ $c->cirujano?->nombre_completo ?? 'Sin asignar' }}</strong><br>
                        <span class="text-muted" style="font-size: 7px;">{{ $c->cirujano?->puesto?->nombre ?? 'Cirujano' }}</span>
                    </td>
                    <td>
                        <strong>{{ $c->tipo_cirugia }}</strong><br>
                        <span class="text-muted" style="font-size: 7px;">Anestesia: {{ $c->anestesia_utilizada ?: 'General' }}</span>
                    </td>
                    <td class="text-center">{{ $c->duracion_minutos ? $c->duracion_minutos . ' min' : '--' }}</td>
                    <td class="text-right font-bold">
                        {{ $c->costo ? number_format($c->costo, 2) : '0.00' }}
                    </td>
                    <td class="text-center">
                        <span class="badge badge-{{ $c->estado }}">
                            {{ str_replace('_', ' ', $c->estado) }}
                        </span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="text-center" style="padding: 12px; color: #64748b;">
                        <em>No se registraron cirugías en el rango de fechas y filtros seleccionados.</em>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- ================= RESUMEN POR CIRUJANO ================= --}}
    @if($resumenCirujanos->count() > 0 && empty($idEmpleado))
        <div class="section-header">Actividad y Productividad Quirúrgica por Profesional</div>
        <table class="data-table" style="width: 75%; margin-bottom: 8px;">
            <thead>
                <tr>
                    <th style="width: 35%;">Cirujano Veterinario</th>
                    <th style="width: 25%;">Especialidad / Puesto</th>
                    <th style="width: 10%; text-align: center;">Total Cirugías</th>
                    <th style="width: 10%; text-align: center;">Finalizadas</th>
                    <th style="width: 10%; text-align: center;">Duración Prom.</th>
                    <th style="width: 10%; text-align: right;">Costo Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($resumenCirujanos as $cir)
                    <tr>
                        <td><strong>{{ $cir['nombre'] }}</strong></td>
                        <td class="text-muted">{{ $cir['puesto'] }}</td>
                        <td class="text-center font-bold">{{ $cir['total'] }}</td>
                        <td class="text-center" style="color: #166534; font-weight: bold;">{{ $cir['finalizadas'] }}</td>
                        <td class="text-center">{{ $cir['duracion_promedio'] }} min</td>
                        <td class="text-right font-bold">{{ number_format($cir['total_costo'], 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    {{-- ================= PIE DE PÁGINA ================= --}}
    <table class="footer-table">
        <tr>
            <td style="width: 60%;">
                <strong>{{ $empresa->nombre_comercial }}</strong> &bull; {{ $empresa->eslogan }}<br>
                {{ $empresa->horario_atencion }} &bull; Libro oficial de quirófano para fines asistenciales y contables.
            </td>
            <td style="width: 40%; text-align: right;">
                Jefatura de Quirófano: ___________________________ &bull; Firma y Sello
            </td>
        </tr>
    </table>

</body>
</html>
