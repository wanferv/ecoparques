<table style="width:100%; border:1px solid #000; border-collapse: collapse;">
    <thead>
        <tr>
            <th colspan="2" style="font-size:18px;">REPORTE DE VISITANTES Y COMUNIDAD</th>
        </tr>
        <tr>
            <th colspan="2">Ecoparque: {{ $ecoparque_nombre ?? '' }}</th>
        </tr>
        <tr>
            <th colspan="2">Fecha de generación: {{ date('Y-m-d H:i') }}</th>
        </tr>
        <tr>
            <th colspan="2">Intervalo: {{ $fecha_inicio ?? '' }} al {{ $fecha_fin ?? '' }}</th>
        </tr>
        <tr>
            <th>Indicador</th>
            <th>Valor</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>Visitantes Únicos</td>
            <td>{{ $data['visitantes_unicos'] ?? 0 }}</td>
        </tr>
        <tr>
            <td>Visitantes Recurrentes</td>
            <td>{{ $data['visitantes_recurrentes'] ?? 0 }}</td>
        </tr>
        <tr><td colspan="2"><b>Distribución por Género</b></td></tr>
        @foreach(($data['distribucion_genero'] ?? []) as $genero => $total)
        <tr>
            <td>{{ $genero }}</td>
            <td>{{ $total }}</td>
        </tr>
        @endforeach
        <tr><td colspan="2"><b>Distribución por Edad</b></td></tr>
        @foreach(($data['distribucion_edad'] ?? []) as $rango => $total)
        <tr>
            <td>{{ $rango }}</td>
            <td>{{ $total }}</td>
        </tr>
        @endforeach
        <tr><td colspan="2"><b>Distribución por Ocupación</b></td></tr>
        @foreach(($data['distribucion_ocupacion'] ?? []) as $ocupacion => $total)
        <tr>
            <td>{{ $ocupacion }}</td>
            <td>{{ $total }}</td>
        </tr>
        @endforeach
        <tr><td colspan="2"><b>Procedencia (Ciudad/Comuna/Barrio)</b></td></tr>
        @foreach(($data['procedencia'] ?? []) as $procedencia => $total)
        <tr>
            <td>{{ $procedencia }}</td>
            <td>{{ $total }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
