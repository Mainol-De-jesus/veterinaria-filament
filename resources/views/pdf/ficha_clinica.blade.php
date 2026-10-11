<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ficha Clínica Integral - {{ $mascota->nombre }}</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #1f2937;
            line-height: 1.4;
        }
        .header {
            border-bottom: 2px solid #3b82f6;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }
        .clinic-title {
            font-size: 18px;
            font-weight: bold;
            color: #1e40af;
        }
        .doc-title {
            font-size: 14px;
            font-weight: bold;
            color: #4b5563;
        }
        .section-title {
            font-size: 12px;
            font-weight: bold;
            color: #1e40af;
            background: #eff6ff;
            padding: 5px 8px;
            border-left: 4px solid #3b82f6;
            margin-top: 15px;
            margin-bottom: 8px;
        }
        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }
        .info-table td {
            padding: 4px 6px;
            vertical-align: top;
        }
        .label {
            font-weight: bold;
            color: #4b5563;
        }
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 6px;
            margin-bottom: 12px;
        }
        .data-table th {
            background-color: #f3f4f6;
            border: 1px solid #d1d5db;
            padding: 6px;
            text-align: left;
            font-size: 10px;
        }
        .data-table td {
            border: 1px solid #e5e7eb;
            padding: 6px;
            font-size: 10px;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 9px;
            color: #9ca3af;
            border-top: 1px solid #e5e7eb;
            padding-top: 8px;
        }
    </style>
</head>
<body>

    <div class="header">
        <table style="width: 100%;">
            <tr>
                <td>
                    <div class="clinic-title">CLÍNICA VETERINARIA</div>
                    <div class="doc-title">EXPEDIENTE CLÍNICO INTEGRAL DEL PACIENTE</div>
                </td>
                <td style="text-align: right;">
                    <div><strong>Fecha Emisión:</strong> {{ now()->format('d/m/Y H:i') }}</div>
                    <div><strong>ID Mascota:</strong> #{{ $mascota->id_mascota }}</div>
                </td>
            </tr>
        </table>
    </div>

    <div class="section-title">1. INFORMACIÓN DEL PACIENTE Y PROPIETARIO</div>
    <table class="info-table">
        <tr>
            <td style="width: 50%;">
                <div><span class="label">Paciente:</span> <strong>{{ $mascota->nombre }}</strong></div>
                <div><span class="label">Especie:</span> {{ $mascota->raza?->especie?->nombre ?? 'N/A' }}</div>
                <div><span class="label">Raza:</span> {{ $mascota->raza?->nombre ?? 'N/A' }}</div>
                <div><span class="label">Sexo:</span> {{ $mascota->sexo == 'M' ? 'Macho' : 'Hembra' }}</div>
                <div><span class="label">Color / Señas:</span> {{ $mascota->color ?? 'N/A' }}</div>
                <div><span class="label">Peso Actual:</span> {{ $mascota->peso ? $mascota->peso . ' kg' : 'N/A' }}</div>
            </td>
            <td style="width: 50%;">
                <div><span class="label">Propietario:</span> <strong>{{ $mascota->cliente?->nombre }} {{ $mascota->cliente?->apellido }}</strong></div>
                <div><span class="label">Cédula / ID:</span> {{ $mascota->cliente?->cedula ?? 'N/A' }}</div>
                <div><span class="label">Teléfono:</span> {{ $mascota->cliente?->telefono ?? 'N/A' }}</div>
                <div><span class="label">Email:</span> {{ $mascota->cliente?->email ?? 'N/A' }}</div>
                <div><span class="label">Dirección:</span> {{ $mascota->cliente?->direccion ?? 'N/A' }}</div>
            </td>
        </tr>
    </table>

    <div class="section-title">2. HISTORIAL DE CONSULTAS MÉDICAS</div>
    @if($mascota->consultas && $mascota->consultas->count())
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 12%;">Fecha</th>
                    <th style="width: 20%;">Veterinario</th>
                    <th style="width: 25%;">Diagnóstico Definitivo</th>
                    <th style="width: 30%;">Tratamiento</th>
                    <th style="width: 13%;">Estado</th>
                </tr>
            </thead>
            <tbody>
                @foreach($mascota->consultas as $consulta)
                    <tr>
                        <td>{{ $consulta->created_at?->format('d/m/Y') }}</td>
                        <td>{{ $consulta->veterinario?->nombre ?? '-' }}</td>
                        <td>{{ $consulta->diagnostico_definitivo ?? $consulta->diagnostico_presuntivo ?? '-' }}</td>
                        <td>{{ $consulta->tratamiento ?? '-' }}</td>
                        <td>{{ ucfirst($consulta->estado) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p style="font-size: 10px; color: #6b7280;">No hay consultas médicas registradas.</p>
    @endif

    <div class="section-title">3. HISTORIAL QUIRÚRGICO (CIRUGÍAS)</div>
    @if($mascota->cirugias && $mascota->cirugias->count())
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 15%;">Fecha</th>
                    <th style="width: 25%;">Tipo de Cirugía</th>
                    <th style="width: 25%;">Cirujano</th>
                    <th style="width: 20%;">Resultado</th>
                    <th style="width: 15%;">Estado</th>
                </tr>
            </thead>
            <tbody>
                @foreach($mascota->cirugias as $cirugia)
                    <tr>
                        <td>{{ $cirugia->fecha_cirugia ? \Carbon\Carbon::parse($cirugia->fecha_cirugia)->format('d/m/Y') : '-' }}</td>
                        <td>{{ $cirugia->tipo_cirugia ?? '-' }}</td>
                        <td>{{ $cirugia->cirujano?->nombre ?? '-' }}</td>
                        <td>{{ $cirugia->diagnostico_postoperatorio ?? $cirugia->complicaciones ?? $cirugia->resultado ?? '-' }}</td>
                        <td>{{ ucfirst($cirugia->estado ?? '-') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p style="font-size: 10px; color: #6b7280;">No hay cirugías registradas.</p>
    @endif

    <div class="section-title">4. HOSPITALIZACIONES E INTERNAMIENTOS</div>
    @if($mascota->hospitalizaciones && $mascota->hospitalizaciones->count())
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 15%;">Fecha Ingreso</th>
                    <th style="width: 15%;">Fecha Alta</th>
                    <th style="width: 15%;">Jaula</th>
                    <th style="width: 40%;">Motivo / Diagnóstico</th>
                    <th style="width: 15%;">Estado</th>
                </tr>
            </thead>
            <tbody>
                @foreach($mascota->hospitalizaciones as $hosp)
                    <tr>
                        <td>{{ $hosp->fecha_ingreso ? \Carbon\Carbon::parse($hosp->fecha_ingreso)->format('d/m/Y') : '-' }}</td>
                        <td>{{ $hosp->fecha_alta ? \Carbon\Carbon::parse($hosp->fecha_alta)->format('d/m/Y') : 'En curso' }}</td>
                        <td>{{ $hosp->jaula ?? $hosp->jaula_numero ?? 'N/A' }}</td>
                        <td>{{ $hosp->motivo_ingreso ?? '-' }}</td>
                        <td>{{ ucfirst($hosp->estado ?? '-') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p style="font-size: 10px; color: #6b7280;">No hay hospitalizaciones registradas.</p>
    @endif

    <div class="footer">
        Documento médico veterinario confidencial. Generado por el Sistema de Gestión Veterinaria.
    </div>

</body>
</html>
