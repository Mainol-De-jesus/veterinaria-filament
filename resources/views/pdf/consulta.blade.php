<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Consulta Médica #{{ str_pad($consulta->id_consulta, 6, '0', STR_PAD_LEFT) }} - {{ $empresa->nombre_comercial }}</title>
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
        .text-teal { color: #0d9488; }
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
            font-size: 15px;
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

        .badge-abierta {
            background-color: #fef3c7;
            color: #92400e;
            border: 1px solid #fde68a;
        }

        .badge-cerrada {
            background-color: #dcfce7;
            color: #166534;
            border: 1px solid #bbf7d0;
        }

        /* Secciones y Barras de Título */
        .section-bar {
            background-color: #f1f5f9;
            border-left: 4px solid #1e3a8a;
            padding: 4px 8px;
            margin-top: 10px;
            margin-bottom: 6px;
            font-size: 10px;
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
            width: 75px;
        }

        .field-value {
            color: #0f172a;
        }

        /* Grid de Constantes Vitales */
        .vitals-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 8px;
        }

        .vital-box {
            background-color: #ffffff;
            border: 1px solid #cbd5e1;
            border-top: 3px solid #1e3a8a;
            border-radius: 3px;
            padding: 6px 8px;
            text-align: center;
            width: 25%;
        }

        .vital-title {
            font-size: 8px;
            font-weight: bold;
            color: #64748b;
            text-transform: uppercase;
            margin-bottom: 2px;
        }

        .vital-value {
            font-size: 13px;
            font-weight: bold;
            color: #0f172a;
        }

        .vital-unit {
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

        .diagnosis-container {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 6px;
        }

        .diagnosis-presumptive {
            background-color: #fffbeb;
            border: 1px solid #fef3c7;
            border-left: 4px solid #f59e0b;
            padding: 7px 9px;
            font-size: 9px;
            width: 49%;
            vertical-align: top;
        }

        .diagnosis-definitive {
            background-color: #f0fdf4;
            border: 1px solid #dcfce7;
            border-left: 4px solid #16a34a;
            padding: 7px 9px;
            font-size: 9px;
            width: 49%;
            vertical-align: top;
        }

        /* Tablas de Detalle (Recetas / Evoluciones) */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 4px;
            margin-bottom: 8px;
            font-size: 8.5px;
        }

        .data-table th {
            background-color: #1e3a8a;
            color: #ffffff;
            font-weight: bold;
            text-align: left;
            padding: 5px 6px;
            font-size: 8.5px;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        .data-table td {
            border: 1px solid #e2e8f0;
            padding: 5px 6px;
            color: #1e293b;
            vertical-align: top;
        }

        .data-table tr:nth-child(even) td {
            background-color: #f8fafc;
        }

        /* Bloque de Firmas */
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
            font-size: 9px;
            font-weight: bold;
            color: #0f172a;
        }

        .signature-role {
            font-size: 8px;
            color: #64748b;
        }

        /* Pie Institucional */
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
            <td style="width: 60%;">
                <div class="company-name">{{ $empresa->nombre_comercial }}</div>
                <div class="company-legal">
                    {{ $empresa->razon_social }} &bull; RNC: <strong>{{ $empresa->rnc }}</strong>
                    @if($empresa->registro_mercantil)
                        &bull; Reg. Mercantil: <strong>{{ $empresa->registro_mercantil }}</strong>
                    @endif
                </div>
                <div class="company-contact">
                    {{ $empresa->direccion }}@if($empresa->sector), {{ $empresa->sector }}@endif, {{ $empresa->ciudad }}, {{ $empresa->pais }}<br>
                    Teléfono: <strong>{{ $empresa->telefono }}</strong>
                    @if($empresa->celular_whatsapp) &bull; WhatsApp: <strong>{{ $empresa->celular_whatsapp }}</strong> @endif
                    &bull; Correo: <strong>{{ $empresa->correo }}</strong>
                    @if($empresa->sitio_web) &bull; Web: {{ $empresa->sitio_web }} @endif
                </div>
            </td>
            <td style="width: 40%;" class="doc-badge-container">
                <div class="doc-title">Expediente de Consulta</div>
                <div class="doc-folio">Folio: #CONS-{{ str_pad($consulta->id_consulta, 6, '0', STR_PAD_LEFT) }}</div>
                <div class="doc-date">Fecha de Atención: <strong>{{ $consulta->created_at?->format('d/m/Y h:i A') ?? now()->format('d/m/Y h:i A') }}</strong></div>
                <div>
                    <span class="badge-status badge-{{ $consulta->estado }}">
                        Consulta {{ ucfirst($consulta->estado) }}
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
                    <div class="info-card-title">Datos del Paciente</div>
                    <div class="field-row">
                        <span class="field-label">Nombre:</span>
                        <span class="field-value font-bold" style="font-size: 10px; color: #1e3a8a;">
                            {{ $consulta->mascota?->nombre ?? 'N/D' }}
                        </span>
                    </div>
                    <div class="field-row">
                        <span class="field-label">Especie:</span>
                        <span class="field-value">{{ $consulta->mascota?->raza?->especie?->nombre ?? 'N/D' }}</span>
                    </div>
                    <div class="field-row">
                        <span class="field-label">Raza:</span>
                        <span class="field-value">{{ $consulta->mascota?->raza?->nombre ?? 'Mestizo / No especificada' }}</span>
                    </div>
                    <div class="field-row">
                        <span class="field-label">Sexo / Color:</span>
                        <span class="field-value">
                            {{ $consulta->mascota?->sexo == 'M' ? 'Macho' : ($consulta->mascota?->sexo == 'H' ? 'Hembra' : ($consulta->mascota?->sexo ?? 'N/D')) }}
                            &bull; {{ $consulta->mascota?->color ?? 'No registrado' }}
                        </span>
                    </div>
                    <div class="field-row">
                        <span class="field-label">F. Nacimiento:</span>
                        <span class="field-value">
                            {{ $consulta->mascota?->fecha_nacimiento ? \Carbon\Carbon::parse($consulta->mascota->fecha_nacimiento)->format('d/m/Y') : 'Desconocida' }}
                            @if($consulta->mascota?->fecha_nacimiento)
                                ({{ \Carbon\Carbon::parse($consulta->mascota->fecha_nacimiento)->age }} años)
                            @endif
                        </span>
                    </div>
                </div>
            </td>
            <td style="width: 49%; padding-left: 6px;">
                <div class="info-card">
                    <div class="info-card-title">Datos del Propietario / Tutor</div>
                    <div class="field-row">
                        <span class="field-label">Propietario:</span>
                        <span class="field-value font-bold" style="font-size: 10px;">
                            {{ $consulta->mascota?->cliente?->nombre_completo ?? 'N/D' }}
                        </span>
                    </div>
                    <div class="field-row">
                        <span class="field-label">Identificación:</span>
                        <span class="field-value">{{ $consulta->mascota?->cliente?->cedula ?? 'N/D' }}</span>
                    </div>
                    <div class="field-row">
                        <span class="field-label">Teléfono:</span>
                        <span class="field-value font-bold">{{ $consulta->mascota?->cliente?->telefono ?? 'N/D' }}</span>
                    </div>
                    <div class="field-row">
                        <span class="field-label">Correo:</span>
                        <span class="field-value">{{ $consulta->mascota?->cliente?->email ?? 'N/D' }}</span>
                    </div>
                    <div class="field-row">
                        <span class="field-label">Dirección:</span>
                        <span class="field-value">{{ \Illuminate\Support\Str::limit($consulta->mascota?->cliente?->direccion ?? 'N/D', 45) }}</span>
                    </div>
                </div>
            </td>
        </tr>
    </table>

    {{-- ================= PROFESIONAL TRATANTE ================= --}}
    <div style="background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 4px; padding: 5px 10px; margin-bottom: 8px;">
        <span class="font-bold text-primary" style="font-size: 9px;">Médico Veterinario Responsable:</span>
        <span style="font-size: 9.5px; font-weight: bold; color: #0f172a; margin-left: 5px;">
            Dr(a). {{ $consulta->veterinario?->nombre_completo ?? 'Personal Médico Veterinario' }}
        </span>
        <span class="text-muted" style="font-size: 8.5px; margin-left: 8px;">
            &bull; Puesto: {{ $consulta->veterinario?->puesto?->nombre ?? 'Veterinario Clínico' }}
            @if($consulta->veterinario?->cedula) &bull; Cédula/Colegiatura: {{ $consulta->veterinario->cedula }} @endif
        </span>
    </div>

    {{-- ================= SIGNOS VITALES Y TRIAJE ================= --}}
    <div class="section-bar">1. Triaje Clínico y Constantes Fisiológicas</div>
    <table class="vitals-table">
        <tr>
            <td class="vital-box" style="padding-right: 4px;">
                <div class="vital-title">Peso Corporal</div>
                <div class="vital-value">{{ $consulta->peso ? number_format($consulta->peso, 2) : '--' }} <span class="vital-unit">kg</span></div>
            </td>
            <td class="vital-box" style="padding-left: 4px; padding-right: 4px;">
                <div class="vital-title">Temperatura</div>
                <div class="vital-value">{{ $consulta->temperatura ? number_format($consulta->temperatura, 1) : '--' }} <span class="vital-unit">°C</span></div>
            </td>
            <td class="vital-box" style="padding-left: 4px; padding-right: 4px;">
                <div class="vital-title">Frecuencia Cardíaca</div>
                <div class="vital-value">{{ $consulta->frecuencia_cardiaca ?? '--' }} <span class="vital-unit">lpm</span></div>
            </td>
            <td class="vital-box" style="padding-left: 4px;">
                <div class="vital-title">Frec. Respiratoria</div>
                <div class="vital-value">{{ $consulta->frecuencia_respiratoria ?? '--' }} <span class="vital-unit">rpm</span></div>
            </td>
        </tr>
    </table>

    {{-- ================= ANAMNESIS Y EXAMEN FÍSICO ================= --}}
    <div class="section-bar">2. Evaluación Clínica y Hallazgos</div>

    <div class="clinical-block">
        <div class="clinical-block-title">Motivo de Consulta y Anamnesis:</div>
        <div>{{ $consulta->anamnesis ?: 'No se registraron antecedentes patológicos o motivo explícito durante la admisión.' }}</div>
    </div>

    <div class="clinical-block">
        <div class="clinical-block-title">Examen Físico General y por Sistemas:</div>
        <div>{{ $consulta->examen_fisico ?: 'Examen físico sin particularidades anormales registradas al momento de la evaluación.' }}</div>
    </div>

    {{-- ================= DIAGNÓSTICOS ================= --}}
    <div class="section-bar">3. Juicio Diagnóstico</div>
    <table class="diagnosis-container">
        <tr>
            <td class="diagnosis-presumptive">
                <div style="font-weight: bold; color: #b45309; font-size: 8.5px; text-transform: uppercase; margin-bottom: 2px;">
                    Diagnóstico Presuntivo:
                </div>
                <div>{{ $consulta->diagnostico_presuntivo ?: 'Pendiente de correlación clínica / En observación preliminar.' }}</div>
            </td>
            <td style="width: 2%;"></td>
            <td class="diagnosis-definitive">
                <div style="font-weight: bold; color: #15803d; font-size: 8.5px; text-transform: uppercase; margin-bottom: 2px;">
                    Diagnóstico Definitivo / Conclusión:
                </div>
                <div class="font-bold">{{ $consulta->diagnostico_definitivo ?: 'Sin diagnóstico definitivo asentado al momento del cierre preliminar.' }}</div>
            </td>
        </tr>
    </table>

    {{-- ================= TRATAMIENTO EN CLÍNICA ================= --}}
    <div class="section-bar">4. Plan Terapéutico y Manejo Clínico</div>
    <div class="clinical-block">
        <div class="clinical-block-title">Tratamiento Administrado / Indicaciones Médicas:</div>
        <div>{{ $consulta->tratamiento ?: 'Sin intervenciones farmacológicas intrahospitalarias de emergencia.' }}</div>
    </div>

    @if($consulta->observaciones)
    <div class="clinical-block" style="background-color: #f8fafc;">
        <div class="clinical-block-title">Observaciones Clínicas y Cuidados Especiales:</div>
        <div>{{ $consulta->observaciones }}</div>
    </div>
    @endif

    {{-- ================= RECETAS / FARMACOTERAPIA ================= --}}
    @if($consulta->recetas && $consulta->recetas->count() > 0)
        <div class="section-bar">5. Prescripción Farmacológica / Receta Médica</div>
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 32%;">Medicamento</th>
                    <th style="width: 18%;">Dosis / Unidad</th>
                    <th style="width: 14%;">Vía Adm.</th>
                    <th style="width: 18%;">Frecuencia</th>
                    <th style="width: 18%;">Duración</th>
                </tr>
            </thead>
            <tbody>
                @foreach($consulta->recetas as $receta)
                    <tr>
                        <td>
                            <strong>{{ $receta->medicamento }}</strong>
                            @if($receta->producto)
                                <br><span class="text-muted" style="font-size: 7.5px;">Ref: {{ $receta->producto->nombre }}</span>
                            @endif
                            @if($receta->indicaciones)
                                <br><span style="font-size: 7.5px; color: #475569;"><em>Indicaciones: {{ $receta->indicaciones }}</em></span>
                            @endif
                        </td>
                        <td>{{ $receta->dosis }} {{ $receta->unidad_medida }}</td>
                        <td>{{ ucfirst($receta->via_administracion ?? 'Oral') }}</td>
                        <td>Cada {{ $receta->frecuencia_valor }} {{ $receta->frecuencia_tipo }}</td>
                        <td>{{ $receta->duracion_dias ? $receta->duracion_dias . ' días' : 'Según evolución' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    {{-- ================= EVOLUCIÓN CLÍNICA ================= --}}
    @if($consulta->evoluciones && $consulta->evoluciones->count() > 0)
        <div class="section-bar">6. Seguimiento y Notas de Evolución</div>
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 20%;">Fecha y Hora</th>
                    <th style="width: 20%;">Estado Clínico</th>
                    <th style="width: 60%;">Descripción del Seguimiento</th>
                </tr>
            </thead>
            <tbody>
                @foreach($consulta->evoluciones as $evolucion)
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($evolucion->fecha_hora)->format('d/m/Y h:i A') }}</td>
                        <td>
                            <strong class="uppercase" style="color: #1e3a8a;">{{ $evolucion->estado_clinico ?? 'Estable' }}</strong>
                            @if($evolucion->peso) <br><span class="text-muted" style="font-size: 7.5px;">Peso: {{ $evolucion->peso }} kg</span> @endif
                            @if($evolucion->temperatura) <br><span class="text-muted" style="font-size: 7.5px;">Temp: {{ $evolucion->temperatura }} °C</span> @endif
                        </td>
                        <td>
                            {{ $evolucion->descripcion }}
                            @if($evolucion->cambios_tratamiento)
                                <br><span style="font-size: 7.5px; color: #0284c7;">Ajustes: {{ $evolucion->cambios_tratamiento }}</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    {{-- ================= FIRMAS DE CONFORMIDAD ================= --}}
    <table class="signatures-table">
        <tr>
            <td class="signature-box">
                <div class="signature-line"></div>
                <div class="signature-name">Dr(a). {{ $consulta->veterinario?->nombre_completo ?? 'Médico Veterinario' }}</div>
                <div class="signature-role">
                    {{ $consulta->veterinario?->puesto?->nombre ?? 'Médico Veterinario Clínico' }}
                    @if($consulta->veterinario?->cedula) &bull; Céd: {{ $consulta->veterinario->cedula }} @endif
                </div>
                <div class="signature-role">{{ $empresa->nombre_comercial }}</div>
            </td>
            <td style="width: 10%;"></td>
            <td class="signature-box">
                <div class="signature-line"></div>
                <div class="signature-name">{{ $consulta->mascota?->cliente?->nombre_completo ?? 'Propietario / Responsable' }}</div>
                <div class="signature-role">Firma de Conformidad del Propietario</div>
                <div class="signature-role">Cédula: {{ $consulta->mascota?->cliente?->cedula ?? 'N/D' }}</div>
            </td>
        </tr>
    </table>

    {{-- ================= PIE DE PÁGINA ================= --}}
    <table class="footer-table">
        <tr>
            <td style="width: 65%;">
                <strong>{{ $empresa->nombre_comercial }}</strong> &bull; {{ $empresa->eslogan }}<br>
                {{ $empresa->horario_atencion }} &bull; Documento generado por el sistema el {{ now()->format('d/m/Y h:i A') }}
            </td>
            <td style="width: 35%; text-align: right;">
                Expediente Clínico Oficial &bull; Registro Confidencial
            </td>
        </tr>
    </table>

</body>
</html>
