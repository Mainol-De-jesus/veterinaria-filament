<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Consentimiento Quirúrgico #{{ str_pad($cirugia->id_cirugia, 6, '0', STR_PAD_LEFT) }} - {{ $empresa->nombre_comercial }}</title>
    <style>
        @page {
            margin: 12mm 15mm 15mm 15mm;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 9.5px;
            color: #1e293b;
            line-height: 1.5;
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

        /* Cabecera */
        .header-table {
            width: 100%;
            border-bottom: 2px solid #1e3a8a;
            padding-bottom: 8px;
            margin-bottom: 12px;
        }

        .header-table td {
            vertical-align: middle;
        }

        .company-name {
            font-size: 17px;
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

        .doc-title-container {
            text-align: right;
        }

        .doc-title {
            font-size: 13px;
            font-weight: bold;
            color: #0f172a;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        .doc-folio {
            font-size: 11px;
            font-weight: bold;
            color: #1e3a8a;
            margin-top: 2px;
        }

        /* Cuadros de Datos */
        .card-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }

        .card-table td {
            vertical-align: top;
            padding: 0;
        }

        .info-card {
            background-color: #f8fafc;
            border: 1px solid #cbd5e1;
            border-radius: 4px;
            padding: 8px 10px;
        }

        .info-card-title {
            font-size: 9px;
            font-weight: bold;
            color: #1e3a8a;
            text-transform: uppercase;
            border-bottom: 1px solid #e2e8f0;
            padding-bottom: 3px;
            margin-bottom: 6px;
        }

        .field-row {
            margin-bottom: 3px;
            font-size: 8.5px;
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

        /* Bloque Quirúrgico */
        .procedure-highlight {
            background-color: #eff6ff;
            border: 1px solid #bfdbfe;
            border-left: 4px solid #1e3a8a;
            padding: 8px 10px;
            margin-bottom: 12px;
            border-radius: 3px;
            font-size: 9px;
        }

        /* Cláusulas */
        .clause-box {
            border: 1px solid #e2e8f0;
            border-radius: 4px;
            padding: 10px 12px;
            margin-bottom: 14px;
            background-color: #ffffff;
        }

        .clause-item {
            margin-bottom: 8px;
            text-align: justify;
            font-size: 8.5px;
            line-height: 1.45;
        }

        .clause-title {
            font-weight: bold;
            color: #1e3a8a;
        }

        .statement-box {
            background-color: #fffbeb;
            border: 1px solid #fde68a;
            border-radius: 4px;
            padding: 8px 10px;
            margin-bottom: 20px;
            font-size: 8.5px;
            font-style: italic;
            text-align: justify;
        }

        /* Firmas */
        .signatures-table {
            width: 100%;
            margin-top: 35px;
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
            margin-top: 20px;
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
                    Teléfono: <strong>{{ $empresa->telefono }}</strong> &bull; Correo: <strong>{{ $empresa->correo }}</strong>
                </div>
            </td>
            <td style="width: 42%;" class="doc-title-container">
                <div class="doc-title">Consentimiento Informado Quirúrgico</div>
                <div class="doc-folio">Ref: #QX-{{ str_pad($cirugia->id_cirugia, 6, '0', STR_PAD_LEFT) }}</div>
                <div style="font-size: 8px; color: #64748b; margin-top: 3px;">
                    Fecha de Emisión: <strong>{{ now()->format('d/m/Y h:i A') }}</strong>
                </div>
            </td>
        </tr>
    </table>

    {{-- ================= DATOS DEL PACIENTE Y TUTOR ================= --}}
    <table class="card-table">
        <tr>
            <td style="width: 49%; padding-right: 6px;">
                <div class="info-card">
                    <div class="info-card-title">1. Identificación del Paciente</div>
                    <div class="field-row">
                        <span class="field-label">Nombre:</span>
                        <span class="field-value font-bold" style="color: #1e3a8a;">{{ $cirugia->mascota?->nombre ?? 'N/D' }}</span>
                    </div>
                    <div class="field-row">
                        <span class="field-label">Especie / Raza:</span>
                        <span class="field-value">{{ $cirugia->mascota?->raza?->especie?->nombre ?? 'N/D' }} &bull; {{ $cirugia->mascota?->raza?->nombre ?? 'Mestizo' }}</span>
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
                        <span class="field-value font-bold">{{ $cirugia->mascota?->peso ? number_format($cirugia->mascota->peso, 2) . ' kg' : 'Por evaluar' }}</span>
                    </div>
                </div>
            </td>
            <td style="width: 49%; padding-left: 6px;">
                <div class="info-card">
                    <div class="info-card-title">2. Propietario / Persona Responsable</div>
                    <div class="field-row">
                        <span class="field-label">Nombre:</span>
                        <span class="field-value font-bold">{{ $cirugia->mascota?->cliente?->nombre_completo ?? 'N/D' }}</span>
                    </div>
                    <div class="field-row">
                        <span class="field-label">Cédula / Ident.:</span>
                        <span class="field-value">{{ $cirugia->mascota?->cliente?->cedula ?? 'N/D' }}</span>
                    </div>
                    <div class="field-row">
                        <span class="field-label">Teléfono:</span>
                        <span class="field-value font-bold">{{ $cirugia->mascota?->cliente?->telefono ?? 'N/D' }}</span>
                    </div>
                    <div class="field-row">
                        <span class="field-label">Dirección:</span>
                        <span class="field-value">{{ \Illuminate\Support\Str::limit($cirugia->mascota?->cliente?->direccion ?? 'N/D', 42) }}</span>
                    </div>
                </div>
            </td>
        </tr>
    </table>

    {{-- ================= DETALLE DEL PROCEDIMIENTO ================= --}}
    <div class="procedure-highlight">
        <table style="width: 100%;">
            <tr>
                <td style="width: 60%;">
                    <strong>Procedimiento Quirúrgico Propuesto:</strong><br>
                    <span style="font-size: 11px; font-weight: bold; color: #1e3a8a;">{{ $cirugia->tipo_cirugia }}</span>
                    @if($cirugia->diagnostico_preoperatorio)
                        <br><span class="text-muted" style="font-size: 8px;">Diagnóstico Preoperatorio: {{ $cirugia->diagnostico_preoperatorio }}</span>
                    @endif
                </td>
                <td style="width: 40%; text-align: right;">
                    <strong>Cirujano Designado:</strong><br>
                    <span>Dr(a). {{ $cirugia->cirujano?->nombre_completo ?? 'Personal Quirúrgico' }}</span><br>
                    <span class="text-muted" style="font-size: 8px;">Protocolo Anestésico: {{ $cirugia->anestesia_utilizada ?: 'General Inhalatoria / TIVA' }}</span>
                </td>
            </tr>
        </table>
    </div>

    {{-- ================= CLÁUSULAS MÉDICO-LEGALES ================= --}}
    <div class="clause-box">
        <div style="font-weight: bold; color: #1e3a8a; text-transform: uppercase; font-size: 9px; margin-bottom: 6px;">
            Cláusulas Informativas y Declaración de Consentimiento
        </div>

        <div class="clause-item">
            <span class="clause-title">1. Autorización Quirúrgica y Anestésica:</span>
            Por medio del presente documento, autorizo expresamente al equipo médico veterinario de <strong>{{ $empresa->nombre_comercial }}</strong> a realizar el procedimiento quirúrgico y la administración de los agentes anestésicos, sedantes y analgésicos que se consideren necesarios para la salud y bienestar de mi mascota.
        </div>

        <div class="clause-item">
            <span class="clause-title">2. Declaración de Riesgo Inherente:</span>
            Reconozco que he sido debidamente informado(a) sobre la naturaleza de la intervención y que toda intervención quirúrgica y anestésica implica un margen de riesgo imprevisible (incluyendo complicaciones cardiopulmonares, reacciones anafilácticas o el fallecimiento fortuito del paciente), a pesar de que el equipo veterinario aplique los protocolos científicos de monitoreo continuo y las máximas medidas de bioseguridad.
        </div>

        <div class="clause-item">
            <span class="clause-title">3. Procedimientos Médicos Imprevistos de Emergencia:</span>
            En caso de suscitarse cualquier eventualidad imprevista o emergencia médica durante el acto quirúrgico, autorizo a los médicos veterinarios tratantes a ejecutar de inmediato los procedimientos de reanimación, farmacoterapia y maniobras críticas que juzguen profesionales y oportunas para preservar la vida del paciente.
        </div>

        <div class="clause-item">
            <span class="clause-title">4. Cuidados Postoperatorios y Responsabilidad del Tutor:</span>
            Me comprometo a seguir rigurosamente las pautas de manejo postoperatorio dictadas por el cirujano tratante (administración puntual de antibióticos y analgésicos, uso continuo de collar isabelino, reposo estricto y asistencia puntual a las citas de control y retiro de suturas). Comprendo que el incumplimiento de estas pautas exonera a la clínica de complicaciones derivadas de automedicación o negligencia en el cuidado en casa.
        </div>

        <div class="clause-item">
            <span class="clause-title">5. Compromiso de Honorarios:</span>
            Acepto la liquidación de los costos quirúrgicos y hospitalarios asociados según el presupuesto acordado, así como de los insumos derivados de eventuales atenciones de urgencia autorizadas.
        </div>
    </div>

    {{-- ================= DECLARACIÓN DE CONFORMIDAD ================= --}}
    <div class="statement-box">
        "Declaro bajo juramento ser el propietario(a) legítimo(a) o apoderado legal del paciente antes descrito, encontrarme en pleno uso de mis facultades mentales, haber leído con detenimiento y comprendido en su totalidad el presente documento, habiendo formulado todas las preguntas que consideré oportunas, las cuales fueron respondidas satisfactoriamente por el profesional veterinario."
    </div>

    {{-- ================= FIRMAS ================= --}}
    <table class="signatures-table">
        <tr>
            <td class="signature-box">
                <div class="signature-line"></div>
                <div class="signature-name">{{ $cirugia->mascota?->cliente?->nombre_completo ?? 'Propietario / Responsable' }}</div>
                <div class="signature-role">Firma del Propietario / Tutor Legal</div>
                <div class="signature-role">Cédula: {{ $cirugia->mascota?->cliente?->cedula ?? 'N/D' }}</div>
                <div class="signature-role">Fecha: {{ now()->format('d/m/Y') }}</div>
            </td>
            <td style="width: 10%;"></td>
            <td class="signature-box">
                <div class="signature-line"></div>
                <div class="signature-name">Dr(a). {{ $cirugia->cirujano?->nombre_completo ?? 'Médico Veterinario' }}</div>
                <div class="signature-role">Cirujano Tratante / Testigo Médico</div>
                <div class="signature-role">{{ $empresa->nombre_comercial }} &bull; Céd: {{ $cirugia->cirujano?->cedula ?? 'N/D' }}</div>
                <div class="signature-role">Fecha: {{ now()->format('d/m/Y') }}</div>
            </td>
        </tr>
    </table>

    {{-- ================= PIE DE PÁGINA ================= --}}
    <table class="footer-table">
        <tr>
            <td style="width: 65%;">
                <strong>{{ $empresa->nombre_comercial }}</strong> &bull; {{ $empresa->eslogan }}<br>
                {{ $empresa->horario_atencion }} &bull; Documento médico-legal de archivo clínico obligatorio.
            </td>
            <td style="width: 35%; text-align: right;">
                RNC: {{ $empresa->rnc }} &bull; Santo Domingo, R.D.
            </td>
        </tr>
    </table>

</body>
</html>
