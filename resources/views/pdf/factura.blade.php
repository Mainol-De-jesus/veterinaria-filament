<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Factura {{ $factura->numero_factura }}</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #222;
            line-height: 1.4;
        }
        .header-table {
            width: 100%;
            border-bottom: 2px solid #2563eb;
            padding-bottom: 12px;
            margin-bottom: 20px;
        }
        .clinic-title {
            font-size: 20px;
            font-weight: bold;
            color: #1e3a8a;
        }
        .invoice-title {
            font-size: 18px;
            font-weight: bold;
            text-align: right;
            color: #2563eb;
        }
        .info-table {
            width: 100%;
            margin-bottom: 20px;
        }
        .info-table td {
            vertical-align: top;
            padding: 4px;
        }
        .label {
            font-weight: bold;
            color: #4b5563;
        }
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            margin-bottom: 20px;
        }
        .items-table th {
            background-color: #f3f4f6;
            color: #1f2937;
            font-weight: bold;
            border: 1px solid #d1d5db;
            padding: 8px;
            text-align: left;
        }
        .items-table td {
            border: 1px solid #e5e7eb;
            padding: 8px;
        }
        .text-right {
            text-align: right;
        }
        .totals-table {
            width: 40%;
            margin-left: auto;
            border-collapse: collapse;
        }
        .totals-table td {
            padding: 6px 8px;
            border-bottom: 1px solid #e5e7eb;
        }
        .totals-table .grand-total {
            font-size: 14px;
            font-weight: bold;
            background-color: #eff6ff;
            color: #1d4ed8;
            border-top: 2px solid #2563eb;
        }
        .badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 10px;
            font-weight: bold;
            text-transform: uppercase;
        }
        .badge-pagada { background-color: #d1fae5; color: #065f46; }
        .badge-pendiente { background-color: #fef3c7; color: #92400e; }
        .badge-anulada { background-color: #fee2e2; color: #991b1b; }
        .footer {
            margin-top: 40px;
            text-align: center;
            font-size: 11px;
            color: #6b7280;
            border-top: 1px solid #e5e7eb;
            padding-top: 10px;
        }
    </style>
</head>
<body>

    <table class="header-table">
        <tr>
            <td>
                <div class="clinic-title">CLÍNICA VETERINARIA</div>
                <div>Cuidado y Salud para tus Mascotas</div>
            </td>
            <td class="text-right">
                <div class="invoice-title">FACTURA</div>
                <div style="font-size: 14px; font-weight: bold;">{{ $factura->numero_factura }}</div>
                <div>Fecha: {{ $factura->fecha_emision?->format('d/m/Y') }}</div>
                <div>
                    Estado: 
                    <span class="badge badge-{{ $factura->estado }}">{{ $factura->estado }}</span>
                </div>
            </td>
        </tr>
    </table>

    <table class="info-table">
        <tr>
            <td style="width: 50%;">
                <div class="label">DATOS DEL CLIENTE</div>
                <div><strong>{{ $factura->cliente?->nombre }} {{ $factura->cliente?->apellido }}</strong></div>
                <div>Cédula / ID: {{ $factura->cliente?->cedula ?? 'N/A' }}</div>
                <div>Teléfono: {{ $factura->cliente?->telefono ?? 'N/A' }}</div>
                <div>Email: {{ $factura->cliente?->email ?? 'N/A' }}</div>
            </td>
            <td style="width: 50%;">
                <div class="label">DATOS DEL PACIENTE</div>
                @if($factura->mascota)
                    <div><strong>Paciente:</strong> {{ $factura->mascota->nombre }}</div>
                    <div><strong>Especie / Raza:</strong> {{ $factura->mascota->raza?->especie?->nombre ?? '' }} - {{ $factura->mascota->raza?->nombre ?? 'N/A' }}</div>
                @else
                    <div><em>Sin mascota específica asociada</em></div>
                @endif
                @if($factura->id_consulta)
                    <div><strong>Ref. Consulta:</strong> #{{ $factura->id_consulta }}</div>
                @endif
            </td>
        </tr>
    </table>

    <table class="items-table">
        <thead>
            <tr>
                <th style="width: 10%;">Cant.</th>
                <th style="width: 55%;">Descripción / Concepto</th>
                <th style="width: 15%;" class="text-right">Precio Unit.</th>
                <th style="width: 20%;" class="text-right">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @forelse($factura->detalles as $detalle)
                <tr>
                    <td>{{ $detalle->cantidad }}</td>
                    <td>{{ $detalle->concepto }}</td>
                    <td class="text-right">${{ number_format($detalle->precio_unitario, 2) }}</td>
                    <td class="text-right">${{ number_format($detalle->subtotal, 2) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" style="text-align: center;">No hay ítems registrados en esta factura.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <table class="totals-table">
        <tr>
            <td class="label">Subtotal:</td>
            <td class="text-right">${{ number_format($factura->subtotal, 2) }}</td>
        </tr>
        <tr>
            <td class="label">Impuesto ({{ $factura->impuesto }}%):</td>
            <td class="text-right">${{ number_format(($factura->subtotal * ($factura->impuesto / 100)), 2) }}</td>
        </tr>
        <tr class="grand-total">
            <td>TOTAL:</td>
            <td class="text-right">${{ number_format($factura->total, 2) }}</td>
        </tr>
    </table>

    @if($factura->observaciones)
        <div style="margin-top: 20px; padding: 10px; background-color: #f9fafb; border-left: 3px solid #9ca3af;">
            <span class="label">Observaciones:</span> {{ $factura->observaciones }}
        </div>
    @endif

    <div class="footer">
        ¡Gracias por confiar en nuestros servicios veterinarios! | Este documento es un comprobante oficial de servicio.
    </div>

</body>
</html>
