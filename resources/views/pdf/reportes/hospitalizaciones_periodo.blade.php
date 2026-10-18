<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Censo de Hospitalización y Ocupación - {{ $empresa->nombre_comercial }}</title>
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

        /* Banner de Filtros */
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

        /* Tarjetas KPI */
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
        .kpi-warning { border-top: 3px solid #d97706; }
        .kpi-success { border-top: 3px solid #16a34a; }
        .kpi-info    { border-top: 3px solid #0284c7; }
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

        /* Tablas */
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

        /* Badges */
        .badge {
            display: inline-block;
            padding: 2px 5px;
            border-radius: 3px;
            font-size: 7px;
            font-weight: bold;
            text-transform: uppercase;
            text-align: center;
        }

        .badge-activa    { background-color: #fef3c7; color: #92400e; border: 1px solid #fde68a; }
        .badge-alta      { background-color: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
        .badge-fallecido { background-color: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }
        .badge-cancelada { background-color: #f1f5f9; color: #475569; border: 1px solid #cbd5e1; }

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
                    Tel: <strong>{{ $empresa->telefono }}</strong> &bull; Correo: <strong>{{ $empresa->correo }}</strong>
                </div>
            </td>
            <td style="width: 45%;" class="report-title-container">
                <div class="report-title">Censo y Ocupación Hospitalaria</div>
                <div class="report-subtitle">
                    Período: {{ \Carbon\Carbon::parse($fechaInicio)->format('d/m/Y') }} al {{ \Carbon\Carbon::parse($fechaFin)->format('d/m/Y') }}
                </div>
                <div class="report-meta">
                    Emisión: {{ now()->format('d/m/Y h:i A') }} &bull; Unidad de Hospitalización
                </div>
            </td>
        </tr>
    </table>

    {{-- ================= FILTROS APLICADOS ================= --}}
    <div class="filter-badge-bar">
        <strong>Filtros aplicados:</strong>
        <span class="filter-tag">Rango: {{ \Carbon\Carbon::parse($fechaInicio)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($fechaFin)->format('d/m/Y') }}</span>
        <span class="filter-tag">Sala: {{ !empty($sala) ? $sala : 'Todas las Salas' }}</span>
        <span class="filter-tag">Estado: {{ !empty($estado) ? ucfirst($estado) : 'Todos los Estados' }}</span>
        <span class="filter-tag" style="background-color: #eff6ff; color: #1e40af;">Total Registros: {{ $totalHospitalizaciones }}</span>
    </div>

    {{-- ================= TARJETAS KPI ================= --}}
    <table class="kpi-table">
        <tr>
            <td style="width: 20%; padding-right: 3px;">
                <div class="kpi-card kpi-primary">
                    <div class="kpi-label">Total Internamientos</div>
                    <div class="kpi-value">{{ $totalHospitalizaciones }}</div>
                    <div class="kpi-sub">Admisiones en período</div>
                </div>
            </td>
            <td style="width: 20%; padding-left: 2px; padding-right: 2px;">
                <div class="kpi-card kpi-warning">
                    <div class="kpi-label">Activos en Sala</div>
                    <div class="kpi-value" style="color: #92400e;">{{ $activas }}</div>
                    <div class="kpi-sub">En tratamiento actual</div>
                </div>
            </td>
            <td style="width: 20%; padding-left: 2px; padding-right: 2px;">
                <div class="kpi-card kpi-success">
                    <div class="kpi-label">Altas Médicas</div>
                    <div class="kpi-value" style="color: #166534;">{{ $altas }}</div>
                    <div class="kpi-sub">{{ $totalHospitalizaciones > 0 ? round(($altas / $totalHospitalizaciones) * 100, 1) : 0 }}% tasa egreso</div>
                </div>
            </td>
            <td style="width: 20%; padding-left: 2px; padding-right: 2px;">
                <div class="kpi-card kpi-info">
                    <div class="kpi-label">Estancia Promedio</div>
                    <div class="kpi-value" style="color: #0369a1;">{{ $promedioDias }} <span style="font-size: 7px;">días</span></div>
                    <div class="kpi-sub">Total días/cama: {{ $diasTotales }}</div>
                </div>
            </td>
            <td style="width: 20%; padding-left: 3px;">
                <div class="kpi-card kpi-purple">
                    <div class="kpi-label">Total Facturado</div>
                    <div class="kpi-value" style="color: #6b21a8; font-size: 11px;">
                        {{ $empresa->moneda_simbolo ?? 'RD$' }} {{ number_format($totalFacturado, 2) }}
                    </div>
                    <div class="kpi-sub">Costo de internación</div>
                </div>
            </td>
        </tr>
    </table>

    {{-- ================= TABLA DETALLADA ================= --}}
    <div class="section-header">Registro General de Pacientes Hospitalizados</div>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 7%;"># Folio</th>
                <th style="width: 12%;">Ingreso</th>
                <th style="width: 12%;">Alta</th>
                <th style="width: 16%;">Paciente (Especie / Raza)</th>
                <th style="width: 16%;">Propietario / Teléfono</th>
                <th style="width: 12%;">Ubicación</th>
                <th style="width: 11%;">Tipo Internación</th>
                <th style="width: 5%; text-align: center;">Días</th>
                <th style="width: 9%; text-align: right;">Costo</th>
                <th style="width: 6%; text-align: center;">Estado</th>
            </tr>
        </thead>
        <tbody>
            @forelse($hospitalizaciones as $h)
                <tr>
                    <td class="font-bold text-center">#HOSP-{{ str_pad($h->id_hospitalizacion, 4, '0', STR_PAD_LEFT) }}</td>
                    <td>{{ \Carbon\Carbon::parse($h->fecha_ingreso)->format('d/m/Y h:i A') }}</td>
                    <td>
                        @if($h->fecha_alta)
                            {{ \Carbon\Carbon::parse($h->fecha_alta)->format('d/m/Y h:i A') }}
                        @else
                            <span class="text-muted"><em>En sala</em></span>
                        @endif
                    </td>
                    <td>
                        <strong style="color: #1e3a8a;">{{ $h->mascota?->nombre ?? 'N/D' }}</strong><br>
                        <span class="text-muted">
                            {{ $h->mascota?->raza?->especie?->nombre ?? 'N/D' }} &bull; {{ $h->mascota?->raza?->nombre ?? 'Mestizo' }}
                        </span>
                    </td>
                    <td>
                        <strong>{{ $h->cliente?->nombre_completo ?? ($h->mascota?->cliente?->nombre_completo ?? 'N/D') }}</strong><br>
                        <span class="text-muted">Tel: {{ $h->cliente?->telefono ?? ($h->mascota?->cliente?->telefono ?? 'N/D') }}</span>
                    </td>
                    <td>
                        <strong>{{ $h->sala ?: 'General' }}</strong><br>
                        <span class="text-muted">Jaula: {{ $h->jaula ?: 'Asignada' }}</span>
                    </td>
                    <td>{{ ucfirst(str_replace('_', ' ', $h->tipo)) }}</td>
                    <td class="text-center font-bold">{{ $h->dias_calculados }}</td>
                    <td class="text-right font-bold">
                        {{ number_format($h->costo_final ?? $h->costo_estimado ?? 0, 2) }}
                    </td>
                    <td class="text-center">
                        <span class="badge badge-{{ $h->estado }}">
                            {{ $h->estado }}
                        </span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="10" class="text-center" style="padding: 12px; color: #64748b;">
                        <em>No se registraron hospitalizaciones para el rango y filtros seleccionados.</em>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- ================= RESUMEN POR SALA ================= --}}
    @if($resumenSalas->count() > 0 && empty($sala))
        <div class="section-header">Ocupación y Estancia Promedio por Sala / Área</div>
        <table class="data-table" style="width: 70%; margin-bottom: 8px;">
            <thead>
                <tr>
                    <th style="width: 35%;">Sala / Área Hospitalaria</th>
                    <th style="width: 15%; text-align: center;">Total Pacientes</th>
                    <th style="width: 15%; text-align: center;">Activos</th>
                    <th style="width: 15%; text-align: center;">Altas</th>
                    <th style="width: 20%; text-align: center;">Estancia Promedio</th>
                </tr>
            </thead>
            <tbody>
                @foreach($resumenSalas as $r)
                    <tr>
                        <td><strong>{{ $r['sala'] }}</strong></td>
                        <td class="text-center font-bold">{{ $r['total'] }}</td>
                        <td class="text-center font-bold" style="color: #92400e;">{{ $r['activas'] }}</td>
                        <td class="text-center font-bold" style="color: #166534;">{{ $r['altas'] }}</td>
                        <td class="text-center">{{ $r['promedio_dias'] }} días</td>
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
                {{ $empresa->horario_atencion }} &bull; Censo hospitalario oficial para control clínico y administrativo.
            </td>
            <td style="width: 40%; text-align: right;">
                Supervisión Hospitalaria: ___________________________ &bull; Firma y Sello
            </td>
        </tr>
    </table>

</body>
</html>
