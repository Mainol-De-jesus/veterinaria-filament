<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ranking de Servicios y Medicamentos - {{ $empresa->nombre_comercial }}</title>
    <style>
        @page {
            margin: 12mm 14mm 14mm 14mm;
            size: letter portrait;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 8.5px;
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
        .uppercase { text-transform: uppercase; }

        /* Cabecera Principal */
        .header-table {
            width: 100%;
            border-bottom: 2px solid #0f766e;
            padding-bottom: 8px;
            margin-bottom: 10px;
        }

        .header-table td {
            vertical-align: middle;
        }

        .company-name {
            font-size: 16px;
            font-weight: bold;
            color: #0f766e;
            letter-spacing: -0.2px;
            margin-bottom: 2px;
        }

        .company-legal {
            font-size: 8.5px;
            color: #475569;
            font-weight: 500;
        }

        .company-contact {
            font-size: 8px;
            color: #64748b;
            margin-top: 2px;
            line-height: 1.3;
        }

        .doc-title-container {
            text-align: right;
        }

        .doc-title {
            font-size: 13px;
            font-weight: bold;
            color: #0f172a;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .doc-subtitle {
            font-size: 8.5px;
            font-weight: bold;
            color: #0f766e;
            margin-top: 2px;
        }

        .doc-date {
            font-size: 7.5px;
            color: #64748b;
            margin-top: 2px;
        }

        /* KPI Cards */
        .kpi-table {
            width: 100%;
            margin-bottom: 12px;
            border-collapse: separate;
            border-spacing: 5px 0;
        }

        .kpi-card {
            background-color: #f0fdfa;
            border: 1px solid #ccfbf1;
            border-radius: 4px;
            padding: 7px 10px;
            text-align: center;
            vertical-align: middle;
        }

        .kpi-title {
            font-size: 7px;
            font-weight: bold;
            color: #0f766e;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }

        .kpi-value {
            font-size: 14px;
            font-weight: bold;
            color: #115e59;
            margin-top: 2px;
        }

        .kpi-sub {
            font-size: 6.5px;
            color: #64748b;
            margin-top: 1px;
        }

        /* Tabla de Ranking */
        .records-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 4px;
        }

        .records-table th {
            background-color: #0f766e;
            color: #ffffff;
            font-size: 7.5px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            padding: 5px 6px;
            border: 1px solid #0f766e;
            text-align: left;
        }

        .records-table td {
            font-size: 8px;
            padding: 4.5px 6px;
            border: 1px solid #e2e8f0;
            vertical-align: middle;
        }

        .records-table tr:nth-child(even) td {
            background-color: #f8fafc;
        }

        .rank-badge {
            display: inline-block;
            width: 18px;
            height: 18px;
            line-height: 18px;
            border-radius: 50%;
            text-align: center;
            font-size: 8px;
            font-weight: bold;
            color: #ffffff;
            background-color: #0f766e;
        }

        .rank-1 { background-color: #eab308; color: #713f12; }
        .rank-2 { background-color: #94a3b8; color: #1e293b; }
        .rank-3 { background-color: #d97706; color: #ffffff; }

        .progress-bar-bg {
            background-color: #e2e8f0;
            border-radius: 3px;
            height: 6px;
            width: 100%;
            margin-top: 2px;
        }

        .progress-bar-fill {
            background-color: #0d9488;
            height: 6px;
            border-radius: 3px;
        }

        .strategic-box {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 4px;
            padding: 6px 10px;
            margin-top: 12px;
            font-size: 7.5px;
            color: #475569;
            line-height: 1.4;
        }

        .footer-note {
            margin-top: 14px;
            text-align: center;
            font-size: 7px;
            color: #94a3b8;
            border-top: 1px dashed #cbd5e1;
            padding-top: 5px;
        }
    </style>
</head>
<body>

    <!-- Cabecera Institucional -->
    <table class="header-table">
        <tr>
            <td style="width: 55%;">
                <div class="company-name">{{ $empresa->nombre_comercial ?? 'VETERINARIA SAN FRANCISCO' }}</div>
                <div class="company-legal">
                    {{ $empresa->razon_social ?? 'Servicios Veterinarios Especializados SRL' }}
                    @if(!empty($empresa->rnc)) | RNC: {{ $empresa->rnc }} @endif
                </div>
                <div class="company-contact">
                    {{ $empresa->direccion ?? 'Av. Abraham Lincoln #1052, Piantini' }}
                    @if(!empty($empresa->ciudad)), {{ $empresa->ciudad }} @endif
                    <br>
                    Tel: {{ $empresa->telefono ?? '(809) 567-8900' }} | Email: {{ $empresa->correo ?? 'admin@veterinaria.com' }}
                </div>
            </td>
            <td style="width: 45%;" class="doc-title-container">
                <div class="doc-title">Ranking de Rentabilidad</div>
                <div class="doc-subtitle">Servicios y Medicamentos Más Vendidos</div>
                <div class="doc-date">Período: {{ \Carbon\Carbon::parse($fechaInicio)->format('d/m/Y') }} al {{ \Carbon\Carbon::parse($fechaFin)->format('d/m/Y') }}</div>
            </td>
        </tr>
    </table>

    @php
        $topConcepto = $ranking->first();
    @endphp

    <!-- Tarjetas KPI -->
    <table class="kpi-table">
        <tr>
            <td class="kpi-card" style="width: 33%;">
                <div class="kpi-title">Recaudación Total Analizada</div>
                <div class="kpi-value">RD$ {{ number_format($totalGeneralRecaudado, 2) }}</div>
                <div class="kpi-sub">Suma de conceptos rankeados</div>
            </td>
            <td class="kpi-card" style="width: 33%;">
                <div class="kpi-title">Unidades / Servicios Despachados</div>
                <div class="kpi-value">{{ $totalGeneralUnidades }}</div>
                <div class="kpi-sub">Volumen total dispensado</div>
            </td>
            <td class="kpi-card" style="width: 34%;">
                <div class="kpi-title">Concepto Líder (#1 en Ventas)</div>
                <div class="kpi-value" style="font-size: 11px; color: #0f766e;">
                    {{ $topConcepto ? \Illuminate\Support\Str::limit($topConcepto->concepto, 22) : 'N/A' }}
                </div>
                <div class="kpi-sub">{{ $topConcepto ? '$' . number_format($topConcepto->total_recaudado, 2) : '' }}</div>
            </td>
        </tr>
    </table>

    <!-- Tabla de Ranking de Conceptos -->
    <table class="records-table">
        <thead>
            <tr>
                <th style="width: 6%; text-align: center;">Pos.</th>
                <th style="width: 44%; text-align: left;">Descripción del Servicio o Producto</th>
                <th style="width: 12%; text-align: center;">Cant. Vendida</th>
                <th style="width: 14%; text-align: right;">Precio Prom. ($)</th>
                <th style="width: 14%; text-align: right;">Total Recaudado ($)</th>
                <th style="width: 10%; text-align: center;">% Part.</th>
            </tr>
        </thead>
        <tbody>
            @forelse($ranking as $index => $item)
                @php
                    $pos = $index + 1;
                    $rankClass = match($pos) {
                        1 => 'rank-1',
                        2 => 'rank-2',
                        3 => 'rank-3',
                        default => '',
                    };
                @endphp
                <tr>
                    <td class="text-center">
                        <span class="rank-badge {{ $rankClass }}">{{ $pos }}</span>
                    </td>
                    <td>
                        <strong style="color: #0f172a; font-size: 8.5px;">{{ $item->concepto }}</strong>
                    </td>
                    <td class="text-center font-bold">
                        {{ $item->total_unidades }}
                    </td>
                    <td class="text-right">
                        RD$ {{ number_format($item->precio_promedio, 2) }}
                    </td>
                    <td class="text-right font-bold" style="color: #0f766e;">
                        RD$ {{ number_format($item->total_recaudado, 2) }}
                    </td>
                    <td class="text-center font-bold">
                        {{ $item->porcentaje_ingresos }}%
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center" style="padding: 16px; color: #64748b;">
                        No existen líneas de facturación registradas en este período.
                    </td>
                </tr>
            @endforelse
        </tbody>
        @if($ranking->isNotEmpty())
            <tfoot>
                <tr style="background-color: #f0fdfa; font-weight: bold; color: #0f766e;">
                    <td colspan="2" class="text-right" style="padding: 5px;">TOTALES MUESTRA:</td>
                    <td class="text-center" style="padding: 5px;">{{ $totalGeneralUnidades }}</td>
                    <td></td>
                    <td class="text-right" style="padding: 5px;">RD$ {{ number_format($totalGeneralRecaudado, 2) }}</td>
                    <td class="text-center" style="padding: 5px;">100%</td>
                </tr>
            </tfoot>
        @endif
    </table>

    <!-- Recomendaciones de Gestión Estratégica -->
    <div class="strategic-box">
        <strong>Análisis Estratégico de Ingresos:</strong> Los servicios con mayor recaudación representan el núcleo de ingresos operativos de la clínica. Se recomienda asegurar stock preventivo continuo en farmacia para los medicamentos top y optimizar agendas médicas para los procedimientos clínicos líderes.
    </div>

    <!-- Pie de Página -->
    <div class="footer-note">
        {{ $empresa->nombre_comercial ?? 'Clínica Veterinaria' }} | Informe de Inteligencia Financiera emitido el {{ now()->format('d/m/Y H:i:s') }}
    </div>

</body>
</html>
