<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Libro de Ventas e Ingresos - {{ $empresa->nombre_comercial }}</title>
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

        .doc-period {
            font-size: 9px;
            font-weight: bold;
            color: #1e3a8a;
            margin-top: 2px;
        }

        .doc-date {
            font-size: 7.5px;
            color: #64748b;
            margin-top: 2px;
        }

        /* Barra de Filtros Activos */
        .filter-bar {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 4px;
            padding: 5px 8px;
            margin-bottom: 10px;
            font-size: 8px;
        }

        .filter-label {
            font-weight: bold;
            color: #1e3a8a;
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

        /* Tabla de Registros */
        .records-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 6px;
        }

        .records-table th {
            background-color: #1e3a8a;
            color: #ffffff;
            font-size: 7.5px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            padding: 5px 6px;
            border: 1px solid #1e3a8a;
        }

        .records-table td {
            font-size: 8px;
            padding: 4px 6px;
            border: 1px solid #e2e8f0;
            vertical-align: middle;
        }

        .records-table tr:nth-child(even) td {
            background-color: #f8fafc;
        }

        .records-table tfoot td {
            background-color: #eff6ff;
            font-weight: bold;
            border-top: 2px solid #1e3a8a;
            border-bottom: 2px solid #1e3a8a;
            font-size: 8.5px;
            color: #1e3a8a;
            padding: 6px 6px;
        }

        .badge {
            display: inline-block;
            padding: 1.5px 5px;
            border-radius: 3px;
            font-size: 7px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .badge-pagada    { background-color: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
        .badge-pendiente { background-color: #fef3c7; color: #92400e; border: 1px solid #fde68a; }
        .badge-anulada   { background-color: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }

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
                    | Tel: {{ $empresa->telefono ?? '(809) 567-8900' }} | Email: {{ $empresa->correo ?? 'facturacion@veterinaria.com' }}
                </div>
            </td>
            <td style="width: 45%;" class="doc-title-container">
                <div class="doc-title">Libro General de Ventas e Ingresos</div>
                <div class="doc-period">Período: {{ \Carbon\Carbon::parse($fechaInicio)->format('d/m/Y') }} al {{ \Carbon\Carbon::parse($fechaFin)->format('d/m/Y') }}</div>
                <div class="doc-date">Fecha de Emisión: {{ now()->format('d/m/Y h:i A') }}</div>
            </td>
        </tr>
    </table>

    <!-- Barra de Filtros Aplicados -->
    <div class="filter-bar">
        <span class="filter-item">
            <span class="filter-label">Rango Contable:</span>
            {{ \Carbon\Carbon::parse($fechaInicio)->format('d/m/Y') }} al {{ \Carbon\Carbon::parse($fechaFin)->format('d/m/Y') }}
        </span>
        @if($estado)
            <span class="filter-item">
                <span class="filter-label">Estado:</span> {{ ucfirst($estado) }}
            </span>
        @endif
        @if($clienteFiltro)
            <span class="filter-item">
                <span class="filter-label">Cliente:</span> {{ $clienteFiltro->nombre }} {{ $clienteFiltro->apellido }} ({{ $clienteFiltro->cedula ?? 'N/A' }})
            </span>
        @endif
        <span class="filter-item">
            <span class="filter-label">Total Documentos:</span> {{ $totalFacturas }} facturas
        </span>
    </div>

    <!-- Tarjetas KPI -->
    <table class="kpi-table">
        <tr>
            <td class="kpi-card" style="width: 20%;">
                <div class="kpi-title">Facturación Total (Bruto)</div>
                <div class="kpi-value" style="color: #1e3a8a;">RD$ {{ number_format($totalFacturado, 2) }}</div>
                <div class="kpi-sub">Total emitido período</div>
            </td>
            <td class="kpi-card" style="width: 20%;">
                <div class="kpi-title">Ingresos Cobrados</div>
                <div class="kpi-value" style="color: #166534;">RD$ {{ number_format($totalCobrado, 2) }}</div>
                <div class="kpi-sub">Recaudado efectivamente</div>
            </td>
            <td class="kpi-card" style="width: 20%;">
                <div class="kpi-title">Cuentas por Cobrar</div>
                <div class="kpi-value" style="color: #d97706;">RD$ {{ number_format($totalPendiente, 2) }}</div>
                <div class="kpi-sub">Saldo por cobrar</div>
            </td>
            <td class="kpi-card" style="width: 20%;">
                <div class="kpi-title">Monto Anulado</div>
                <div class="kpi-value" style="color: #991b1b;">RD$ {{ number_format($totalAnulado, 2) }}</div>
                <div class="kpi-sub">Comprobantes cancelados</div>
            </td>
            <td class="kpi-card" style="width: 20%;">
                <div class="kpi-title">Ticket Promedio</div>
                <div class="kpi-value" style="color: #0f766e;">RD$ {{ number_format($ticketPromedio, 2) }}</div>
                <div class="kpi-sub">Por factura activa</div>
            </td>
        </tr>
    </table>

    <!-- Tabla Detallada de Facturación -->
    <table class="records-table">
        <thead>
            <tr>
                <th style="width: 3%; text-align: center;">#</th>
                <th style="width: 10%; text-align: center;">Factura #</th>
                <th style="width: 8%; text-align: center;">Fecha</th>
                <th style="width: 20%; text-align: left;">Cliente / RNC</th>
                <th style="width: 13%; text-align: left;">Mascota / Paciente</th>
                <th style="width: 18%; text-align: left;">Conceptos Principales</th>
                <th style="width: 9%; text-align: right;">Subtotal</th>
                <th style="width: 8%; text-align: right;">ITBIS</th>
                <th style="width: 9%; text-align: right;">Total</th>
                <th style="width: 8%; text-align: center;">Estado</th>
            </tr>
        </thead>
        <tbody>
            @php
                $sumaSubtotal = 0;
                $sumaImpuesto = 0;
                $sumaTotal = 0;
            @endphp
            @forelse($facturas as $index => $factura)
                @php
                    $isAnulada = strtolower($factura->estado) === 'anulada';
                    if (!$isAnulada) {
                        $sub = (float) $factura->subtotal;
                        $imp = $sub * ((float) $factura->impuesto / 100);
                        $tot = (float) $factura->total;
                        $sumaSubtotal += $sub;
                        $sumaImpuesto += $imp;
                        $sumaTotal += $tot;
                    }
                    $badgeStyle = match(strtolower($factura->estado)) {
                        'pagada' => 'badge-pagada',
                        'anulada' => 'badge-anulada',
                        default => 'badge-pendiente',
                    };
                    $resumenItems = $factura->detalles->pluck('concepto')->take(2)->join(', ');
                    if ($factura->detalles->count() > 2) {
                        $resumenItems .= ' (+' . ($factura->detalles->count() - 2) . ')';
                    }
                @endphp
                <tr>
                    <td class="text-center font-bold" style="color: #64748b;">{{ $index + 1 }}</td>
                    <td class="text-center font-bold" style="color: #1e3a8a;">{{ $factura->numero_factura }}</td>
                    <td class="text-center">{{ $factura->fecha_emision ? \Carbon\Carbon::parse($factura->fecha_emision)->format('d/m/Y') : '-' }}</td>
                    <td>
                        <strong style="color: #0f172a;">{{ $factura->cliente?->nombre }} {{ $factura->cliente?->apellido }}</strong>
                        <br><span style="font-size: 7px; color: #64748b;">Cédula: {{ $factura->cliente?->cedula ?? 'Consumidor Final' }}</span>
                    </td>
                    <td>
                        @if($factura->mascota)
                            <strong style="color: #0f766e;">{{ $factura->mascota->nombre }}</strong>
                            <br><span style="font-size: 7px; color: #64748b;">{{ $factura->mascota->raza?->especie?->nombre ?? 'Animal' }}</span>
                        @else
                            <span class="text-muted">Venta Directa</span>
                        @endif
                    </td>
                    <td>
                        <span style="font-size: 7.5px; color: #334155;">{{ $resumenItems ?: 'Sin detalle' }}</span>
                    </td>
                    <td class="text-right">RD$ {{ number_format($factura->subtotal, 2) }}</td>
                    <td class="text-right">RD$ {{ number_format($factura->subtotal * ($factura->impuesto / 100), 2) }}</td>
                    <td class="text-right font-bold" style="color: {{ $isAnulada ? '#94a3b8; text-decoration: line-through;' : '#1e3a8a;' }}">
                        RD$ {{ number_format($factura->total, 2) }}
                    </td>
                    <td class="text-center">
                        <span class="badge {{ $badgeStyle }}">{{ ucfirst($factura->estado) }}</span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="10" class="text-center" style="padding: 18px; color: #64748b;">
                        No existen facturas registradas para los filtros seleccionados en este período.
                    </td>
                </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr>
                <td colspan="6" class="text-right font-bold" style="font-size: 9px;">TOTALES GENERALES ACTIVOS:</td>
                <td class="text-right font-bold">RD$ {{ number_format($sumaSubtotal, 2) }}</td>
                <td class="text-right font-bold">RD$ {{ number_format($sumaImpuesto, 2) }}</td>
                <td class="text-right font-bold" style="font-size: 9.5px;">RD$ {{ number_format($sumaTotal, 2) }}</td>
                <td></td>
            </tr>
        </tfoot>
    </table>

    <!-- Pie de Página -->
    <div class="footer-note">
        {{ $empresa->nombre_comercial ?? 'Clínica Veterinaria' }} | Informe Contable Oficial emitido el {{ now()->format('d/m/Y H:i:s') }} | Sistema Filament v3
    </div>

</body>
</html>
