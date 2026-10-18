<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Estadísticas y Morbilidad Hospitalaria - {{ $empresa->nombre_comercial }}</title>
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

        /* Tarjetas KPI */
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
        .kpi-warning { border-top: 3px solid #d97706; }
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

        /* Tablas */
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

        .progress-bar-container {
            width: 70px;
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

        .two-col-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }

        .two-col-table td {
            vertical-align: top;
            padding: 0;
        }

        /* Firmas y Pie */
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
                    Tel: <strong>{{ $empresa->telefono }}</strong> &bull; Correo: <strong>{{ $empresa->correo }}</strong>
                </div>
            </td>
            <td style="width: 45%;" class="report-title-container">
                <div class="report-title">Estadísticas y Morbilidad Hospitalaria</div>
                <div class="report-subtitle">
                    Período: {{ \Carbon\Carbon::parse($fechaInicio)->format('d/m/Y') }} al {{ \Carbon\Carbon::parse($fechaFin)->format('d/m/Y') }}
                </div>
                <div class="report-meta">
                    Emisión: {{ now()->format('d/m/Y h:i A') }} &bull; Vigilancia Epidemiológica
                </div>
            </td>
        </tr>
    </table>

    {{-- ================= TARJETAS KPI ================= --}}
    <table class="kpi-table">
        <tr>
            <td style="width: 25%; padding-right: 4px;">
                <div class="kpi-card kpi-primary">
                    <div class="kpi-label">Admisiones Totales</div>
                    <div class="kpi-value">{{ $totalPacientes }}</div>
                    <div class="kpi-sub">Pacientes hospitalizados</div>
                </div>
            </td>
            <td style="width: 25%; padding-left: 2px; padding-right: 2px;">
                <div class="kpi-card kpi-warning">
                    <div class="kpi-label">Estancias Prolongadas</div>
                    <div class="kpi-value" style="color: #d97706;">{{ $tasaProlongadas }}%</div>
                    <div class="kpi-sub">{{ $estanciasProlongadas }} pacientes (> 3 días)</div>
                </div>
            </td>
            <td style="width: 25%; padding-left: 2px; padding-right: 2px;">
                <div class="kpi-card kpi-info">
                    <div class="kpi-label">Peso Promedio Ingreso</div>
                    <div class="kpi-value" style="color: #0369a1;">{{ $pesoPromedio }} <span style="font-size: 8px;">kg</span></div>
                    <div class="kpi-sub">Triaje de admisión</div>
                </div>
            </td>
            <td style="width: 25%; padding-left: 4px;">
                <div class="kpi-card kpi-purple">
                    <div class="kpi-label">Temp. Promedio Ingreso</div>
                    <div class="kpi-value" style="color: #6b21a8;">{{ $tempPromedio }} <span style="font-size: 8px;">°C</span></div>
                    <div class="kpi-sub">Constante fisiológica</div>
                </div>
            </td>
        </tr>
    </table>

    {{-- ================= TIPOS DE HOSPITALIZACIÓN ================= --}}
    <div class="section-header">1. Distribución por Modalidad de Hospitalización</div>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 45%;">Tipo / Nivel de Cuidado</th>
                <th style="width: 15%; text-align: center;">Total Pacientes</th>
                <th style="width: 20%; text-align: center;">Proporción</th>
                <th style="width: 20%; text-align: center;">Estancia Promedio</th>
            </tr>
        </thead>
        <tbody>
            @forelse($distribucionTipo as $dt)
                <tr>
                    <td><strong>{{ $dt['tipo'] }}</strong></td>
                    <td class="text-center font-bold">{{ $dt['total'] }}</td>
                    <td class="text-center">
                        <div class="progress-bar-container">
                            <div class="progress-bar-fill" style="width: {{ min(100, $dt['porcentaje']) }}%;"></div>
                        </div>
                        <span class="font-bold">{{ $dt['porcentaje'] }}%</span>
                    </td>
                    <td class="text-center font-bold" style="color: #1e3a8a;">{{ $dt['promedio_dias'] }} días</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center" style="padding: 10px; color: #64748b;">
                        <em>Sin datos registrados en el rango de fechas.</em>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- ================= RANKING DE DIAGNÓSTICOS ================= --}}
    <div class="section-header">2. Principales Causas y Diagnósticos de Hospitalización</div>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 8%; text-align: center;">#</th>
                <th style="width: 60%;">Diagnóstico / Causa de Admisión</th>
                <th style="width: 16%; text-align: center;">Casos Registrados</th>
                <th style="width: 16%; text-align: center;">Prevalencia</th>
            </tr>
        </thead>
        <tbody>
            @forelse($rankingDiagnosticos as $index => $item)
                <tr>
                    <td class="text-center font-bold text-primary">#{{ $index + 1 }}</td>
                    <td><strong>{{ $item['diagnostico'] }}</strong></td>
                    <td class="text-center font-bold">{{ $item['casos'] }}</td>
                    <td class="text-center font-bold">{{ $item['porcentaje'] }}%</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center" style="padding: 10px; color: #64748b;">
                        <em>Sin diagnósticos registrados en el período.</em>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- ================= DEMOGRAFÍA POR ESPECIE ================= --}}
    <div class="section-header">3. Demografía de Pacientes Internados por Especie</div>
    <table class="data-table" style="width: 60%; margin-bottom: 12px;">
        <thead>
            <tr>
                <th style="width: 50%;">Especie</th>
                <th style="width: 25%; text-align: center;">Total Pacientes</th>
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

    {{-- ================= FIRMAS ================= --}}
    <table class="signatures-table">
        <tr>
            <td class="signature-box">
                <div class="signature-line"></div>
                <div class="signature-name">Supervisión Médica de Hospitalización</div>
                <div class="signature-role">Control de Infecciones y Bioseguridad</div>
                <div class="signature-role">{{ $empresa->nombre_comercial }}</div>
            </td>
            <td style="width: 10%;"></td>
            <td class="signature-box">
                <div class="signature-line"></div>
                <div class="signature-name">Dirección Médica y Calidad Hospitalaria</div>
                <div class="signature-role">Auditoría Clínica Continua</div>
                <div class="signature-role">RNC: {{ $empresa->rnc }}</div>
            </td>
        </tr>
    </table>

    {{-- ================= PIE DE PÁGINA ================= --}}
    <table class="footer-table">
        <tr>
            <td style="width: 65%;">
                <strong>{{ $empresa->nombre_comercial }}</strong> &bull; {{ $empresa->eslogan }}<br>
                {{ $empresa->horario_atencion }} &bull; Informe epidemiológico hospitalario confidencial.
            </td>
            <td style="width: 35%; text-align: right;">
                Generado el {{ now()->format('d/m/Y h:i A') }} &bull; Validez Oficial
            </td>
        </tr>
    </table>

</body>
</html>
