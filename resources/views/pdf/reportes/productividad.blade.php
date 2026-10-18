<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de Productividad Médica - {{ $empresa->nombre_comercial }}</title>
    <style>
        @page {
            margin: 12mm 15mm 15mm 15mm;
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
            letter-spacing: 0.3px;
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
            margin-bottom: 10px;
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
            margin-bottom: 12px;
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
        .kpi-purple  { border-top: 3px solid #7c3aed; }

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

        /* Secciones */
        .section-header {
            font-size: 9.5px;
            font-weight: bold;
            color: #1e3a8a;
            text-transform: uppercase;
            margin-top: 8px;
            margin-bottom: 5px;
            border-bottom: 1.5px solid #cbd5e1;
            padding-bottom: 3px;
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
            padding: 5px 6px;
            color: #1e293b;
            vertical-align: middle;
        }

        .data-table tr:nth-child(even) td {
            background-color: #f8fafc;
        }

        .badge-status {
            display: inline-block;
            padding: 2px 5px;
            border-radius: 3px;
            font-size: 7.5px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .badge-cerrada { background-color: #dcfce7; color: #166534; }
        .badge-abierta { background-color: #fef3c7; color: #92400e; }

        /* Firmas y Pie */
        .signatures-table {
            width: 100%;
            margin-top: 25px;
            border-collapse: collapse;
        }

        .signature-box {
            width: 45%;
            text-align: center;
            vertical-align: top;
        }

        .signature-line {
            border-top: 1px solid #475569;
            width: 75%;
            margin: 0 auto 5px auto;
        }

        .signature-name {
            font-size: 8.5px;
            font-weight: bold;
            color: #0f172a;
        }

        .signature-role {
            font-size: 7.5px;
            color: #64748b;
        }

        .footer-table {
            width: 100%;
            border-top: 1px solid #cbd5e1;
            margin-top: 15px;
            padding-top: 5px;
            font-size: 7.5px;
            color: #64748b;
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
                <div class="report-title">Reporte de Productividad Médica</div>
                <div class="report-subtitle">
                    Período: {{ \Carbon\Carbon::parse($fechaInicio)->format('d/m/Y') }} al {{ \Carbon\Carbon::parse($fechaFin)->format('d/m/Y') }}
                </div>
                <div class="report-meta">
                    Emisión: {{ now()->format('d/m/Y h:i A') }} &bull; Dirección Operativa y Recursos Humanos
                </div>
            </td>
        </tr>
    </table>

    {{-- ================= FILTROS APLICADOS ================= --}}
    <div class="filter-badge-bar">
        <strong>Filtros aplicados:</strong>
        <span class="filter-tag">Período: {{ \Carbon\Carbon::parse($fechaInicio)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($fechaFin)->format('d/m/Y') }} ({{ $diasPeriodo }} días)</span>
        <span class="filter-tag">Profesional: {{ $veterinarioFiltro ? $veterinarioFiltro->nombre_completo : 'Todo el Personal Médico' }}</span>
        <span class="filter-tag" style="background-color: #eff6ff; color: #1e40af;">Total Consultas: {{ $totalConsultas }}</span>
    </div>

    {{-- ================= TARJETAS KPI ================= --}}
    <table class="kpi-table">
        <tr>
            <td style="width: 25%; padding-right: 4px;">
                <div class="kpi-card kpi-primary">
                    <div class="kpi-label">Consultas Totales</div>
                    <div class="kpi-value">{{ $totalConsultas }}</div>
                    <div class="kpi-sub">Atenciones clínicas</div>
                </div>
            </td>
            <td style="width: 25%; padding-left: 2px; padding-right: 2px;">
                <div class="kpi-card kpi-success">
                    <div class="kpi-label">Efectividad Diagnóstica</div>
                    <div class="kpi-value" style="color: #166534;">{{ $tasaResolucion }}%</div>
                    <div class="kpi-sub">{{ $consultasCerradas }} cerradas / {{ $consultasAbiertas }} abiertas</div>
                </div>
            </td>
            <td style="width: 25%; padding-left: 2px; padding-right: 2px;">
                <div class="kpi-card kpi-info">
                    <div class="kpi-label">Recetas Emitidas</div>
                    <div class="kpi-value" style="color: #0369a1;">{{ $totalRecetas }}</div>
                    <div class="kpi-sub">Prescripciones médicas</div>
                </div>
            </td>
            <td style="width: 25%; padding-left: 4px;">
                <div class="kpi-card kpi-purple">
                    <div class="kpi-label">Cumplimiento Citas</div>
                    <div class="kpi-value" style="color: #6b21a8;">{{ $tasaCumplimientoCitas }}%</div>
                    <div class="kpi-sub">{{ $citasAtendidas }} de {{ $totalCitas }} citas</div>
                </div>
            </td>
        </tr>
    </table>

    {{-- ================= TABLA DE RENDIMIENTO POR VETERINARIO ================= --}}
    <div class="section-header">1. Rendimiento y Actividad por Médico Veterinario</div>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 28%;">Médico Veterinario</th>
                <th style="width: 18%;">Puesto / Especialidad</th>
                <th style="width: 11%; text-align: center;">Consultas</th>
                <th style="width: 11%; text-align: center;">Cerradas</th>
                <th style="width: 11%; text-align: center;">Efectividad</th>
                <th style="width: 10%; text-align: center;">Recetas</th>
                <th style="width: 11%; text-align: center;">Citas Cumplidas</th>
            </tr>
        </thead>
        <tbody>
            @forelse($resumenVeterinarios as $vet)
                <tr>
                    <td>
                        <strong>{{ $vet['nombre'] }}</strong>
                        @if($vet['cedula']) <br><span class="text-muted" style="font-size: 7.5px;">Céd: {{ $vet['cedula'] }}</span> @endif
                    </td>
                    <td class="text-muted">{{ $vet['puesto'] }}</td>
                    <td class="text-center font-bold" style="color: #1e3a8a;">{{ $vet['consultas'] }}</td>
                    <td class="text-center">{{ $vet['cerradas'] }}</td>
                    <td class="text-center font-bold" style="color: #166534;">{{ $vet['tasa_efectividad'] }}%</td>
                    <td class="text-center font-bold">{{ $vet['recetas'] }}</td>
                    <td class="text-center">
                        {{ $vet['citas_cumplidas'] }} / {{ $vet['citas_total'] }}
                        <span class="text-muted" style="font-size: 7px;">({{ $vet['tasa_citas'] }}%)</span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center" style="padding: 12px; color: #64748b;">
                        <em>No se registraron datos de actividad médica para los parámetros seleccionados.</em>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- ================= DETALLE INDIVIDUAL DE CONSULTAS (SI SE SELECCIONÓ VETERINARIO O REGISTROS RECIENTES) ================= --}}
    @if(!empty($idEmpleado) || ($resumenVeterinarios->count() == 1 && $consultas->count() > 0))
        <div class="section-header">2. Registro Detallado de Consultas Atendidas por el Profesional</div>
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 10%;"># Folio</th>
                    <th style="width: 15%;">Fecha</th>
                    <th style="width: 25%;">Paciente (Especie / Tutor)</th>
                    <th style="width: 38%;">Diagnóstico Definitivo / Motivo</th>
                    <th style="width: 12%; text-align: center;">Estado</th>
                </tr>
            </thead>
            <tbody>
                @forelse($consultas->take(30) as $c)
                    <tr>
                        <td class="font-bold">#CONS-{{ str_pad($c->id_consulta, 5, '0', STR_PAD_LEFT) }}</td>
                        <td>{{ $c->created_at?->format('d/m/Y h:i A') }}</td>
                        <td>
                            <strong>{{ $c->mascota?->nombre ?? 'N/D' }}</strong>
                            <span class="text-muted">({{ $c->mascota?->raza?->especie?->nombre ?? 'N/D' }})</span><br>
                            <span class="text-muted" style="font-size: 7.5px;">Tutor: {{ $c->mascota?->cliente?->nombre_completo ?? 'N/D' }}</span>
                        </td>
                        <td>
                            <strong>{{ \Illuminate\Support\Str::limit($c->diagnostico_definitivo ?: ($c->diagnostico_presuntivo ?: 'Sin diagnóstico registrado'), 55) }}</strong>
                        </td>
                        <td class="text-center">
                            <span class="badge-status badge-{{ $c->estado }}">{{ $c->estado }}</span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center" style="padding: 10px; color: #64748b;">
                            <em>Sin consultas asignadas en el período.</em>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    @endif

    {{-- ================= FIRMAS ================= --}}
    <table class="signatures-table">
        <tr>
            <td class="signature-box">
                <div class="signature-line"></div>
                <div class="signature-name">Dirección Médica General</div>
                <div class="signature-role">Aprobación de Indicadores Clínicos</div>
                <div class="signature-role">{{ $empresa->nombre_comercial }}</div>
            </td>
            <td style="width: 10%;"></td>
            <td class="signature-box">
                <div class="signature-line"></div>
                <div class="signature-name">Gerencia de Operaciones y RRHH</div>
                <div class="signature-role">Auditoría Asistencial y Productividad</div>
                <div class="signature-role">RNC: {{ $empresa->rnc }}</div>
            </td>
        </tr>
    </table>

    {{-- ================= PIE DE PÁGINA ================= --}}
    <table class="footer-table">
        <tr>
            <td style="width: 65%;">
                <strong>{{ $empresa->nombre_comercial }}</strong> &bull; {{ $empresa->eslogan }}<br>
                {{ $empresa->horario_atencion }} &bull; Reporte confidencial de uso gerencial y administrativo.
            </td>
            <td style="width: 35%; text-align: right;">
                Generado el {{ now()->format('d/m/Y h:i A') }} &bull; Sistema ERP Veterinario
            </td>
        </tr>
    </table>

</body>
</html>
