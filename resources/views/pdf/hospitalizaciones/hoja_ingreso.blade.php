<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Hoja de Hospitalización #{{ str_pad($hospitalizacion->id_hospitalizacion, 6, '0', STR_PAD_LEFT) }} - {{ $empresa->nombre_comercial }}</title>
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

        .badge-activa    { background-color: #fef3c7; color: #92400e; border: 1px solid #fde68a; }
        .badge-alta      { background-color: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
        .badge-fallecido { background-color: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }
        .badge-cancelada { background-color: #f1f5f9; color: #475569; border: 1px solid #cbd5e1; }

        /* Barra de Ubicación */
        .location-bar {
            background-color: #0f172a;
            color: #ffffff;
            border-radius: 4px;
            padding: 6px 10px;
            margin-bottom: 10px;
            font-size: 9px;
        }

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

        /* Grid de Parámetros de Admisión */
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
            font-size: 12px;
            font-weight: bold;
            color: #0f172a;
        }

        .param-unit {
            font-size: 8px;
            color: #64748b;
            font-weight: normal;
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

        /* Firmas */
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
            width: 80%;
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
                    @if($empresa->registro_mercantil) &bull; RM: <strong>{{ $empresa->registro_mercantil }}</strong> @endif
                </div>
                <div class="company-contact">
                    {{ $empresa->direccion }}@if($empresa->sector), {{ $empresa->sector }}@endif, {{ $empresa->ciudad }}<br>
                    Teléfono: <strong>{{ $empresa->telefono }}</strong>
                    @if($empresa->celular_whatsapp) &bull; Urgencias / UCI: <strong>{{ $empresa->celular_whatsapp }}</strong> @endif
                    &bull; Correo: <strong>{{ $empresa->correo }}</strong>
                </div>
            </td>
            <td style="width: 42%;" class="doc-badge-container">
                <div class="doc-title">Expediente de Hospitalización</div>
                <div class="doc-folio">Folio: #HOSP-{{ str_pad($hospitalizacion->id_hospitalizacion, 6, '0', STR_PAD_LEFT) }}</div>
                <div class="doc-date">
                    Fecha de Ingreso: <strong>{{ \Carbon\Carbon::parse($hospitalizacion->fecha_ingreso)->format('d/m/Y h:i A') }}</strong>
                </div>
                <div>
                    <span class="badge-status badge-{{ $hospitalizacion->estado }}">
                        Paciente {{ ucfirst($hospitalizacion->estado) }}
                    </span>
                </div>
            </td>
        </tr>
    </table>

    {{-- ================= BARRA DE UBICACIÓN Y ASIGNACIÓN ================= --}}
    <div class="location-bar">
        <table style="width: 100%; color: #ffffff;">
            <tr>
                <td style="width: 35%;">
                    <strong>SALA / ÁREA:</strong> {{ $hospitalizacion->sala ?: 'Área de Hospitalización General' }}
                </td>
                <td style="width: 25%;">
                    <strong>JAULA / BOX:</strong> {{ $hospitalizacion->jaula ?: 'Canil Asignado' }}
                </td>
                <td style="width: 40%; text-align: right;">
                    <strong>TIPO:</strong> {{ strtoupper(str_replace('_', ' ', $hospitalizacion->tipo)) }} &bull;
                    <strong>ESTANCIA:</strong> {{ $diasEstancia }} {{ $diasEstancia == 1 ? 'día' : 'días' }}
                </td>
            </tr>
        </table>
    </div>

    {{-- ================= DATOS DEL PACIENTE Y TUTOR ================= --}}
    <table class="card-table">
        <tr>
            <td style="width: 49%; padding-right: 6px;">
                <div class="info-card">
                    <div class="info-card-title">Datos del Paciente Internado</div>
                    <div class="field-row">
                        <span class="field-label">Nombre:</span>
                        <span class="field-value font-bold" style="font-size: 10px; color: #1e3a8a;">
                            {{ $hospitalizacion->mascota?->nombre ?? 'N/D' }}
                        </span>
                    </div>
                    <div class="field-row">
                        <span class="field-label">Especie / Raza:</span>
                        <span class="field-value">
                            {{ $hospitalizacion->mascota?->raza?->especie?->nombre ?? 'N/D' }} &bull; {{ $hospitalizacion->mascota?->raza?->nombre ?? 'Mestizo' }}
                        </span>
                    </div>
                    <div class="field-row">
                        <span class="field-label">Sexo / Color:</span>
                        <span class="field-value">
                            {{ $hospitalizacion->mascota?->sexo == 'M' ? 'Macho' : ($hospitalizacion->mascota?->sexo == 'H' ? 'Hembra' : ($hospitalizacion->mascota?->sexo ?? 'N/D')) }}
                            &bull; {{ $hospitalizacion->mascota?->color ?? 'No registrado' }}
                        </span>
                    </div>
                    <div class="field-row">
                        <span class="field-label">F. Nacimiento:</span>
                        <span class="field-value">
                            {{ $hospitalizacion->mascota?->fecha_nacimiento ? \Carbon\Carbon::parse($hospitalizacion->mascota->fecha_nacimiento)->format('d/m/Y') : 'Desconocida' }}
                        </span>
                    </div>
                </div>
            </td>
            <td style="width: 49%; padding-left: 6px;">
                <div class="info-card">
                    <div class="info-card-title">Datos del Propietario / Tutor Legal</div>
                    <div class="field-row">
                        <span class="field-label">Tutor:</span>
                        <span class="field-value font-bold" style="font-size: 10px;">
                            {{ $hospitalizacion->cliente?->nombre_completo ?? ($hospitalizacion->mascota?->cliente?->nombre_completo ?? 'N/D') }}
                        </span>
                    </div>
                    <div class="field-row">
                        <span class="field-label">Cédula:</span>
                        <span class="field-value">{{ $hospitalizacion->cliente?->cedula ?? ($hospitalizacion->mascota?->cliente?->cedula ?? 'N/D') }}</span>
                    </div>
                    <div class="field-row">
                        <span class="field-label">Teléfono:</span>
                        <span class="field-value font-bold">{{ $hospitalizacion->cliente?->telefono ?? ($hospitalizacion->mascota?->cliente?->telefono ?? 'N/D') }}</span>
                    </div>
                    <div class="field-row">
                        <span class="field-label">Dirección:</span>
                        <span class="field-value">{{ \Illuminate\Support\Str::limit($hospitalizacion->cliente?->direccion ?? ($hospitalizacion->mascota?->cliente?->direccion ?? 'N/D'), 42) }}</span>
                    </div>
                </div>
            </td>
        </tr>
    </table>

    {{-- ================= MÉDICO RESPONSABLE ================= --}}
    <div style="background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 4px; padding: 5px 10px; margin-bottom: 8px;">
        <span class="font-bold text-primary" style="font-size: 9px;">Médico Veterinario a Cargo:</span>
        <span style="font-size: 9.5px; font-weight: bold; color: #0f172a; margin-left: 5px;">
            Dr(a). {{ $hospitalizacion->veterinario?->nombre_completo ?? 'Personal de Hospitalización' }}
        </span>
        <span class="text-muted" style="font-size: 8.5px; margin-left: 8px;">
            &bull; Puesto: {{ $hospitalizacion->veterinario?->puesto?->nombre ?? 'Veterinario de Guardia' }}
            @if($hospitalizacion->veterinario?->cedula) &bull; Céd: {{ $hospitalizacion->veterinario->cedula }} @endif
        </span>
    </div>

    {{-- ================= TRIAJE Y CONSTANTES DE INGRESO ================= --}}
    <div class="section-bar">1. Triaje y Constantes Fisiológicas al Ingreso</div>
    <table class="params-table">
        <tr>
            <td class="param-box" style="padding-right: 4px;">
                <div class="param-title">Peso al Ingreso</div>
                <div class="param-value">{{ $hospitalizacion->peso_ingreso ? number_format($hospitalizacion->peso_ingreso, 2) : '--' }} <span class="param-unit">kg</span></div>
            </td>
            <td class="param-box" style="padding-left: 4px; padding-right: 4px;">
                <div class="param-title">Temperatura Ingreso</div>
                <div class="param-value">{{ $hospitalizacion->temperatura_ingreso ? number_format($hospitalizacion->temperatura_ingreso, 1) : '--' }} <span class="param-unit">°C</span></div>
            </td>
            <td class="param-box" style="padding-left: 4px; padding-right: 4px;">
                <div class="param-title">Autorización Firmada</div>
                <div class="param-value" style="color: {{ $hospitalizacion->autorizacion_firmada ? '#166534' : '#991b1b' }};">
                    {{ $hospitalizacion->autorizacion_firmada ? 'SÍ (CONFORME)' : 'PENDIENTE' }}
                </div>
            </td>
            <td class="param-box" style="padding-left: 4px;">
                <div class="param-title">Costo Estimado</div>
                <div class="param-value" style="color: #1e3a8a;">
                    {{ $empresa->moneda_simbolo ?? 'RD$' }} {{ $hospitalizacion->costo_estimado ? number_format($hospitalizacion->costo_estimado, 2) : '0.00' }}
                </div>
            </td>
        </tr>
    </table>

    {{-- ================= MOTIVO Y DIAGNÓSTICO ================= --}}
    <div class="section-bar">2. Causa de Admisión y Diagnóstico Clínico</div>

    <div class="clinical-block">
        <div class="clinical-block-title">Motivo de Ingreso y Antecedentes Clínicos:</div>
        <div>{{ $hospitalizacion->motivo_ingreso ?: 'Paciente admitido para vigilancia médica y estabilización hemodinámica.' }}</div>
    </div>

    <div class="clinical-block" style="background-color: #f0fdf4; border: 1px solid #dcfce7; border-left: 4px solid #16a34a;">
        <div class="clinical-block-title" style="color: #166534;">Diagnóstico Clínico / Hipótesis Médica:</div>
        <div class="font-bold">{{ $hospitalizacion->diagnostico ?: 'Cuadro clínico en estudio / Monitoreo continuo.' }}</div>
    </div>

    {{-- ================= PROTOCOLO TERAPÉUTICO HOSPITALARIO ================= --}}
    <div class="section-bar">3. Plan Terapéutico y Cuidados Hospitalarios</div>
    <div class="clinical-block">
        <div class="clinical-block-title">Tratamiento Intrahospitalario Pautado (Fluidoterapia, Fármacos, Soporte):</div>
        <div>{{ $hospitalizacion->tratamiento ?: 'Protocolo de soporte vital y monitoreo según evolución clínica.' }}</div>
    </div>

    @if($hospitalizacion->observaciones)
    <div class="clinical-block" style="background-color: #f8fafc;">
        <div class="clinical-block-title">Instrucciones Especiales de Enfermería y Cuidados:</div>
        <div>{{ $hospitalizacion->observaciones }}</div>
    </div>
    @endif

    {{-- ================= FIRMAS DE INGRESO ================= --}}
    <table class="signatures-table">
        <tr>
            <td class="signature-box">
                <div class="signature-line"></div>
                <div class="signature-name">Dr(a). {{ $hospitalizacion->veterinario?->nombre_completo ?? 'Médico Veterinario' }}</div>
                <div class="signature-role">Médico Responsable de Admisión Hospitalaria</div>
                <div class="signature-role">{{ $empresa->nombre_comercial }} &bull; Céd: {{ $hospitalizacion->veterinario?->cedula ?? 'N/D' }}</div>
            </td>
            <td style="width: 10%;"></td>
            <td class="signature-box">
                <div class="signature-line"></div>
                <div class="signature-name">{{ $hospitalizacion->cliente?->nombre_completo ?? ($hospitalizacion->mascota?->cliente?->nombre_completo ?? 'Propietario / Tutor Legal') }}</div>
                <div class="signature-role">Firma de Consentimiento y Entrega del Paciente</div>
                <div class="signature-role">Cédula: {{ $hospitalizacion->cliente?->cedula ?? ($hospitalizacion->mascota?->cliente?->cedula ?? 'N/D') }}</div>
            </td>
        </tr>
    </table>

    {{-- ================= PIE DE PÁGINA ================= --}}
    <table class="footer-table">
        <tr>
            <td style="width: 65%;">
                <strong>{{ $empresa->nombre_comercial }}</strong> &bull; {{ $empresa->eslogan }}<br>
                {{ $empresa->horario_atencion }} &bull; Unidad de Cuidados Intensivos y Hospitalización 24/7.
            </td>
            <td style="width: 35%; text-align: right;">
                Expediente de Hospitalización &bull; Validez Médica Oficial
            </td>
        </tr>
    </table>

</body>
</html>
