@extends('layouts.tabler')

@section('content')
<div class="container">
    <h2 class="mb-4">Reporte de Visitantes y Comunidad</h2>
    <form id="filtros-reporte" class="row g-3 mb-4">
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
            <div class="col-md-6">
                <div class="card text-white bg-primary mb-3">
                    <div class="card-body">
                        <h5 class="card-title">Visitantes Únicos</h5>
                        <p class="card-text display-4" id="visitantes_unicos">-</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card text-white bg-info mb-3">
                    <div class="card-body">
                        <h5 class="card-title">Visitantes Recurrentes</h5>
                        <p class="card-text display-4" id="visitantes_recurrentes">-</p>
                    </div>
                </div>
            </div>
        </div>
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card mb-3">
                <div class="card-header bg-light"><b>Distribución por Género</b></div>
                <div class="card-body p-2">
                    <table class="table table-sm mb-0" id="tabla_genero"></table>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card mb-3">
                <div class="card-header bg-light"><b>Distribución por Edad</b></div>
                <div class="card-body p-2">
                    <table class="table table-sm mb-0" id="tabla_edad"></table>
                </div>
            </div>
        </div>
    </div>
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card mb-3">
                <div class="card-header bg-light"><b>Distribución por Ocupación</b></div>
                <div class="card-body p-2">
                    <table class="table table-sm mb-0" id="tabla_ocupacion"></table>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card mb-3">
                <div class="card-header bg-light"><b>Procedencia (Ciudad/Comuna/Barrio)</b></div>
                <div class="card-body p-2">
                    <table class="table table-sm mb-0" id="tabla_procedencia"></table>
                </div>
            </div>
        </div>
    </div>
  
</div>
@endsection


@section('scripts')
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
        function buildExportUrl(tipo) {
            var params = $('#filtros-reporte').serialize();
            var base = '/api/v1/reportes/visitantes-comunidad/' + tipo;
            return base + (params ? ('?' + params) : '');
        }

        $('#btn-export-excel').on('click', function() {
            var url = buildExportUrl('excel');
            fetch(url, {
                method: 'GET',
                headers: {
                    'Authorization': 'Bearer ' + getToken(),
                    'Content-Type': 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
                }
            })
            .then(response => response.blob())
            .then(blob => {
                var url = window.URL.createObjectURL(blob);
                var a = document.createElement('a');
                a.href = url;
                a.download = "reporte.xlsx";
                document.body.appendChild(a);
                a.click();
                a.remove();
            });
        });

        $('#btn-export-pdf').on('click', function() {
            var url = buildExportUrl('pdf');
            fetch(url, {
                method: 'GET',
                headers: {
                    'Authorization': 'Bearer ' + getToken(),
                    'Content-Type': 'application/pdf'
                }
            })
            .then(response => response.blob())
            .then(blob => {
                var url = window.URL.createObjectURL(blob);
                var a = document.createElement('a');
                a.href = url;
                a.download = "reporte.pdf";
                document.body.appendChild(a);
                a.click();
                a.remove();
            });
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
        var token = localStorage.getItem('authToken') || $('meta[name="api-token"]').attr('content');

        // Cargar ecoparques en el select
      
        cargarEcoparques('#ecoparque_id','ver_reporte_visitantes_comunidad');


        // Manejar envío del formulario
        $('#filtros-reporte').on('submit', function(e) {
            e.preventDefault();
            var params = $(this).serialize();
            $.ajax({
                url: '/api/v1/reportes/visitantes-comunidad?'+params,
                method: 'GET',
                dataType: 'json',
                headers: {
                    'Authorization': 'Bearer ' + getToken()
                },
                success: function(data) {
                    $('#bloque-reporte').show();
                    $('#bloque-export').show();
                    $('#visitantes_unicos').text(data.visitantes_unicos);
                    $('#visitantes_recurrentes').text(data.visitantes_recurrentes);
                    renderTable('#tabla_genero', data.distribucion_genero, 'Género', 'Total');
                    renderTable('#tabla_edad', data.distribucion_edad, 'Rango de Edad', 'Total');
                    renderTable('#tabla_ocupacion', data.distribucion_ocupacion, 'Ocupación', 'Total');
                    renderTable('#tabla_procedencia', data.procedencia, 'Procedencia', 'Total');
                }
            });
        });
    });



</script>
@endsection
