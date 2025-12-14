@extends('layouts.tabler')

@section('content')
<div class="container">
    <h2 class="mb-4">Dashboard Comparativo de Ecoparques</h2>
    <form id="filtros-comparativo" class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="form-floating">
                <select id="anio" name="anio" class="form-select" required>
                    <option value="">Seleccione año</option>
                </select>
                <label for="anio">Año de comparación</label>
            </div>
        </div>
        <div class="col-md-2 d-flex align-items-end gap-1">
            <button type="submit" class="btn btn-primary w-100">Comparar</button>
        </div>
        <div id="bloque-export" class="col-md-6 d-flex justify-content-end gap-2 mb-2" style="display:none;">
            <button id="btn-export-excel" type="button" class="btn btn-success btn-sm">
                <span class="btn-text">Exportar Excel</span>
                <span class="btn-spinner" style="display:none; margin-left:8px;">
                    <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                    <span style="margin-left:6px;">Cargando...</span>
                </span>
            </button>
            <button id="btn-export-pdf" type="button" class="btn btn-danger btn-sm">
                <span class="btn-text">Exportar PDF</span>
                <span class="btn-spinner" style="display:none; margin-left:8px;">
                    <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                    <span style="margin-left:6px;">Cargando...</span>
                </span>
            </button>
        </div>
    </form>

    <div id="bloque-dashboard" style="display:none;">
        <!-- Reservas realizadas -->
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="card mb-3">
                    <div class="card-header bg-light"><b>Comparativo de Ecoparques (Reservas Realizadas)</b></div>
                    <div class="card-body">
                        <div class="ratio ratio-16x9">
                            <canvas id="chart-comparativo"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        
            <div class="col-md-6">
                <div class="card mb-3">
                    <div class="card-header bg-light"><b>Tabla de Datos por Ecoparque (Reservas Realizadas)</b></div>
                    <div class="card-body p-2">
                        <div class="table-responsive">
                            <table class="table table-sm mb-0" id="tabla-comparativo"></table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Asistencias (Ingresos) -->
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="card mb-3">
                    <div class="card-header bg-light"><b>Comparativo de Ecoparques (Asistencias / Ingresos)</b></div>
                    <div class="card-body">
                        <div class="ratio ratio-16x9">
                            <canvas id="chart-ingresos"></canvas>
                        </div>
                    </div>
                </div>
            </div>
     
            <div class="col-md-6">
                <div class="card mb-3">
                    <div class="card-header bg-light"><b>Tabla de Datos por Ecoparque (Asistencias / Ingresos)</b></div>
                    <div class="card-body p-2">
                        <div class="table-responsive">
                            <table class="table table-sm mb-0" id="tabla-ingresos"></table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Visitas por País (gráfica + tabla general) -->
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="card mb-3">
                    <div class="card-header bg-light"><b>Comparativo de Visitas por País</b></div>
                    <div class="card-body">
                        <div class="ratio ratio-16x9">
                            <canvas id="chart-paises"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card mb-3">
                    <div class="card-header bg-light"><b>Tabla de Datos por País (General)</b></div>
                    <div class="card-body p-2">
                        <div class="table-responsive">
                            <div id="contenedor-tabla-paises">
                                <table class="table table-sm mb-0" id="tabla-paises"></table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Visitas por Ecoparque (cada ecoparque: gráfica + tabla) -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card mb-3">
                    <div class="card-header bg-light"><b>Visitas por Ecoparque</b></div>
                    <div class="card-body p-2">
                        <div id="por-ecoparque-tablas"></div>
                    </div>
                </div>
            </div>
        </div>

        
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/countup.js@2.0.7/dist/countUp.umd.js"></script>
<script>
// Fix robusto para CountUp UMD
let CountUpCtor = null;
if(window.CountUp && typeof window.CountUp.CountUp === 'function') {
    CountUpCtor = window.CountUp.CountUp;
} else if(typeof window.CountUp === 'function') {
    CountUpCtor = window.CountUp;
} else if(window.CountUp && typeof window.CountUp.default === 'function') {
    CountUpCtor = window.CountUp.default;
}

function getToken() {
    return localStorage.getItem('sanctum_token');
}

function renderTable(selector, data, col1, col2) {
    if(!data || !data.length || !window._meses) {
        $(selector).html('<tr><td colspan="99">Sin datos</td></tr>');
        return;
    }
    var meses = window._meses;
    var html = '<thead><tr><th>Ecoparque</th>';
    meses.forEach(function(m){ html += '<th>'+m+'</th>'; });
    html += '<th>Total</th></tr></thead><tbody>';
    data.forEach(function(row) {
        html += '<tr>';
        html += '<td>'+(row.Ecoparque||'')+'</td>';
        meses.forEach(function(m){ html += '<td>'+(row[m]||0)+'</td>'; });
        html += '<td>'+(row.Total||0)+'</td>';
        html += '</tr>';
    });
    html += '</tbody>';
    $(selector).html(html);
}

function downloadBlob(url, filename) {
        return fetch(url, {
            method: 'GET',
            headers: {
                'Authorization': 'Bearer ' + getToken()
            }
        }).then(function(response) {
            if (!response.ok) throw new Error('Network response was not ok');
            return response.blob();
        }).then(function(blob) {
            var blobUrl = window.URL.createObjectURL(blob);
            var a = document.createElement('a');
            a.href = blobUrl;
            a.download = filename;
            document.body.appendChild(a);
            a.click();
            a.remove();
            window.URL.revokeObjectURL(blobUrl);
        });
    }

$(function() {
    function buildExportUrl(tipo) {
        var params = $('#filtros-comparativo').serialize();
        var base = '/api/v1/reportes/comparativo-ecoparques/' + tipo;
        return base + (params ? ('?' + params) : '');
    }

    function toggleButtonLoading($btn, loading) {
        if(loading) {
            $btn.prop('disabled', true);
            $btn.find('.btn-text').hide();
            $btn.find('.btn-spinner').show();
        } else {
            $btn.prop('disabled', false);
            $btn.find('.btn-spinner').hide();
            $btn.find('.btn-text').show();
        }
    }

    $('#btn-export-excel').off('click').on('click', function() {
        var $btn = $(this);
        var url = buildExportUrl('excel');
        var anio = $('#anio').val() || new Date().getFullYear();
        var filename = 'comparativo_ecoparques_' + anio + '.xlsx';
        toggleButtonLoading($btn, true);
        downloadBlob(url, filename).then(function(){
            toggleButtonLoading($btn, false);
        }).catch(function(err){
            console.error(err);
            toggleButtonLoading($btn, false);
            alert('Error descargando el archivo. Revisa la consola.');
        });
    });

    $('#btn-export-pdf').off('click').on('click', function() {
        var $btn = $(this);
        var url = buildExportUrl('pdf');
        var anio = $('#anio').val() || new Date().getFullYear();
        var filename = 'comparativo_ecoparques_' + anio + '.pdf';
        toggleButtonLoading($btn, true);
        downloadBlob(url, filename).then(function(){
            toggleButtonLoading($btn, false);
        }).catch(function(err){
            console.error(err);
            toggleButtonLoading($btn, false);
            alert('Error descargando el archivo. Revisa la consola.');
        });
    });

    // Llenar select de años (últimos 5 años)
    var anioActual = new Date().getFullYear();
    for(var y = anioActual; y >= anioActual-5; y--) {
        $('#anio').append('<option value="'+y+'">'+y+'</option>');
    }

    var chartComparativo;
    var chartIngresos;
    var chartPaises;

    $('#filtros-comparativo').on('submit', function(e) {
        e.preventDefault();
        var params = $(this).serialize();

        // Reservas realizadas
        $.ajax({
            url: '/api/v1/reportes/comparativo-ecoparques?' + params,
            method: 'GET',
            dataType: 'json',
            headers: {
                'Authorization': 'Bearer ' + getToken()
            },
            success: function(data) {
                $('#bloque-dashboard').show();
                $('#bloque-export').show();

                if(chartComparativo) chartComparativo.destroy();
                if(data.labels && data.datasets) {
                    chartComparativo = new Chart(document.getElementById('chart-comparativo'), {
                        type: 'line',
                        data: {
                            labels: data.labels,
                            datasets: data.datasets
                        },
                        options: {
                            responsive: true,
                            scales: {
                                x: { title: { display: true, text: 'Mes' } },
                                y: { title: { display: true, text: 'Reservas realizadas' } }
                            }
                        }
                    });
                }

                if(data.tabla && data.labels) {
                    window._meses = data.labels;
                    renderTable('#tabla-comparativo', data.tabla);
                }
            }
        });

        // Ingresos (asistencias)
        $.ajax({
            url: '/api/v1/reportes/comparativo-ingresos?' + params,
            method: 'GET',
            dataType: 'json',
            headers: {
                'Authorization': 'Bearer ' + getToken()
            },
            success: function(data) {
                if(chartIngresos) chartIngresos.destroy();
                if(data.labels && data.datasets) {
                    chartIngresos = new Chart(document.getElementById('chart-ingresos'), {
                        type: 'line',
                        data: {
                            labels: data.labels,
                            datasets: data.datasets
                        },
                        options: {
                            responsive: true,
                            scales: {
                                x: { title: { display: true, text: 'Mes' } },
                                y: { title: { display: true, text: 'Ingresos (personas que asistieron)' } }
                            }
                        }
                    });
                }

                if(data.tabla && data.labels) {
                    window._meses = data.labels;
                    renderTable('#tabla-ingresos', data.tabla);
                }
            }
        });

        // Visitas por país (agregado general + por ecoparque)
        $.ajax({
            url: '/api/v1/reportes/visitas-por-pais?' + params,
            method: 'GET',
            dataType: 'json',
            headers: {
                'Authorization': 'Bearer ' + getToken()
            },
            success: function(data) {
                // Soporta la estructura nueva: { general: {...}, por_ecoparque: { id: {...} } }
                var general = data && data.general ? data.general : data;
                var porEcoparque = data && data.por_ecoparque ? data.por_ecoparque : null;

                if(chartPaises) chartPaises.destroy();
                if(general && general.labels && general.datasets) {
                    chartPaises = new Chart(document.getElementById('chart-paises'), {
                        type: 'bar',
                        data: {
                            labels: general.labels,
                            datasets: [{
                                label: 'Visitas por País',
                                data: (general.datasets && general.datasets[0] && general.datasets[0].data) ? general.datasets[0].data : [],
                                backgroundColor: [
                                    'rgba(255, 99, 132, 0.5)',
                                    'rgba(54, 162, 235, 0.5)',
                                    'rgba(255, 206, 86, 0.5)',
                                    'rgba(75, 192, 192, 0.5)',
                                    'rgba(153, 102, 255, 0.5)',
                                    'rgba(255, 159, 64, 0.5)'
                                ],
                                borderColor: [
                                    'rgba(255, 99, 132, 1)',
                                    'rgba(54, 162, 235, 1)',
                                    'rgba(255, 206, 86, 1)',
                                    'rgba(75, 192, 192, 1)',
                                    'rgba(153, 102, 255, 1)',
                                    'rgba(255, 159, 64, 1)'
                                ],
                                borderWidth: 1
                            }]
                        },
                        options: {
                            responsive: true,
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    title: { display: true, text: 'Número de Visitas' }
                                }
                            },
                            plugins: {
                                legend: { display: false },
                                title: { display: true, text: 'Distribución de Visitas por País' }
                            }
                        }
                    });
                }

                // Tabla general
                if(general && general.tabla) {
                    let html = '<thead><tr><th>País</th><th>Total Visitas</th><th>Porcentaje</th></tr></thead><tbody>';
                    general.tabla.forEach(function(row) {
                        html += `<tr>
                            <td>${row.pais}</td>
                            <td>${row.total_visitas}</td>
                            <td>${(row.porcentaje * 100).toFixed(1)}%</td>
                        </tr>`;
                    });
                    html += '</tbody>';
                    $('#tabla-paises').html(html);
                }

                // Render por ecoparque (si viene)
                $('#por-ecoparque-tablas').empty();
                if(porEcoparque && Object.keys(porEcoparque).length) {
                    // Para cada ecoparque, crear un panel con nombre, tabla y pequeño chart
                    Object.keys(porEcoparque).forEach(function(key) {
                        var item = porEcoparque[key];
                        var containerId = 'ecoparque-' + (item.ecoparque_id || key);
                        var canvasId = containerId + '-chart';
                        var tableId = containerId + '-table';

                        var panel = `
                            <div class="card mb-2">
                                <div class="card-header bg-secondary text-white">Ecoparque: ${item.ecoparque_nombre || ('#'+item.ecoparque_id||key)}</div>
                                <div class="card-body p-2">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="ratio ratio-16x9">
                                                <canvas id="${canvasId}"></canvas>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="table-responsive">
                                                <table class="table table-sm mb-0" id="${tableId}"></table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        `;
                        $('#por-ecoparque-tablas').append(panel);

                        // Inicializar chart para este ecoparque
                        try {
                            var ctx = document.getElementById(canvasId).getContext('2d');
                            new Chart(ctx, {
                                type: 'bar',
                                data: {
                                    labels: item.labels || [],
                                    datasets: [{
                                        label: 'Visitas',
                                        data: (item.datasets && item.datasets[0] && item.datasets[0].data) ? item.datasets[0].data : [],
                                        backgroundColor: 'rgba(54, 162, 235, 0.5)'
                                    }]
                                },
                                options: {
                                    responsive: true,
                                    scales: { y: { beginAtZero: true } },
                                    plugins: { legend: { display: false } }
                                }
                            });
                        } catch(e) {
                            console.warn('Error creando chart para ecoparque', key, e);
                        }

                        // Render tabla para este ecoparque
                        if(item.tabla) {
                            let thtml = '<thead><tr><th>País</th><th>Total Visitas</th><th>Porcentaje</th></tr></thead><tbody>';
                            item.tabla.forEach(function(row) {
                                thtml += `<tr>
                                    <td>${row.pais}</td>
                                    <td>${row.total_visitas}</td>
                                    <td>${(row.porcentaje * 100).toFixed(1)}%</td>
                                </tr>`;
                            });
                            thtml += '</tbody>';
                            $('#' + tableId).html(thtml);
                        }
                    });
                }
            }
        });
    });
});
    
// --- Sección: Asistencias por Ecoparque y Horario (insertada en este mismo archivo) ---
// Movimos esta lógica al mismo bloque de scripts para evitar que los handlers queden fuera de orden
$(function(){
    // Crear DOM al final del dashboard
    var asistenciasHtml = `
    <hr />
    <h3 class="mt-4">Asistencias por Ecoparque y Horario</h3>
    <form id="filtros-asistencias-local" class="row g-3 mb-3">
        <div class="col-md-3">
            <div class="form-floating">
                <input type="date" id="as_fecha_inicio" name="fecha_inicio" class="form-control" value="{{ date('Y-m-01') }}" />
                <label for="as_fecha_inicio">Fecha inicio</label>
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-floating">
                <input type="date" id="as_fecha_fin" name="fecha_fin" class="form-control" value="{{ date('Y-m-t') }}" />
                <label for="as_fecha_fin">Fecha fin</label>
            </div>
        </div>
        <div class="col-md-2 d-flex align-items-end">
            <button type="submit" class="btn btn-primary w-100">Generar</button>
        </div>
        <div class="col-md-4 d-flex justify-content-end align-items-end">
            <div id="as_bloque_export" style="display:none;">
                <button id="as_btn-export-excel" class="btn btn-success btn-sm">Exportar Excel</button>
                <button id="as_btn-export-pdf" class="btn btn-danger btn-sm">Exportar PDF</button>
            </div>
        </div>
    </form>

    <div id="as_result" style="display:none;">
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-light"><b>Resumen global por Horario</b></div>
                    <div class="card-body"><div class="ratio ratio-16x9"><canvas id="as_chart_global"></canvas></div></div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-light"><b>Resumen por Ecoparque</b></div>
                    <div class="card-body"><div id="as_tabla_resumen"></div></div>
                </div>
            </div>
        </div>
        <div id="as_detalles"></div>
    </div>
    `;

    // Insertamos el panel sólo si existe el bloque principal
    if($('#bloque-dashboard').length) {
        $('#bloque-dashboard').after(asistenciasHtml);
    } else {
        // Fallback: agregar al contenedor principal
        $('.container').append(asistenciasHtml);
    }

    var asGlobalChart = null;

    // Delegamos el submit con on para asegurarnos que el form exista
    $(document).on('submit', '#filtros-asistencias-local', function(e){
        e.preventDefault();
        var inicio = $('#as_fecha_inicio').val();
        var fin = $('#as_fecha_fin').val();
        $.ajax({
            url: '/api/v1/reportes/asistencias-por-ecoparque-horario',
            method: 'GET',
            data: { fecha_inicio: inicio, fecha_fin: fin },
            dataType: 'json',
            headers: { 'Authorization': 'Bearer ' + getToken() },
            success: function(data){
                $('#as_result').show();
                $('#as_bloque_export').show();
                // Global
                var labels = Object.keys(data.global_por_horario || {});
                var values = Object.values(data.global_por_horario || {});
                if(asGlobalChart) asGlobalChart.destroy();
                asGlobalChart = new Chart(document.getElementById('as_chart_global'), {
                    type: 'bar',
                    data: { labels: labels, datasets: [{ data: values, backgroundColor: 'rgba(54,162,235,0.5)'}] },
                    options: { responsive:true, plugins:{ legend:{ display:false }}, scales:{ y:{ beginAtZero:true } } }
                });

                // resumen ecoparques
                var html = '<table class="table table-sm"><thead><tr><th>Ecoparque</th><th>Total Ingresos</th></tr></thead><tbody>';
                Object.values(data.por_ecoparque || {}).forEach(function(ec){ html += '<tr><td>'+ec.ecoparque_nombre+'</td><td>'+ec.total+'</td></tr>'; });
                html += '</tbody></table>';
                $('#as_tabla_resumen').html(html);

                // detalles
                $('#as_detalles').empty();
                Object.values(data.por_ecoparque || {}).forEach(function(ec){
                    var id = 'as_ecoparque_'+ec.ecoparque_id;
                    var panel = `<div class="card mb-2"><div class="card-header"><b>${ec.ecoparque_nombre} (Total: ${ec.total})</b></div><div class="card-body"><div class="row"><div class="col-md-6"><canvas id="${id}_chart"></canvas></div><div class="col-md-6"><table class="table table-sm" id="${id}_table"></table></div></div></div></div>`;
                    $('#as_detalles').append(panel);
                    var labels = (ec.horarios || []).map(function(h){ return h.horario; });
                    var vals = (ec.horarios || []).map(function(h){ return h.total; });
                    try {
                        new Chart(document.getElementById(id + '_chart'), {
                            type:'bar',
                            data:{ labels: labels, datasets:[{ data: vals, backgroundColor:'rgba(75,192,192,0.5)'}] },
                            options:{ responsive:true, plugins:{ legend:{ display:false } }, scales:{ y:{ beginAtZero:true } } }
                        });
                    } catch(e){ console.warn(e); }
                    var thtml = '<thead><tr><th>Horario</th><th>Total</th></tr></thead><tbody>';
                    (ec.horarios || []).forEach(function(h){ thtml += '<tr><td>'+ (h.horario||'N/A') +'</td><td>'+h.total+'</td></tr>'; });
                    thtml += '</tbody>';
                    $('#'+id+'_table').html(thtml);
                });
            },
            error: function(xhr){ console.error(xhr); alert('Error obteniendo datos'); }
        });
    });

    // Export handlers (delegated to ensure buttons exist)
    $(document).on('click', '#as_btn-export-excel', function(){
        var inicio = $('#as_fecha_inicio').val();
        var fin = $('#as_fecha_fin').val();
        var url = '/api/v1/reportes/comparativo-ecoparques/excel?fecha_inicio='+inicio+'&fecha_fin='+fin;
        downloadBlob(url, 'asistencias_ecoparques_'+inicio+'_a_'+fin+'.xlsx').catch(function(){ alert('Error exportando'); });
    });
    $(document).on('click', '#as_btn-export-pdf', function(){
        var inicio = $('#as_fecha_inicio').val();
        var fin = $('#as_fecha_fin').val();
        var url = '/api/v1/reportes/comparativo-ecoparques/pdf?fecha_inicio='+inicio+'&fecha_fin='+fin;
        downloadBlob(url, 'asistencias_ecoparques_'+inicio+'_a_'+fin+'.pdf').catch(function(){ alert('Error exportando'); });
    });
});

</script>
@endsection
