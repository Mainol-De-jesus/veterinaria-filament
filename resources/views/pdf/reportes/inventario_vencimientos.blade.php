<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Auditoría de Vencimientos - {{ $empresa->nombre_comercial }}</title>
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
        .text-primary { color: #dc2626; }
        .uppercase { text-transform: uppercase; }

        /* Cabecera Principal */
        .header-table {
            width: 100%;
            border-bottom: 2px solid #dc2626;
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
            color: #991b1b;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .doc-subtitle {
            font-size: 8.5px;
            font-weight: bold;
            color: #0f172a;
            margin-top: 2px;
        }

        .doc-date {
            font-size: 7.5px;
            color: #64748b;
            margin-top: 2px;
        }

        /* Barra de Alerta Sanitaria */
        .alert-bar {
            background-color: #fef2f2;
            border: 1px solid #fecaca;
            border-left: 3.5px solid #dc2626;
            border-radius: 4px;
            padding: 6px 10px;
            margin-bottom: 10px;
            font-size: 8px;
            color: #7f1d1d;
        }

        /* KPI Cards */
        .kpi-table {
            width: 100%;
            margin-bottom: 10px;
            border-collapse: separate;
            border-spacing: 5px 0;
        }

        .kpi-card {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 4px;
            padding: 6px 8px;
            text-align: center;
            vertical-align: middle;
        }

        .kpi-title {
            font-size: 7px;
            font-weight: bold;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }

        .kpi-value {
            font-size: 13.5px;
            font-weight: bold;
            margin-top: 2px;
        }

        .kpi-sub {
            font-size: 6.5px;
            color: #94a3b8;
            margin-top: 1px;
        }

        /* Tabla de Registros */
        .records-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 4px;
        }

        .records-table th {
            background-color: #991b1b;
            color: #ffffff;
            font-size: 7.5px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            padding: 5px 5px;
            border: 1px solid #991b1b;
            text-align: left;
        }

        .records-table td {
            font-size: 8px;
            padding: 4px 5px;
            border: 1px solid #e2e8f0;
            vertical-align: middle;
        }

        .records-table tr:nth-child(even) td {
            background-color: #f8fafc;
        }

        .badge-urgencia {
            display: inline-block;
            padding: 1.5px 5px;
            border-radius: 3px;
            font-size: 7px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .badge-vencido  { background-color: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }
        .badge-30d      { background-color: #fef3c7; color: #92400e; border: 1px solid #fde68a; }
        .badge-60d      { background-color: #e0f2fe; color: #0369a1; border: 1px solid #bae6fd; }

        .protocol-box {
            background-color: #f0fdfa;
            border: 1px solid #ccfbf1;
            border-radius: 4px;
            padding: 6px 10px;
            margin-top: 12px;
            font-size: 7.5px;
            color: #0f766e;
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
                    Tel: {{ $empresa->telefono ?? '(809) 567-8900' }} | Email: {{ $empresa->correo ?? 'farmacia@veterinaria.com' }}
                </div>
            </td>
            <td style="width: 45%;" class="doc-title-container">
                <div class="doc-title">Farmacovigilancia y Caducidad</div>
                <div class="doc-subtitle">Auditoría de Lotes y Vencimientos ({{ $diasAnticipacion }} días)</div>
                <div class="doc-date">Fecha de Emisión: {{ now()->format('d/m/Y h:i A') }}</div>
            </td>
        </tr>
    </table>

    <!-- Barra de Alerta Sanitaria -->
    <div class="alert-bar">
        <strong>CONTROL DE CALIDAD FARMACÉUTICA:</strong> Fármacos vencidos deben ser segregados inmediatamente al área de cuarentena de mermas. Los lotes próximos a caducar en 30 días deben priorizarse en rotación (método FEFO: First Expired, First Out) o gestionarse para canje con el distribuidor.
    </div>

    <!-- Tarjetas KPI -->
    <table class="kpi-table">
        <tr>
            <td class="kpi-card" style="width: 25%;">
                <div class="kpi-title">Lotes en Observación</div>
                <div class="kpi-value" style="color: #991b1b;">{{ $totalLotesRiesgo }}</div>
                <div class="kpi-sub">Total casos auditados</div>
            </td>
            <td class="kpi-card" style="width: 25%;">
                <div class="kpi-title">Ya Vencidos (Merma)</div>
                <div class="kpi-value" style="color: #b91c1c;">{{ $lotesVencidos }}</div>
                <div class="kpi-sub">Retiro inmediato</div>
            </td>
            <td class="kpi-card" style="width: 25%;">
                <div class="kpi-title">Vencen en ≤ 30 Días</div>
                <div class="kpi-value" style="color: #d97706;">{{ $lotesProximos30 }}</div>
                <div class="kpi-sub">Rotación prioritaria</div>
            </td>
            <td class="kpi-card" style="width: 25%;">
                <div class="kpi-title">Capital en Riesgo</div>
                <div class="kpi-value" style="color: #0f766e;">RD$ {{ number_format($valorTotalEnRiesgo, 2) }}</div>
                <div class="kpi-sub">Valor de existencias</div>
            </td>
        </tr>
    </table>

    <!-- Tabla Detallada de Lotes y Vencimientos -->
    <table class="records-table">
        <thead>
            <tr>
                <th style="width: 4%; text-align: center;">#</th>
                <th style="width: 10%; text-align: center;">Código</th>
                <th style="width: 26%; text-align: left;">Fármaco / Producto</th>
                <th style="width: 13%; text-align: left;">Categoría</th>
                <th style="width: 11%; text-align: center;">Lote</th>
                <th style="width: 10%; text-align: center;">Fecha Venc.</th>
                <th style="width: 9%; text-align: center;">Plazo</th>
                <th style="width: 6%; text-align: center;">Stock</th>
                <th style="width: 11%; text-align: right;">Valor Riesgo</th>
            </tr>
        </thead>
        <tbody>
            @forelse($productos as $index => $prod)
                @php
                    $isVencido = $prod->is_vencido;
                    $dias = abs($prod->dias_vencimiento);
                    if ($isVencido) {
                        $plazoLabel = "Vencido hace {$dias}d";
                        $badgeStyle = 'badge-vencido';
                    } elseif ($prod->dias_vencimiento <= 30) {
                        $plazoLabel = "Vence en {$dias}d";
                        $badgeStyle = 'badge-30d';
                    } else {
                        $plazoLabel = "Vence en {$dias}d";
                        $badgeStyle = 'badge-60d';
                    }
                @endphp
                <tr>
                    <td class="text-center font-bold" style="color: #64748b;">{{ $index + 1 }}</td>
                    <td class="text-center font-bold" style="color: #1e3a8a;">{{ $prod->codigo ?: 'PROD-' . $prod->id_producto }}</td>
                    <td>
                        <strong style="color: #0f172a; font-size: 8.5px;">{{ $prod->nombre }}</strong>
                    </td>
                    <td>
                        {{ $prod->nombre_categoria }}
                    </td>
                    <td class="text-center font-bold" style="color: #334155;">
                        {{ $prod->lote ?: 'S/L' }}
                    </td>
                    <td class="text-center">
                        <strong style="color: {{ $isVencido ? '#dc2626' : '#d97706' }};">
                            {{ \Carbon\Carbon::parse($prod->fecha_vencimiento)->format('d/m/Y') }}
                        </strong>
                    </td>
                    <td class="text-center">
                        <span class="badge-urgencia {{ $badgeStyle }}">{{ $plazoLabel }}</span>
                    </td>
                    <td class="text-center font-bold">
                        {{ $prod->stock_actual }}
                    </td>
                    <td class="text-right font-bold" style="color: {{ $isVencido ? '#991b1b' : '#0f766e' }};">
                        RD$ {{ number_format($prod->valor_en_riesgo, 2) }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="text-center" style="padding: 16px; color: #64748b;">
                        ¡Excelente noticia! No existen lotes vencidos ni medicamentos por vencer en la ventana de {{ $diasAnticipacion }} días.
                    </td>
                </tr>
            @endforelse
        </tbody>
        @if($productos->isNotEmpty())
            <tfoot>
                <tr style="background-color: #fee2e2; font-weight: bold; color: #991b1b;">
                    <td colspan="8" class="text-right" style="padding: 5px;">CAPITAL TOTAL EN RIESGO:</td>
                    <td class="text-right" style="padding: 5px;">RD$ {{ number_format($valorTotalEnRiesgo, 2) }}</td>
                </tr>
            </tfoot>
        @endif
    </table>

    <!-- Protocolo Sanitario -->
    <div class="protocol-box">
        <strong>Protocolo de Farmacovigilancia y Destrucción Segura:</strong> Todo biológico o medicamento vencido debe ser registrado en el acta de mermas e incinerado o desechado conforme a los protocolos del Ministerio de Medio Ambiente y Salud Pública para evitar contaminación cruzada.
    </div>

    <!-- Pie de Página -->
    <div class="footer-note">
        {{ $empresa->nombre_comercial ?? 'Clínica Veterinaria' }} | Informe de Farmacovigilancia emitido el {{ now()->format('d/m/Y H:i:s') }}
    </div>

</body>
</html>
