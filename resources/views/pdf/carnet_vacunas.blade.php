<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Carnet de Vacunación - {{ $mascota->nombre }}</title>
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
        .text-primary { color: #0d9488; }
        .uppercase { text-transform: uppercase; }

        /* Cabecera Principal */
        .header-table {
            width: 100%;
            border-bottom: 2.5px solid #0d9488;
            padding-bottom: 10px;
            margin-bottom: 12px;
        }

        .header-table td {
            vertical-align: middle;
        }

        .company-name {
            font-size: 17px;
            font-weight: bold;
            color: #0f766e;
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
            font-size: 13px;
            font-weight: bold;
            color: #0f172a;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .doc-folio {
            font-size: 12px;
            font-weight: bold;
            color: #0d9488;
            margin-top: 2px;
        }

        .doc-date {
            font-size: 8px;
            color: #64748b;
            margin-top: 2px;
        }

        .badge-status {
            display: inline-block;
            padding: 2.5px 7px;
            border-radius: 4px;
            font-size: 8px;
            font-weight: bold;
            text-transform: uppercase;
            margin-top: 3px;
        }

        .badge-aldia     { background-color: #d1fae5; color: #065f46; border: 1px solid #a7f3d0; }
        .badge-pendiente { background-color: #fef3c7; color: #92400e; border: 1px solid #fde68a; }
        .badge-vencida   { background-color: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }

        /* KPI Cards */
        .kpi-table {
            width: 100%;
            margin-bottom: 12px;
            border-collapse: separate;
            border-spacing: 6px 0;
        }

        .kpi-card {
            background-color: #f0fdfa;
            border: 1px solid #ccfbf1;
            border-radius: 5px;
            padding: 7px 10px;
            text-align: center;
            vertical-align: middle;
        }

        .kpi-title {
            font-size: 7.5px;
            font-weight: bold;
            color: #0f766e;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }

        .kpi-value {
            font-size: 13px;
            font-weight: bold;
            color: #115e59;
            margin-top: 2px;
        }

        .kpi-sub {
            font-size: 7px;
            color: #64748b;
            margin-top: 1px;
        }

        /* Cajas de Información */
        .info-card {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 5px;
            margin-bottom: 10px;
        }

        .card-header-bar {
            background-color: #0f766e;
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

        /* Tabla de Registros */
        .section-heading {
            font-size: 10px;
            font-weight: bold;
            color: #0f766e;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin: 12px 0 6px 0;
            padding-bottom: 3px;
            border-bottom: 1.5px solid #ccfbf1;
        }

        .records-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 4px;
        }

        .records-table th {
            background-color: #0f766e;
            color: #ffffff;
            font-size: 8px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            padding: 5px 6px;
            border: 1px solid #0f766e;
            text-align: left;
        }

        .records-table td {
            font-size: 8.5px;
            padding: 4.5px 6px;
            border: 1px solid #e2e8f0;
            vertical-align: top;
        }

        .records-table tr:nth-child(even) td {
            background-color: #f8fafc;
        }

        .badge {
            display: inline-block;
            padding: 1.5px 5px;
            border-radius: 3px;
            font-size: 7.5px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .badge-confirmada { background-color: #d1fae5; color: #065f46; }
        .badge-pendiente  { background-color: #fef3c7; color: #92400e; }
        .badge-vencida    { background-color: #fee2e2; color: #991b1b; }
        .badge-reagendada { background-color: #e0e7ff; color: #3730a3; }
        .badge-cancelada  { background-color: #f1f5f9; color: #475569; }

        /* Certificación y Firmas */
        .cert-box {
            background-color: #f0fdfa;
            border: 1px solid #a7f3d0;
            border-radius: 5px;
            padding: 7px 10px;
            margin-top: 10px;
            font-size: 8px;
            color: #0f766e;
            line-height: 1.35;
        }

        .signatures-table {
            width: 100%;
            margin-top: 25px;
            border-collapse: collapse;
        }

        .signatures-table td {
            width: 50%;
            vertical-align: top;
            text-align: center;
            padding: 0 20px;
        }

        .signature-line {
            border-top: 1.2px solid #0f172a;
            margin-bottom: 4px;
            margin-left: 20px;
            margin-right: 20px;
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
            margin-top: 18px;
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
        $totalDosis = $vacunaciones->count();
        $confirmadas = $vacunaciones->where('confirmado', true)->count();
        $proximaDosis = $vacunaciones->filter(fn($v) => $v->proxima_fecha && $v->proxima_fecha >= now())
                                    ->sortBy('proxima_fecha')
                                    ->first();
        $vencidas = $vacunaciones->filter(fn($v) => $v->proxima_fecha && $v->proxima_fecha < now() && !$v->confirmado)->count();
        $estadoGeneral = $vencidas > 0 ? 'Con Refuerzos Pendientes' : ($confirmadas > 0 ? 'Esquema al Día' : 'Iniciando Esquema');
        $badgeClass = $vencidas > 0 ? 'badge-vencida' : ($confirmadas > 0 ? 'badge-aldia' : 'badge-pendiente');
    @endphp

    <!-- Cabecera Principal -->
    <table class="header-table">
        <tr>
            <td style="width: 58%;">
                <div class="company-name">{{ $empresa->nombre_comercial ?? 'CLÍNICA VETERINARIA' }}</div>
                <div class="company-legal">
                    {{ $empresa->razon_social ?? 'Servicios Veterinarios Especializados' }}
                    @if(!empty($empresa->rnc)) | RNC: {{ $empresa->rnc }} @endif
                </div>
                <div class="company-contact">
                    {{ $empresa->direccion ?? 'Calle Principal #123' }}
                    @if(!empty($empresa->ciudad)), {{ $empresa->ciudad }} @endif
                    @if(!empty($empresa->pais)), {{ $empresa->pais }} @endif
                    <br>
                    Tel: {{ $empresa->telefono ?? 'N/A' }} | Email: {{ $empresa->correo ?? 'info@veterinaria.com' }}
                </div>
            </td>
            <td style="width: 42%;" class="doc-badge-container">
                <div class="doc-title">Carnet de Vacunación</div>
                <div class="doc-folio">EXP-{{ str_pad($mascota->id_mascota, 5, '0', STR_PAD_LEFT) }}</div>
                <div class="doc-date">Fecha de Emisión: {{ now()->format('d/m/Y h:i A') }}</div>
                <span class="badge-status {{ $badgeClass }}">{{ $estadoGeneral }}</span>
            </td>
        </tr>
    </table>

    <!-- Tarjetas KPI Resumen -->
    <table class="kpi-table">
        <tr>
            <td class="kpi-card" style="width: 25%;">
                <div class="kpi-title">Dosis Registradas</div>
                <div class="kpi-value">{{ $totalDosis }}</div>
                <div class="kpi-sub">Historial acumulado</div>
            </td>
            <td class="kpi-card" style="width: 25%;">
                <div class="kpi-title">Inmunizaciones OK</div>
                <div class="kpi-value">{{ $confirmadas }}</div>
                <div class="kpi-sub">Dosis confirmadas</div>
            </td>
            <td class="kpi-card" style="width: 25%;">
                <div class="kpi-title">Refuerzos Pendientes</div>
                <div class="kpi-value" style="color: {{ $vencidas > 0 ? '#b91c1c' : '#059669' }};">
                    {{ $vencidas }}
                </div>
                <div class="kpi-sub">{{ $vencidas > 0 ? 'Requiere atención' : 'Sin atrasos' }}</div>
            </td>
            <td class="kpi-card" style="width: 25%;">
                <div class="kpi-title">Próximo Refuerzo</div>
                <div class="kpi-value" style="font-size: 11px;">
                    {{ $proximaDosis ? \Carbon\Carbon::parse($proximaDosis->proxima_fecha)->format('d/m/Y') : 'N/A' }}
                </div>
                <div class="kpi-sub">{{ $proximaDosis ? ($proximaDosis->vacuna?->nombre ?? 'Refuerzo') : 'Al día' }}</div>
            </td>
        </tr>
    </table>

    <!-- Ficha de Identificación: Paciente y Propietario -->
    <table class="w-100" style="margin-bottom: 8px;">
        <tr>
            <!-- Datos del Paciente -->
            <td style="width: 52%; vertical-align: top; padding-right: 5px;">
                <div class="info-card">
                    <div class="card-header-bar">Identificación del Paciente</div>
                    <table class="info-table">
                        <tr>
                            <td style="width: 50%;">
                                <span class="info-label">Nombre del Paciente:</span>
                                <span class="info-data" style="font-size: 11px; color: #0f766e;">{{ $mascota->nombre }}</span>
                            </td>
                            <td style="width: 50%;">
                                <span class="info-label">Especie:</span>
                                <span class="info-data">{{ $mascota->raza?->especie?->nombre ?? 'Canino / Felino' }}</span>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <span class="info-label">Raza:</span>
                                <span class="info-data">{{ $mascota->raza?->nombre ?? 'Mestizo' }}</span>
                            </td>
                            <td>
                                <span class="info-label">Sexo:</span>
                                <span class="info-data">{{ $mascota->sexo === 'M' ? 'Macho' : 'Hembra' }}</span>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <span class="info-label">Color / Pelaje:</span>
                                <span class="info-data">{{ $mascota->color ?? 'No registrado' }}</span>
                            </td>
                            <td>
                                <span class="info-label">Peso de Control:</span>
                                <span class="info-data">{{ $mascota->peso ? $mascota->peso . ' kg' : 'N/A' }}</span>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <span class="info-label">F. Nacimiento / Edad:</span>
                                <span class="info-data">
                                    {{ $mascota->fecha_nacimiento ? \Carbon\Carbon::parse($mascota->fecha_nacimiento)->format('d/m/Y') : 'Desconocida' }}
                                    @if($mascota->fecha_nacimiento)
                                        ({{ \Carbon\Carbon::parse($mascota->fecha_nacimiento)->age }} años)
                                    @endif
                                </span>
                            </td>
                            <td>
                                <span class="info-label">Microchip / Tatuaje:</span>
                                <span class="info-data">{{ $mascota->microchip ?? 'N/A' }}</span>
                            </td>
                        </tr>
                    </table>
                </div>
            </td>

            <!-- Datos del Propietario -->
            <td style="width: 48%; vertical-align: top; padding-left: 5px;">
                <div class="info-card">
                    <div class="card-header-bar">Datos del Propietario / Titular</div>
                    <table class="info-table">
                        <tr>
                            <td colspan="2">
                                <span class="info-label">Nombre Completo:</span>
                                <span class="info-data">{{ $mascota->cliente?->nombre }} {{ $mascota->cliente?->apellido }}</span>
                            </td>
                        </tr>
                        <tr>
                            <td style="width: 50%;">
                                <span class="info-label">Cédula / RNC:</span>
                                <span class="info-data">{{ $mascota->cliente?->cedula ?? 'N/A' }}</span>
                            </td>
                            <td style="width: 50%;">
                                <span class="info-label">Teléfono:</span>
                                <span class="info-data" style="color: #0f766e;">{{ $mascota->cliente?->telefono ?? 'N/A' }}</span>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2">
                                <span class="info-label">Correo Electrónico:</span>
                                <span class="info-data">{{ $mascota->cliente?->email ?? 'N/A' }}</span>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2">
                                <span class="info-label">Dirección:</span>
                                <span class="info-data">{{ $mascota->cliente?->direccion ?? 'Santo Domingo, R.D.' }}</span>
                            </td>
                        </tr>
                    </table>
                </div>
            </td>
        </tr>
    </table>

    <!-- Historial Detallado de Inmunizaciones -->
    <div class="section-heading">Historial Cronológico de Inmunizaciones y Vacunas Aplicadas</div>

    <table class="records-table">
        <thead>
            <tr>
                <th style="width: 4%;">#</th>
                <th style="width: 25%;">Vacuna / Biológico</th>
                <th style="width: 12%;">F. Aplicación</th>
                <th style="width: 10%;">Peso/Temp</th>
                <th style="width: 14%;">Próximo Refuerzo</th>
                <th style="width: 11%;">Estado</th>
                <th style="width: 24%;">Médico Veterinario / Obs.</th>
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
                    <td>
                        <strong style="color: #0f766e; font-size: 9px;">{{ $vac->vacuna?->nombre ?? 'Vacuna' }}</strong>
                        @if($vac->vacuna?->descripcion)
                            <br><span style="font-size: 7.5px; color: #64748b;">{{ \Illuminate\Support\Str::limit($vac->vacuna->descripcion, 45) }}</span>
                        @endif
                    </td>
                    <td class="text-center">
                        {{ $vac->fecha_aplicacion ? \Carbon\Carbon::parse($vac->fecha_aplicacion)->format('d/m/Y') : '-' }}
                        @if($vac->hora_aplicacion)
                            <br><span style="font-size: 7px; color: #64748b;">{{ substr($vac->hora_aplicacion, 0, 5) }}</span>
                        @endif
                    </td>
                    <td class="text-center">
                        @if($vac->peso) {{ $vac->peso }} kg <br> @endif
                        @if($vac->temperatura) <span style="font-size: 7.5px; color: #64748b;">{{ $vac->temperatura }} °C</span> @else - @endif
                    </td>
                    <td class="text-center">
                        @if($vac->proxima_fecha)
                            <strong style="color: {{ $isOverdue ? '#b91c1c' : '#047857' }};">
                                {{ \Carbon\Carbon::parse($vac->proxima_fecha)->format('d/m/Y') }}
                            </strong>
                            @if($isOverdue)
                                <br><span style="font-size: 7px; color: #b91c1c; font-weight: bold;">(Vencida)</span>
                            @endif
                        @else
                            <span class="text-muted">No requerida</span>
                        @endif
                    </td>
                    <td class="text-center">
                        <span class="badge {{ $badgeStyle }}">{{ $statusLabel }}</span>
                    </td>
                    <td>
                        <span style="font-size: 8px; font-weight: 600; color: #334155;">{{ $vetName }}</span>
                        @if($vac->observaciones)
                            <br><span style="font-size: 7.5px; color: #64748b;">{{ $vac->observaciones }}</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center" style="padding: 16px; color: #64748b;">
                        No existen registros de inmunizaciones o vacunas aplicadas para este paciente.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Certificación de Control Biológico -->
    <div class="cert-box">
        <strong>Certificación Médica de Medicina Preventiva:</strong> Se hace constar que los biológicos administrados han sido conservados bajo estrictos parámetros de bioseguridad y cadena de frío reglamentaria (2°C a 8°C). Este carnet constituye constancia médica oficial y debe ser presentado en cada valoración clínica, viaje o procedimiento quirúrgico.
    </div>

    <!-- Bloque de Firmas y Sello Oficial -->
    <table class="signatures-table">
        <tr>
            <td>
                <div class="signature-line"></div>
                <div class="signature-title">Médico Veterinario Tratante</div>
                <div class="signature-sub">Firma Autorizada y Exequátur</div>
            </td>
            <td>
                <div class="signature-line"></div>
                <div class="signature-title">{{ $empresa->nombre_comercial ?? 'Dirección Médica Veterinaria' }}</div>
                <div class="signature-sub">Sello Institucional de Validación</div>
            </td>
        </tr>
    </table>

    <!-- Pie de Página -->
    <div class="footer-note">
        {{ $empresa->nombre_comercial ?? 'Clínica Veterinaria' }} | Documento generado el {{ now()->format('d/m/Y H:i:s') }} | Sistema de Gestión Veterinaria Filament v3
    </div>

</body>
</html>
