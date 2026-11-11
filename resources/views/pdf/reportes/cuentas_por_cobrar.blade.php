<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Cuentas por Cobrar y Antigüedad de Saldos - {{ $empresa->nombre_comercial }}</title>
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
            border-bottom: 2px solid #d97706;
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
            color: #b45309;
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

        /* Barra de Alerta Financiera */
        .alert-bar {
            background-color: #fffbeb;
            border: 1px solid #fde68a;
            border-left: 3.5px solid #d97706;
            border-radius: 4px;
            padding: 6px 10px;
            margin-bottom: 10px;
            font-size: 8px;
            color: #92400e;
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

        /* Tabla de Tramos de Antigüedad */
        .aging-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }

        .aging-table th {
            background-color: #475569;
            color: #ffffff;
            font-size: 7.5px;
            font-weight: bold;
            text-transform: uppercase;
            padding: 4px 6px;
            border: 1px solid #475569;
            text-align: center;
        }

        .aging-table td {
            font-size: 8px;
            padding: 4px 6px;
            border: 1px solid #e2e8f0;
            text-align: center;
        }

        /* Tabla Detallada */
        .records-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 4px;
        }

        .records-table th {
            background-color: #b45309;
            color: #ffffff;
            font-size: 7.5px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            padding: 5px 5px;
            border: 1px solid #b45309;
            text-align: left;
        }

        .records-table td {
            font-size: 8px;
            padding: 4px 5px;
            border: 1px solid #e2e8f0;
            vertical-align: top;
        }

        .records-table tr:nth-child(even) td {
            background-color: #f8fafc;
        }

        .badge-tramo {
            display: inline-block;
            padding: 1.5px 5px;
            border-radius: 3px;
            font-size: 7px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .badge-corriente { background-color: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
        .badge-medio     { background-color: #fef3c7; color: #92400e; border: 1px solid #fde68a; }
        .badge-vencido   { background-color: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }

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
                    Tel: {{ $empresa->telefono ?? '(809) 567-8900' }} | Email: {{ $empresa->correo ?? 'cobranzas@veterinaria.com' }}
                </div>
            </td>
            <td style="width: 45%;" class="doc-title-container">
                <div class="doc-title">Cuentas por Cobrar</div>
                <div class="doc-subtitle">Antigüedad de Saldos y Gestión de Créditos</div>
                <div class="doc-date">Fecha de Corte: {{ now()->format('d/m/Y h:i A') }}</div>
            </td>
        </tr>
    </table>

    <!-- Barra Informativa -->
    <div class="alert-bar">
        <strong>AUDITORÍA DE CRÉDITO Y COBRANZAS:</strong> A continuación se relacionan todas las facturas pendientes de pago en el sistema. Los montos vencidos con más de 30 días requieren gestión de cobro telefónico o requerimiento extrajudicial.
    </div>

    <!-- Tarjetas KPI -->
    <table class="kpi-table">
        <tr>
            <td class="kpi-card" style="width: 25%;">
                <div class="kpi-title">Deuda Total Pendiente</div>
                <div class="kpi-value" style="color: #b45309;">RD$ {{ number_format($totalDeuda, 2) }}</div>
                <div class="kpi-sub">{{ $facturasPendientes->count() }} facturas activas</div>
            </td>
            <td class="kpi-card" style="width: 25%;">
                <div class="kpi-title">Cartera Corriente (0-30d)</div>
                <div class="kpi-value" style="color: #166534;">RD$ {{ number_format($monto0a30, 2) }}</div>
                <div class="kpi-sub">Dentro de plazo habitual</div>
            </td>
            <td class="kpi-card" style="width: 25%;">
                <div class="kpi-title">Cartera Vencida (>30d)</div>
                <div class="kpi-value" style="color: #991b1b;">RD$ {{ number_format($totalVencido, 2) }}</div>
                <div class="kpi-sub">{{ $porcentajeVencido }}% de la cartera</div>
            </td>
            <td class="kpi-card" style="width: 25%;">
                <div class="kpi-title">Difícil Cobro (>90d)</div>
                <div class="kpi-value" style="color: #7f1d1d;">RD$ {{ number_format($montoMas90, 2) }}</div>
                <div class="kpi-sub">Requiere acción legal</div>
            </td>
        </tr>
    </table>

    <!-- Resumen de Tramos de Antigüedad -->
    <table class="aging-table">
        <thead>
            <tr>
                <th style="width: 25%;">Corriente (0 a 30 días)</th>
                <th style="width: 25%;">Vencido (31 a 60 días)</th>
                <th style="width: 25%;">Vencido (61 a 90 días)</th>
                <th style="width: 25%;">Mora Crítica (> 90 días)</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td style="font-weight: bold; color: #166534;">RD$ {{ number_format($monto0a30, 2) }}</td>
                <td style="font-weight: bold; color: #b45309;">RD$ {{ number_format($monto31a60, 2) }}</td>
                <td style="font-weight: bold; color: #dc2626;">RD$ {{ number_format($monto61a90, 2) }}</td>
                <td style="font-weight: bold; color: #7f1d1d;">RD$ {{ number_format($montoMas90, 2) }}</td>
            </tr>
        </tbody>
    </table>

    <!-- Detalle de Facturas por Cobrar -->
    <table class="records-table">
        <thead>
            <tr>
                <th style="width: 4%;">#</th>
                <th style="width: 13%;">Factura #</th>
                <th style="width: 10%;">Fecha Emisión</th>
                <th style="width: 25%;">Cliente / Responsable</th>
                <th style="width: 14%;">Teléfono Contacto</th>
                <th style="width: 12%;">Mascota</th>
                <th style="width: 11%; text-align: right;">Monto ($)</th>
                <th style="width: 11%; text-align: center;">Tramo</th>
            </tr>
        </thead>
        <tbody>
            @forelse($facturasPendientes as $index => $factura)
                @php
                    $tramoStyle = match($factura->tramo) {
                        '0 - 30 días' => 'badge-corriente',
                        '31 - 60 días' => 'badge-medio',
                        default => 'badge-vencido',
                    };
                @endphp
                <tr>
                    <td class="text-center font-bold" style="color: #64748b;">{{ $index + 1 }}</td>
                    <td class="font-bold" style="color: #1e3a8a;">{{ $factura->numero_factura }}</td>
                    <td class="text-center">
                        {{ $factura->fecha_emision ? \Carbon\Carbon::parse($factura->fecha_emision)->format('d/m/Y') : '-' }}
                        <br><span style="font-size: 6.5px; color: #64748b;">({{ $factura->dias_antiguedad }} días)</span>
                    </td>
                    <td>
                        <strong style="color: #0f172a;">{{ $factura->cliente?->nombre }} {{ $factura->cliente?->apellido }}</strong>
                        <br><span style="font-size: 7px; color: #64748b;">ID: {{ $factura->cliente?->cedula ?? 'Consumidor Final' }}</span>
                    </td>
                    <td>
                        <strong style="color: #0f766e; font-size: 8px;">📞 {{ $factura->cliente?->telefono ?? 'N/A' }}</strong>
                    </td>
                    <td>
                        {{ $factura->mascota?->nombre ?? 'Venta Directa' }}
                    </td>
                    <td class="text-right font-bold" style="color: #b45309;">
                        RD$ {{ number_format($factura->total, 2) }}
                    </td>
                    <td class="text-center">
                        <span class="badge-tramo {{ $tramoStyle }}">{{ $factura->tramo }}</span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center" style="padding: 16px; color: #64748b;">
                        ¡Excelente! No existen cuentas pendientes de cobro en el sistema a la fecha de corte.
                    </td>
                </tr>
            @endforelse
        </tbody>
        @if($facturasPendientes->isNotEmpty())
            <tfoot>
                <tr style="background-color: #fef3c7; font-weight: bold; color: #92400e;">
                    <td colspan="6" class="text-right" style="padding: 5px;">TOTAL SALDO PENDIENTE:</td>
                    <td class="text-right" style="padding: 5px;">RD$ {{ number_format($totalDeuda, 2) }}</td>
                    <td></td>
                </tr>
            </tfoot>
        @endif
    </table>

    <!-- Políticas de Cobranza -->
    <div class="policy-box">
        <strong>Políticas Institucionales de Cobranza:</strong> Los servicios veterinarios a crédito cuentan con un plazo límite de 30 días calendario. Pasados 60 días, se suspende la emisión de nuevos créditos al titular hasta la regularización total del balance.
    </div>

    <!-- Pie de Página -->
    <div class="footer-note">
        {{ $empresa->nombre_comercial ?? 'Clínica Veterinaria' }} | Informe de Cartera y Cobranzas emitido el {{ now()->format('d/m/Y H:i:s') }}
    </div>

</body>
</html>
