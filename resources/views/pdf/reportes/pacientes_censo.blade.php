<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Censo Poblacional de Pacientes - {{ $empresa->nombre_comercial }}</title>
    <style>
        @page {
            margin: 10mm 12mm 12mm 12mm;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 8px;
            color: #1e293b;
            line-height: 1.35;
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
        .text-emerald { color: #047857; }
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

        /* Barra de Filtros Aplicados */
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

        .kpi-blue   { border-top: 3px solid #1e3a8a; }
        .kpi-teal   { border-top: 3px solid #0d9488; }
        .kpi-purple { border-top: 3px solid #7c3aed; }
        .kpi-amber  { border-top: 3px solid #d97706; }
        .kpi-indigo { border-top: 3px solid #4338ca; }

        .kpi-label {
            font-size: 7.5px;
            font-weight: bold;
            color: #64748b;
            text-transform: uppercase;
            margin-bottom: 2px;
        }

        .kpi-value {
            font-size: 13px;
            font-weight: bold;
            color: #0f172a;
        }

        /* Tabla de Datos de Pacientes */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }

        .data-table th {
            background-color: #1e3a8a;
            color: #ffffff;
            font-size: 7.5px;
            font-weight: bold;
            text-transform: uppercase;
            padding: 4px 5px;
            border: 1px solid #1e3a8a;
            text-align: left;
        }

        .data-table td {
            font-size: 7.5px;
            padding: 3.5px 5px;
            border: 1px solid #e2e8f0;
            vertical-align: middle;
        }

        .data-table tr:nth-child(even) td {
            background-color: #f8fafc;
        }

        /* Badges */
        .badge {
            display: inline-block;
            padding: 1.5px 4px;
            border-radius: 3px;
            font-size: 7px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .badge-macho   { background-color: #e0f2fe; color: #0369a1; border: 1px solid #bae6fd; }
        .badge-hembra  { background-color: #fce7f3; color: #be185d; border: 1px solid #fbcfe8; }
        .badge-neutral { background-color: #f1f5f9; color: #475569; border: 1px solid #cbd5e1; }

        /* Resumen de Especies */
        .species-summary-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }

        .species-summary-table th {
            background-color: #f1f5f9;
            color: #334155;
            font-size: 7.5px;
            padding: 3px 6px;
            border: 1px solid #cbd5e1;
            text-align: left;
        }

        .species-summary-table td {
            font-size: 7.5px;
            padding: 3px 6px;
            border: 1px solid #e2e8f0;
        }

        /* Bloque de Firmas y Certificación */
        .signature-table {
            width: 100%;
            margin-top: 18px;
            page-break-inside: avoid;
        }

        .signature-table td {
            vertical-align: bottom;
            text-align: center;
        }

        .signature-line {
            width: 65%;
            margin: 0 auto 3px auto;
            border-bottom: 1px solid #334155;
        }

        .signature-title {
            font-size: 8px;
            font-weight: bold;
            color: #1e293b;
        }

        .signature-subtitle {
            font-size: 7.5px;
            color: #64748b;
        }

        /* Pie de Página */
        .footer-note {
            margin-top: 12px;
            padding-top: 5px;
            border-top: 1px solid #e2e8f0;
            font-size: 7.5px;
            color: #64748b;
            text-align: center;
            page-break-inside: avoid;
        }
    </style>
</head>
<body>

    <!-- CABECERA CORPORATIVA -->
    <table class="header-table">
        <tr>
            <td style="width: 55%;">
                <div class="company-name">{{ $empresa->nombre_comercial }}</div>
                <div class="company-legal">{{ $empresa->razon_social }} &bull; RNC: {{ $empresa->rnc }}</div>
                <div class="company-contact">
                    {{ $empresa->direccion }} &bull; Tel: {{ $empresa->telefono }} &bull; {{ $empresa->correo }}
                </div>
            </td>
            <td style="width: 45%;" class="report-title-container">
                <div class="report-title">Padrón y Censo de Pacientes</div>
                <div class="report-subtitle">REGISTRO POBLACIONAL DE ANIMALES Y TUTORES</div>
                <div class="report-meta">
                    Fecha de Generación: {{ now()->format('d/m/Y h:i A') }} &bull; Santo Domingo, D.N.
                </div>
            </td>
        </tr>
    </table>

    <!-- BARRA DE FILTROS APLICADOS -->
    <div class="filter-badge-bar">
        <strong>Parámetros Aplicados:</strong>
        <span class="filter-tag">
            Período Registro:
            @if($fechaInicio && $fechaFin)
                {{ \Carbon\Carbon::parse($fechaInicio)->format('d/m/Y') }} al {{ \Carbon\Carbon::parse($fechaFin)->format('d/m/Y') }}
            @elseif($fechaInicio)
                Desde {{ \Carbon\Carbon::parse($fechaInicio)->format('d/m/Y') }}
            @elseif($fechaFin)
                Hasta {{ \Carbon\Carbon::parse($fechaFin)->format('d/m/Y') }}
            @else
                Histórico Completo
            @endif
        </span>

        <span class="filter-tag">
            Especie: {{ $especieSeleccionada ? $especieSeleccionada->nombre : 'Todas las especies' }}
        </span>

        <span class="filter-tag">
            Sexo:
            @if($sexoFiltro === 'M')
                Solo Machos
            @elseif($sexoFiltro === 'H')
                Solo Hembras
            @else
                Ambos Sexos
            @endif
        </span>

        <span class="filter-tag">
            Pacientes Censados: {{ $totalPacientes }}
        </span>
    </div>

    <!-- TARJETAS DE MÉTRICAS KPI -->
    <table class="kpi-table">
        <tr>
            <td style="width: 20%; padding-right: 4px;">
                <div class="kpi-card kpi-blue">
                    <div class="kpi-label">Total Pacientes</div>
                    <div class="kpi-value text-primary">{{ $totalPacientes }}</div>
                </div>
            </td>
            <td style="width: 20%; padding-right: 4px; padding-left: 4px;">
                <div class="kpi-card kpi-teal">
                    <div class="kpi-label">Tutores / Clientes</div>
                    <div class="kpi-value" style="color: #0d9488;">{{ $totalPropietarios }}</div>
                </div>
            </td>
            <td style="width: 20%; padding-right: 4px; padding-left: 4px;">
                <div class="kpi-card kpi-purple">
                    <div class="kpi-label">Distribución Sexo</div>
                    <div class="kpi-value text-muted" style="font-size: 11px;">
                        <span style="color: #0284c7;">{{ $distribucionSexo['machos']['total'] }}M</span> /
                        <span style="color: #be185d;">{{ $distribucionSexo['hembras']['total'] }}H</span>
                    </div>
                </div>
            </td>
            <td style="width: 20%; padding-right: 4px; padding-left: 4px;">
                <div class="kpi-card kpi-amber">
                    <div class="kpi-label">Peso Promedio</div>
                    <div class="kpi-value" style="color: #d97706;">{{ $pesoPromedio > 0 ? $pesoPromedio . ' kg' : 'N/D' }}</div>
                </div>
            </td>
            <td style="width: 20%; padding-left: 4px;">
                <div class="kpi-card kpi-indigo">
                    <div class="kpi-label">Especies Censadas</div>
                    <div class="kpi-value" style="color: #4338ca;">{{ $distribucionEspecies->count() }}</div>
                </div>
            </td>
        </tr>
    </table>

    <!-- DISTRIBUCIÓN POR ESPECIE (MINI TABLA RESUMEN) -->
    @if($distribucionEspecies->count() > 0)
        <table class="species-summary-table">
            <thead>
                <tr>
                    <th colspan="{{ $distribucionEspecies->count() }}" style="background-color: #f8fafc; font-weight: bold; color: #1e3a8a;">
                        Composición Poblacional por Especie
                    </th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    @foreach($distribucionEspecies as $esp)
                        <td style="text-align: center;">
                            <strong>{{ $esp['especie'] }}</strong>: {{ $esp['total'] }} ({{ $esp['porcentaje'] }}%)
                        </td>
                    @endforeach
                </tr>
            </tbody>
        </table>
    @endif

    <!-- TABLA DE PADRÓN DE PACIENTES -->
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 3%; text-align: center;">#</th>
                <th style="width: 8%;">Expediente</th>
                <th style="width: 12%;">Nombre Paciente</th>
                <th style="width: 9%;">Especie</th>
                <th style="width: 12%;">Raza</th>
                <th style="width: 6%; text-align: center;">Sexo</th>
                <th style="width: 10%;">Edad / F. Nac</th>
                <th style="width: 6%; text-align: right;">Peso</th>
                <th style="width: 16%;">Tutor / Propietario</th>
                <th style="width: 9%;">Teléfono</th>
                <th style="width: 9%;">F. Registro</th>
            </tr>
        </thead>
        <tbody>
            @forelse($mascotas as $index => $m)
                @php
                    $edadTexto = '-';
                    if ($m->fecha_nacimiento) {
                        $nac = \Carbon\Carbon::parse($m->fecha_nacimiento);
                        $anios = (int) $nac->diffInYears(now());
                        $meses = (int) $nac->copy()->addYears($anios)->diffInMonths(now());
                        $edadTexto = $anios > 0 ? "{$anios}a {$meses}m" : "{$meses}m";
                    }
                @endphp
                <tr>
                    <td class="text-center font-bold text-muted">{{ $index + 1 }}</td>
                    <td class="font-bold text-primary">#EXP-{{ str_pad($m->id_mascota, 5, '0', STR_PAD_LEFT) }}</td>
                    <td><strong>{{ $m->nombre }}</strong></td>
                    <td>{{ $m->raza?->especie?->nombre ?? 'N/A' }}</td>
                    <td>{{ $m->raza?->nombre ?? 'Mestizo' }}</td>
                    <td class="text-center">
                        @if($m->sexo === 'M')
                            <span class="badge badge-macho">Macho</span>
                        @elseif($m->sexo === 'H')
                            <span class="badge badge-hembra">Hembra</span>
                        @else
                            <span class="badge badge-neutral">-</span>
                        @endif
                    </td>
                    <td>
                        {{ $edadTexto }}
                        @if($m->fecha_nacimiento)
                            <br><span class="text-muted" style="font-size: 6.5px;">({{ \Carbon\Carbon::parse($m->fecha_nacimiento)->format('d/m/Y') }})</span>
                        @endif
                    </td>
                    <td class="text-right">{{ $m->peso ? number_format($m->peso, 2) . ' kg' : '-' }}</td>
                    <td>
                        <strong>{{ $m->cliente?->nombre_completo ?? 'Sin tutor' }}</strong>
                        @if($m->cliente?->cedula)
                            <br><span class="text-muted" style="font-size: 6.5px;">Doc: {{ $m->cliente->cedula }}</span>
                        @endif
                    </td>
                    <td>{{ $m->cliente?->telefono ?? '-' }}</td>
                    <td>{{ $m->created_at ? $m->created_at->format('d/m/Y') : '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="11" class="text-center text-muted" style="padding: 15px;">
                        No se encontraron pacientes que cumplan con los filtros especificados.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- BLOQUE DE FIRMAS Y AVAL CLÍNICO -->
    <table class="signature-table">
        <tr>
            <td style="width: 32%;">
                <div class="signature-line"></div>
                <div class="signature-title">Responsable de Admisión y Registro</div>
                <div class="signature-subtitle">Archivo Clínico &bull; Admisiones</div>
            </td>
            <td style="width: 36%;">
                <div class="signature-line"></div>
                <div class="signature-title">Dirección Médica Veterinaria</div>
                <div class="signature-subtitle">{{ $empresa->nombre_comercial }}</div>
            </td>
            <td style="width: 32%;">
                <div class="signature-line"></div>
                <div class="signature-title">Auditoría y Control de Pacientes</div>
                <div class="signature-subtitle">Sello de Validación Oficial</div>
            </td>
        </tr>
    </table>

    <!-- PIE DE PÁGINA -->
    <div class="footer-note">
        Padrón oficial emitido por el Sistema de Gestión Clínica de {{ $empresa->nombre_comercial }}. Documento para uso administrativo, epidemiológico y de control poblacional interno.<br>
        Generado automáticamente el {{ now()->format('d/m/Y h:i:s A') }}
    </div>

</body>
</html>
