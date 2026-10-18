<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Protocolo Quirúrgico #{{ str_pad($cirugia->id_cirugia, 6, '0', STR_PAD_LEFT) }} - {{ $empresa->nombre_comercial }}</title>
    <style>
        @page {
            margin: 12mm 15mm 15mm 15mm;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #1e293b;
            line-height: 1.45;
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
            font-size: 18px;
            font-weight: bold;
            color: #1e3a8a;
            letter-spacing: -0.3px;
            margin-bottom: 2px;
        }

        .company-legal {
            font-size: 9px;
            color: #475569;
            font-weight: 500;
        }

        .company-contact {
            font-size: 8.5px;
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
            font-size: 8.5px;
            color: #64748b;
            margin-top: 3px;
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

        .badge-programada { background-color: #fef3c7; color: #92400e; border: 1px solid #fde68a; }
        .badge-en_proceso { background-color: #e0f2fe; color: #0369a1; border: 1px solid #bae6fd; }
        .badge-finalizada { background-color: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
        .badge-cancelada  { background-color: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }

        /* Secciones y Barras de Título */
        .section-bar {
            background-color: #f1f5f9;
            border-left: 4px solid #1e3a8a;
            padding: 4px 8px;
            margin-top: 10px;
            margin-bottom: 6px;
            font-size: 9.5px;
            font-weight: bold;
            color: #1e3a8a;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        /* Cuadros de Información 2 Columnas */
        .card-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 6px;
        }

        .card-table td {
            vertical-align: top;
            padding: 0;
        }

        .info-card {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 4px;
            padding: 8px 10px;
        }

        .info-card-title {
            font-size: 9.5px;
            font-weight: bold;
            color: #1e3a8a;
            text-transform: uppercase;
            border-bottom: 1px solid #cbd5e1;
            padding-bottom: 4px;
            margin-bottom: 6px;
        }

        .field-row {
            margin-bottom: 4px;
            font-size: 9px;
            line-height: 1.35;
        }

        .field-label {
            font-weight: bold;
            color: #475569;
            display: inline-block;
            width: 80px;
        }

        .field-value {
            color: #0f172a;
        }

        /* Grid de Parámetros Quirúrgicos */
        .params-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 8px;
        }

        .param-box {
            background-color: #ffffff;
            border: 1px solid #cbd5e1;
            border-top: 3px solid #1e3a8a;
            border-radius: 3px;
            padding: 6px 8px;
            text-align: center;
            width: 25%;
        }

        .param-title {
            font-size: 8px;
            font-weight: bold;
            color: #64748b;
            text-transform: uppercase;
            margin-bottom: 2px;
        }

        .param-value {
            font-size: 11px;
            font-weight: bold;
            color: #0f172a;
        }

        /* Bloques de Texto Clínico */
        .clinical-block {
            background-color: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 4px;
            padding: 7px 9px;
            margin-bottom: 6px;
            font-size: 9px;
            line-height: 1.45;
        }

        .clinical-block-title {
            font-size: 8.5px;
            font-weight: bold;
            color: #334155;
            text-transform: uppercase;
            margin-bottom: 3px;
        }

        .diagnosis-container {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 6px;
        }

        .diagnosis-pre {
            background-color: #fffbeb;
            border: 1px solid #fef3c7;
            border-left: 4px solid #f59e0b;
            padding: 7px 9px;
            font-size: 9px;
            width: 49%;
            vertical-align: top;
        }

        .diagnosis-post {
            background-color: #f0fdf4;
            border: 1px solid #dcfce7;
            border-left: 4px solid #16a34a;
            padding: 7px 9px;
            font-size: 9px;
            width: 49%;
            vertical-align: top;
        }

        /* Firmas */
        .signatures-table {
            width: 100%;
            margin-top: 25px;
            border-collapse: collapse;
        }

        .signature-box {
            width: 31%;
            text-align: center;
            vertical-align: top;
        }

        .signature-line {
            border-top: 1px solid #475569;
            width: 85%;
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

        /* Pie */
        .footer-table {
            width: 100%;
            border-top: 1px solid #cbd5e1;
            margin-top: 15px;
            padding-top: 6px;
            font-size: 7.5px;
            color: #64748b;
        }
    </style>
</head>
<body>

    {{-- ================= ENCABEZADO INSTITUCIONAL ================= --}}
    <table class="header-table">
        <tr>
            <td style="width: 58%;">
                <div class="company-name">{{ $empresa->nombre_comercial }}</div>
                <div class="company-legal">
                    {{ $empresa->razon_social }} &bull; RNC: <strong>{{ $empresa->rnc }}</strong>
                    @if($empresa->registro_mercantil)
                        &bull; Reg. Mercantil: <strong>{{ $empresa->registro_mercantil }}</strong>
                    @endif
                </div>
                <div class="company-contact">
                    {{ $empresa->direccion }}@if($empresa->sector), {{ $empresa->sector }}@endif, {{ $empresa->ciudad }}<br>
                    Teléfono: <strong>{{ $empresa->telefono }}</strong>
                    @if($empresa->celular_whatsapp) &bull; Urgencias / WhatsApp: <strong>{{ $empresa->celular_whatsapp }}</strong> @endif
                    &bull; Correo: <strong>{{ $empresa->correo }}</strong>
                </div>
            </td>
            <td style="width: 42%;" class="doc-badge-container">
                <div class="doc-title">Protocolo Quirúrgico</div>
                <div class="doc-folio">Folio: #QX-{{ str_pad($cirugia->id_cirugia, 6, '0', STR_PAD_LEFT) }}</div>
                <div class="doc-date">
                    Fecha de Intervención: <strong>{{ $cirugia->fecha_cirugia?->format('d/m/Y h:i A') ?? 'Por definir' }}</strong>
                </div>
                <div>
                    <span class="badge-status badge-{{ $cirugia->estado }}">
                        Cirugía {{ str_replace('_', ' ', ucfirst($cirugia->estado)) }}
                    </span>
                </div>
            </td>
        </tr>
    </table>

    {{-- ================= DATOS DEL PACIENTE Y PROPIETARIO ================= --}}
    <table class="card-table">
        <tr>
            <td style="width: 49%; padding-right: 6px;">
                <div class="info-card">
                    <div class="info-card-title">Datos del Paciente Quirúrgico</div>
                    <div class="field-row">
                        <span class="field-label">Nombre:</span>
                        <span class="field-value font-bold" style="font-size: 10px; color: #1e3a8a;">
                            {{ $cirugia->mascota?->nombre ?? 'N/D' }}
                        </span>
                    </div>
                    <div class="field-row">
                        <span class="field-label">Especie / Raza:</span>
                        <span class="field-value">
                            {{ $cirugia->mascota?->raza?->especie?->nombre ?? 'N/D' }} &bull; {{ $cirugia->mascota?->raza?->nombre ?? 'Mestizo' }}
                        </span>
                    </div>
                    <div class="field-row">
                        <span class="field-label">Sexo / Color:</span>
                        <span class="field-value">
                            {{ $cirugia->mascota?->sexo == 'M' ? 'Macho' : ($cirugia->mascota?->sexo == 'H' ? 'Hembra' : ($cirugia->mascota?->sexo ?? 'N/D')) }}
                            &bull; {{ $cirugia->mascota?->color ?? 'No registrado' }}
                        </span>
                    </div>
                    <div class="field-row">
                        <span class="field-label">Peso Corporal:</span>
                        <span class="field-value font-bold">
                            {{ $cirugia->mascota?->peso ? number_format($cirugia->mascota->peso, 2) . ' kg' : 'No registrado' }}
                        </span>
                    </div>
                </div>
            </td>
            <td style="width: 49%; padding-left: 6px;">
                <div class="info-card">
                    <div class="info-card-title">Datos del Propietario / Responsable</div>
                    <div class="field-row">
                        <span class="field-label">Propietario:</span>
                        <span class="field-value font-bold" style="font-size: 10px;">
                            {{ $cirugia->mascota?->cliente?->nombre_completo ?? 'N/D' }}
                        </span>
                    </div>
                    <div class="field-row">
                        <span class="field-label">Identificación:</span>
                        <span class="field-value">{{ $cirugia->mascota?->cliente?->cedula ?? 'N/D' }}</span>
                    </div>
                    <div class="field-row">
                        <span class="field-label">Teléfono:</span>
                        <span class="field-value font-bold">{{ $cirugia->mascota?->cliente?->telefono ?? 'N/D' }}</span>
                    </div>
                    <div class="field-row">
                        <span class="field-label">Dirección:</span>
                        <span class="field-value">{{ \Illuminate\Support\Str::limit($cirugia->mascota?->cliente?->direccion ?? 'N/D', 45) }}</span>
                    </div>
                </div>
            </td>
        </tr>
    </table>

    {{-- ================= CIRUJANO RESPONSABLE ================= --}}
    <div style="background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 4px; padding: 5px 10px; margin-bottom: 8px;">
        <span class="font-bold text-primary" style="font-size: 9px;">Cirujano Veterinario a Cargo:</span>
        <span style="font-size: 9.5px; font-weight: bold; color: #0f172a; margin-left: 5px;">
            Dr(a). {{ $cirugia->cirujano?->nombre_completo ?? 'Equipo Quirúrgico Veterinario' }}
        </span>
        <span class="text-muted" style="font-size: 8.5px; margin-left: 8px;">
            &bull; Especialidad / Puesto: {{ $cirugia->cirujano?->puesto?->nombre ?? 'Cirugía Veterinaria' }}
            @if($cirugia->cirujano?->cedula) &bull; Cédula/Colegiatura: {{ $cirugia->cirujano->cedula }} @endif
        </span>
    </div>

    {{-- ================= PARÁMETROS DEL ACTO QUIRÚRGICO ================= --}}
    <div class="section-bar">1. Parámetros del Acto Quirúrgico</div>
    <table class="params-table">
        <tr>
            <td class="param-box" style="padding-right: 4px;">
                <div class="param-title">Procedimiento / Tipo</div>
                <div class="param-value" style="color: #1e3a8a;">{{ $cirugia->tipo_cirugia }}</div>
            </td>
            <td class="param-box" style="padding-left: 4px; padding-right: 4px;">
                <div class="param-title">Anestesia Empleada</div>
                <div class="param-value">{{ $cirugia->anestesia_utilizada ?: 'Protocolo TIVA / Inhalatoria' }}</div>
            </td>
            <td class="param-box" style="padding-left: 4px; padding-right: 4px;">
                <div class="param-title">Duración Quirúrgica</div>
                <div class="param-value">{{ $cirugia->duracion_minutos ? $cirugia->duracion_minutos . ' min' : 'No registrada' }}</div>
            </td>
            <td class="param-box" style="padding-left: 4px;">
                <div class="param-title">Consentimiento Firmado</div>
                <div class="param-value" style="color: {{ $cirugia->consentimiento_firmado ? '#166534' : '#991b1b' }};">
                    {{ $cirugia->consentimiento_firmado ? 'SÍ (CONFORME)' : 'PENDIENTE' }}
                </div>
            </td>
        </tr>
    </table>

    {{-- ================= DIAGNÓSTICOS ================= --}}
    <div class="section-bar">2. Diagnóstico Quirúrgico y Justificación Operatoria</div>
    <table class="diagnosis-container">
        <tr>
            <td class="diagnosis-pre">
                <div style="font-weight: bold; color: #b45309; font-size: 8.5px; text-transform: uppercase; margin-bottom: 2px;">
                    Diagnóstico Preoperatorio:
                </div>
                <div>{{ $cirugia->diagnostico_preoperatorio ?: 'Intervención electiva / Criterio clínico de ingreso.' }}</div>
            </td>
            <td style="width: 2%;"></td>
            <td class="diagnosis-post">
                <div style="font-weight: bold; color: #15803d; font-size: 8.5px; text-transform: uppercase; margin-bottom: 2px;">
                    Diagnóstico Postoperatorio / Hallazgos:
                </div>
                <div class="font-bold">{{ $cirugia->diagnostico_postoperatorio ?: 'Procedimiento concluido según técnica planificada.' }}</div>
            </td>
        </tr>
    </table>

    {{-- ================= MEDICACIÓN Y PLAN POSTOPERATORIO ================= --}}
    <div class="section-bar">3. Terapia Postquirúrgica y Manejo Farmacológico</div>
    <div class="clinical-block">
        <div class="clinical-block-title">Medicación Postoperatoria (Analgesia, Antibióticos y Protectores):</div>
        <div>{{ $cirugia->medicacion_postoperatoria ?: 'Administrar antibióticoterapia y analgesia según receta médica adjunta.' }}</div>
    </div>

    {{-- ================= COMPLICACIONES ================= --}}
    <div class="section-bar">4. Incidentes, Complicaciones y Evolución Intraoperatoria</div>
    <div class="clinical-block">
        <div class="clinical-block-title">Reporte de Complicaciones Trans y Postoperatorias:</div>
        <div>
            @if($cirugia->complicaciones)
                <span style="color: #991b1b; font-weight: bold;">{{ $cirugia->complicaciones }}</span>
            @else
                <span style="color: #166534; font-weight: bold;">Sin complicaciones intraoperatorias reportadas. Procedimiento quirúrgico cursó de forma estable y hemodinámicamente controlada.</span>
            @endif
        </div>
    </div>

    @if($cirugia->observaciones)
    <div class="clinical-block" style="background-color: #f8fafc;">
        <div class="clinical-block-title">Observaciones Especiales y Cuidados para el Tutor:</div>
        <div>{{ $cirugia->observaciones }}</div>
    </div>
    @endif

    @if($cirugia->costo)
    <div style="text-align: right; margin-top: 4px; margin-bottom: 6px; font-size: 9.5px;">
        <span class="text-muted">Costo del Procedimiento Quirúrgico:</span>
        <strong style="font-size: 12px; color: #1e3a8a; margin-left: 5px;">
            {{ $empresa->moneda_simbolo ?? 'RD$' }} {{ number_format($cirugia->costo, 2) }}
        </strong>
    </div>
    @endif

    {{-- ================= FIRMAS ================= --}}
    <table class="signatures-table">
        <tr>
            <td class="signature-box">
                <div class="signature-line"></div>
                <div class="signature-name">Dr(a). {{ $cirugia->cirujano?->nombre_completo ?? 'Cirujano Veterinario' }}</div>
                <div class="signature-role">Cirujano Principal &bull; Reg: {{ $cirugia->cirujano?->cedula ?? 'N/D' }}</div>
                <div class="signature-role">{{ $empresa->nombre_comercial }}</div>
            </td>
            <td class="signature-box">
                <div class="signature-line"></div>
                <div class="signature-name">Asistencia / Anestesiología</div>
                <div class="signature-role">Monitoreo y Soporte Quirúrgico</div>
                <div class="signature-role">Área de Quirófano</div>
            </td>
            <td class="signature-box">
                <div class="signature-line"></div>
                <div class="signature-name">{{ $cirugia->mascota?->cliente?->nombre_completo ?? 'Propietario / Tutor' }}</div>
                <div class="signature-role">Firma de Notificación y Retiro</div>
                <div class="signature-role">Céd: {{ $cirugia->mascota?->cliente?->cedula ?? 'N/D' }}</div>
            </td>
        </tr>
    </table>

    {{-- ================= PIE DE PÁGINA ================= --}}
    <table class="footer-table">
        <tr>
            <td style="width: 65%;">
                <strong>{{ $empresa->nombre_comercial }}</strong> &bull; {{ $empresa->eslogan }}<br>
                {{ $empresa->horario_atencion }} &bull; Documento médico-legal de quirófano emitido el {{ now()->format('d/m/Y h:i A') }}
            </td>
            <td style="width: 35%; text-align: right;">
                Expediente de Cirugía &bull; Validez Oficial
            </td>
        </tr>
    </table>

</body>
</html>
