<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Expediente Clínico Integral - {{ $mascota->nombre }} - {{ $empresa->nombre_comercial }}</title>
    <style>
        @page {
            margin: 12mm 14mm 14mm 14mm;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 8.5px;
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
        .text-emerald { color: #047857; }
        .text-purple { color: #6d28d9; }
        .uppercase { text-transform: uppercase; }

        /* Cabecera Principal */
        .header-table {
            width: 100%;
            border-bottom: 2.5px solid #1e3a8a;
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
            line-height: 1.35;
        }

        .report-title-container {
            text-align: right;
        }

        .report-title {
            font-size: 13px;
            font-weight: bold;
            color: #0f172a;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }

        .report-folio {
            font-size: 11px;
            font-weight: bold;
            color: #1e3a8a;
            margin-top: 2px;
        }

        .report-meta {
            font-size: 8px;
            color: #64748b;
            margin-top: 2px;
        }

        .badge-unified {
            display: inline-block;
            background-color: #eff6ff;
            color: #1e40af;
            border: 1px solid #bfdbfe;
            padding: 2px 7px;
            border-radius: 4px;
            font-size: 8px;
            font-weight: bold;
            text-transform: uppercase;
            margin-top: 3px;
        }

        /* Cajas de Paciente y Tutor */
        .entities-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 6px 0;
            margin-left: -6px;
            margin-right: -6px;
            margin-bottom: 10px;
        }

        .entity-card {
            background-color: #f8fafc;
            border: 1px solid #cbd5e1;
            border-radius: 5px;
            padding: 7px 9px;
            vertical-align: top;
            width: 50%;
        }

        .entity-card-primary {
            border-top: 3px solid #1e3a8a;
        }

        .entity-card-teal {
            border-top: 3px solid #0d9488;
        }

        .entity-card-title {
            font-size: 9px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            margin-bottom: 5px;
            padding-bottom: 3px;
            border-bottom: 1px solid #e2e8f0;
        }

        .entity-detail-table {
            width: 100%;
            border-collapse: collapse;
        }

        .entity-detail-table td {
            padding: 1.5px 0;
            font-size: 8px;
            vertical-align: top;
        }

        .entity-label {
            color: #64748b;
            font-weight: 600;
            width: 32%;
        }

        .entity-value {
            color: #0f172a;
            font-weight: 500;
            width: 68%;
        }

        /* Tarjetas de Métricas KPI */
        .kpi-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 5px 0;
            margin-left: -5px;
            margin-right: -5px;
            margin-bottom: 10px;
        }

        .kpi-card {
            border: 1px solid #cbd5e1;
            border-radius: 4px;
            padding: 5px 4px;
            text-align: center;
            background-color: #ffffff;
            width: 25%;
        }

        .kpi-blue   { border-top: 3px solid #1e3a8a; }
        .kpi-green  { border-top: 3px solid #059669; }
        .kpi-amber  { border-top: 3px solid #d97706; }
        .kpi-purple { border-top: 3px solid #7c3aed; }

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

        /* Títulos de Sección */
        .section-header {
            background-color: #f1f5f9;
            border-left: 3.5px solid #1e3a8a;
            padding: 3.5px 7px;
            margin-top: 10px;
            margin-bottom: 6px;
            font-size: 9px;
            font-weight: bold;
            color: #0f172a;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        .section-header-green {
            background-color: #f0fdf4;
            border-left: 3.5px solid #059669;
            color: #064e3b;
        }

        .section-header-amber {
            background-color: #fffbeb;
            border-left: 3.5px solid #d97706;
            color: #78350f;
        }

        .section-header-purple {
            background-color: #faf5ff;
            border-left: 3.5px solid #7c3aed;
            color: #4c1d95;
        }

        /* Tablas de Datos */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 8px;
        }

        .data-table th {
            background-color: #f8fafc;
            color: #334155;
            font-size: 7.5px;
            font-weight: bold;
            text-transform: uppercase;
            padding: 4px 5px;
            border: 1px solid #cbd5e1;
            text-align: left;
        }

        .data-table td {
            font-size: 8px;
            padding: 4px 5px;
            border: 1px solid #e2e8f0;
            vertical-align: middle;
        }

        .data-table tr:nth-child(even) td {
            background-color: #fbfcfe;
        }

        /* Tarjetas de Consulta Médica */
        .consulta-item {
            border: 1px solid #cbd5e1;
            border-radius: 4px;
            margin-bottom: 8px;
            background-color: #ffffff;
            page-break-inside: avoid;
        }

        .consulta-item-header {
            background-color: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            padding: 4px 7px;
            font-size: 8px;
        }

        .consulta-item-body {
            padding: 6px 8px;
            font-size: 8px;
        }

        .vitals-bar {
            background-color: #f1f5f9;
            border-radius: 3px;
            padding: 3px 6px;
            margin-bottom: 5px;
            font-size: 7.5px;
        }

        .vitals-tag {
            display: inline-block;
            margin-right: 12px;
            color: #334155;
        }

        .vitals-tag strong {
            color: #0f172a;
        }

        .rx-box {
            background-color: #f0fdf4;
            border: 1px solid #bbf7d0;
            border-radius: 3px;
            padding: 4px 6px;
            margin-top: 5px;
            font-size: 7.5px;
        }

        /* Badges de Estado */
        .badge {
            display: inline-block;
            padding: 1.5px 5px;
            border-radius: 3px;
            font-size: 7px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .badge-success { background-color: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
        .badge-info    { background-color: #e0f2fe; color: #075985; border: 1px solid #bae6fd; }
        .badge-warning { background-color: #fef3c7; color: #92400e; border: 1px solid #fde68a; }
        .badge-danger  { background-color: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }
        .badge-neutral { background-color: #f1f5f9; color: #475569; border: 1px solid #cbd5e1; }

        /* Bloque de Firmas y Certificación */
        .signature-table {
            width: 100%;
            margin-top: 25px;
            page-break-inside: avoid;
        }

        .signature-table td {
            vertical-align: bottom;
            text-align: center;
        }

        .signature-line {
            width: 75%;
            margin: 0 auto 4px auto;
            border-bottom: 1px solid #334155;
        }

        .signature-title {
            font-size: 8px;
            font-weight: bold;
            color: #1e293b;
        }

        .signature-subtitle {
            font-size: 7.5px;
            color: #64748b;
        }

        .stamp-box {
            width: 120px;
            height: 55px;
            border: 1px dashed #94a3b8;
            border-radius: 4px;
            margin: 0 auto;
            color: #94a3b8;
            font-size: 7.5px;
            line-height: 55px;
            text-transform: uppercase;
        }

        /* Pie de Página */
        .footer-note {
            margin-top: 15px;
            padding-top: 6px;
            border-top: 1px solid #e2e8f0;
            font-size: 7.5px;
            color: #64748b;
            text-align: center;
            page-break-inside: avoid;
        }

        .page-num:before {
            content: counter(page);
        }
    </style>
</head>
<body>

    <!-- CABECERA CORPORATIVA -->
    <table class="header-table">
        <tr>
            <td style="width: 58%;">
                <div class="company-name">{{ $empresa->nombre_comercial }}</div>
                <div class="company-legal">{{ $empresa->razon_social }} &bull; RNC: {{ $empresa->rnc }}</div>
                <div class="company-contact">
                    {{ $empresa->direccion }}<br>
                    Tel: {{ $empresa->telefono }} &bull; Correo: {{ $empresa->correo }}
                </div>
            </td>
            <td style="width: 42%;" class="report-title-container">
                <div class="report-title">Expediente Clínico Integral</div>
                <div class="report-folio">HISTORIAL MÉDICO #EXP-{{ str_pad($mascota->id_mascota, 6, '0', STR_PAD_LEFT) }}</div>
                <div class="report-meta">
                    Fecha de Emisión: {{ now()->format('d/m/Y h:i A') }}<br>
                    <span class="badge-unified">Historial Clínico Unificado</span>
                </div>
            </td>
        </tr>
    </table>

    <!-- FICHA DEL PACIENTE Y TUTOR -->
    <table class="entities-table">
        <tr>
            <td class="entity-card entity-card-primary">
                <div class="entity-card-title text-primary">Datos del Paciente</div>
                <table class="entity-detail-table">
                    <tr>
                        <td class="entity-label">Nombre:</td>
                        <td class="entity-value"><strong style="font-size: 9.5px; color: #1e3a8a;">{{ $mascota->nombre }}</strong></td>
                    </tr>
                    <tr>
                        <td class="entity-label">Especie:</td>
                        <td class="entity-value"><strong>{{ $mascota->raza?->especie?->nombre ?? 'No especificada' }}</strong></td>
                    </tr>
                    <tr>
                        <td class="entity-label">Raza:</td>
                        <td class="entity-value">{{ $mascota->raza?->nombre ?? 'Mestizo / Criollo' }}</td>
                    </tr>
                    <tr>
                        <td class="entity-label">Sexo:</td>
                        <td class="entity-value">
                            @if($mascota->sexo === 'M')
                                Macho
                            @elseif($mascota->sexo === 'H')
                                Hembra
                            @else
                                No especificado
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td class="entity-label">Color / Señas:</td>
                        <td class="entity-value">{{ $mascota->color ?? 'No registrado' }}</td>
                    </tr>
                    <tr>
                        <td class="entity-label">Edad Actual:</td>
                        <td class="entity-value"><strong>{{ $edadFormateada }}</strong> (Nac: {{ $mascota->fecha_nacimiento ? \Carbon\Carbon::parse($mascota->fecha_nacimiento)->format('d/m/Y') : 'N/R' }})</td>
                    </tr>
                    <tr>
                        <td class="entity-label">Peso Actual:</td>
                        <td class="entity-value"><strong>{{ $mascota->peso ? number_format($mascota->peso, 2) . ' kg' : 'No registrado' }}</strong></td>
                    </tr>
                </table>
            </td>
            <td class="entity-card entity-card-teal">
                <div class="entity-card-title text-emerald" style="color: #0d9488;">Datos del Propietario / Tutor</div>
                <table class="entity-detail-table">
                    <tr>
                        <td class="entity-label">Tutor Legal:</td>
                        <td class="entity-value"><strong style="font-size: 9px;">{{ $mascota->cliente?->nombre_completo ?? 'No asignado' }}</strong></td>
                    </tr>
                    <tr>
                        <td class="entity-label">Cédula / Doc:</td>
                        <td class="entity-value">{{ $mascota->cliente?->cedula ?? 'No registrada' }}</td>
                    </tr>
                    <tr>
                        <td class="entity-label">Teléfono:</td>
                        <td class="entity-value"><strong>{{ $mascota->cliente?->telefono ?? 'No registrado' }}</strong></td>
                    </tr>
                    <tr>
                        <td class="entity-label">Correo Electrónico:</td>
                        <td class="entity-value">{{ $mascota->cliente?->email ?? 'No registrado' }}</td>
                    </tr>
                    <tr>
                        <td class="entity-label">Dirección:</td>
                        <td class="entity-value">{{ $mascota->cliente?->direccion ?? 'No registrada' }}</td>
                    </tr>
                    <tr>
                        <td class="entity-label">Fecha Registro:</td>
                        <td class="entity-value">{{ $mascota->created_at ? $mascota->created_at->format('d/m/Y') : 'N/R' }}</td>
                    </tr>
                    <tr>
                        <td class="entity-label">Estado Ficha:</td>
                        <td class="entity-value"><span class="badge badge-success">Activo / En Tratamiento</span></td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <!-- TARJETAS RESUMEN DE ACTIVIDAD CLÍNICA (KPIS) -->
    <table class="kpi-table">
        <tr>
            <td class="kpi-card kpi-blue">
                <div class="kpi-label">Consultas Médicas</div>
                <div class="kpi-value text-primary">{{ $totalConsultas }}</div>
            </td>
            <td class="kpi-card kpi-green">
                <div class="kpi-label">Inmunizaciones</div>
                <div class="kpi-value text-emerald">{{ $totalVacunaciones }}</div>
            </td>
            <td class="kpi-card kpi-amber">
                <div class="kpi-label">Cirugías Realizadas</div>
                <div class="kpi-value" style="color: #d97706;">{{ $totalCirugias }}</div>
            </td>
            <td class="kpi-card kpi-purple">
                <div class="kpi-label">Hospitalizaciones</div>
                <div class="kpi-value text-purple">{{ $totalHospitalizaciones }}</div>
            </td>
        </tr>
    </table>

    <!-- 1. ESQUEMA DE VACUNACIÓN E INMUNIZACIONES -->
    <div class="section-header section-header-green">
        1. Historial de Inmunización y Vacunaciones Preventivas
    </div>
    @if($mascota->vacunaciones && $mascota->vacunaciones->count() > 0)
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 12%;">Fecha Aplicada</th>
                    <th style="width: 28%;">Vacuna / Biológico</th>
                    <th style="width: 10%;">Dosis / Vía</th>
                    <th style="width: 15%;">Lote</th>
                    <th style="width: 13%;">Próx. Refuerzo</th>
                    <th style="width: 10%;">Estado</th>
                    <th style="width: 12%;">Veterinario</th>
                </tr>
            </thead>
            <tbody>
                @foreach($mascota->vacunaciones as $vac)
                    <tr>
                        <td>{{ $vac->fecha_aplicacion ? \Carbon\Carbon::parse($vac->fecha_aplicacion)->format('d/m/Y') : '-' }}</td>
                        <td><strong>{{ $vac->vacuna?->nombre ?? 'Vacuna no especificada' }}</strong></td>
                        <td>{{ $vac->dosis ?? '1 dosis' }}</td>
                        <td>{{ $vac->lote ?? '-' }}</td>
                        <td>
                            @if($vac->proxima_cita)
                                <strong>{{ \Carbon\Carbon::parse($vac->proxima_cita)->format('d/m/Y') }}</strong>
                            @else
                                <span class="text-muted">No requerida</span>
                            @endif
                        </td>
                        <td>
                            @if(in_array(strtolower($vac->estado_vacuna ?? ''), ['aplicada', 'completada', 'confirmada']))
                                <span class="badge badge-success">Aplicada</span>
                            @elseif(strtolower($vac->estado_vacuna ?? '') === 'pendiente')
                                <span class="badge badge-warning">Pendiente</span>
                            @else
                                <span class="badge badge-neutral">{{ ucfirst($vac->estado_vacuna ?? 'Registrada') }}</span>
                            @endif
                        </td>
                        <td>{{ $vac->consulta?->veterinario?->nombre ?? 'Clínica' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <div style="font-size: 8px; color: #64748b; font-style: italic; margin-bottom: 8px; padding-left: 4px;">
            No se registran antecedentes de vacunación en el sistema para este paciente.
        </div>
    @endif

    <!-- 2. HISTORIAL DE CONSULTAS MÉDICAS Y PLANES TERAPÉUTICOS -->
    <div class="section-header">
        2. Registro Cronológico de Consultas Médicas y Diagnósticos
    </div>
    @if($mascota->consultas && $mascota->consultas->count() > 0)
        @foreach($mascota->consultas as $con)
            <div class="consulta-item">
                <div class="consulta-item-header">
                    <table class="w-100">
                        <tr>
                            <td>
                                <strong>Consulta #{{ str_pad($con->id_consulta, 6, '0', STR_PAD_LEFT) }}</strong> &bull;
                                <span>Fecha: <strong>{{ $con->created_at ? $con->created_at->format('d/m/Y H:i A') : '-' }}</strong></span> &bull;
                                <span>Atendido por: <strong>Dr(a). {{ $con->veterinario?->nombre ?? 'No especificado' }} {{ $con->veterinario?->apellido ?? '' }}</strong></span>
                            </td>
                            <td class="text-right">
                                <span class="badge {{ $con->estado === 'cerrada' ? 'badge-success' : 'badge-warning' }}">
                                    {{ ucfirst($con->estado) }}
                                </span>
                            </td>
                        </tr>
                    </table>
                </div>
                <div class="consulta-item-body">
                    <!-- Constantes Fisiológicas -->
                    <div class="vitals-bar">
                        <span class="vitals-tag">Peso: <strong>{{ $con->peso ? number_format($con->peso, 2) . ' kg' : '-' }}</strong></span>
                        <span class="vitals-tag">Temp: <strong>{{ $con->temperatura ? number_format($con->temperatura, 1) . ' °C' : '-' }}</strong></span>
                        <span class="vitals-tag">FC: <strong>{{ $con->frecuencia_cardiaca ? $con->frecuencia_cardiaca . ' lpm' : '-' }}</strong></span>
                        <span class="vitals-tag">FR: <strong>{{ $con->frecuencia_respiratoria ? $con->frecuencia_respiratoria . ' rpm' : '-' }}</strong></span>
                    </div>

                    <!-- Datos Clínicos -->
                    @if($con->anamnesis || $con->motivo_consulta)
                        <div style="margin-bottom: 3px;">
                            <span class="font-bold text-muted">Motivo / Anamnesis:</span>
                            {{ $con->anamnesis ?? $con->motivo_consulta }}
                        </div>
                    @endif

                    @if($con->examen_fisico || $con->sintomas)
                        <div style="margin-bottom: 3px;">
                            <span class="font-bold text-muted">Examen Físico / Síntomas:</span>
                            {{ $con->examen_fisico ?? $con->sintomas }}
                        </div>
                    @endif

                    <table class="w-100" style="margin-top: 3px; margin-bottom: 3px;">
                        <tr>
                            <td style="width: 50%; vertical-align: top; padding-right: 5px;">
                                <span class="font-bold text-primary">Diagnóstico Definitivo:</span><br>
                                {{ $con->diagnostico_definitivo ?? ($con->diagnostico_presuntivo ?? 'Sin diagnóstico definitivo asentado') }}
                            </td>
                            <td style="width: 50%; vertical-align: top;">
                                <span class="font-bold text-muted">Tratamiento / Recomendaciones:</span><br>
                                {{ $con->tratamiento ?? 'Tratamiento no registrado' }}
                            </td>
                        </tr>
                    </table>

                    <!-- Recetas Médicas Emitidas en la Consulta -->
                    @if($con->recetas && $con->recetas->count() > 0)
                        <div class="rx-box">
                            <strong style="color: #166534;">Medicamentos Prescritos (Rx):</strong>
                            <ul style="margin: 2px 0 0 15px; padding: 0;">
                                @foreach($con->recetas as $receta)
                                    <li>
                                        <strong>{{ $receta->medicamento ?? $receta->producto?->nombre }}</strong> &bull;
                                        Dosis: {{ $receta->dosis }} ({{ $receta->via_administracion }}) &bull;
                                        Frecuencia: Cada {{ $receta->frecuencia_valor }} {{ $receta->frecuencia_tipo }} por {{ $receta->duracion_dias ?? '-' }} días
                                        @if($receta->indicaciones)
                                            <span class="text-muted">- <em>{{ $receta->indicaciones }}</em></span>
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>
            </div>
        @endforeach
    @else
        <div style="font-size: 8px; color: #64748b; font-style: italic; margin-bottom: 8px; padding-left: 4px;">
            No se registran consultas médicas previas para este paciente.
        </div>
    @endif

    <!-- 3. PROCEDIMIENTOS QUIRÚRGICOS -->
    <div class="section-header section-header-amber">
        3. Historial Quirúrgico e Intervenciones de Quirófano
    </div>
    @if($mascota->cirugias && $mascota->cirugias->count() > 0)
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 12%;">Fecha Cirugía</th>
                    <th style="width: 25%;">Procedimiento / Cirugía</th>
                    <th style="width: 20%;">Cirujano Principal</th>
                    <th style="width: 8%;">ASA</th>
                    <th style="width: 23%;">Diagnóstico Postoperatorio / Hallazgos</th>
                    <th style="width: 12%;">Estado</th>
                </tr>
            </thead>
            <tbody>
                @foreach($mascota->cirugias as $cir)
                    <tr>
                        <td>{{ $cir->fecha_cirugia ? \Carbon\Carbon::parse($cir->fecha_cirugia)->format('d/m/Y') : '-' }}</td>
                        <td><strong>{{ $cir->tipo_cirugia }}</strong></td>
                        <td>{{ $cir->cirujano?->nombre ?? 'Equipo Quirúrgico' }} {{ $cir->cirujano?->apellido ?? '' }}</td>
                        <td class="text-center font-bold">{{ $cir->asa ?? '-' }}</td>
                        <td>{{ $cir->diagnostico_postoperatorio ?? ($cir->complicaciones ?? 'Sin incidencias reportadas') }}</td>
                        <td>
                            @if(in_array(strtolower($cir->estado ?? ''), ['completada', 'finalizada', 'alta']))
                                <span class="badge badge-success">Completada</span>
                            @elseif(strtolower($cir->estado ?? '') === 'programada')
                                <span class="badge badge-info">Programada</span>
                            @elseif(strtolower($cir->estado ?? '') === 'en_proceso')
                                <span class="badge badge-warning">En Proceso</span>
                            @else
                                <span class="badge badge-neutral">{{ ucfirst($cir->estado ?? '-') }}</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <div style="font-size: 8px; color: #64748b; font-style: italic; margin-bottom: 8px; padding-left: 4px;">
            El paciente no registra intervenciones quirúrgicas en el quirófano de la institución.
        </div>
    @endif

    <!-- 4. HISTORIAL DE HOSPITALIZACIONES -->
    <div class="section-header section-header-purple">
        4. Historial de Internamientos y Cuidados Hospitalarios
    </div>
    @if($mascota->hospitalizaciones && $mascota->hospitalizaciones->count() > 0)
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 12%;">Fecha Ingreso</th>
                    <th style="width: 12%;">Fecha Alta</th>
                    <th style="width: 10%;">Jaula / Box</th>
                    <th style="width: 34%;">Motivo / Diagnóstico Clínico</th>
                    <th style="width: 18%;">Veterinario a Cargo</th>
                    <th style="width: 14%;">Estado</th>
                </tr>
            </thead>
            <tbody>
                @foreach($mascota->hospitalizaciones as $hosp)
                    <tr>
                        <td>{{ $hosp->fecha_ingreso ? \Carbon\Carbon::parse($hosp->fecha_ingreso)->format('d/m/Y') : '-' }}</td>
                        <td>{{ $hosp->fecha_alta ? \Carbon\Carbon::parse($hosp->fecha_alta)->format('d/m/Y') : 'En curso' }}</td>
                        <td>{{ $hosp->jaula ?? ($hosp->jaula_numero ?? 'N/A') }}</td>
                        <td>
                            <strong>{{ $hosp->motivo_ingreso ?? 'Internamiento clínico' }}</strong>
                            @if($hosp->diagnostico)
                                <br><span class="text-muted">{{ $hosp->diagnostico }}</span>
                            @endif
                        </td>
                        <td>{{ $hosp->veterinario?->nombre ?? 'Guardia Médica' }} {{ $hosp->veterinario?->apellido ?? '' }}</td>
                        <td>
                            @if(in_array(strtolower($hosp->estado ?? ''), ['alta', 'dada_de_alta']))
                                <span class="badge badge-success">Dado de Alta</span>
                            @elseif(strtolower($hosp->estado ?? '') === 'activo' || empty($hosp->fecha_alta))
                                <span class="badge badge-warning">En Hospitalización</span>
                            @elseif(strtolower($hosp->estado ?? '') === 'fallecido')
                                <span class="badge badge-danger">Fallecido</span>
                            @else
                                <span class="badge badge-neutral">{{ ucfirst($hosp->estado ?? '-') }}</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <div style="font-size: 8px; color: #64748b; font-style: italic; margin-bottom: 8px; padding-left: 4px;">
            El paciente no tiene registros de ingresos hospitalarios en esta institución.
        </div>
    @endif

    <!-- BLOQUE DE FIRMA Y CERTIFICACIÓN OFICIAL -->
    <table class="signature-table">
        <tr>
            <td style="width: 45%;">
                <div class="signature-line"></div>
                <div class="signature-title">Dr(a). Médico Veterinario Tratante</div>
                <div class="signature-subtitle">Firma &bull; Exequátur Profesional / Sello</div>
            </td>
            <td style="width: 10%;"></td>
            <td style="width: 45%;">
                <div class="stamp-box">Sello Oficial Clínica</div>
                <div class="signature-subtitle" style="margin-top: 4px;">{{ $empresa->nombre_comercial }}</div>
            </td>
        </tr>
    </table>

    <!-- PIE DE PÁGINA -->
    <div class="footer-note">
        Documento médico veterinario confidencial emitido por {{ $empresa->nombre_comercial }}. Información respaldada por el historial clínico unificado del sistema.<br>
        Generado el {{ now()->format('d/m/Y h:i:s A') }} &bull; Santo Domingo, República Dominicana
    </div>

</body>
</html>
