<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Inventario Valorizado - {{ $empresa->nombre_comercial }}</title>
    <style>
        @page {
            margin: 10mm 12mm 12mm 12mm;
            size: letter landscape;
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
        .text-primary { color: #0d9488; }
        .uppercase { text-transform: uppercase; }

        /* Cabecera Principal */
        .header-table {
            width: 100%;
            border-bottom: 2px solid #0d9488;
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
            font-size: 8px;
            color: #475569;
            font-weight: 500;
        }

        .company-contact {
            font-size: 7.5px;
            color: #64748b;
            margin-top: 2px;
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
            font-size: 9px;
            font-weight: bold;
            color: #0d9488;
            margin-top: 2px;
        }

        .doc-date {
            font-size: 7.5px;
            color: #64748b;
            margin-top: 2px;
        }

        /* Barra de Filtros Activos */
        .filter-bar {
            background-color: #f0fdfa;
            border: 1px solid #ccfbf1;
            border-radius: 4px;
            padding: 5px 8px;
            margin-bottom: 10px;
            font-size: 8px;
        }

        .filter-label {
            font-weight: bold;
            color: #0f766e;
            margin-right: 4px;
        }

        .filter-item {
            margin-right: 15px;
            color: #334155;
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
            font-size: 13px;
            font-weight: bold;
            margin-top: 2px;
        }

        .kpi-sub {
            font-size: 6.5px;
            color: #94a3b8;
            margin-top: 1px;
        }

        /* Resumen por Categorías */
        .summary-box {
            background-color: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 4px;
            padding: 5px 8px;
            margin-bottom: 10px;
        }

        .summary-title {
            font-size: 8px;
            font-weight: bold;
            color: #0f766e;
            text-transform: uppercase;
            margin-bottom: 4px;
        }

        .summary-chip {
            display: inline-block;
            background-color: #f1f5f9;
            border: 1px solid #e2e8f0;
            border-radius: 3px;
            padding: 2px 6px;
            margin: 2px 4px;
            font-size: 7.5px;
            color: #334155;
        }

        /* Tabla de Registros */
        .records-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 6px;
        }

        .records-table th {
            background-color: #0f766e;
            color: #ffffff;
            font-size: 7.5px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            padding: 5px 5px;
            border: 1px solid #0f766e;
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

        .records-table tfoot td {
            background-color: #f0fdfa;
            font-weight: bold;
            border-top: 2px solid #0f766e;
            border-bottom: 2px solid #0f766e;
            font-size: 8.5px;
            color: #0f766e;
            padding: 5px 5px;
        }

        .badge {
            display: inline-block;
            padding: 1.5px 5px;
            border-radius: 3px;
            font-size: 7px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .badge-disponible { background-color: #d1fae5; color: #065f46; border: 1px solid #a7f3d0; }
        .badge-bajo       { background-color: #fef3c7; color: #92400e; border: 1px solid #fde68a; }
        .badge-agotado    { background-color: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }

        .footer-note {
            margin-top: 15px;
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
                    | Tel: {{ $empresa->telefono ?? '(809) 567-8900' }} | Email: {{ $empresa->correo ?? 'farmacia@veterinaria.com' }}
                </div>
            </td>
            <td style="width: 45%;" class="doc-title-container">
                <div class="doc-title">Catálogo y Valorización de Stock</div>
                <div class="doc-subtitle">Inventario de Farmacia y Almacén General</div>
                <div class="doc-date">Fecha de Corte: {{ now()->format('d/m/Y h:i A') }}</div>
            </td>
        </tr>
    </table>

    <!-- Barra de Filtros Aplicados -->
    <div class="filter-bar">
        @if($categoriaFiltro)
            <span class="filter-item">
                <span class="filter-label">Categoría:</span> {{ $categoriaFiltro->nombre }}
            </span>
        @else
            <span class="filter-item">
                <span class="filter-label">Categoría:</span> Todas las categorías
            </span>
        @endif
        @if($estadoStock)
            <span class="filter-item">
                <span class="filter-label">Filtro Existencia:</span> {{ ucfirst($estadoStock) }}
            </span>
        @endif
        <span class="filter-item">
            <span class="filter-label">Total Referencias:</span> {{ $totalItems }} productos
        </span>
    </div>

    <!-- Tarjetas KPI -->
    <table class="kpi-table">
        <tr>
            <td class="kpi-card" style="width: 20%;">
                <div class="kpi-title">Referencias en Catálogo</div>
                <div class="kpi-value" style="color: #0f766e;">{{ $totalItems }}</div>
                <div class="kpi-sub">SKUs activos</div>
            </td>
            <td class="kpi-card" style="width: 20%;">
                <div class="kpi-title">Unidades Físicas Totales</div>
                <div class="kpi-value" style="color: #1e3a8a;">{{ number_format($totalUnidades) }}</div>
                <div class="kpi-sub">Piezas en almacén</div>
            </td>
            <td class="kpi-card" style="width: 20%;">
                <div class="kpi-title">Valor Total del Stock</div>
                <div class="kpi-value" style="color: #166534;">RD$ {{ number_format($valorTotalInventario, 2) }}</div>
                <div class="kpi-sub">Capital inventariado</div>
            </td>
            <td class="kpi-card" style="width: 20%;">
                <div class="kpi-title">Bajo Stock (Alerta)</div>
                <div class="kpi-value" style="color: #d97706;">{{ $itemsBajoStock }}</div>
                <div class="kpi-sub">≤ Stock mínimo</div>
            </td>
            <td class="kpi-card" style="width: 20%;">
                <div class="kpi-title">Productos Agotados</div>
                <div class="kpi-value" style="color: #dc2626;">{{ $itemsAgotados }}</div>
                <div class="kpi-sub">Stock = 0</div>
            </td>
        </tr>
    </table>

    <!-- Resumen de Valorización por Categoría -->
    @if($resumenCategorias->isNotEmpty())
        <div class="summary-box">
            <div class="summary-title">Distribución de Capital en Stock por Categoría:</div>
            <div>
                @foreach($resumenCategorias as $cat)
                    <span class="summary-chip">
                        <strong>{{ $cat['nombre'] }}:</strong> {{ $cat['unidades'] }} unids. | RD$ {{ number_format($cat['valor'], 2) }} ({{ $cat['porcentaje'] }}%)
                    </span>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Tabla Detallada de Inventario -->
    <table class="records-table">
        <thead>
            <tr>
                <th style="width: 3%; text-align: center;">#</th>
                <th style="width: 9%; text-align: center;">Código</th>
                <th style="width: 24%; text-align: left;">Descripción del Producto / Medicamento</th>
                <th style="width: 14%; text-align: left;">Categoría</th>
                <th style="width: 9%; text-align: center;">Lote</th>
                <th style="width: 9%; text-align: center;">Vence</th>
                <th style="width: 7%; text-align: center;">Mín.</th>
                <th style="width: 7%; text-align: center;">Stock</th>
                <th style="width: 8%; text-align: right;">P. Venta</th>
                <th style="width: 10%; text-align: right;">Valor Total</th>
            </tr>
        </thead>
        <tbody>
            @forelse($productos as $index => $prod)
                @php
                    $isAgotado = $prod->stock_actual <= 0;
                    $isBajo = !$isAgotado && $prod->stock_actual <= $prod->stock_minimo;
                    $badgeStyle = $isAgotado ? 'badge-agotado' : ($isBajo ? 'badge-bajo' : 'badge-disponible');
                @endphp
                <tr>
                    <td class="text-center font-bold" style="color: #64748b;">{{ $index + 1 }}</td>
                    <td class="text-center font-bold" style="color: #1e3a8a;">{{ $prod->codigo ?: 'PROD-' . $prod->id_producto }}</td>
                    <td>
                        <strong style="color: #0f172a; font-size: 8.5px;">{{ $prod->nombre }}</strong>
                        @if($prod->descripcion)
                            <br><span style="font-size: 7px; color: #64748b;">{{ \Illuminate\Support\Str::limit($prod->descripcion, 45) }}</span>
                        @endif
                    </td>
                    <td>
                        {{ $prod->nombre_categoria }}
                    </td>
                    <td class="text-center">
                        <span style="font-size: 7.5px;">{{ $prod->lote ?: 'N/A' }}</span>
                    </td>
                    <td class="text-center">
                        {{ $prod->fecha_vencimiento ? \Carbon\Carbon::parse($prod->fecha_vencimiento)->format('d/m/Y') : 'N/A' }}
                    </td>
                    <td class="text-center text-muted">
                        {{ $prod->stock_minimo }}
                    </td>
                    <td class="text-center font-bold" style="color: {{ $isAgotado ? '#dc2626' : ($isBajo ? '#d97706' : '#166534') }};">
                        {{ $prod->stock_actual }}
                    </td>
                    <td class="text-right">
                        RD$ {{ number_format($prod->precio_venta, 2) }}
                    </td>
                    <td class="text-right font-bold" style="color: #0f766e;">
                        RD$ {{ number_format($prod->valor_stock, 2) }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="10" class="text-center" style="padding: 16px; color: #64748b;">
                        No existen productos registrados en inventario para los criterios seleccionados.
                    </td>
                </tr>
            @endforelse
        </tbody>
        @if($productos->isNotEmpty())
            <tfoot>
                <tr>
                    <td colspan="7" class="text-right font-bold" style="font-size: 9px;">TOTALES FÍSICOS Y MONETARIOS:</td>
                    <td class="text-center font-bold" style="font-size: 9px;">{{ number_format($totalUnidades) }}</td>
                    <td></td>
                    <td class="text-right font-bold" style="font-size: 9.5px;">RD$ {{ number_format($valorTotalInventario, 2) }}</td>
                </tr>
            </tfoot>
        @endif
    </table>

    <!-- Pie de Página -->
    <div class="footer-note">
        {{ $empresa->nombre_comercial ?? 'Clínica Veterinaria' }} | Inventario y Valorización de Existencias | Emitido el {{ now()->format('d/m/Y H:i:s') }}
    </div>

</body>
</html>
