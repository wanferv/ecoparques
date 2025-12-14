@extends('layouts.tabler')

@section('content')
<div class="container">
    <h2 class="mb-4">Asistencias por Ecoparque y Horario</h2>
    <form id="filtros-asistencias" class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="form-floating">
                <input type="date" id="fecha_inicio" name="fecha_inicio" class="form-control" value="{{ date('Y-m-01') }}" />
                <label for="fecha_inicio">Fecha inicio</label>
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-floating">
                <input type="date" id="fecha_fin" name="fecha_fin" class="form-control" value="{{ date('Y-m-t') }}" />
                <label for="fecha_fin">Fecha fin</label>
            </div>
        </div>
        <div class="col-md-3 d-flex align-items-end">
            <button type="submit" class="btn btn-primary w-100">Generar</button>
        </div>
        <div class="col-md-3 d-flex justify-content-end align-items-end">
            <div id="bloque-export" style="display:none;">
                <button id="btn-export-excel" class="btn btn-success btn-sm">Exportar Excel</button>
                <button id="btn-export-pdf" class="btn btn-danger btn-sm">Exportar PDF</button>
            </div>
        </div>
    </form>

    <div id="result-asistencias" style="display:none;">
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-light"><b>Resumen global por Horario</b></div>
                    <div class="card-body">
                        <div class="ratio ratio-16x9">
                            <canvas id="chart-global-horario"></canvas>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-light"><b>Tabla resumen por Ecoparque</b></div>
                    <div class="card-body"><div id="tabla-resumen-ecoparques"></div></div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-light"><b>Detalles por Ecoparque (Horarios)</b></div>
                    <div class="card-body" id="detalles-por-ecoparque"></div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
function getToken(){ return localStorage.getItem('sanctum_token'); }

function downloadBlob(url, filename){
    return fetch(url, { method: 'GET', headers: { 'Authorization': 'Bearer ' + getToken() }})
        .then(r => { if(!r.ok) throw new Error('Network error'); return r.blob(); })
        .then(blob => { const u = URL.createObjectURL(blob); const a = document.createElement('a'); a.href = u; a.download=filename; document.body.appendChild(a); a.click(); a.remove(); URL.revokeObjectURL(u); });
}

let globalChart = null;

$(function(){
    $('#filtros-asistencias').on('submit', function(e){
        e.preventDefault();
        const inicio = $('#fecha_inicio').val();
        const fin = $('#fecha_fin').val();
        const params = $.param({ fecha_inicio: inicio, fecha_fin: fin });
        $.ajax({
            url: '/api/v1/reportes/asistencias-por-ecoparque-horario?' + params,
            method: 'GET',
            dataType: 'json',
            headers: { 'Authorization': 'Bearer ' + getToken() },
            success: function(data){
                $('#result-asistencias').show();
                $('#bloque-export').show();
                // Chart global por horario
                const labels = Object.keys(data.global_por_horario || {});
                const values = Object.values(data.global_por_horario || {});
                if(globalChart) globalChart.destroy();
                globalChart = new Chart(document.getElementById('chart-global-horario'), {
                    type: 'bar', data: { labels: labels, datasets: [{ label: 'Ingresos', data: values, backgroundColor: 'rgba(54,162,235,0.5)'}] },
                    options: { responsive:true, plugins:{ legend:{ display:false } }, scales:{ y:{ beginAtZero:true } } }
                });

                // Tabla resumen ecoparques
                let html = '<table class="table table-sm"><thead><tr><th>Ecoparque</th><th>Total Ingresos</th></tr></thead><tbody>';
                Object.values(data.por_ecoparque || {}).forEach(function(ec){ html += `<tr><td>${ec.ecoparque_nombre}</td><td>${ec.total}</td></tr>`; });
                html += '</tbody></table>';
                $('#tabla-resumen-ecoparques').html(html);

                // Detalles por ecoparque
                $('#detalles-por-ecoparque').empty();
                Object.values(data.por_ecoparque || {}).forEach(function(ec){
                    const id = 'eco-' + ec.ecoparque_id;
                    let panel = `<div class="card mb-2"><div class="card-header">${ec.ecoparque_nombre} - Total: ${ec.total}</div><div class="card-body"><div class="row"><div class="col-md-6"><canvas id="${id}-chart"></canvas></div><div class="col-md-6"><table class="table table-sm" id="${id}-table"></table></div></div></div></div>`;
                    $('#detalles-por-ecoparque').append(panel);
                    // chart
                    const labels = ec.horarios.map(h => h.horario);
                    const values = ec.horarios.map(h => h.total);
                    try{ new Chart(document.getElementById(id + '-chart'), { type: 'bar', data: { labels: labels, datasets:[{ data: values, backgroundColor: 'rgba(75,192,192,0.5)' }]}, options:{ responsive:true, plugins:{ legend:{ display:false } }, scales:{ y:{ beginAtZero:true } } } }); }catch(e){ console.warn(e); }
                    // table
                    let thtml = '<thead><tr><th>Horario</th><th>Total</th></tr></thead><tbody>';
                    ec.horarios.forEach(function(h){ thtml += `<tr><td>${h.horario}</td><td>${h.total}</td></tr>`; });
                    thtml += '</tbody>';
                    $('#' + id + '-table').html(thtml);
                });
            },
            error: function(){ alert('Error obteniendo datos'); }
        });
    });

    $('#btn-export-excel').on('click', function(){
        const inicio = $('#fecha_inicio').val();
        const fin = $('#fecha_fin').val();
        const url = `/api/v1/reportes/comparativo-ecoparques/excel?fecha_inicio=${inicio}&fecha_fin=${fin}`; // reuse comparativo excel? Consider creating specific export if needed
        downloadBlob(url, `asistencias_ecoparques_${inicio}_a_${fin}.xlsx`).catch(()=>alert('Error exportando'));
    });
    $('#btn-export-pdf').on('click', function(){
        const inicio = $('#fecha_inicio').val();
        const fin = $('#fecha_fin').val();
        const url = `/api/v1/reportes/comparativo-ecoparques/pdf?fecha_inicio=${inicio}&fecha_fin=${fin}`;
        downloadBlob(url, `asistencias_ecoparques_${inicio}_a_${fin}.pdf`).catch(()=>alert('Error exportando'));
    });
});
</script>
@endsection