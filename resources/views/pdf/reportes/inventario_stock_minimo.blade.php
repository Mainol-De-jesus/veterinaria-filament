<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Alerta de Stock Mínimo y Reposición - {{ $empresa->nombre_comercial }}</title>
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
        .text-primary { color: #b91c1c; }
        .uppercase { text-transform: uppercase; }

        /* Cabecera Principal */
        .header-table {
            width: 100%;
            border-bottom: 2px solid #b91c1c;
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

        /* Alerta de Abastecimiento */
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

        .badge-agotado { background-color: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }
        .badge-bajo    { background-color: #fef3c7; color: #92400e; border: 1px solid #fde68a; }

        .policy-box {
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
                    Tel: {{ $empresa->telefono ?? '(809) 567-8900' }} | Email: {{ $empresa->correo ?? 'compras@veterinaria.com' }}
                </div>
            </td>
            <td style="width: 45%;" class="doc-title-container">
                <div class="doc-title">Alerta de Stock Mínimo</div>
                <div class="doc-subtitle">Orden de Reposición y Sugerido de Compras</div>
                <div class="doc-date">Fecha de Emisión: {{ now()->format('d/m/Y h:i A') }}</div>
            </td>
        </tr>
    </table>

    <!-- Barra de Alerta -->
    <div class="alert-bar">
        <strong>ALERTA DE DESABASTECIMIENTO:</strong> Los productos relacionados a continuación han alcanzado o se encuentran por debajo del umbral de stock mínimo de seguridad. Se recomienda emitir las órdenes de compra correspondientes para no comprometer la atención clínica.
    </div>

    <!-- Tarjetas KPI -->
    <table class="kpi-table">
        <tr>
            <td class="kpi-card" style="width: 25%;">
                <div class="kpi-title">Ítems por Reponer</div>
                <div class="kpi-value" style="color: #991b1b;">{{ $totalItemsReposicion }}</div>
                <div class="kpi-sub">Total productos críticos</div>
            </td>
            <td class="kpi-card" style="width: 25%;">
                <div class="kpi-title">Totalmente Agotados</div>
                <div class="kpi-value" style="color: #b91c1c;">{{ $totalAgotados }}</div>
                <div class="kpi-sub">Existencia física = 0</div>
            </td>
            <td class="kpi-card" style="width: 25%;">
                <div class="kpi-title">Unidades Faltantes</div>
                <div class="kpi-value" style="color: #d97706;">{{ number_format($totalUnidadesFaltantes) }}</div>
                <div class="kpi-sub">Para alcanzar stock mín.</div>
            </td>
            <td class="kpi-card" style="width: 25%;">
                <div class="kpi-title">Inversión Estimada</div>
                <div class="kpi-value" style="color: #0f766e;">RD$ {{ number_format($inversionTotalEstimada, 2) }}</div>
                <div class="kpi-sub">Presupuesto sugerido</div>
            </td>
        </tr>
    </table>

    <!-- Tabla Detallada de Productos por Reponer -->
    <table class="records-table">
        <thead>
            <tr>
                <th style="width: 4%; text-align: center;">#</th>
                <th style="width: 12%; text-align: center;">Código</th>
                <th style="width: 30%; text-align: left;">Producto / Fármaco</th>
                <th style="width: 16%; text-align: left;">Categoría</th>
                <th style="width: 7%; text-align: center;">Stock</th>
                <th style="width: 7%; text-align: center;">Mín.</th>
                <th style="width: 8%; text-align: center;">Faltante</th>
                <th style="width: 8%; text-align: right;">P. Unit.</th>
                <th style="width: 8%; text-align: center;">Estado</th>
            </tr>
        </thead>
        <tbody>
            @forelse($productos as $index => $prod)
                @php
                    $isAgotado = $prod->stock_actual <= 0;
                    $badgeStyle = $isAgotado ? 'badge-agotado' : 'badge-bajo';
                    $badgeLabel = $isAgotado ? 'AGOTADO' : 'BAJO';
                @endphp
                <tr>
                    <td class="text-center font-bold" style="color: #64748b;">{{ $index + 1 }}</td>
                    <td class="text-center font-bold" style="color: #1e3a8a;">{{ $prod->codigo ?: 'PROD-' . $prod->id_producto }}</td>
                    <td>
                        <strong style="color: #0f172a; font-size: 8.5px;">{{ $prod->nombre }}</strong>
                        @if($prod->descripcion)
                            <br><span style="font-size: 7px; color: #64748b;">{{ \Illuminate\Support\Str::limit($prod->descripcion, 40) }}</span>
                        @endif
                    </td>
                    <td>
                        {{ $prod->nombre_categoria }}
                    </td>
                    <td class="text-center font-bold" style="color: {{ $isAgotado ? '#b91c1c' : '#d97706' }};">
                        {{ $prod->stock_actual }}
                    </td>
                    <td class="text-center text-muted">
                        {{ $prod->stock_minimo }}
                    </td>
                    <td class="text-center font-bold" style="color: #1e3a8a;">
                        +{{ $prod->unidades_faltantes }}
                    </td>
                    <td class="text-right">
                        RD$ {{ number_format($prod->precio_venta, 2) }}
                    </td>
                    <td class="text-center">
                        <span class="badge-urgencia {{ $badgeStyle }}">{{ $badgeLabel }}</span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="text-center" style="padding: 16px; color: #64748b;">
                        ¡Excelente! Todos los productos de almacén y farmacia cuentan con niveles de stock óptimos por encima del mínimo de seguridad.
                    </td>
                </tr>
            @endforelse
        </tbody>
        @if($productos->isNotEmpty())
            <tfoot>
                <tr style="background-color: #fee2e2; font-weight: bold; color: #991b1b;">
                    <td colspan="6" class="text-right" style="padding: 5px;">TOTAL FALTANTES E INVERSIÓN:</td>
                    <td class="text-center" style="padding: 5px;">+{{ number_format($totalUnidadesFaltantes) }}</td>
                    <td class="text-right" style="padding: 5px;" colspan="2">RD$ {{ number_format($inversionTotalEstimada, 2) }}</td>
                </tr>
            </tfoot>
        @endif
    </table>

    <!-- Directrices de Compra -->
    <div class="policy-box">
        <strong>Directriz de Adquisición y Almacén:</strong> Los productos marcados como <em>AGOTADO</em> deben ser tramitados bajo orden de compra prioritaria en las próximas 24 horas. Para los artículos en estado <em>BAJO</em>, incluir en el pedido semanal habitual consolidado.
    </div>

    <!-- Pie de Página -->
    <div class="footer-note">
        {{ $empresa->nombre_comercial ?? 'Clínica Veterinaria' }} | Informe de Gestión de Inventario emitido el {{ now()->format('d/m/Y H:i:s') }}
    </div>

</body>
</html>
