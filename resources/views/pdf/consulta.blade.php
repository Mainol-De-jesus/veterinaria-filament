<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Consulta Veterinaria</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #222;
        }

        h1, h2, h3 {
            margin: 0;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .section {
            margin-bottom: 16px;
        }

        .label {
            font-weight: bold;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 6px;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 6px;
            text-align: left;
        }

        th {
            background: #f2f2f2;
        }
    </style>
</head>
<body>

{{-- ================= HEADER ================= --}}
<div class="header">
    <h1>Historia Clínica Veterinaria</h1>
    <h3>Consulta #{{ $consulta->id_consulta }}</h3>
</div>

{{-- ================= DATOS GENERALES ================= --}}
<div class="section">
    <p><span class="label">Mascota:</span> {{ $consulta->mascota->nombre ?? '-' }}</p>
    <p><span class="label">Veterinario:</span> {{ $consulta->veterinario->nombre ?? '-' }}</p>
    <p><span class="label">Fecha:</span> {{ $consulta->created_at?->format('d/m/Y H:i') }}</p>
    <p><span class="label">Estado:</span> {{ ucfirst($consulta->estado) }}</p>
</div>

{{-- ================= SIGNOS VITALES ================= --}}
<div class="section">
    <h3>Signos vitales</h3>

    <table>
        <tr>
            <th>Peso</th>
            <th>Temperatura</th>
            <th>Frecuencia cardíaca</th>
            <th>Frecuencia respiratoria</th>
        </tr>
        <tr>
            <td>{{ $consulta->peso }} kg</td>
            <td>{{ $consulta->temperatura }} °C</td>
            <td>{{ $consulta->frecuencia_cardiaca }} lpm</td>
            <td>{{ $consulta->frecuencia_respiratoria }} rpm</td>
        </tr>
    </table>
</div>

{{-- ================= EVALUACIÓN CLÍNICA ================= --}}
<div class="section">
    <h3>Evaluación clínica</h3>

    <p><span class="label">Anamnesis:</span><br>{{ $consulta->anamnesis }}</p>
    <p><span class="label">Examen físico:</span><br>{{ $consulta->examen_fisico }}</p>
    <p><span class="label">Diagnóstico presuntivo:</span><br>{{ $consulta->diagnostico_presuntivo }}</p>
    <p><span class="label">Diagnóstico definitivo:</span><br>{{ $consulta->diagnostico_definitivo }}</p>
    <p><span class="label">Tratamiento:</span><br>{{ $consulta->tratamiento }}</p>
    <p><span class="label">Observaciones:</span><br>{{ $consulta->observaciones }}</p>
</div>

{{-- ================= RECETAS ================= --}}
@if($consulta->recetas->count())
<div class="section">
    <h3>Recetas médicas</h3>

    <table>
        <tr>
            <th>Medicamento</th>
            <th>Dosis</th>
            <th>Vía</th>
            <th>Frecuencia</th>
            <th>Duración</th>
        </tr>

        @foreach($consulta->recetas as $receta)
            <tr>
                <td>{{ $receta->medicamento }}</td>
                <td>{{ $receta->dosis }} {{ $receta->unidad_medida }}</td>
                <td>{{ $receta->via_administracion ?? '-' }}</td>
                <td>{{ $receta->frecuencia_valor }} {{ $receta->frecuencia_tipo }}</td>
                <td>{{ $receta->duracion_dias ?? '-' }} días</td>
            </tr>
        @endforeach
    </table>
</div>
@endif

{{-- ================= EVOLUCIONES ================= --}}
@if($consulta->evoluciones->count())
<div class="section">
    <h3>Evolución clínica</h3>

    <table>
        <tr>
            <th>Fecha</th>
            <th>Descripción</th>
            <th>Estado clínico</th>
        </tr>

        @foreach($consulta->evoluciones as $evolucion)
            <tr>
                <td>{{ \Carbon\Carbon::parse($evolucion->fecha_hora)->format('d/m/Y H:i') }}</td>
                <td>{{ $evolucion->descripcion }}</td>
                <td>{{ $evolucion->estado_clinico ?? '-' }}</td>
            </tr>
        @endforeach
    </table>
</div>
@endif

</body>
</html>
