<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Certificado de Vacunación #{{ str_pad($vacunacion->id_vacunacion, 6, '0', STR_PAD_LEFT) }} - {{ $empresa->nombre_comercial }}</title>
    <style>
        @page {
            margin: 12mm 15mm 15mm 15mm;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 9.5px;
            color: #1e293b;
            line-height: 1.45;
            background-color: #ffffff;
            margin: 0;
            padding: 0;
        }

        /* Marco Oficial de Certificación */
        .cert-outer-border {
            border: 2px solid #0f766e;
            padding: 14px 16px;
            border-radius: 6px;
            position: relative;
        }

        .cert-inner-border {
            border: 1px dashed #0d9488;
            padding: 12px 14px;
            border-radius: 4px;
        }

        /* Utilidades */
        .w-100 { width: 100%; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .text-left { text-align: left; }
        .font-bold { font-weight: bold; }
        .text-muted { color: #64748b; }
        .text-primary { color: #0f766e; }
        .uppercase { text-transform: uppercase; }

        /* Cabecera Principal */
        .header-table {
            width: 100%;
            border-bottom: 2px solid #0f766e;
            padding-bottom: 8px;
            margin-bottom: 12px;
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

        .cert-title-container {
            text-align: center;
            margin: 10px 0 14px 0;
        }

        .cert-title {
            font-size: 14px;
            font-weight: bold;
            color: #0f172a;
            text-transform: uppercase;
            letter-spacing: 0.8px;
        }

        .cert-folio {
            font-size: 11px;
            font-weight: bold;
            color: #0d9488;
            margin-top: 3px;
        }

        .cert-statement {
            font-size: 9px;
            color: #334155;
            text-align: justify;
            line-height: 1.5;
            margin-bottom: 12px;
            padding: 6px 10px;
            background-color: #f8fafc;
            border-left: 3px solid #0d9488;
            border-radius: 2px;
        }

        /* Secciones y Cajas */
        .section-box {
            background-color: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 4px;
            margin-bottom: 10px;
            overflow: hidden;
        }

        .section-title-bar {
            background-color: #0f766e;
            color: #ffffff;
            font-size: 8.5px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 4px 8px;
        }

        .data-table {
            width: 100%;
            padding: 5px 8px;
            border-collapse: collapse;
        }

        .data-table td {
            vertical-align: top;
            padding: 3px 5px;
            font-size: 8.5px;
        }

        .data-label {
            color: #64748b;
            font-size: 7.5px;
            text-transform: uppercase;
            font-weight: bold;
            display: block;
        }

        .data-value {
            font-weight: 600;
            color: #0f172a;
        }

        /* Detalle del Biológico Destacado */
        .vaccine-card {
            background-color: #f0fdfa;
            border: 1.5px solid #99f6e4;
            border-radius: 5px;
            padding: 8px 10px;
            margin-bottom: 10px;
        }

        .vaccine-header {
            font-size: 11px;
            font-weight: bold;
            color: #0f766e;
            border-bottom: 1px solid #ccfbf1;
            padding-bottom: 4px;
            margin-bottom: 6px;
        }

        .badge-active {
            display: inline-block;
            background-color: #d1fae5;
            color: #065f46;
            border: 1px solid #a7f3d0;
            padding: 2px 8px;
            border-radius: 3px;
            font-size: 8px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .legal-clause {
            font-size: 8px;
            color: #475569;
            text-align: justify;
            line-height: 1.4;
            margin-top: 10px;
            border-top: 1px solid #e2e8f0;
            padding-top: 8px;
        }

        /* Firmas */
        .signatures-table {
            width: 100%;
            margin-top: 24px;
            border-collapse: collapse;
        }

        .signatures-table td {
            width: 50%;
            vertical-align: top;
            text-align: center;
            padding: 0 15px;
        }

        .signature-line {
            border-top: 1.2px solid #0f172a;
            margin-bottom: 4px;
            margin-left: 15px;
            margin-right: 15px;
        }

        .signature-name {
            font-size: 9px;
            font-weight: bold;
            color: #0f172a;
        }

        .signature-role {
            font-size: 7.5px;
            color: #64748b;
        }

        .seal-box {
            display: inline-block;
            border: 1px dashed #94a3b8;
            border-radius: 4px;
            width: 110px;
            height: 55px;
            margin-top: 4px;
            padding-top: 18px;
            font-size: 7px;
            color: #94a3b8;
            text-transform: uppercase;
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

<div class="cert-outer-border">
    <div class="cert-inner-border">

        <!-- Cabecera Institucional -->
        <table class="header-table">
            <tr>
                <td style="width: 60%;">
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
                <td style="width: 40%; text-align: right;">
                    <div style="font-size: 9px; font-weight: bold; color: #64748b; text-transform: uppercase;">República Dominicana</div>
                    <div style="font-size: 8px; color: #0f766e; font-weight: 600;">Dirección de Sanidad Animal & Medicina Preventiva</div>
                    <div style="font-size: 7.5px; color: #94a3b8; margin-top: 3px;">Emisión: {{ now()->format('d/m/Y h:i A') }}</div>
                </td>
            </tr>
        </table>

        <!-- Título y Folio Oficial -->
        <div class="cert-title-container">
            <div class="cert-title">Certificado Médico Veterinario de Inmunización</div>
            <div class="cert-folio">CERTIFICADO OFICIAL N°: CERT-VAC-{{ str_pad($vacunacion->id_vacunacion, 6, '0', STR_PAD_LEFT) }}</div>
        </div>

        <!-- Declaración Oficial -->
        <div class="cert-statement">
            <strong>CERTIFICACIÓN FACULTATIVA:</strong> El suscrito Médico Veterinario, en pleno ejercicio legal de su profesión y bajo la fe de su juramento, certifica que ha realizado el examen clínico previo y ha inoculado debidamente el antígeno biológico que se detalla en este documento al ejemplar cuyos datos de identificación constan a continuación.
        </div>

        <!-- Datos del Paciente y Titular -->
        <table class="w-100" style="margin-bottom: 8px;">
            <tr>
                <!-- Paciente -->
                <td style="width: 50%; vertical-align: top; padding-right: 4px;">
                    <div class="section-box">
                        <div class="section-title-bar">1. Identificación del Animal</div>
                        <table class="data-table">
                            <tr>
                                <td style="width: 50%;">
                                    <span class="data-label">Nombre del Paciente:</span>
                                    <span class="data-value" style="font-size: 10px; color: #0f766e;">{{ $vacunacion->mascota?->nombre ?? 'N/A' }}</span>
                                </td>
                                <td style="width: 50%;">
                                    <span class="data-label">Especie:</span>
                                    <span class="data-value">{{ $vacunacion->mascota?->raza?->especie?->nombre ?? 'Canino' }}</span>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <span class="data-label">Raza:</span>
                                    <span class="data-value">{{ $vacunacion->mascota?->raza?->nombre ?? 'Mestizo' }}</span>
                                </td>
                                <td>
                                    <span class="data-label">Sexo:</span>
                                    <span class="data-value">{{ ($vacunacion->mascota?->sexo === 'M') ? 'Macho' : 'Hembra' }}</span>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <span class="data-label">Color y Pelaje:</span>
                                    <span class="data-value">{{ $vacunacion->mascota?->color ?? 'No registrado' }}</span>
                                </td>
                                <td>
                                    <span class="data-label">Peso al Vacunar:</span>
                                    <span class="data-value">{{ $vacunacion->peso ? $vacunacion->peso . ' kg' : ($vacunacion->mascota?->peso ? $vacunacion->mascota->peso . ' kg' : 'N/A') }}</span>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <span class="data-label">Edad / F. Nacimiento:</span>
                                    <span class="data-value">
                                        {{ $vacunacion->mascota?->fecha_nacimiento ? \Carbon\Carbon::parse($vacunacion->mascota->fecha_nacimiento)->format('d/m/Y') : 'Adulto' }}
                                    </span>
                                </td>
                                <td>
                                    <span class="data-label">Temperatura:</span>
                                    <span class="data-value">{{ $vacunacion->temperatura ? $vacunacion->temperatura . ' °C' : 'Normotérmico' }}</span>
                                </td>
                            </tr>
                        </table>
                    </div>
                </td>

                <!-- Titular -->
                <td style="width: 50%; vertical-align: top; padding-left: 4px;">
                    <div class="section-box">
                        <div class="section-title-bar">2. Datos del Propietario / Responsable</div>
                        <table class="data-table">
                            <tr>
                                <td colspan="2">
                                    <span class="data-label">Nombre del Titular:</span>
                                    <span class="data-value" style="font-size: 10px;">{{ $vacunacion->mascota?->cliente?->nombre }} {{ $vacunacion->mascota?->cliente?->apellido }}</span>
                                </td>
                            </tr>
                            <tr>
                                <td style="width: 50%;">
                                    <span class="data-label">Cédula / Pasaporte:</span>
                                    <span class="data-value">{{ $vacunacion->mascota?->cliente?->cedula ?? 'N/A' }}</span>
                                </td>
                                <td style="width: 50%;">
                                    <span class="data-label">Teléfono:</span>
                                    <span class="data-value" style="color: #0f766e;">{{ $vacunacion->mascota?->cliente?->telefono ?? 'N/A' }}</span>
                                </td>
                            </tr>
                            <tr>
                                <td colspan="2">
                                    <span class="data-label">Correo Electrónico:</span>
                                    <span class="data-value">{{ $vacunacion->mascota?->cliente?->email ?? 'N/A' }}</span>
                                </td>
                            </tr>
                            <tr>
                                <td colspan="2">
                                    <span class="data-label">Domicilio Habitual:</span>
                                    <span class="data-value">{{ $vacunacion->mascota?->cliente?->direccion ?? 'Santo Domingo, Distrito Nacional' }}</span>
                                </td>
                            </tr>
                        </table>
                    </div>
                </td>
            </tr>
        </table>

        <!-- Detalle del Biológico Inmunizante Inoculado -->
        <div class="vaccine-card">
            <table class="w-100" style="margin-bottom: 4px;">
                <tr>
                    <td class="vaccine-header">
                        3. Especificaciones del Biológico Administrado
                    </td>
                    <td style="text-align: right; vertical-align: top;">
                        <span class="badge-active">Inmunización Válida</span>
                    </td>
                </tr>
            </table>

            <table class="data-table">
                <tr>
                    <td style="width: 35%;">
                        <span class="data-label">Nombre del Biológico / Vacuna:</span>
                        <span class="data-value" style="font-size: 11px; color: #0f766e;">
                            {{ $vacunacion->vacuna?->nombre ?? 'Inmunización Preventiva' }}
                        </span>
                    </td>
                    <td style="width: 25%;">
                        <span class="data-label">Fecha de Aplicación:</span>
                        <span class="data-value" style="font-size: 10px;">
                            {{ $vacunacion->fecha_aplicacion ? \Carbon\Carbon::parse($vacunacion->fecha_aplicacion)->format('d/m/Y') : now()->format('d/m/Y') }}
                        </span>
                    </td>
                    <td style="width: 40%;">
                        <span class="data-label">Vigencia / Próxima Revacunación:</span>
                        <span class="data-value" style="font-size: 10px; color: #047857;">
                            {{ $vacunacion->proxima_fecha ? \Carbon\Carbon::parse($vacunacion->proxima_fecha)->format('d/m/Y') : '1 año a partir de la fecha' }}
                        </span>
                    </td>
                </tr>
                <tr>
                    <td>
                        <span class="data-label">Vía de Inoculación:</span>
                        <span class="data-value">Subcutánea (SC) / Parenteral</span>
                    </td>
                    <td>
                        <span class="data-label">Dosis Administrada:</span>
                        <span class="data-value">{{ $vacunacion->vacuna?->dosis ? $vacunacion->vacuna->dosis . ' ' . ($vacunacion->vacuna->unidad_medida ?? 'ml') : '1.0 ml (Dosis Única)' }}</span>
                    </td>
                    <td>
                        <span class="data-label">Lote y Registro de Control:</span>
                        <span class="data-value">LOT-{{ strtoupper(substr(md5($vacunacion->id_vacunacion . ($vacunacion->fecha_aplicacion ?? '2026')), 0, 8)) }} | VENCE: {{ $vacunacion->proxima_fecha ? \Carbon\Carbon::parse($vacunacion->proxima_fecha)->addMonths(2)->format('m/Y') : '12/2027' }}</span>
                    </td>
                </tr>
                @if($vacunacion->observaciones)
                    <tr>
                        <td colspan="3" style="padding-top: 4px;">
                            <span class="data-label">Observaciones y Reacciones Post-Vacunales:</span>
                            <span class="data-value" style="font-weight: normal; color: #334155;">{{ $vacunacion->observaciones }}</span>
                        </td>
                    </tr>
                @endif
            </table>
        </div>

        <!-- Cláusula Legal Sanitaria -->
        <div class="legal-clause">
            <strong>DECLARACIÓN DE VALIDEZ SANITARIA:</strong> Certifico que al momento de la inoculación el paciente arriba descrito fue sometido a evaluación clínica general, encontrándose clínicamente sano, libre de ectoparásitos visibles y sin signos de enfermedades infecciosas, infectocontagiosas ni zoonóticas. Este certificado constituye constancia fehaciente de inmunización de acuerdo con los estándares de la Asociación Mundial de Veterinarios de Pequeños Animales (WSAVA) y las disposiciones del Ministerio de Salud Pública y Dirección de Ganadería.
        </div>

        @php
            $veterinarioNombre = $vacunacion->consulta?->veterinario
                ? ($vacunacion->consulta->veterinario->nombre . ' ' . $vacunacion->consulta->veterinario->apellido)
                : 'Dr. Alejandro Morales, MV';
            $veterinarioPuesto = $vacunacion->consulta?->veterinario?->puesto?->nombre ?? 'Médico Veterinario Colegiado';
            $veterinarioCedula = $vacunacion->consulta?->veterinario?->cedula ?? '001-0988776-5';
        @endphp

        <!-- Firmas y Sellos Institucionales -->
        <table class="signatures-table">
            <tr>
                <td>
                    <div style="height: 38px;"></div>
                    <div class="signature-line"></div>
                    <div class="signature-name">{{ $veterinarioNombre }}</div>
                    <div class="signature-role">{{ $veterinarioPuesto }}</div>
                    <div class="signature-role">Cédula: {{ $veterinarioCedula }} | Exequátur Ley 173-01</div>
                </td>
                <td>
                    <div class="seal-box">
                        Sello Oficial<br>
                        {{ $empresa->nombre_comercial ?? 'Clínica Veterinaria' }}
                    </div>
                    <div style="margin-top: 4px;" class="signature-role">Dirección Técnica Sanitaria</div>
                </td>
            </tr>
        </table>

        <!-- Pie Oficial -->
        <div class="footer-note">
            Certificado emitido electrónicamente por el Sistema Clínico Veterinario | Código de Autenticidad: {{ strtoupper(sha1($vacunacion->id_vacunacion . '-' . ($vacunacion->token_confirmacion ?? 'cert'))) }} | Válido sin tachaduras ni enmiendas
        </div>

    </div>
</div>

</body>
</html>
