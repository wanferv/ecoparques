<table style="width:100%; border:1px solid #000; border-collapse: collapse;">
    <thead>
        <tr>
            <th colspan="2" style="font-size:18px;">REPORTE OPERATIVO DE RESERVAS</th>
        </tr>
        <tr>
            <th colspan="2">Ecoparque: {{ $ecoparque_nombre ?? '' }}</th>
        </tr>
        <tr>
            <th colspan="2">Fecha de generación: {{ date('Y-m-d H:i') }}</th>
        </tr>
        <tr>
            <th colspan="2">Intervalo: {{ $fecha_inicio ?? ($data[0]['fecha_inicio'] ?? '') }} al {{ $fecha_fin ?? ($data[0]['fecha_fin'] ?? '') }}</th>
        </tr>
        <tr>
            <th>Indicador</th>
            <th>Valor</th>
        </tr>
    </thead>
    <tbody>
        @if($tipo === 'operativo' && isset($data[0]))
            <tr>
                <td>Cantidad de QR Validados vs Emitidos</td>
                <td>
                    @php
                        $qr_stats = $data[0]['qr_stats'] ?? null;
                        $validados = 0;
                        $emitidos = 0;
                        if ($qr_stats) {
                            $validados = is_object($qr_stats) ? ($qr_stats->validados ?? 0) : ($qr_stats['validados'] ?? 0);
                            $emitidos = is_object($qr_stats) ? ($qr_stats->emitidos ?? 0) : ($qr_stats['emitidos'] ?? 0);
                            $validados = (int) $validados;
                            $emitidos = (int) $emitidos;
                        }
                    @endphp
                    {{ $emitidos > 0 ? ("$validados validados de $emitidos emitidos") : 'Sin datos' }}
                </td>
            </tr>
            <tr>
                <td>Total de Reservas Activas en el Periodo</td>
                <td>{{ $data[0]['total_activas'] ?? 0 }}</td>
            </tr>
            <tr></tr>
            <tr>
                <td><b>Reservas Totales por Horario</b></td>
                <td>
                    <table style="width:100%; border:1px solid #000; border-collapse: collapse;">
                        <thead>
                            <tr>
                                <th>Horario</th>
                                <th>Total Reservas</th>
                            </tr>
                        </thead>
                        <tbody>
                        @foreach(($data[0]['ingresos_por_horario_detalle'] ?? []) as $ingreso)
                            <tr>
                                <td>{{ $ingreso['horario'] ?? 'N/A' }}</td>
                                <td>{{ $ingreso['total'] ?? 0 }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <th>Total Reservas</th>
                                <th>{{ collect($data[0]['ingresos_por_horario_detalle'] ?? [])->sum('total') }}</th>
                            </tr>
                        </tfoot>
                    </table>
                </td>
            </tr>
            <tr>
                <td><b>Ingresos Totales (con ingreso registrado)</b></td>
                <td>{{ $data[0]['ingresos_totales'] ?? 0 }}</td>
            </tr>
            <tr></tr>
            <tr>
                <td><b>Ingresos por Horario (con ingreso registrado)</b></td>
                <td>
                    <table style="width:100%; border:1px solid #000; border-collapse: collapse;">
                        <thead>
                            <tr>
                                <th>Horario</th>
                                <th>Total Ingresos</th>
                            </tr>
                        </thead>
                        <tbody>
                        @foreach(($data[0]['ingresos_por_horario_real'] ?? []) as $ingreso)
                            <tr>
                                <td>{{ $ingreso['horario'] ?? 'N/A' }}</td>
                                <td>{{ $ingreso['total'] ?? 0 }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <th>Total Ingresos</th>
                                <th>{{ collect($data[0]['ingresos_por_horario_real'] ?? [])->sum('total') }}</th>
                            </tr>
                        </tfoot>
                    </table>
                </td>
            </tr>
            <tr>
                <td colspan="2"><b>Distribución de Estados de Reserva</b></td>
            </tr>
            <tr>
                <td colspan="2">
                    <table style="width:100%; border:1px solid #000; border-collapse: collapse;">
                        <thead>
                            <tr>
                                <th>Estado de la Reserva</th>
                              {{--   <th>Total de Reservas</th> --}}
                            </tr>
                        </thead>
                        <tbody>
                        @foreach(($data[0]['estados_reserva'] ?? []) as $estado)
                            <tr>
                                <td>{{ $estado['estado_nombre'] ?? 'N/A' }}</td>
                                <td>{{ $estado['total'] ?? 0 }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </td>
            </tr>
        @else
            @foreach($data as $row)
                <tr>
                    @php
                        $cols = is_array($row) ? $row : (method_exists($row, 'toArray') ? $row->toArray() : []);
                    @endphp
                    @foreach($cols as $col)
                        <td>{{ $col }}</td>
                    @endforeach
                </tr>
            @endforeach
        @endif
    </tbody>
</table>
