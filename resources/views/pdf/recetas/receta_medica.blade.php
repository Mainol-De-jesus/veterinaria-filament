<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Receta Médica Rx #{{ str_pad($consulta->id_consulta, 6, '0', STR_PAD_LEFT) }} - {{ $empresa->nombre_comercial }}</title>
    <style>
        @page {
            margin: 12mm 14mm 14mm 14mm;
            size: letter portrait;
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

        /* Marco de Receta Rx */
        .rx-frame {
            border: 1.5px solid #0f766e;
            padding: 12px 14px;
            border-radius: 5px;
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
            margin-bottom: 10px;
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

        .doc-title-container {
            text-align: right;
        }

        .rx-logo {
            font-size: 22px;
            font-weight: bold;
            color: #0f766e;
            font-style: italic;
            display: inline-block;
            margin-right: 4px;
        }

        .doc-title {
            font-size: 13px;
            font-weight: bold;
            color: #0f172a;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .doc-folio {
            font-size: 11px;
            font-weight: bold;
            color: #0f766e;
            margin-top: 2px;
        }

        .doc-date {
            font-size: 8px;
            color: #64748b;
            margin-top: 2px;
        }

        /* Cajas de Información */
        .info-card {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 4px;
            margin-bottom: 8px;
        }

        .card-header-bar {
            background-color: #0f766e;
            color: #ffffff;
            font-size: 8px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            padding: 3px 6px;
        }

        .info-table {
            width: 100%;
            padding: 5px 6px;
        }

        .info-table td {
            vertical-align: top;
            padding: 2px 4px;
            font-size: 8.5px;
        }

        .info-label {
            color: #64748b;
            font-size: 7.5px;
            text-transform: uppercase;
            font-weight: bold;
            display: block;
        }

        .info-data {
            font-weight: 600;
            color: #0f172a;
        }

        /* Diagnóstico */
        .dx-box {
            background-color: #f0fdfa;
            border: 1px solid #ccfbf1;
            border-left: 3px solid #0f766e;
            border-radius: 3px;
            padding: 5px 8px;
            margin-bottom: 10px;
            font-size: 8.5px;
        }

        /* Tabla de Medicamentos */
        .section-heading {
            font-size: 10px;
            font-weight: bold;
            color: #0f766e;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            margin: 10px 0 4px 0;
            padding-bottom: 2px;
            border-bottom: 1px solid #ccfbf1;
        }

        .records-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 4px;
            margin-bottom: 10px;
        }

        .records-table th {
            background-color: #0f766e;
            color: #ffffff;
            font-size: 7.5px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            padding: 5px 6px;
            border: 1px solid #0f766e;
        }

        .records-table td {
            font-size: 8.5px;
            padding: 5px 6px;
            border: 1px solid #e2e8f0;
            vertical-align: top;
        }

        .records-table tr:nth-child(even) td {
            background-color: #f8fafc;
        }

        /* Advertencias */
        .warning-box {
            background-color: #fef2f2;
            border: 1px solid #fecaca;
            border-radius: 4px;
            padding: 6px 8px;
            font-size: 7.5px;
            color: #991b1b;
            line-height: 1.35;
            margin-top: 10px;
        }

        /* Firmas */
        .signatures-table {
            width: 100%;
            margin-top: 35px;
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

        .footer-note {
            margin-top: 15px;
            text-align: center;
            font-size: 7px;
            color: #94a3b8;
            border-top: 1px dashed #cbd5e1;
            padding-top: 5px;
        }
    </style>
</head>
<body>

<div class="rx-frame">

    <!-- Cabecera Institucional -->
    <table class="header-table">
        <tr>
            <td style="width: 55%;">
                <div class="company-name">{{ $empresa->nombre_comercial ?? 'VETERINARIA SAN FRANCISCO' }}</div>
                <div class="company-legal">
                    {{ $empresa->razon_social ?? 'Servicios Veterinarios Especializados SRL' }}
                    @if(!empty($empresa->rnc)) | RNC: {{ $empresa->rnc }} @endif
                </div>
                <div class="company-contact">
                    {{ $empresa->direccion ?? 'Av. Abraham Lincoln #1052, Piantini' }}
                    @if(!empty($empresa->ciudad)), {{ $empresa->ciudad }} @endif
                    <br>
                    Tel: {{ $empresa->telefono ?? '(809) 567-8900' }} | Email: {{ $empresa->correo ?? 'farmacia@veterinaria.com' }}
                </div>
            </td>
            <td style="width: 45%;" class="doc-title-container">
                <div>
                    <span class="rx-logo">Rx</span>
                    <span class="doc-title">Receta Médica Veterinaria</span>
                </div>
                <div class="doc-folio">FOLIO: RX-{{ str_pad($consulta->id_consulta, 6, '0', STR_PAD_LEFT) }}</div>
                <div class="doc-date">Fecha de Emisión: {{ $consulta->created_at ? $consulta->created_at->format('d/m/Y h:i A') : now()->format('d/m/Y') }}</div>
            </td>
        </tr>
    </table>

    <!-- Ficha del Paciente y Propietario -->
    <table class="w-100" style="margin-bottom: 6px;">
        <tr>
            <!-- Paciente -->
            <td style="width: 50%; vertical-align: top; padding-right: 4px;">
                <div class="info-card">
                    <div class="card-header-bar">Datos del Paciente</div>
                    <table class="info-table">
                        <tr>
                            <td style="width: 50%;">
                                <span class="info-label">Nombre Paciente:</span>
                                <span class="info-data" style="font-size: 10px; color: #0f766e;">{{ $consulta->mascota?->nombre ?? 'N/A' }}</span>
                            </td>
                            <td style="width: 50%;">
                                <span class="info-label">Especie / Raza:</span>
                                <span class="info-data">{{ $consulta->mascota?->raza?->especie?->nombre ?? 'Canino' }} - {{ $consulta->mascota?->raza?->nombre ?? 'Mestizo' }}</span>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <span class="info-label">Sexo:</span>
                                <span class="info-data">{{ ($consulta->mascota?->sexo === 'M') ? 'Macho' : 'Hembra' }}</span>
                            </td>
                            <td>
                                <span class="info-label">Peso Consulta:</span>
                                <span class="info-data" style="color: #0f766e;">{{ $consulta->peso ? $consulta->peso . ' kg' : ($consulta->mascota?->peso ? $consulta->mascota->peso . ' kg' : 'N/A') }}</span>
                            </td>
                        </tr>
                    </table>
                </div>
            </td>

            <!-- Propietario -->
            <td style="width: 50%; vertical-align: top; padding-left: 4px;">
                <div class="info-card">
                    <div class="card-header-bar">Datos del Propietario / Responsable</div>
                    <table class="info-table">
                        <tr>
                            <td colspan="2">
                                <span class="info-label">Nombre Completo:</span>
                                <span class="info-data" style="font-size: 10px;">{{ $consulta->mascota?->cliente?->nombre }} {{ $consulta->mascota?->cliente?->apellido }}</span>
                            </td>
                        </tr>
                        <tr>
                            <td style="width: 50%;">
                                <span class="info-label">Teléfono:</span>
                                <span class="info-data" style="color: #0f766e;">{{ $consulta->mascota?->cliente?->telefono ?? 'N/A' }}</span>
                            </td>
                            <td style="width: 50%;">
                                <span class="info-label">Cédula / ID:</span>
                                <span class="info-data">{{ $consulta->mascota?->cliente?->cedula ?? 'N/A' }}</span>
                            </td>
                        </tr>
                    </table>
                </div>
            </td>
        </tr>
    </table>

    <!-- Diagnóstico Clínico de Base -->
    <div class="dx-box">
        <strong>DIAGNÓSTICO MÉDICO:</strong>
        {{ $consulta->diagnostico_definitivo ?: ($consulta->diagnostico_presuntivo ?: 'Tratamiento ambulatorio profiláctico / sintomático') }}
    </div>

    <!-- Indicaciones Farmacológicas (Prescripción Rx) -->
    <div class="section-heading">Prescripción Farmacéutica e Indicaciones Terapéuticas</div>

    <table class="records-table">
        <thead>
            <tr>
                <th style="width: 4%; text-align: center;">#</th>
                <th style="width: 32%;">Medicamento / Principio Activo</th>
                <th style="width: 16%;">Dosis y Vía</th>
                <th style="width: 15%;">Frecuencia</th>
                <th style="width: 11%; text-align: center;">Duración</th>
                <th style="width: 22%;">Indicaciones / Modo de Uso</th>
            </tr>
        </thead>
        <tbody>
            @forelse($consulta->recetas as $index => $receta)
                @php
                    $dosisCompleta = $receta->dosis . ' ' . ($receta->unidad_medida ?? 'mg');
                    if ($receta->via_administracion) {
                        $dosisCompleta .= ' (' . ucfirst($receta->via_administracion) . ')';
                    }
                    $frecuencia = $receta->frecuencia_valor
                        ? ('Cada ' . $receta->frecuencia_valor . ' ' . ($receta->frecuencia_tipo ?? 'horas'))
                        : 'Según pauta';
                    $duracion = $receta->duracion_dias
                        ? ($receta->duracion_dias . ' días')
                        : ($receta->fecha_fin ? 'Hasta ' . \Carbon\Carbon::parse($receta->fecha_fin)->format('d/m') : 'Pauta fija');
                @endphp
                <tr>
                    <td class="text-center font-bold" style="color: #64748b;">{{ $index + 1 }}</td>
                    <td>
                        <strong style="color: #0f766e; font-size: 9px;">
                            {{ $receta->medicamento ?: ($receta->producto?->nombre ?? 'Medicamento Prescrito') }}
                        </strong>
                        @if($receta->producto && $receta->producto->descripcion)
                            <br><span style="font-size: 7px; color: #64748b;">{{ \Illuminate\Support\Str::limit($receta->producto->descripcion, 40) }}</span>
                        @endif
                    </td>
                    <td>
                        <strong>{{ $dosisCompleta }}</strong>
                    </td>
                    <td>
                        {{ $frecuencia }}
                    </td>
                    <td class="text-center font-bold" style="color: #1e3a8a;">
                        {{ $duracion }}
                    </td>
                    <td>
                        <span style="font-size: 8px; color: #334155;">
                            {{ $receta->indicaciones ?: ($receta->observaciones ?: 'Administrar con las comidas o según indicación verbal.') }}
                        </span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center" style="padding: 16px; color: #64748b;">
                        No existen fármacos registrados en el módulo de recetas para esta consulta.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Advertencias Sanitarias -->
    <div class="warning-box">
        <strong>ADVERTENCIA SANITARIA:</strong> Esta receta es de estricto uso veterinario para el paciente indicado. Cumpla fielmente los horarios y dosis estipulados para evitar resistencias bacterianas o toxicidad. En caso de efectos adversos (vómitos, diarrea, salivación excesiva o ataxia), suspenda de inmediato y comuníquese con nuestro centro veterinario. Manténgase fuera del alcance de los niños.
    </div>

    @php
        $vetNombre = $consulta->veterinario
            ? ($consulta->veterinario->nombre . ' ' . $consulta->veterinario->apellido)
            : 'Médico Veterinario Colegiado';
        $vetPuesto = $consulta->veterinario?->puesto?->nombre ?? 'Médico Veterinario de Turno';
        $vetCedula = $consulta->veterinario?->cedula ?? '001-4455667-8';
    @endphp

    <!-- Firmas y Validación -->
    <table class="signatures-table">
        <tr>
            <td>
                <div class="signature-line"></div>
                <div class="signature-title">{{ $vetNombre }}</div>
                <div class="signature-sub">{{ $vetPuesto }}</div>
                <div class="signature-sub">Cédula: {{ $vetCedula }} | Exequátur Ley 173-01</div>
            </td>
            <td>
                <div class="signature-line"></div>
                <div class="signature-title">{{ $empresa->nombre_comercial ?? 'Dirección Médica Veterinaria' }}</div>
                <div class="signature-sub">Sello Oficial de Farmacia y Despacho</div>
            </td>
        </tr>
    </table>

    <!-- Pie de Página -->
    <div class="footer-note">
        {{ $empresa->nombre_comercial ?? 'Clínica Veterinaria' }} | Receta médica válida por 30 días a partir de su emisión | Generado el {{ now()->format('d/m/Y H:i:s') }}
    </div>

</div>

</body>
</html>
