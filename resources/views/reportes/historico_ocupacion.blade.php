@extends('layouts.tabler')

@section('content')
<div class="container">
    <h2 class="mb-4">Histórico de Ocupación</h2>
    <form id="filtros-historico" class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="form-floating">
                <select id="ecoparque_id" name="ecoparque_id" class="form-select" required aria-label="Ecoparque">
                    <option value="">Seleccione...</option>
                </select>
                <label for="ecoparque_id">Ecoparque</label>
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-floating">
                <input type="date" id="fecha_inicio" name="fecha_inicio" class="form-control" required>
                <label for="fecha_inicio">Fecha inicio</label>
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-floating">
                <input type="date" id="fecha_fin" name="fecha_fin" class="form-control" required>
                <label for="fecha_fin">Fecha fin</label>
            </div>
        </div>
        <div class="col-md-2 d-flex align-items-end gap-1">
            <button type="submit" class="btn btn-primary w-100">Generar reporte</button>
        </div>
        <div id="bloque-export" class="col-md-12 d-flex justify-content-end gap-2 mb-2" style="display:none;">
            <button id="btn-export-excel" type="button" class="btn btn-success btn-sm">Exportar Excel</button>
            <button id="btn-export-pdf" type="button" class="btn btn-danger btn-sm">Exportar PDF</button>
        </div>
    </form>
    <div id="bloque-reporte" style="display:none;">
        <div class="row mb-4">
            <div class="col-md-12">
                <div class="card mb-3">
                    <div class="card-header bg-light"><b>Ocupación Mensual (Series de Tiempo)</b></div>
                    <div class="card-body">
                        <canvas id="chart-ocupacion"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <div class="row mb-4">
            <div class="col-md-12">
                <div class="card mb-3">
                    <div class="card-header bg-light"><b>Tabla de Ocupación por Mes</b></div>
                    <div class="card-body p-2">
                        <table class="table table-sm mb-0" id="tabla_ocupacion"></table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
function getToken() {
    return localStorage.getItem('authToken');
}
function renderTable(selector, data, col1, col2) {
    var html = '<thead><tr><th>'+col1+'</th><th>'+col2+'</th></tr></thead><tbody>';
    $.each(data, function(key, val) {
        html += '<tr><td>'+key+'</td><td>'+val+'</td></tr>';
    });
    html += '</tbody>';
    $(selector).html(html);
}
$(function() {
    function showChartError(msg) {
        const ctx = document.getElementById('chart-ocupacion').getContext('2d');
        ctx.clearRect(0, 0, ctx.canvas.width, ctx.canvas.height);
        ctx.font = '16px sans-serif';
        ctx.fillStyle = '#dc3545';
        ctx.fillText(msg, 10, 40);
    }
    function buildExportUrl(tipo) {
        var params = $('#filtros-historico').serialize();
        var base = '/api/v1/reportes/historico-ocupacion/' + tipo;
        return base + (params ? ('?' + params) : '');
    }
    $('#btn-export-excel').on('click', function() {
        var url = buildExportUrl('excel');
        window.open(url, '_blank');
    });
    $('#btn-export-pdf').on('click', function() {
        var url = buildExportUrl('pdf');
        window.open(url, '_blank');
    });
    // Set default dates: first and last day of current month
    var now = new Date();
    var firstDay = new Date(now.getFullYear(), now.getMonth(), 1);
    var lastDay = new Date(now.getFullYear(), now.getMonth() + 1, 0);
    function toDateInputValue(date) {
        return date.toISOString().slice(0, 10);
    }
    $('#fecha_inicio').val(toDateInputValue(firstDay));
    $('#fecha_fin').val(toDateInputValue(lastDay));
    cargarEcoparques('#ecoparque_id','ver_reporte_historico_ocupacion');
    var chart;
    $('#filtros-historico').on('submit', function(e) {
        e.preventDefault();
        var params = $(this).serialize();
        $.ajax({
            url: '/api/v1/reportes/historico-ocupacion?'+params,
            method: 'GET',
            dataType: 'json',
            headers: {
                'Authorization': 'Bearer ' + getToken()
            },
            success: function(data) {
                //console.log(data);
                $('#bloque-reporte').show();
                $('#bloque-export').show();
                // Adaptar para aceptar array simple [{mes, total_reservas}] o formato con series
                var labels = [], values = [];
                if(Array.isArray(data)) {
                    // Si la respuesta es un array de objetos {mes, total_reservas}
                    data.forEach(function(item) {
                        labels.push(item.mes);
                        values.push(item.total_reservas);
                    });
                    renderTable('#tabla_ocupacion', Object.fromEntries(labels.map((l,i)=>[l,values[i]])), 'Mes', 'Ocupación');
                } else if(data.series && Array.isArray(data.series.labels) && Array.isArray(data.series.data)) {
                    labels = data.series.labels;
                    values = data.series.data;
                    renderTable('#tabla_ocupacion', Object.fromEntries(labels.map((l,i)=>[l,values[i]])), 'Mes', 'Ocupación');
                } else if(data.tabla) {
                    renderTable('#tabla_ocupacion', data.tabla, 'Mes', 'Ocupación');
                }
                // Validación defensiva para el gráfico
                if(chart) chart.destroy();
                if(labels.length && values.length) {
                    chart = new Chart(document.getElementById('chart-ocupacion'), {
                        type: 'line',
                        data: {
                            labels: labels,
                            datasets: [{
                                label: 'Ocupación',
                                data: values,
                                borderColor: '#007bff',
                                backgroundColor: 'rgba(0,123,255,0.1)',
                                fill: true
                            }]
                        },
                        options: {
                            responsive: true,
                            plugins: { legend: { display: false } }
                        }
                    });
                } else {
                    showChartError('No hay datos de ocupación para graficar.');
                }
            }
        });
    });
});
</script>
@endsection
