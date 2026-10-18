<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de Refuerzos Pendientes - {{ $empresa->nombre_comercial }}</title>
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
        .text-primary { color: #0d9488; }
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

        /* Barra de Alerta */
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
            font-size: 14px;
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
            vertical-align: top;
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

        .badge-vencida-critica { background-color: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }
        .badge-proxima-7       { background-color: #fef3c7; color: #92400e; border: 1px solid #fde68a; }
        .badge-proxima-30      { background-color: #e0f2fe; color: #0369a1; border: 1px solid #bae6fd; }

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
                    Tel: {{ $empresa->telefono ?? '(809) 567-8900' }} | Email: {{ $empresa->correo ?? 'info@veterinaria.com' }}
                </div>
            </td>
            <td style="width: 45%;" class="doc-title-container">
                <div class="doc-title">Refuerzos Pendientes & Recall</div>
                <div class="doc-subtitle">Pacientes en Riesgo Inmunológico ({{ $diasAnticipacion }} días)</div>
                <div class="doc-date">Fecha de Emisión: {{ now()->format('d/m/Y h:i A') }}</div>
            </td>
        </tr>
    </table>

    <!-- Barra de Alerta -->
    <div class="alert-bar">
        <strong>ALERTA DE SEGUIMIENTO EPIDEMIOLÓGICO:</strong> Los pacientes listados a continuación presentan esquema de revacunación vencido o próximo a expirar en un plazo menor a {{ $diasAnticipacion }} días. Se recomienda ejecutar el protocolo de notificación telefónica o mensajería preventiva inmediata.
    </div>

    <!-- Tarjetas KPI -->
    <table class="kpi-table">
        <tr>
            <td class="kpi-card" style="width: 25%;">
                <div class="kpi-title">Total en Riesgo</div>
                <div class="kpi-value" style="color: #991b1b;">{{ $totalEnRiesgo }}</div>
                <div class="kpi-sub">Total casos auditados</div>
            </td>
            <td class="kpi-card" style="width: 25%;">
                <div class="kpi-title">Vencidas (Críticas)</div>
                <div class="kpi-value" style="color: #b91c1c;">{{ $totalVencidas }}</div>
                <div class="kpi-sub">Dosis ya expiradas</div>
            </td>
            <td class="kpi-card" style="width: 25%;">
                <div class="kpi-title">Próximos 7 Días</div>
                <div class="kpi-value" style="color: #d97706;">{{ $totalProximos7 }}</div>
                <div class="kpi-sub">Urgente contacto</div>
            </td>
            <td class="kpi-card" style="width: 25%;">
                <div class="kpi-title">Próximos 8-{{ $diasAnticipacion }} Días</div>
                <div class="kpi-value" style="color: #0284c7;">{{ $totalProximos30 }}</div>
                <div class="kpi-sub">Campañas preventivas</div>
            </td>
        </tr>
    </table>

    <!-- Tabla de Pacientes y Contacto para Recall -->
    <table class="records-table">
        <thead>
            <tr>
                <th style="width: 4%;">#</th>
                <th style="width: 19%;">Paciente</th>
                <th style="width: 23%;">Propietario & Teléfono</th>
                <th style="width: 20%;">Vacuna / Biológico</th>
                <th style="width: 12%;">Fecha Límite</th>
                <th style="width: 10%;">Atraso / Resto</th>
                <th style="width: 12%;">Prioridad</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pendientes as $index => $vac)
                @php
                    $diasDiff = now()->startOfDay()->diffInDays(\Carbon\Carbon::parse($vac->proxima_fecha)->startOfDay(), false);
                    $isOverdue = $diasDiff < 0;
                    $absDays = abs($diasDiff);

                    if ($isOverdue) {
                        $priorityLabel = 'Vencida Crítica';
                        $priorityBadge = 'badge-vencida-critica';
                        $diffText = "{$absDays} d atraso";
                    } elseif ($absDays <= 7) {
                        $priorityLabel = 'Urgente (7d)';
                        $priorityBadge = 'badge-proxima-7';
                        $diffText = "en {$absDays} días";
                    } else {
                        $priorityLabel = 'Preventivo';
                        $priorityBadge = 'badge-proxima-30';
                        $diffText = "en {$absDays} días";
                    }
                @endphp
                <tr>
                    <td class="text-center font-bold" style="color: #64748b;">{{ $index + 1 }}</td>
                    <td>
                        <strong style="color: #0f172a; font-size: 8.5px;">{{ $vac->mascota?->nombre ?? 'N/A' }}</strong>
                        <br>
                        <span style="font-size: 7px; color: #475569;">
                            {{ $vac->mascota?->raza?->especie?->nombre ?? 'Animal' }} ({{ $vac->mascota?->raza?->nombre ?? 'Mestizo' }})
                        </span>
                    </td>
                    <td>
                        <strong style="color: #1e293b;">{{ $vac->mascota?->cliente?->nombre }} {{ $vac->mascota?->cliente?->apellido }}</strong>
                        <br>
                        <span style="font-size: 8px; font-weight: bold; color: #0f766e;">
                            📞 {{ $vac->mascota?->cliente?->telefono ?? 'Sin teléfono' }}
                        </span>
                    </td>
                    <td>
                        <strong style="color: #0f766e;">{{ $vac->vacuna?->nombre ?? 'Vacuna' }}</strong>
                        @if($vac->fecha_aplicacion)
                            <br><span style="font-size: 7px; color: #64748b;">Última: {{ \Carbon\Carbon::parse($vac->fecha_aplicacion)->format('d/m/Y') }}</span>
                        @endif
                    </td>
                    <td class="text-center">
                        <strong style="color: {{ $isOverdue ? '#b91c1c' : '#047857' }};">
                            {{ \Carbon\Carbon::parse($vac->proxima_fecha)->format('d/m/Y') }}
                        </strong>
                    </td>
                    <td class="text-center font-bold" style="color: {{ $isOverdue ? '#b91c1c' : '#0369a1' }}; font-size: 7.5px;">
                        {{ $diffText }}
                    </td>
                    <td class="text-center">
                        <span class="badge-urgencia {{ $priorityBadge }}">{{ $priorityLabel }}</span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center" style="padding: 16px; color: #64748b;">
                        ¡Excelente noticia! No existen refuerzos vencidos ni pacientes pendientes de vacunación en el rango seleccionado.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Protocolo de Contacto y Recall -->
    <div class="protocol-box">
        <strong>Protocolo Operativo de Campañas de Recall:</strong> Para pacientes en estado <em>Vencida Crítica</em>, contactar de inmediato vía telefónica destacando la vulnerabilidad inmunológica del paciente. Para estados <em>Urgente</em> y <em>Preventivo</em>, enviar recordatorio automático con link de confirmación de cita médica o agendamiento presencial.
    </div>

    <!-- Pie de Página -->
    <div class="footer-note">
        {{ $empresa->nombre_comercial ?? 'Clínica Veterinaria' }} | Informe de Gestión Preventiva | Generado el {{ now()->format('d/m/Y H:i:s') }}
    </div>

</body>
</html>
