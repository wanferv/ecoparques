<table style="width:100%; border:2px solid #222; border-collapse:collapse; font-size:13px; margin-bottom:30px;">
    <thead>
        <tr>
            <th colspan="{{ (count($data['reservas']['labels'] ?? [])+2) }}" style="font-size:18px; border:2px solid #222; background:#f5f5f5;">REPORTE COMPARATIVO DE RESERVAS POR ECOPARQUE</th>
        </tr>
        <tr>
            <th colspan="{{ (count($data['reservas']['labels'] ?? [])+2) }}">Fecha de generación: {{ date('Y-m-d H:i') }}</th>
        </tr>
        <tr>
            <th colspan="{{ (count($data['reservas']['labels'] ?? [])+2) }}">Intervalo: {{ $fecha_inicio }} al {{ $fecha_fin }}</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <th style="border:2px solid #222; background:#e9ecef;">Ecoparque</th>
            @foreach($data['reservas']['labels'] ?? [] as $mes)
                <th style="border:2px solid #222; background:#e9ecef;">{{ $mes }}</th>
            @endforeach
            <th style="border:2px solid #222; background:#e9ecef;">Total</th>
        </tr>
        @foreach($data['reservas']['tabla'] ?? [] as $row)
            <tr>
                <td style="border:2px solid #222;">{{ $row['Ecoparque'] }}</td>
                @foreach($data['reservas']['labels'] ?? [] as $mes)
                    <td style="border:2px solid #222; text-align:center;">{{ $row[$mes] ?? 0 }}</td>
                @endforeach
                <td style="border:2px solid #222; font-weight:bold; text-align:center; background:#f8f9fa;">{{ $row['Total'] ?? 0 }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

<table style="width:100%; border:2px solid #222; border-collapse:collapse; font-size:13px; margin-bottom:30px;">
    <thead>
        <tr>
            <th colspan="{{ (count($data['ingresos']['labels'] ?? [])+2) }}" style="font-size:18px; border:2px solid #222; background:#f5f5f5;">REPORTE COMPARATIVO DE ASISTENCIAS (INGRESOS) POR ECOPARQUE</th>
        </tr>
        <tr>
            <th colspan="{{ (count($data['ingresos']['labels'] ?? [])+2) }}">Fecha de generación: {{ date('Y-m-d H:i') }}</th>
        </tr>
        <tr>
            <th colspan="{{ (count($data['ingresos']['labels'] ?? [])+2) }}">Intervalo: {{ $fecha_inicio }} al {{ $fecha_fin }}</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <th style="border:2px solid #222; background:#e9ecef;">Ecoparque</th>
            @foreach($data['ingresos']['labels'] ?? [] as $mes)
                <th style="border:2px solid #222; background:#e9ecef;">{{ $mes }}</th>
            @endforeach
            <th style="border:2px solid #222; background:#e9ecef;">Total</th>
        </tr>
        @foreach($data['ingresos']['tabla'] ?? [] as $row)
            <tr>
                <td style="border:2px solid #222;">{{ $row['Ecoparque'] }}</td>
                @foreach($data['ingresos']['labels'] ?? [] as $mes)
                    <td style="border:2px solid #222; text-align:center;">{{ $row[$mes] ?? 0 }}</td>
                @endforeach
                <td style="border:2px solid #222; font-weight:bold; text-align:center; background:#f8f9fa;">{{ $row['Total'] ?? 0 }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

<!-- Tabla: Visitas por País -->
<table style="width:100%; border:2px solid #222; border-collapse:collapse; font-size:13px; margin-bottom:30px;">
    <thead>
        <tr>
            <th colspan="3" style="font-size:18px; border:2px solid #222; background:#f5f5f5;">REPORTE DE VISITAS POR PAÍS</th>
        </tr>
        <tr>
            <th colspan="3">Fecha de generación: {{ date('Y-m-d H:i') }}</th>
        </tr>
        <tr>
            <th colspan="3">Intervalo: {{ $fecha_inicio }} al {{ $fecha_fin }}</th>
        </tr>
        <tr>
            <th colspan="3" style="font-size:12px; color:#666;">Nota: Se cuentan como "visitas" sólo las reservas con hora de ingreso registrada (campo <code>eco_reservas.hora_ingreso</code> no nulo).</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <th style="border:2px solid #222; background:#e9ecef;">País</th>
            <th style="border:2px solid #222; background:#e9ecef;">Total Visitas</th>
            <th style="border:2px solid #222; background:#e9ecef;">Porcentaje</th>
        </tr>
        {{-- Soporta dos formatos: antiguo (data['paises']['tabla']) y nuevo (data['paises']['general']) --}}
        @php
            $general = $data['paises']['general'] ?? null;
            $legacy = $data['paises']['tabla'] ?? null;
        @endphp
        @if($general)
            @foreach($general['tabla'] as $row)
                <tr>
                    <td style="border:2px solid #222;">{{ $row['pais'] }}</td>
                    <td style="border:2px solid #222; text-align:center;">{{ $row['total_visitas'] ?? 0 }}</td>
                    <td style="border:2px solid #222; text-align:center;">{{ isset($row['porcentaje']) ? number_format($row['porcentaje'] * 100, 1) . '%' : '0%' }}</td>
                </tr>
            @endforeach
        @elseif($legacy)
            @foreach($legacy as $row)
                <tr>
                    <td style="border:2px solid #222;">{{ $row['pais'] }}</td>
                    <td style="border:2px solid #222; text-align:center;">{{ $row['total_visitas'] ?? 0 }}</td>
                    <td style="border:2px solid #222; text-align:center;">{{ isset($row['porcentaje']) ? number_format($row['porcentaje'] * 100, 1) . '%' : '0%' }}</td>
                </tr>
            @endforeach
        @endif
    </tbody>
</table>

{{-- Subtables por ecoparque --}}
@if(!empty($data['paises']['por_ecoparque']))
    @foreach($data['paises']['por_ecoparque'] as $ecoid => $info)
        <table style="width:100%; border:2px solid #222; border-collapse:collapse; font-size:12px; margin-bottom:20px;">
            <thead>
                <tr>
                    <th colspan="3" style="font-size:14px; border:2px solid #222; background:#f1f1f1;">Visitas por País - {{ $info['ecoparque_nombre'] }}</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <th style="border:2px solid #222; background:#e9ecef;">País</th>
                    <th style="border:2px solid #222; background:#e9ecef;">Total</th>
                    <th style="border:2px solid #222; background:#e9ecef;">Porcentaje</th>
                </tr>
                @foreach($info['tabla'] as $row)
                    <tr>
                        <td style="border:2px solid #222;">{{ $row['pais'] }}</td>
                        <td style="border:2px solid #222; text-align:center;">{{ $row['total_visitas'] ?? 0 }}</td>
                        <td style="border:2px solid #222; text-align:center;">{{ isset($row['porcentaje']) ? number_format($row['porcentaje'] * 100, 1) . '%' : '0%' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endforeach
@endif

{{-- Sección: Asistencias por Horario (global + por ecoparque) --}}
@if(!empty($data['asistencias_horario']))
    @php
        $ah = $data['asistencias_horario'];
        $global = $ah['global_por_horario'] ?? [];
        $porEco = $ah['por_ecoparque'] ?? [];
    @endphp

    <table style="width:100%; border:2px solid #222; border-collapse:collapse; font-size:13px; margin-bottom:20px;">
        <thead>
            <tr>
                <th colspan="2" style="font-size:16px; border:2px solid #222; background:#f5f5f5;">ASISTENCIAS POR HORARIO (GLOBAL)</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <th style="border:2px solid #222; background:#e9ecef;">Horario</th>
                <th style="border:2px solid #222; background:#e9ecef;">Total</th>
            </tr>
            @foreach($global as $horario => $total)
                <tr>
                    <td style="border:2px solid #222;">{{ $horario }}</td>
                    <td style="border:2px solid #222; text-align:center;">{{ $total }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{-- Subtables por ecoparque con horarios --}}
    @foreach($porEco as $eco)
        <table style="width:100%; border:2px solid #222; border-collapse:collapse; font-size:12px; margin-bottom:15px;">
            <thead>
                <tr>
                    <th colspan="2" style="font-size:14px; border:2px solid #222; background:#f1f1f1;">Asistencias por Horario - {{ $eco['ecoparque_nombre'] ?? 'Ecoparque' }}</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <th style="border:2px solid #222; background:#e9ecef;">Horario</th>
                    <th style="border:2px solid #222; background:#e9ecef;">Total</th>
                </tr>
                @foreach($eco['horarios'] ?? [] as $h)
                    <tr>
                        <td style="border:2px solid #222;">{{ $h['horario'] ?? 'N/A' }}</td>
                        <td style="border:2px solid #222; text-align:center;">{{ $h['total'] ?? 0 }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endforeach
@endif
