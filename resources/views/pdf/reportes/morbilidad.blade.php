<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Informe Epidemiológico y Morbilidad - {{ $empresa->nombre_comercial }}</title>
    <style>
        @page {
            margin: 12mm 15mm 15mm 15mm;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 9px;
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
            margin-bottom: 10px;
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
            margin-bottom: 10px;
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
            margin-bottom: 12px;
        }

        .kpi-card {
            border: 1px solid #cbd5e1;
            border-radius: 4px;
            padding: 6px 8px;
            text-align: center;
            background-color: #ffffff;
        }

        .kpi-primary { border-top: 3px solid #1e3a8a; }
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
            font-size: 13px;
            font-weight: bold;
            color: #0f172a;
        }

        .kpi-sub {
            font-size: 7.5px;
            color: #64748b;
        }

        /* Secciones */
        .section-header {
            font-size: 9.5px;
            font-weight: bold;
            color: #1e3a8a;
            text-transform: uppercase;
            margin-top: 8px;
            margin-bottom: 5px;
            border-bottom: 1.5px solid #cbd5e1;
            padding-bottom: 3px;
        }

        /* Tablas de Contenido */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
            font-size: 8.5px;
        }

        .data-table th {
            background-color: #1e3a8a;
            color: #ffffff;
            font-weight: bold;
            text-align: left;
            padding: 5px 6px;
            font-size: 8px;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            border: 1px solid #1e3a8a;
        }

        .data-table td {
            border: 1px solid #e2e8f0;
            padding: 5px 6px;
            color: #1e293b;
            vertical-align: middle;
        }

        .data-table tr:nth-child(even) td {
            background-color: #f8fafc;
        }

        /* Barra de Progreso CSS */
        .progress-bar-container {
            width: 80px;
            background-color: #e2e8f0;
            border-radius: 3px;
            height: 6px;
            display: inline-block;
            vertical-align: middle;
            margin-right: 5px;
        }

        .progress-bar-fill {
            background-color: #1e3a8a;
            height: 6px;
            border-radius: 3px;
        }

        /* Tablas 2 Columnas */
        .two-col-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }

        .two-col-table td {
            vertical-align: top;
            padding: 0;
        }

        /* Pie y Firmas */
        .signatures-table {
            width: 100%;
            margin-top: 25px;
            border-collapse: collapse;
        }

        .signature-box {
            width: 45%;
            text-align: center;
            vertical-align: top;
        }

        .signature-line {
            border-top: 1px solid #475569;
            width: 75%;
            margin: 0 auto 5px auto;
        }

        .signature-name {
            font-size: 8.5px;
            font-weight: bold;
            color: #0f172a;
        }

        .signature-role {
            font-size: 7.5px;
            color: #64748b;
        }

        .footer-table {
            width: 100%;
            border-top: 1px solid #cbd5e1;
            margin-top: 15px;
            padding-top: 5px;
            font-size: 7.5px;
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
                    @if($empresa->celular_whatsapp) &bull; WhatsApp: <strong>{{ $empresa->celular_whatsapp }}</strong> @endif
                    &bull; Correo: <strong>{{ $empresa->correo }}</strong>
                </div>
            </td>
            <td style="width: 45%;" class="report-title-container">
                <div class="report-title">Informe de Morbilidad y Epidemiología</div>
                <div class="report-subtitle">
                    Período: {{ \Carbon\Carbon::parse($fechaInicio)->format('d/m/Y') }} al {{ \Carbon\Carbon::parse($fechaFin)->format('d/m/Y') }}
                </div>
                <div class="report-meta">
                    Emisión: {{ now()->format('d/m/Y h:i A') }} &bull; Departamento Médico
                </div>
            </td>
        </tr>
    </table>

    {{-- ================= FILTROS APLICADOS ================= --}}
    <div class="filter-badge-bar">
        <strong>Filtros aplicados:</strong>
        <span class="filter-tag">Período: {{ \Carbon\Carbon::parse($fechaInicio)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($fechaFin)->format('d/m/Y') }}</span>
        <span class="filter-tag">Especie: {{ $especieFiltro ? $especieFiltro->nombre : 'Todas las Especies' }}</span>
        <span class="filter-tag" style="background-color: #eff6ff; color: #1e40af;">Total Evaluaciones: {{ $totalConsultas }}</span>
    </div>

    {{-- ================= TARJETAS KPI ================= --}}
    <table class="kpi-table">
        <tr>
            <td style="width: 25%; padding-right: 4px;">
                <div class="kpi-card kpi-primary">
                    <div class="kpi-label">Consultas Clínicas</div>
                    <div class="kpi-value">{{ $totalConsultas }}</div>
                    <div class="kpi-sub">Atenciones en período</div>
                </div>
            </td>
            <td style="width: 25%; padding-left: 2px; padding-right: 2px;">
                <div class="kpi-card kpi-success">
                    <div class="kpi-label">Pacientes Únicos</div>
                    <div class="kpi-value" style="color: #166534;">{{ $pacientesUnicos }}</div>
                    <div class="kpi-sub">Mascotas atendidas</div>
                </div>
            </td>
            <td style="width: 25%; padding-left: 2px; padding-right: 2px;">
                <div class="kpi-card kpi-info">
                    <div class="kpi-label">Peso Promedio</div>
                    <div class="kpi-value" style="color: #0369a1;">{{ $pesoPromedio }} <span style="font-size: 8px;">kg</span></div>
                    <div class="kpi-sub">Triaje de pacientes</div>
                </div>
            </td>
            <td style="width: 25%; padding-left: 4px;">
                <div class="kpi-card kpi-purple">
                    <div class="kpi-label">Temp. Promedio</div>
                    <div class="kpi-value" style="color: #6b21a8;">{{ $temperaturaPromedio }} <span style="font-size: 8px;">°C</span></div>
                    <div class="kpi-sub">Constante fisiológica</div>
                </div>
            </td>
        </tr>
    </table>

    {{-- ================= RANKING DE DIAGNÓSTICOS DEFINITIVOS ================= --}}
    <div class="section-header">1. Ranking de Diagnósticos Clínicos Definitivos Frecuentes</div>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 8%; text-align: center;">Posición</th>
                <th style="width: 54%;">Diagnóstico Médico Definitivo</th>
                <th style="width: 14%; text-align: center;">Casos Registrados</th>
                <th style="width: 24%; text-align: center;">Prevalencia Relativa</th>
            </tr>
        </thead>
        <tbody>
            @forelse($diagnosticosDefinitivos as $index => $item)
                <tr>
                    <td class="text-center font-bold" style="color: #1e3a8a;">#{{ $index + 1 }}</td>
                    <td>
                        <strong>{{ $item['diagnostico'] }}</strong>
                    </td>
                    <td class="text-center font-bold">{{ $item['casos'] }}</td>
                    <td class="text-center">
                        <div class="progress-bar-container">
                            <div class="progress-bar-fill" style="width: {{ min(100, $item['porcentaje']) }}%;"></div>
                        </div>
                        <span class="font-bold">{{ $item['porcentaje'] }}%</span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center" style="padding: 12px; color: #64748b;">
                        <em>No se registraron diagnósticos definitivos en las consultas dentro del rango seleccionado.</em>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- ================= DIAGNÓSTICOS PRESUNTIVOS Y MOTIVOS DE ATENCIÓN ================= --}}
    @if($diagnosticosPresuntivos->count() > 0)
        <div class="section-header">2. Cuadros Presuntivos y Motivos Principales de Consulta</div>
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 8%; text-align: center;">#</th>
                    <th style="width: 62%;">Impresión Diagnóstica Presuntiva</th>
                    <th style="width: 15%; text-align: center;">Frecuencia</th>
                    <th style="width: 15%; text-align: center;">Proporción</th>
                </tr>
            </thead>
            <tbody>
                @foreach($diagnosticosPresuntivos->take(8) as $index => $item)
                    <tr>
                        <td class="text-center font-bold text-muted">{{ $index + 1 }}</td>
                        <td>{{ $item['diagnostico'] }}</td>
                        <td class="text-center font-bold">{{ $item['casos'] }}</td>
                        <td class="text-center">{{ $item['porcentaje'] }}%</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    {{-- ================= DISTRIBUCIÓN POR ESPECIE Y SEXO ================= --}}
    <div class="section-header">3. Demografía de Pacientes Atendidos</div>
    <table class="two-col-table">
        <tr>
            <td style="width: 49%; padding-right: 6px;">
                <div style="font-weight: bold; color: #334155; margin-bottom: 4px; font-size: 8px; text-transform: uppercase;">
                    Distribución por Especie:
                </div>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th style="width: 50%;">Especie</th>
                            <th style="width: 25%; text-align: center;">Total</th>
                            <th style="width: 25%; text-align: center;">%</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($distribucionEspecies as $esp)
                            <tr>
                                <td><strong>{{ $esp['especie'] }}</strong></td>
                                <td class="text-center font-bold">{{ $esp['total'] }}</td>
                                <td class="text-center">{{ $esp['porcentaje'] }}%</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </td>
            <td style="width: 49%; padding-left: 6px;">
                <div style="font-weight: bold; color: #334155; margin-bottom: 4px; font-size: 8px; text-transform: uppercase;">
                    Distribución por Sexo del Paciente:
                </div>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th style="width: 50%;">Sexo</th>
                            <th style="width: 25%; text-align: center;">Total</th>
                            <th style="width: 25%; text-align: center;">%</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($distribucionSexo as $s)
                            <tr>
                                <td><strong>{{ $s['sexo'] }}</strong></td>
                                <td class="text-center font-bold">{{ $s['total'] }}</td>
                                <td class="text-center">{{ $s['porcentaje'] }}%</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </td>
        </tr>
    </table>

    {{-- ================= FIRMAS ================= --}}
    <table class="signatures-table">
        <tr>
            <td class="signature-box">
                <div class="signature-line"></div>
                <div class="signature-name">Dirección Médica Veterinaria</div>
                <div class="signature-role">Responsable Epidemiológico y Control Clínico</div>
                <div class="signature-role">{{ $empresa->nombre_comercial }}</div>
            </td>
            <td style="width: 10%;"></td>
            <td class="signature-box">
                <div class="signature-line"></div>
                <div class="signature-name">Supervisión y Auditoría Hospitalaria</div>
                <div class="signature-role">Gestión de Calidad en Salud Animal</div>
                <div class="signature-role">RNC: {{ $empresa->rnc }}</div>
            </td>
        </tr>
    </table>

    {{-- ================= PIE DE PÁGINA ================= --}}
    <table class="footer-table">
        <tr>
            <td style="width: 65%;">
                <strong>{{ $empresa->nombre_comercial }}</strong> &bull; {{ $empresa->eslogan }}<br>
                {{ $empresa->horario_atencion }} &bull; Informe epidemiológico de uso interno y auditoría clínica.
            </td>
            <td style="width: 35%; text-align: right;">
                Generado el {{ now()->format('d/m/Y h:i A') }} &bull; Confidencial
            </td>
        </tr>
    </table>

</body>
</html>
