<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Factura {{ $factura->numero_factura }} - {{ $empresa->nombre_comercial }}</title>
    <style>
        @page {
            margin: 12mm 14mm 14mm 14mm;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 9.5px;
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
            border-bottom: 2.5px solid #1e3a8a;
            padding-bottom: 10px;
            margin-bottom: 12px;
        }

        .header-table td {
            vertical-align: middle;
        }

        .company-name {
            font-size: 17px;
            font-weight: bold;
            color: #1e3a8a;
            letter-spacing: -0.3px;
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
            margin-top: 3px;
            line-height: 1.35;
        }

        .doc-badge-container {
            text-align: right;
        }

        .doc-title {
            font-size: 14px;
            font-weight: bold;
            color: #0f172a;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .doc-folio {
            font-size: 13px;
            font-weight: bold;
            color: #1e3a8a;
            margin-top: 2px;
        }

        .doc-date {
            font-size: 8px;
            color: #64748b;
            margin-top: 2px;
        }

        .badge-status {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 8.5px;
            font-weight: bold;
            text-transform: uppercase;
            margin-top: 4px;
        }

        .badge-pagada    { background-color: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
        .badge-pendiente { background-color: #fef3c7; color: #92400e; border: 1px solid #fde68a; }
        .badge-anulada   { background-color: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }

        /* Cajas de Información */
        .info-card {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 5px;
            margin-bottom: 12px;
        }

        .card-header-bar {
            background-color: #1e3a8a;
            color: #ffffff;
            font-size: 8.5px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 4px 8px;
        }

        .info-table {
            width: 100%;
            padding: 6px 8px;
        }

        .info-table td {
            vertical-align: top;
            padding: 2.5px 4px;
            font-size: 9px;
        }

        .info-label {
            color: #64748b;
            font-size: 8px;
            text-transform: uppercase;
            font-weight: bold;
            display: block;
        }

        .info-data {
            font-weight: 600;
            color: #0f172a;
        }

        /* Tabla de Ítems */
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 6px;
            margin-bottom: 12px;
        }

        .items-table th {
            background-color: #1e3a8a;
            color: #ffffff;
            font-size: 8px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            padding: 6px 8px;
            border: 1px solid #1e3a8a;
        }

        .items-table td {
            font-size: 8.5px;
            padding: 5px 8px;
            border: 1px solid #e2e8f0;
            vertical-align: middle;
        }

        .items-table tr:nth-child(even) td {
            background-color: #f8fafc;
        }

        /* Totales */
        .totals-container {
            width: 100%;
            margin-top: 5px;
            margin-bottom: 15px;
        }

        .totals-table {
            width: 100%;
            border-collapse: collapse;
        }

        .totals-table td {
            padding: 4px 8px;
            font-size: 9px;
        }

        .grand-total-row td {
            font-size: 11px;
            font-weight: bold;
            color: #1e3a8a;
            background-color: #eff6ff;
            border-top: 2px solid #1e3a8a;
            border-bottom: 2px solid #1e3a8a;
            padding: 6px 8px;
        }

        /* Observaciones y Notas */
        .obs-box {
            background-color: #f8fafc;
            border-left: 3px solid #1e3a8a;
            border-radius: 3px;
            padding: 6px 10px;
            font-size: 8px;
            color: #334155;
            margin-bottom: 15px;
        }

        /* Firmas */
        .signatures-table {
            width: 100%;
            margin-top: 35px;
            border-collapse: collapse;
        }

        .signatures-table td {
            width: 50%;
            vertical-align: top;
            text-align: center;
            padding: 0 25px;
        }

        .signature-line {
            border-top: 1.2px solid #0f172a;
            margin-bottom: 4px;
            margin-left: 15px;
            margin-right: 15px;
        }

        .signature-title {
            font-size: 8.5px;
            font-weight: bold;
            color: #0f172a;
        }

        .signature-sub {
            font-size: 7.5px;
            color: #64748b;
        }

        /* Footer */
        .footer-note {
            margin-top: 20px;
            text-align: center;
            font-size: 7.5px;
            color: #94a3b8;
            border-top: 1px dashed #cbd5e1;
            padding-top: 6px;
        }
    </style>
</head>
<body>

    @php
        $estado = strtolower($factura->estado ?? 'pendiente');
        $badgeClass = match($estado) {
            'pagada' => 'badge-pagada',
            'anulada' => 'badge-anulada',
            default => 'badge-pendiente',
        };
        $estadoLabel = match($estado) {
            'pagada' => 'PAGADA / CANCELADA',
            'anulada' => 'ANULADA',
            default => 'PENDIENTE DE PAGO',
        };
        $subtotal = (float) $factura->subtotal;
        $tasaImpuesto = (float) $factura->impuesto;
        $montoImpuesto = $subtotal * ($tasaImpuesto / 100);
        $total = (float) $factura->total;
    @endphp

    <!-- Cabecera Principal -->
    <table class="header-table">
        <tr>
            <td style="width: 58%;">
                <div class="company-name">{{ $empresa->nombre_comercial ?? 'VETERINARIA SAN FRANCISCO' }}</div>
                <div class="company-legal">
                    {{ $empresa->razon_social ?? 'Servicios Veterinarios Especializados SRL' }}
                    @if(!empty($empresa->rnc)) | RNC: {{ $empresa->rnc }} @endif
                </div>
                <div class="company-contact">
                    {{ $empresa->direccion ?? 'Av. Abraham Lincoln #1052, Piantini' }}
                    @if(!empty($empresa->ciudad)), {{ $empresa->ciudad }} @endif
                    @if(!empty($empresa->pais)), {{ $empresa->pais }} @endif
                    <br>
                    Tel: {{ $empresa->telefono ?? '(809) 567-8900' }} | Email: {{ $empresa->correo ?? 'facturacion@veterinaria.com' }}
                </div>
            </td>
            <td style="width: 42%;" class="doc-badge-container">
                <div class="doc-title">Factura de Servicios</div>
                <div class="doc-folio">{{ $factura->numero_factura }}</div>
                <div class="doc-date">Fecha de Emisión: {{ $factura->fecha_emision ? \Carbon\Carbon::parse($factura->fecha_emision)->format('d/m/Y') : now()->format('d/m/Y') }}</div>
                <span class="badge-status {{ $badgeClass }}">{{ $estadoLabel }}</span>
            </td>
        </tr>
    </table>

    <!-- Ficha de Datos: Cliente y Paciente -->
    <table class="w-100" style="margin-bottom: 4px;">
        <tr>
            <!-- Datos del Cliente / Titular -->
            <td style="width: 50%; vertical-align: top; padding-right: 5px;">
                <div class="info-card">
                    <div class="card-header-bar">Datos del Cliente / Responsable de Pago</div>
                    <table class="info-table">
                        <tr>
                            <td colspan="2">
                                <span class="info-label">Nombre Completo:</span>
                                <span class="info-data" style="font-size: 10px; color: #1e3a8a;">
                                    {{ $factura->cliente?->nombre }} {{ $factura->cliente?->apellido }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <td style="width: 50%;">
                                <span class="info-label">Cédula / RNC:</span>
                                <span class="info-data">{{ $factura->cliente?->cedula ?? 'Consumidor Final' }}</span>
                            </td>
                            <td style="width: 50%;">
                                <span class="info-label">Teléfono:</span>
                                <span class="info-data" style="color: #1e3a8a;">{{ $factura->cliente?->telefono ?? 'N/A' }}</span>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2">
                                <span class="info-label">Correo Electrónico:</span>
                                <span class="info-data">{{ $factura->cliente?->email ?? 'N/A' }}</span>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2">
                                <span class="info-label">Dirección Fiscal / Domicilio:</span>
                                <span class="info-data">{{ $factura->cliente?->direccion ?? 'Santo Domingo, República Dominicana' }}</span>
                            </td>
                        </tr>
                    </table>
                </div>
            </td>

            <!-- Datos del Paciente / Mascota -->
            <td style="width: 50%; vertical-align: top; padding-left: 5px;">
                <div class="info-card">
                    <div class="card-header-bar">Datos del Paciente / Referencia Médica</div>
                    <table class="info-table">
                        <tr>
                            <td style="width: 50%;">
                                <span class="info-label">Nombre Mascota:</span>
                                <span class="info-data" style="font-size: 10px; color: #1e3a8a;">
                                    {{ $factura->mascota?->nombre ?? 'Venta Directa / Farmacia' }}
                                </span>
                            </td>
                            <td style="width: 50%;">
                                <span class="info-label">Especie:</span>
                                <span class="info-data">{{ $factura->mascota?->raza?->especie?->nombre ?? 'N/A' }}</span>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <span class="info-label">Raza:</span>
                                <span class="info-data">{{ $factura->mascota?->raza?->nombre ?? 'N/A' }}</span>
                            </td>
                            <td>
                                <span class="info-label">Sexo:</span>
                                <span class="info-data">
                                    @if($factura->mascota)
                                        {{ $factura->mascota->sexo === 'M' ? 'Macho' : 'Hembra' }}
                                    @else
                                        -
                                    @endif
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <span class="info-label">Ref. Consulta Médica:</span>
                                <span class="info-data">
                                    @if($factura->id_consulta)
                                        CONS-{{ str_pad($factura->id_consulta, 5, '0', STR_PAD_LEFT) }}
                                    @else
                                        Sin consulta vinculada
                                    @endif
                                </span>
                            </td>
                            <td>
                                <span class="info-label">Médico Tratante:</span>
                                <span class="info-data">
                                    {{ $factura->consulta?->veterinario ? ($factura->consulta->veterinario->nombre . ' ' . $factura->consulta->veterinario->apellido) : 'Servicio General' }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2">
                                <span class="info-label">Condición de Cobro:</span>
                                <span class="info-data">Contado / Servicios Ambulatorios</span>
                            </td>
                        </tr>
                    </table>
                </div>
            </td>
        </tr>
    </table>

    <!-- Detalle de Conceptos / Ítems Facturados -->
    <table class="items-table">
        <thead>
            <tr>
                <th style="width: 5%; text-align: center;">#</th>
                <th style="width: 8%; text-align: center;">Cant.</th>
                <th style="width: 55%; text-align: left;">Descripción / Concepto del Servicio o Medicamento</th>
                <th style="width: 16%; text-align: right;">Precio Unit. ($)</th>
                <th style="width: 16%; text-align: right;">Subtotal ($)</th>
            </tr>
        </thead>
        <tbody>
            @forelse($factura->detalles as $index => $det)
                <tr>
                    <td class="text-center font-bold" style="color: #64748b;">{{ $index + 1 }}</td>
                    <td class="text-center font-bold">{{ $det->cantidad }}</td>
                    <td>
                        <strong style="color: #0f172a;">{{ $det->concepto }}</strong>
                        @if($det->producto && $det->producto->categoria)
                            <br><span style="font-size: 7.5px; color: #64748b;">Cat: {{ $det->producto->categoria->nombre ?? 'General' }}</span>
                        @endif
                    </td>
                    <td class="text-right">${{ number_format($det->precio_unitario, 2) }}</td>
                    <td class="text-right font-bold" style="color: #1e3a8a;">${{ number_format($det->subtotal, 2) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center" style="padding: 16px; color: #64748b;">
                        No existen líneas ni conceptos registrados en esta factura.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Bloque Inferior: Observaciones y Liquidación Financiera -->
    <table class="totals-container">
        <tr>
            <!-- Observaciones y Términos -->
            <td style="width: 58%; vertical-align: top; padding-right: 15px;">
                @if($factura->observaciones)
                    <div class="obs-box">
                        <span class="font-bold text-primary">Observaciones:</span>
                        <br>{{ $factura->observaciones }}
                    </div>
                @else
                    <div class="obs-box">
                        <span class="font-bold text-primary">Términos del Comprobante:</span>
                        <br>Este documento constituye recibo oficial de descargo y constancia de venta por los servicios veterinarios y productos detallados. Medicamentos no están sujetos a devolución tras su despacho.
                    </div>
                @endif
                <div style="font-size: 7.5px; color: #64748b; line-height: 1.35;">
                    Régimen de Facturación: Conforme a las normativas de la Dirección General de Impuestos Internos (DGII).
                    <br>Moneda: Dólares Estadounidenses (USD) / Pesos Dominicanos (DOP).
                </div>
            </td>

            <!-- Desglose de Totales Financieros -->
            <td style="width: 42%; vertical-align: top;">
                <table class="totals-table">
                    <tr>
                        <td class="font-bold" style="color: #475569;">Subtotal Neto:</td>
                        <td class="text-right font-bold">${{ number_format($subtotal, 2) }}</td>
                    </tr>
                    <tr>
                        <td class="font-bold" style="color: #475569;">ITBIS / Impuesto ({{ $tasaImpuesto }}%):</td>
                        <td class="text-right">${{ number_format($montoImpuesto, 2) }}</td>
                    </tr>
                    <tr class="grand-total-row">
                        <td>TOTAL FACTURADO:</td>
                        <td class="text-right">${{ number_format($total, 2) }}</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <!-- Firmas de Conformidad -->
    <table class="signatures-table">
        <tr>
            <td>
                <div class="signature-line"></div>
                <div class="signature-title">Facturación / Caja Autorizada</div>
                <div class="signature-sub">{{ $empresa->nombre_comercial ?? 'Clínica Veterinaria' }}</div>
            </td>
            <td>
                <div class="signature-line"></div>
                <div class="signature-title">{{ $factura->cliente?->nombre }} {{ $factura->cliente?->apellido }}</div>
                <div class="signature-sub">Firma de Conformidad del Cliente / RNC: {{ $factura->cliente?->cedula ?? 'N/A' }}</div>
            </td>
        </tr>
    </table>

    <!-- Pie de Página -->
    <div class="footer-note">
        {{ $empresa->nombre_comercial ?? 'Clínica Veterinaria' }} | Comprobante emitido el {{ now()->format('d/m/Y H:i:s') }} | Sistema Clínico Administrativo Filament v3
    </div>

</body>
</html>
