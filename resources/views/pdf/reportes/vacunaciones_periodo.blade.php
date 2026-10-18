<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de Vacunación por Período - {{ $empresa->nombre_comercial }}</title>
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

        /* Cabecera */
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

        .doc-period {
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
            color: #0f766e;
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
            vertical-align: top;
        }

        .records-table tr:nth-child(even) td {
            background-color: #f8fafc;
        }

        .badge {
            display: inline-block;
            padding: 1.5px 4px;
            border-radius: 3px;
            font-size: 7px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .badge-confirmada { background-color: #d1fae5; color: #065f46; }
        .badge-pendiente  { background-color: #fef3c7; color: #92400e; }
        .badge-vencida    { background-color: #fee2e2; color: #991b1b; }
        .badge-reagendada { background-color: #e0e7ff; color: #3730a3; }
        .badge-cancelada  { background-color: #f1f5f9; color: #475569; }

        /* Distribución resumen */
        .summary-box {
            background-color: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 4px;
            padding: 6px 8px;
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

        /* Footer */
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
                    | Tel: {{ $empresa->telefono ?? '(809) 567-8900' }} | Email: {{ $empresa->correo ?? 'info@veterinaria.com' }}
                </div>
            </td>
            <td style="width: 45%;" class="doc-title-container">
                <div class="doc-title">Control y Agenda de Vacunaciones</div>
                <div class="doc-period">Período: {{ \Carbon\Carbon::parse($fechaInicio)->format('d/m/Y') }} al {{ \Carbon\Carbon::parse($fechaFin)->format('d/m/Y') }}</div>
                <div class="doc-date">Generado el {{ now()->format('d/m/Y h:i A') }}</div>
            </td>
        </tr>
    </table>

    <!-- Barra de Filtros Aplicados -->
    <div class="filter-bar">
        <span class="filter-item">
            <span class="filter-label">Filtro Período:</span>
            {{ \Carbon\Carbon::parse($fechaInicio)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($fechaFin)->format('d/m/Y') }}
        </span>
        @if($filtroVacunaNombre)
            <span class="filter-item">
                <span class="filter-label">Biológico:</span> {{ $filtroVacunaNombre }}
            </span>
        @endif
        @if($estadoVacuna)
            <span class="filter-item">
                <span class="filter-label">Estado:</span> {{ ucfirst($estadoVacuna) }}
            </span>
        @endif
        <span class="filter-item">
            <span class="filter-label">Registros Listados:</span> {{ $vacunaciones->count() }}
        </span>
    </div>

    <!-- Tarjetas KPI -->
    <table class="kpi-table">
        <tr>
            <td class="kpi-card" style="width: 20%;">
                <div class="kpi-title">Total Inmunizaciones</div>
                <div class="kpi-value">{{ $totalInmunizaciones }}</div>
                <div class="kpi-sub">En período seleccionado</div>
            </td>
            <td class="kpi-card" style="width: 20%;">
                <div class="kpi-title">Confirmadas / Aplicadas</div>
                <div class="kpi-value" style="color: #059669;">{{ $confirmadas }}</div>
                <div class="kpi-sub">Biológico inoculado</div>
            </td>
            <td class="kpi-card" style="width: 20%;">
                <div class="kpi-title">Pendientes / Agendadas</div>
                <div class="kpi-value" style="color: #d97706;">{{ $pendientes }}</div>
                <div class="kpi-sub">Por aplicar</div>
            </td>
            <td class="kpi-card" style="width: 20%;">
                <div class="kpi-title">Refuerzos Vencidos</div>
                <div class="kpi-value" style="color: #dc2626;">{{ $vencidas }}</div>
                <div class="kpi-sub">Requieren recall urgente</div>
            </td>
            <td class="kpi-card" style="width: 20%;">
                <div class="kpi-title">Tasa de Cobertura</div>
                <div class="kpi-value" style="color: #0f766e;">{{ $tasaCumplimiento }}%</div>
                <div class="kpi-sub">Efectividad inmunológica</div>
            </td>
        </tr>
    </table>

    <!-- Distribución por Vacuna / Biológico -->
    @if($porTipoVacuna->isNotEmpty())
        <div class="summary-box">
            <div class="summary-title">Distribución de Aplicaciones por Tipo de Vacuna:</div>
            <div>
                @foreach($porTipoVacuna as $tipo)
                    <span class="summary-chip">
                        <strong>{{ $tipo['nombre'] }}:</strong> {{ $tipo['total'] }} ({{ $tipo['porcentaje'] }}%)
                    </span>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Tabla Detallada de Inmunizaciones -->
    <table class="records-table">
        <thead>
            <tr>
                <th style="width: 3%;">#</th>
                <th style="width: 8%;">Fecha / Hora</th>
                <th style="width: 17%;">Paciente</th>
                <th style="width: 17%;">Propietario & Contacto</th>
                <th style="width: 16%;">Vacuna / Antígeno</th>
                <th style="width: 10%;">Próx. Refuerzo</th>
                <th style="width: 9%;">Estado</th>
                <th style="width: 20%;">Médico Veterinario / Obs.</th>
            </tr>
        </thead>
        <tbody>
            @forelse($vacunaciones as $index => $vac)
                @php
                    $isOverdue = $vac->proxima_fecha && $vac->proxima_fecha < now() && !$vac->confirmado;
                    $statusLabel = $isOverdue ? 'Vencida' : ($vac->estado_vacuna ? ucfirst($vac->estado_vacuna) : ($vac->confirmado ? 'Confirmada' : 'Pendiente'));
                    $badgeStyle = $isOverdue ? 'badge-vencida' : match(strtolower($vac->estado_vacuna ?? '')) {
                        'confirmada', 'aplicada' => 'badge-confirmada',
                        'reagendada' => 'badge-reagendada',
                        'cancelada' => 'badge-cancelada',
                        default => 'badge-pendiente',
                    };
                    $vetName = $vac->consulta?->veterinario
                        ? ($vac->consulta->veterinario->nombre . ' ' . $vac->consulta->veterinario->apellido)
                        : 'Médico Veterinario de Planta';
                @endphp
                <tr>
                    <td class="text-center font-bold" style="color: #64748b;">{{ $index + 1 }}</td>
                    <td class="text-center">
                        <strong>{{ $vac->fecha_aplicacion ? \Carbon\Carbon::parse($vac->fecha_aplicacion)->format('d/m/Y') : '-' }}</strong>
                        @if($vac->hora_aplicacion)
                            <br><span style="font-size: 7px; color: #64748b;">{{ substr($vac->hora_aplicacion, 0, 5) }}</span>
                        @endif
                    </td>
                    <td>
                        <strong style="color: #0f766e; font-size: 8.5px;">{{ $vac->mascota?->nombre ?? 'N/A' }}</strong>
                        <br>
                        <span style="font-size: 7px; color: #475569;">
                            {{ $vac->mascota?->raza?->especie?->nombre ?? 'Animal' }} - {{ $vac->mascota?->raza?->nombre ?? 'Mestizo' }}
                            ({{ $vac->mascota?->sexo === 'M' ? 'Macho' : 'Hembra' }})
                        </span>
                    </td>
                    <td>
                        <span class="font-bold">{{ $vac->mascota?->cliente?->nombre }} {{ $vac->mascota?->cliente?->apellido }}</span>
                        <br>
                        <span style="font-size: 7px; color: #0f766e;">Tel: {{ $vac->mascota?->cliente?->telefono ?? 'N/A' }}</span>
                    </td>
                    <td>
                        <strong style="color: #0f766e;">{{ $vac->vacuna?->nombre ?? 'Vacuna' }}</strong>
                        @if($vac->peso)
                            <br><span style="font-size: 7px; color: #64748b;">Peso: {{ $vac->peso }} kg @if($vac->temperatura) | Temp: {{ $vac->temperatura }}°C @endif</span>
                        @endif
                    </td>
                    <td class="text-center">
                        @if($vac->proxima_fecha)
                            <strong style="color: {{ $isOverdue ? '#b91c1c' : '#047857' }};">
                                {{ \Carbon\Carbon::parse($vac->proxima_fecha)->format('d/m/Y') }}
                            </strong>
                            @if($isOverdue)
                                <br><span style="font-size: 6.5px; color: #b91c1c; font-weight: bold;">(Vencida)</span>
                            @endif
                        @else
                            <span class="text-muted">N/A</span>
                        @endif
                    </td>
                    <td class="text-center">
                        <span class="badge {{ $badgeStyle }}">{{ $statusLabel }}</span>
                    </td>
                    <td>
                        <span style="font-size: 7.5px; font-weight: 600; color: #334155;">{{ $vetName }}</span>
                        @if($vac->observaciones)
                            <br><span style="font-size: 7px; color: #64748b;">{{ \Illuminate\Support\Str::limit($vac->observaciones, 55) }}</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center" style="padding: 18px; color: #64748b;">
                        No se registraron aplicaciones ni citas de vacunación para los criterios seleccionados en este período.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Pie de Página -->
    <div class="footer-note">
        {{ $empresa->nombre_comercial ?? 'Clínica Veterinaria' }} | Reporte emitido el {{ now()->format('d/m/Y H:i:s') }} | Sistema de Gestión Veterinaria Filament v3
    </div>

</body>
</html>
