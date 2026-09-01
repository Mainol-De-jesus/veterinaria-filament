<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Carnet de Vacunación - {{ $mascota->nombre }}</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #222;
            line-height: 1.4;
        }
        .card-header {
            background-color: #0d9488;
            color: white;
            padding: 15px;
            text-align: center;
            border-radius: 6px;
            margin-bottom: 15px;
        }
        .clinic-name {
            font-size: 18px;
            font-weight: bold;
            letter-spacing: 1px;
        }
        .card-title {
            font-size: 14px;
            font-weight: normal;
            margin-top: 4px;
        }
        .pet-info-box {
            background: #f0fdfa;
            border: 1px solid #ccfbf1;
            border-radius: 6px;
            padding: 10px;
            margin-bottom: 20px;
        }
        .info-grid {
            width: 100%;
        }
        .info-grid td {
            padding: 4px 8px;
            vertical-align: top;
        }
        .label {
            font-weight: bold;
            color: #0f766e;
        }
        table.records-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        table.records-table th {
            background-color: #0f766e;
            color: white;
            padding: 8px;
            text-align: left;
            font-size: 11px;
        }
        table.records-table td {
            border: 1px solid #e5e7eb;
            padding: 7px;
            font-size: 10px;
        }
        table.records-table tr:nth-child(even) {
            background-color: #f9fafb;
        }
        .badge {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 4px;
            font-size: 9px;
            font-weight: bold;
            text-transform: uppercase;
        }
        .badge-confirmada { background-color: #d1fae5; color: #065f46; }
        .badge-pendiente { background-color: #fef3c7; color: #92400e; }
        .badge-reagendada { background-color: #e0e7ff; color: #3730a3; }
        .footer-note {
            margin-top: 30px;
            text-align: center;
            font-size: 10px;
            color: #6b7280;
            border-top: 1px dashed #d1d5db;
            padding-top: 10px;
        }
    </style>
</head>
<body>

    <div class="card-header">
        <div class="clinic-name">CLÍNICA VETERINARIA</div>
        <div class="card-title">CARNET OFICIAL DE VACUNACIÓN Y DESPARASITACIÓN</div>
    </div>

    <div class="pet-info-box">
        <table class="info-grid">
            <tr>
                <td style="width: 50%;">
                    <span class="label">Paciente:</span> <strong>{{ $mascota->nombre }}</strong>
                </td>
                <td style="width: 50%;">
                    <span class="label">Propietario:</span> {{ $mascota->cliente?->nombre }} {{ $mascota->cliente?->apellido }}
                </td>
            </tr>
            <tr>
                <td>
                    <span class="label">Especie:</span> {{ $mascota->raza?->especie?->nombre ?? 'N/A' }}
                </td>
                <td>
                    <span class="label">Teléfono:</span> {{ $mascota->cliente?->telefono ?? 'N/A' }}
                </td>
            </tr>
            <tr>
                <td>
                    <span class="label">Raza:</span> {{ $mascota->raza?->nombre ?? 'N/A' }}
                </td>
                <td>
                    <span class="label">Sexo:</span> {{ $mascota->sexo == 'M' ? 'Macho' : 'Hembra' }}
                </td>
            </tr>
            <tr>
                <td>
                    <span class="label">Color / Señas:</span> {{ $mascota->color ?? 'N/A' }}
                </td>
                <td>
                    <span class="label">Peso Actual:</span> {{ $mascota->peso ? $mascota->peso . ' kg' : 'N/A' }}
                </td>
            </tr>
        </table>
    </div>

    <h3>Historial de Inmunizaciones</h3>

    <table class="records-table">
        <thead>
            <tr>
                <th style="width: 25%;">Vacuna / Biológico</th>
                <th style="width: 15%;">Fecha Aplicación</th>
                <th style="width: 15%;">Próxima Dosis</th>
                <th style="width: 12%;">Estado</th>
                <th style="width: 33%;">Observaciones / Profesional</th>
            </tr>
        </thead>
        <tbody>
            @forelse($vacunaciones as $vac)
                <tr>
                    <td><strong>{{ $vac->vacuna?->nombre ?? 'Vacuna' }}</strong></td>
                    <td>{{ $vac->fecha_aplicacion ? \Carbon\Carbon::parse($vac->fecha_aplicacion)->format('d/m/Y') : '-' }}</td>
                    <td>
                        <strong>
                            {{ $vac->proxima_fecha ? \Carbon\Carbon::parse($vac->proxima_fecha)->format('d/m/Y') : 'N/A' }}
                        </strong>
                    </td>
                    <td>
                        <span class="badge badge-{{ $vac->estado_vacuna ?? 'pendiente' }}">
                            {{ $vac->estado_vacuna ?? 'pendiente' }}
                        </span>
                    </td>
                    <td>{{ $vac->observaciones ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align: center; padding: 15px;">
                        No se registran vacunas aplicadas para este paciente.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer-note">
        Conserve este carnet y preséntelo en cada visita a la veterinaria. | Las fechas de refuerzo garantizan la protección inmunológica de su mascota.
    </div>

</body>
</html>
