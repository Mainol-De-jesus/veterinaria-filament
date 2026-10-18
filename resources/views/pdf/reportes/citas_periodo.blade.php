<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de Citas y Agenda Médica - {{ $empresa->nombre_comercial }}</title>
    <style>
        @page {
            margin: 10mm 12mm 12mm 12mm;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 9px;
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
            margin-bottom: 2px;
        }

        .company-legal {
            font-size: 8.5px;
            color: #475569;
        }

        .company-contact {
            font-size: 8px;
            color: #64748b;
            margin-top: 2px;
        }

        .report-title-container {
            text-align: right;
        }

        .report-title {
            font-size: 13px;
            font-weight: bold;
            color: #0f172a;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .report-subtitle {
            font-size: 9px;
            color: #1e3a8a;
            font-weight: bold;
            margin-top: 2px;
        }

        .report-meta {
            font-size: 8px;
            color: #64748b;
            margin-top: 2px;
        }

        /* Banner de Filtros Aplicados */
        .filter-badge-bar {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 4px;
            padding: 5px 8px;
            margin-bottom: 8px;
            font-size: 8px;
        }

        .filter-tag {
            display: inline-block;
            background-color: #e2e8f0;
            color: #334155;
            padding: 2px 6px;
            border-radius: 3px;
            font-weight: bold;
            margin-right: 8px;
        }

        /* Tarjetas de Métricas KPI */
        .kpi-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }

        .kpi-card {
            border: 1px solid #cbd5e1;
            border-radius: 4px;
            padding: 6px 8px;
            text-align: center;
            background-color: #ffffff;
        }

        .kpi-primary { border-top: 3px solid #1e3a8a; }
        .kpi-success { border-top: 3px solid #16a34a; }
        .kpi-info    { border-top: 3px solid #0284c7; }
        .kpi-warning { border-top: 3px solid #d97706; }
        .kpi-danger  { border-top: 3px solid #dc2626; }

        .kpi-label {
            font-size: 7.5px;
            font-weight: bold;
            color: #64748b;
            text-transform: uppercase;
            margin-bottom: 2px;
        }

        .kpi-value {
            font-size: 13px;
            font-weight: bold;
            color: #0f172a;
        }

        .kpi-sub {
            font-size: 7.5px;
            color: #64748b;
        }

        /* Tablas de Contenido */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
            font-size: 8px;
        }

        .data-table th {
            background-color: #1e3a8a;
            color: #ffffff;
            font-weight: bold;
            text-align: left;
            padding: 5px 6px;
            font-size: 8px;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            border: 1px solid #1e3a8a;
        }

        .data-table td {
            border: 1px solid #e2e8f0;
            padding: 4.5px 6px;
            color: #1e293b;
            vertical-align: middle;
        }

        .data-table tr:nth-child(even) td {
            background-color: #f8fafc;
        }

        /* Badges de Estado */
        .badge {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 7.5px;
            font-weight: bold;
            text-transform: uppercase;
            text-align: center;
        }

        .badge-atendida   { background-color: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
        .badge-confirmada { background-color: #e0f2fe; color: #0369a1; border: 1px solid #bae6fd; }
        .badge-pendiente  { background-color: #fef3c7; color: #92400e; border: 1px solid #fde68a; }
        .badge-cancelada  { background-color: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }

        /* Pie y Firmas */
        .footer-table {
            width: 100%;
            border-top: 1px solid #cbd5e1;
            margin-top: 10px;
            padding-top: 5px;
            font-size: 7.5px;
            color: #64748b;
        }

        .section-header {
            font-size: 9px;
            font-weight: bold;
            color: #1e3a8a;
            text-transform: uppercase;
            margin-bottom: 4px;
            border-bottom: 1px solid #cbd5e1;
            padding-bottom: 2px;
        }
    </style>
</head>
<body>

    {{-- ================= ENCABEZADO INSTITUCIONAL ================= --}}
    <table class="header-table">
        <tr>
            <td style="width: 55%;">
                <div class="company-name">{{ $empresa->nombre_comercial }}</div>
                <div class="company-legal">
                    {{ $empresa->razon_social }} &bull; RNC: <strong>{{ $empresa->rnc }}</strong>
                    @if($empresa->registro_mercantil) &bull; RM: <strong>{{ $empresa->registro_mercantil }}</strong> @endif
                </div>
                <div class="company-contact">
                    {{ $empresa->direccion }}@if($empresa->sector), {{ $empresa->sector }}@endif, {{ $empresa->ciudad }}<br>
                    Tel: <strong>{{ $empresa->telefono }}</strong>
                    @if($empresa->celular_whatsapp) &bull; WhatsApp: <strong>{{ $empresa->celular_whatsapp }}</strong> @endif
                    &bull; Correo: <strong>{{ $empresa->correo }}</strong>
                </div>
            </td>
            <td style="width: 45%;" class="report-title-container">
                <div class="report-title">Reporte de Citas y Agenda Médica</div>
                <div class="report-subtitle">
                    Período: {{ \Carbon\Carbon::parse($fechaInicio)->format('d/m/Y') }} al {{ \Carbon\Carbon::parse($fechaFin)->format('d/m/Y') }}
                </div>
                <div class="report-meta">
                    Emisión: {{ now()->format('d/m/Y h:i A') }} &bull; Usuario: Sistema Administrativo
                </div>
            </td>
        </tr>
    </table>

    {{-- ================= FILTROS APLICADOS ================= --}}
    <div class="filter-badge-bar">
        <strong>Filtros aplicados:</strong>
        <span class="filter-tag">Rango: {{ \Carbon\Carbon::parse($fechaInicio)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($fechaFin)->format('d/m/Y') }}</span>
        <span class="filter-tag">Médico: {{ $veterinarioFiltro ? $veterinarioFiltro->nombre_completo : 'Todos los Veterinarios' }}</span>
        <span class="filter-tag">Estado: {{ !empty($estado) ? ucfirst($estado) : 'Todos los Estados' }}</span>
        <span class="filter-tag" style="background-color: #eff6ff; color: #1e40af;">Total Registros: {{ $totalCitas }}</span>
    </div>

    {{-- ================= TARJETAS KPI ================= --}}
    <table class="kpi-table">
        <tr>
            <td style="width: 20%; padding-right: 4px;">
                <div class="kpi-card kpi-primary">
                    <div class="kpi-label">Total Agendadas</div>
                    <div class="kpi-value">{{ $totalCitas }}</div>
                    <div class="kpi-sub">100% de citas</div>
                </div>
            </td>
            <td style="width: 20%; padding-left: 2px; padding-right: 2px;">
                <div class="kpi-card kpi-success">
                    <div class="kpi-label">Atendidas</div>
                    <div class="kpi-value" style="color: #166534;">{{ $atendidas }}</div>
                    <div class="kpi-sub">{{ $tasaCumplimiento }}% efectividad</div>
                </div>
            </td>
            <td style="width: 20%; padding-left: 2px; padding-right: 2px;">
                <div class="kpi-card kpi-info">
                    <div class="kpi-label">Confirmadas</div>
                    <div class="kpi-value" style="color: #0369a1;">{{ $confirmadas }}</div>
                    <div class="kpi-sub">En espera de turno</div>
                </div>
            </td>
            <td style="width: 20%; padding-left: 2px; padding-right: 2px;">
                <div class="kpi-card kpi-warning">
                    <div class="kpi-label">Pendientes</div>
                    <div class="kpi-value" style="color: #92400e;">{{ $pendientes }}</div>
                    <div class="kpi-sub">Sin confirmar</div>
                </div>
            </td>
            <td style="width: 20%; padding-left: 4px;">
                <div class="kpi-card kpi-danger">
                    <div class="kpi-label">Canceladas</div>
                    <div class="kpi-value" style="color: #991b1b;">{{ $canceladas }}</div>
                    <div class="kpi-sub">{{ $tasaCancelacion }}% inasistencia</div>
                </div>
            </td>
        </tr>
    </table>

    {{-- ================= TABLA DETALLADA DE CITAS ================= --}}
    <div class="section-header">Listado Detallado de Citas en el Período</div>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 6%;"># Cita</th>
                <th style="width: 13%;">Fecha y Hora</th>
                <th style="width: 17%;">Paciente (Especie/Raza)</th>
                <th style="width: 20%;">Propietario / Contacto</th>
                <th style="width: 18%;">Médico Veterinario</th>
                <th style="width: 16%;">Motivo / Observación</th>
                <th style="width: 10%; text-align: center;">Estado</th>
            </tr>
        </thead>
        <tbody>
            @forelse($citas as $cita)
                <tr>
                    <td class="font-bold text-center">#{{ $cita->id_cita }}</td>
                    <td>
                        <strong>{{ \Carbon\Carbon::parse($cita->fecha_hora)->format('d/m/Y') }}</strong><br>
                        <span class="text-muted">{{ \Carbon\Carbon::parse($cita->fecha_hora)->format('h:i A') }}</span>
                    </td>
                    <td>
                        <strong style="color: #1e3a8a;">{{ $cita->mascota?->nombre ?? 'N/D' }}</strong><br>
                        <span class="text-muted">
                            {{ $cita->mascota?->raza?->especie?->nombre ?? 'N/D' }} &bull; {{ $cita->mascota?->raza?->nombre ?? 'Mestizo' }}
                        </span>
                    </td>
                    <td>
                        <strong>{{ $cita->mascota?->cliente?->nombre_completo ?? 'N/D' }}</strong><br>
                        <span class="text-muted">Tel: {{ $cita->mascota?->cliente?->telefono ?? 'N/D' }}</span>
                    </td>
                    <td>
                        <strong>Dr(a). {{ $cita->empleado?->nombre_completo ?? 'Sin asignar' }}</strong><br>
                        <span class="text-muted" style="font-size: 7.5px;">{{ $cita->empleado?->puesto?->nombre ?? 'Veterinario' }}</span>
                    </td>
                    <td>{{ \Illuminate\Support\Str::limit($cita->motivo ?: 'Consulta general programada', 45) }}</td>
                    <td class="text-center">
                        <span class="badge badge-{{ $cita->estado }}">
                            {{ $cita->estado }}
                        </span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center" style="padding: 15px; color: #64748b;">
                        <em>No se encontraron registros de citas para el rango de fechas y filtros seleccionados.</em>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- ================= RESUMEN POR VETERINARIO ================= --}}
    @if($resumenVeterinarios->count() > 0 && empty($idEmpleado))
        <div class="section-header" style="margin-top: 8px;">Distribución y Cumplimiento por Médico Veterinario</div>
        <table class="data-table" style="width: 80%; margin-bottom: 12px;">
            <thead>
                <tr>
                    <th style="width: 35%;">Médico Veterinario</th>
                    <th style="width: 25%;">Especialidad / Puesto</th>
                    <th style="width: 10%; text-align: center;">Total Citas</th>
                    <th style="width: 10%; text-align: center;">Atendidas</th>
                    <th style="width: 10%; text-align: center;">Pendientes</th>
                    <th style="width: 10%; text-align: center;">Canceladas</th>
                </tr>
            </thead>
            <tbody>
                @foreach($resumenVeterinarios as $vet)
                    <tr>
                        <td><strong>{{ $vet['nombre'] }}</strong></td>
                        <td class="text-muted">{{ $vet['puesto'] }}</td>
                        <td class="text-center font-bold">{{ $vet['total'] }}</td>
                        <td class="text-center" style="color: #166534; font-weight: bold;">{{ $vet['atendidas'] }}</td>
                        <td class="text-center" style="color: #92400e;">{{ $vet['pendientes'] }}</td>
                        <td class="text-center" style="color: #991b1b;">{{ $vet['canceladas'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    {{-- ================= PIE DE PÁGINA ================= --}}
    <table class="footer-table">
        <tr>
            <td style="width: 60%;">
                <strong>{{ $empresa->nombre_comercial }}</strong> &bull; {{ $empresa->eslogan }}<br>
                {{ $empresa->horario_atencion }} &bull; Reporte emitido automáticamente desde el Sistema Integral de Gestión.
            </td>
            <td style="width: 40%; text-align: right;">
                Firma y Control Administrativo: ___________________________<br>
                Documento de Auditoría y Gestión Clínica
            </td>
        </tr>
    </table>

</body>
</html>
