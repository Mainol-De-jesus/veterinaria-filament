<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Epicrisis de Alta Hospitalaria #{{ str_pad($hospitalizacion->id_hospitalizacion, 6, '0', STR_PAD_LEFT) }} - {{ $empresa->nombre_comercial }}</title>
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
        }

        .company-contact {
            font-size: 8.5px;
            color: #64748b;
            margin-top: 3px;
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
            font-size: 12px;
            font-weight: bold;
            color: #166534;
            margin-top: 2px;
        }

        .badge-alta {
            display: inline-block;
            background-color: #dcfce7;
            color: #166534;
            border: 1px solid #bbf7d0;
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 8.5px;
            font-weight: bold;
            text-transform: uppercase;
            margin-top: 4px;
        }

        /* Banner de Estancia */
        .stay-banner {
            background-color: #f0fdf4;
            border: 1px solid #bbf7d0;
            border-left: 4px solid #16a34a;
            border-radius: 4px;
            padding: 7px 10px;
            margin-bottom: 10px;
            font-size: 9px;
        }

        /* Cuadros de Información 2 Columnas */
        .card-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 8px;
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

        /* Secciones y Barras de Título */
        .section-bar {
            background-color: #f1f5f9;
            border-left: 4px solid #16a34a;
            padding: 4px 8px;
            margin-top: 10px;
            margin-bottom: 6px;
            font-size: 9.5px;
            font-weight: bold;
            color: #166534;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        /* Bloques Clínicos */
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
                    Teléfono: <strong>{{ $empresa->telefono }}</strong> &bull; Correo: <strong>{{ $empresa->correo }}</strong>
                </div>
            </td>
            <td style="width: 42%;" class="doc-badge-container">
                <div class="doc-title">Epicrisis y Resumen de Alta</div>
                <div class="doc-folio">Ref: #ALTA-{{ str_pad($hospitalizacion->id_hospitalizacion, 6, '0', STR_PAD_LEFT) }}</div>
                <div style="font-size: 8.5px; color: #64748b; margin-top: 2px;">
                    Fecha de Alta: <strong>{{ $hospitalizacion->fecha_alta ? \Carbon\Carbon::parse($hospitalizacion->fecha_alta)->format('d/m/Y h:i A') : now()->format('d/m/Y h:i A') }}</strong>
                </div>
                <div>
                    <span class="badge-alta">ALTA MÉDICA CONCLUIDA</span>
                </div>
            </td>
        </tr>
    </table>

    {{-- ================= BANNER DE RESUMEN DE ESTANCIA ================= --}}
    <div class="stay-banner">
        <table style="width: 100%;">
            <tr>
                <td style="width: 33%;">
                    <strong>FECHA INGRESO:</strong><br>
                    {{ \Carbon\Carbon::parse($hospitalizacion->fecha_ingreso)->format('d/m/Y h:i A') }}
                </td>
                <td style="width: 33%; text-align: center;">
                    <strong>FECHA EGRESO / ALTA:</strong><br>
                    {{ $hospitalizacion->fecha_alta ? \Carbon\Carbon::parse($hospitalizacion->fecha_alta)->format('d/m/Y h:i A') : now()->format('d/m/Y h:i A') }}
                </td>
                <td style="width: 34%; text-align: right;">
                    <strong>DÍAS DE ESTANCIA:</strong><br>
                    <span style="font-size: 12px; font-weight: bold; color: #166534;">{{ $diasEstancia }} {{ $diasEstancia == 1 ? 'día' : 'días' }}</span>
                    (Sala: {{ $hospitalizacion->sala ?: 'General' }})
                </td>
            </tr>
        </table>
    </div>

    {{-- ================= DATOS DEL PACIENTE Y TUTOR ================= --}}
    <table class="card-table">
        <tr>
            <td style="width: 49%; padding-right: 6px;">
                <div class="info-card">
                    <div class="info-card-title">Datos del Paciente Egresado</div>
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
                        <span class="field-label">Peso al Alta:</span>
                        <span class="field-value font-bold">
                            {{ $hospitalizacion->peso_ingreso ? number_format($hospitalizacion->peso_ingreso, 2) . ' kg' : 'Estable' }}
                        </span>
                    </div>
                </div>
            </td>
            <td style="width: 49%; padding-left: 6px;">
                <div class="info-card">
                    <div class="info-card-title">Datos del Tutor Receptor</div>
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

    {{-- ================= MÉDICO TRATANTE ================= --}}
    <div style="background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 4px; padding: 5px 10px; margin-bottom: 8px;">
        <span class="font-bold text-primary" style="font-size: 9px;">Médico Veterinario que Otorga el Alta:</span>
        <span style="font-size: 9.5px; font-weight: bold; color: #0f172a; margin-left: 5px;">
            Dr(a). {{ $hospitalizacion->veterinario?->nombre_completo ?? 'Personal de Hospitalización' }}
        </span>
        <span class="text-muted" style="font-size: 8.5px; margin-left: 8px;">
            &bull; Puesto: {{ $hospitalizacion->veterinario?->puesto?->nombre ?? 'Veterinario Clínico' }}
            @if($hospitalizacion->veterinario?->cedula) &bull; Céd: {{ $hospitalizacion->veterinario->cedula }} @endif
        </span>
    </div>

    {{-- ================= JUICIO DIAGNÓSTICO FINAL ================= --}}
    <div class="section-bar">1. Diagnóstico Definitivo al Egreso</div>
    <div class="clinical-block" style="background-color: #f0fdf4; border: 1px solid #dcfce7; border-left: 4px solid #16a34a;">
        <div class="clinical-block-title" style="color: #166534;">Conclusión Diagnóstica:</div>
        <div class="font-bold">{{ $hospitalizacion->diagnostico ?: 'Paciente estabilizado hemodinámicamente y dado de alta médica satisfactoria.' }}</div>
    </div>

    {{-- ================= RESUMEN DE TRATAMIENTO HOSPITALARIO ================= --}}
    <div class="section-bar">2. Resumen Terapéutico Intrahospitalario</div>
    <div class="clinical-block">
        <div class="clinical-block-title">Tratamiento Administrado durante la Internación:</div>
        <div>{{ $hospitalizacion->tratamiento ?: 'Fluidoterapia, antibioterapia y soporte analgésico completados.' }}</div>
    </div>

    {{-- ================= PAUTAS DOMICILIARIAS ================= --}}
    <div class="section-bar">3. Plan de Manejo Domiciliario y Cuidados Post-Alta</div>
    <div class="clinical-block">
        <div class="clinical-block-title">Instrucciones y Cuidados para el Hogar:</div>
        <div>{{ $hospitalizacion->observaciones ?: 'Reposo relativo en el hogar, agua fresca y dieta palatable. No suspender medicamentos antes del tiempo indicado.' }}</div>
    </div>

    {{-- ================= RESUMEN ECONÓMICO ================= --}}
    @if($hospitalizacion->costo_final || $hospitalizacion->costo_estimado)
    <div style="background-color: #f8fafc; border: 1px solid #cbd5e1; border-radius: 4px; padding: 6px 10px; margin-top: 6px; margin-bottom: 6px;">
        <table style="width: 100%;">
            <tr>
                <td style="width: 60%;">
                    <strong>Liquidación de Gastos Hospitalarios:</strong><br>
                    <span class="text-muted" style="font-size: 8px;">Estancia total facturada: {{ $diasEstancia }} días en sala {{ $hospitalizacion->sala }}</span>
                </td>
                <td style="width: 40%; text-align: right;">
                    <span class="text-muted">Total Liquidado:</span>
                    <strong style="font-size: 13px; color: #166534; margin-left: 5px;">
                        {{ $empresa->moneda_simbolo ?? 'RD$' }} {{ number_format($hospitalizacion->costo_final ?? $hospitalizacion->costo_estimado, 2) }}
                    </strong>
                </td>
            </tr>
        </table>
    </div>
    @endif

    {{-- ================= FIRMAS DE ALTA ================= --}}
    <table class="signatures-table">
        <tr>
            <td class="signature-box">
                <div class="signature-line"></div>
                <div class="signature-name">Dr(a). {{ $hospitalizacion->veterinario?->nombre_completo ?? 'Médico Veterinario' }}</div>
                <div class="signature-role">Médico Veterinario Responsable del Alta</div>
                <div class="signature-role">{{ $empresa->nombre_comercial }} &bull; Céd: {{ $hospitalizacion->veterinario?->cedula ?? 'N/D' }}</div>
            </td>
            <td style="width: 10%;"></td>
            <td class="signature-box">
                <div class="signature-line"></div>
                <div class="signature-name">{{ $hospitalizacion->cliente?->nombre_completo ?? ($hospitalizacion->mascota?->cliente?->nombre_completo ?? 'Propietario / Tutor Legal') }}</div>
                <div class="signature-role">Firma de Recepción Conforme del Paciente</div>
                <div class="signature-role">Cédula: {{ $hospitalizacion->cliente?->cedula ?? ($hospitalizacion->mascota?->cliente?->cedula ?? 'N/D') }}</div>
            </td>
        </tr>
    </table>

    {{-- ================= PIE DE PÁGINA ================= --}}
    <table class="footer-table">
        <tr>
            <td style="width: 65%;">
                <strong>{{ $empresa->nombre_comercial }}</strong> &bull; {{ $empresa->eslogan }}<br>
                {{ $empresa->horario_atencion }} &bull; Certificado Oficial de Alta y Epicrisis Médica.
            </td>
            <td style="width: 35%; text-align: right;">
                RNC: {{ $empresa->rnc }} &bull; Santo Domingo, R.D.
            </td>
        </tr>
    </table>

</body>
</html>
