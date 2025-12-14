@extends('layouts.tabler')

@section('title', 'Reporte Operativo')

@section('content')
<div class="page-body">
    <div class="container-xl">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Reporte Operativo</h3>
                    </div>
                    <div class="card-body">
                       <form id="form-reporte-operativo">
    <div class="row">
        <div class="col-md-4">
            <div class="form-floating">
                <select name="id_ecoparque" id="id_ecoparque" class="form-select" aria-label="Ecoparque"></select>
                <label for="id_ecoparque">Ecoparque</label>
            </div>
        </div>

        <div class="col-md-3 mt-3 mt-md-0">
            <div class="form-floating">
                <input type="date" name="fecha_inicio" id="fecha_inicio" 
                       class="form-control" 
                       value="{{ request('fecha_inicio', date('Y-m-01')) }}">
                <label for="fecha_inicio">Fecha Inicio</label>
            </div>
        </div>

        <div class="col-md-3 mt-3 mt-md-0">
            <div class="form-floating">
                <input type="date" name="fecha_fin" id="fecha_fin" 
                       class="form-control" 
                       value="{{ request('fecha_fin', date('Y-m-t')) }}">
                <label for="fecha_fin">Fecha Fin</label>
            </div>
        </div>

        <div class="col-md-2 d-flex align-items-end mt-3 mt-md-0">
            <button type="submit" class="btn btn-primary w-100">Generar</button>
        </div>
    </div>
</form>


                        <div class="row mt-3" id="export-buttons" style="display:none;">
                            <div class="col-auto">
                                <button id="btn-export-excel" class="btn btn-success btn-sm" type="button"><i class="ti ti-file-spreadsheet"></i> Exportar Excel</button>
                                <button id="btn-export-pdf" class="btn btn-danger btn-sm" type="button"><i class="ti ti-file-type-pdf"></i> Exportar PDF</button>
                            </div>
                        </div>

                        <div id="reporte-operativo-result"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>

      function getToken() {
        return localStorage.getItem('authToken');
    }

 

    document.addEventListener("DOMContentLoaded", function() {
        // Cargar ecoparques
    

         cargarEcoparques('#id_ecoparque','ver_reporte_operativo');

        // Manejar el submit del formulario
        $('#form-reporte-operativo').on('submit', function(e) {
            e.preventDefault();
            const id_ecoparque = $('#id_ecoparque').val();
            const fecha_inicio = $('#fecha_inicio').val();
            const fecha_fin = $('#fecha_fin').val();
            if (!id_ecoparque || !fecha_inicio || !fecha_fin) {
                alert('Todos los campos son obligatorios');
                return;
            }
            $.ajax({
                url: '/api/v1/reportes/reporte-operativo1', // Corrige la URL, debe ser 'reportes' no 'resportes'
                method: 'GET',
                headers: {
                    'Authorization': 'Bearer ' + getToken()
                },
                data: {
                    id_ecoparque,
                    fecha_inicio,
                    fecha_fin
                },
                success: function(data) {
                    let html = '';
                    html += `<div class='row mt-4'>`;
                    html += `<div class='col-md-6 col-xl-3'><div class='card card-sm'><div class='card-body'><div class='row align-items-center'><div class='col-auto'><span class='bg-primary text-white avatar'><i class='ti ti-ticket'></i></span></div><div class='col'><div class='font-weight-medium'>Reservas Activas</div><div class='text-muted'>${data.total_activas ?? 0}</div></div></div></div></div></div>`;
                    const qrStats = data.qr_stats || { emitidos: 0, validados: 0 };
                    html += `<div class='col-md-6 col-xl-3'><div class='card card-sm'><div class='card-body'><div class='row align-items-center'><div class='col-auto'><span class='bg-green text-white avatar'><i class='ti ti-qrcode'></i></span></div><div class='col'><div class='font-weight-medium'>QR Validados</div><div class='text-muted'>${qrStats.validados ?? 0} de ${qrStats.emitidos ?? 0}</div></div></div></div></div></div>`;
                    html += `<div class='col-md-6 col-xl-3'><div class='card card-sm'><div class='card-body'><div class='row align-items-center'><div class='col-auto'><span class='bg-blue text-white avatar'><i class='ti ti-cash'></i></span></div><div class='col'><div class='font-weight-medium'>Ingresos Totales (con ingreso registrado)</div><div class='text-muted'>${data.ingresos_totales ?? 0}</div></div></div></div></div></div>`;
                    html += `</div>`;
                    html += `<div class='row mt-4'><div class='col-lg-6'><div class='card'><div class='card-header'><h3 class='card-title'>Reservas por Franja Horaria</h3></div><div class='card-body'><ul class='list-group'>`;
                    if (Array.isArray(data.ingresos_por_horario_detalle) && data.ingresos_por_horario_detalle.length > 0) {
                        data.ingresos_por_horario_detalle.forEach(function(ingreso) {
                            html += `<li class='list-group-item d-flex justify-content-between align-items-center '>${ingreso.horario}<span class='badge bg-primary rounded-pill text-white'>${ingreso.total}</span></li>`;
                        });
                        html += `<li class='list-group-item d-flex justify-content-between align-items-center bg-light'><b>Total Reservas</b><span class='badge bg-primary rounded-pill text-white'>${data.ingresos_por_horario_detalle.reduce((acc, curr) => acc + (curr.total ?? 0), 0)}</span></li>`;
                    } else {
                        html += `<li class='list-group-item'>No hay datos para mostrar.</li>`;
                    }
                    html += `</ul></div></div></div>`;

                    // Ingresos reales por horario
                    html += `<div class='col-lg-6'><div class='card'><div class='card-header'><h3 class='card-title'>Ingresos por Franja Horaria (con ingreso registrado)</h3></div><div class='card-body'><ul class='list-group'>`;
                    if (Array.isArray(data.ingresos_por_horario_real) && data.ingresos_por_horario_real.length > 0) {
                        data.ingresos_por_horario_real.forEach(function(ingreso) {
                            html += `<li class='list-group-item d-flex justify-content-between align-items-center '>${ingreso.horario}<span class='badge bg-success rounded-pill text-white'>${ingreso.total}</span></li>`;
                        });
                        html += `<li class='list-group-item d-flex justify-content-between align-items-center bg-light'><b>Total Ingresos</b><span class='badge bg-success rounded-pill text-white'>${data.ingresos_por_horario_real.reduce((acc, curr) => acc + (curr.total ?? 0), 0)}</span></li>`;
                    } else {
                        html += `<li class='list-group-item'>No hay ingresos registrados para mostrar.</li>`;
                    }
                    html += `</ul></div></div></div>`;
                    html += `<div class='col-lg-6'><div class='card'><div class='card-header'><h3 class='card-title'>Estados de Reserva</h3></div><div class='card-body'><ul class='list-group'>`;
                    if (Array.isArray(data.estados_reserva) && data.estados_reserva.length > 0) {
                        data.estados_reserva.forEach(function(estado) {
                            // Usar estado.estado_nombre si existe, si no, fallback a N/A
                            html += `<li class='list-group-item d-flex justify-content-between align-items-center'>${estado.estado_nombre ? estado.estado_nombre : 'N/A'}<span class='badge bg-secondary rounded-pill text-white'>${estado.total}</span></li>`;
                        });
                    } else {
                        html += `<li class='list-group-item'>No hay datos para mostrar.</li>`;
                    }
                    html += `</ul></div></div></div></div>`;
                    $('#reporte-operativo-result').html(html);
                    $('#export-buttons').show();
                },
                error: function(xhr) {
                    let msg = 'Error al obtener el reporte.';
                    if (xhr.status) {
                        msg += `<br><b>Status:</b> ${xhr.status}`;
                    }
                    if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                        msg = '<ul>';
                        Object.values(xhr.responseJSON.errors).forEach(function(arr) {
                            arr.forEach(function(error) { msg += `<li>${error}</li>`; });
                        });
                        msg += '</ul>';
                    } else if (xhr.responseJSON && xhr.responseJSON.message) {
                        msg += `<br><b>Mensaje:</b> ${xhr.responseJSON.message}`;
                    } else if (xhr.responseText) {
                        msg += `<br><b>Respuesta:</b> ${xhr.responseText}`;
                    }
                    $('#reporte-operativo-result').html(`<div class=\"alert alert-danger\">${msg}</div>`);
                    $('#export-buttons').hide();
                }
            });
        });

        // Exportar Excel
        $(document).on('click', '#btn-export-excel', function() {
            const id_ecoparque = $('#id_ecoparque').val();
            const fecha_inicio = $('#fecha_inicio').val();
            const fecha_fin = $('#fecha_fin').val();
            if (!id_ecoparque || !fecha_inicio || !fecha_fin) {
                alert('Todos los campos son obligatorios');
                return;
            }
            const url = `/api/v1/reportes/export/excel/operativo?id_ecoparque=${id_ecoparque}&fecha_inicio=${fecha_inicio}&fecha_fin=${fecha_fin}`;
            
            fetch(url, {
                method: 'GET',
                headers: {
                    'Authorization': 'Bearer ' + getToken(),
                    'Content-Type': 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
                }
            })
            .then(response => response.blob())
            .then(blob => {
                const url = window.URL.createObjectURL(blob);
                const a = document.createElement('a');
                a.style.display = 'none';
                a.href = url;
                a.download = `reporte-operativo-${fecha_inicio}-a-${fecha_fin}.xlsx`;
                document.body.appendChild(a);
                a.click();
                window.URL.revokeObjectURL(url);
                a.remove();
            }).catch(() => alert('Error al exportar a Excel'));
        });

        // Exportar PDF
        $(document).on('click', '#btn-export-pdf', function() {
            const id_ecoparque = $('#id_ecoparque').val();
            const fecha_inicio = $('#fecha_inicio').val();
            const fecha_fin = $('#fecha_fin').val();
            if (!id_ecoparque || !fecha_inicio || !fecha_fin) {
                alert('Todos los campos son obligatorios');
                return;
            }
            const url = `/api/v1/reportes/export/pdf/operativo?id_ecoparque=${id_ecoparque}&fecha_inicio=${fecha_inicio}&fecha_fin=${fecha_fin}`;
            
            fetch(url, {
                method: 'GET',
                headers: {
                    'Authorization': 'Bearer ' + getToken(),
                    'Content-Type': 'application/pdf'
                }
            })
            .then(response => response.blob())
            .then(blob => {
                const url = window.URL.createObjectURL(blob);
                const a = document.createElement('a');
                a.style.display = 'none';
                a.href = url;
                a.download = `reporte-operativo-${fecha_inicio}-a-${fecha_fin}.pdf`;
                document.body.appendChild(a);
                a.click();
                window.URL.revokeObjectURL(url);
                a.remove();
            }).catch(() => alert('Error al exportar a PDF'));
        });
    });
</script>
@endsection
