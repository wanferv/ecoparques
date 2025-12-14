@extends('layouts.tabler')
@section('title','Gestión de Días sin Servicio')

@section('content')
    <div class="card shadow rounded-xl">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="card-title mb-0">Días y Horarios Sin Servicio</h3>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#agregarDiaModal">
            <i class="ti ti-plus"></i> Agregar
            </button>
        </div>
        <div class="card-body">
            <div class="row">
            <div class="col-md-6 mb-3">
                <label for="ecoSelectSinServicio" class="form-label">Seleccione Ecoparque</label>
                <select id="ecoSelectSinServicio" class="form-select"></select>
            </div>
            <div class="col-md-6 mb-3">
                <label for="fechaSinServicio" class="form-label">Seleccione Fecha</label>
                <input type="date" id="fechaSinServicio" class="form-control">
            </div>
            </div>
            
            <div class="table-responsive">
            <table class="table table-striped table-bordered" id="tblDiasSinServicio">
                <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Horario</th>
                    <th>Acciones</th>
                </tr>
                </thead>
                <tbody>
                <tr>
                    <td colspan="3" class="text-center">Seleccione un ecoparque y una fecha.</td>
                </tr>
                </tbody>
            </table>
            </div>
        </div>
    </div>

    {{-- MODAL DE HORARIOS --}}

    <div class="modal fade" id="agregarDiaModal" tabindex="-1" aria-labelledby="agregarDiaModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title" id="agregarDiaModalLabel">Agregar Día sin Servicio</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            <form id="formAgregarDiaSinServicio">
            <div class="mb-3">
                <label for="ecoSelectModal" class="form-label">Ecoparque</label>
                <select id="ecoSelectModal" name="ecoparque_id" class="form-select"></select>
            </div>
            <div class="mb-3">
                <label for="fechaModal" class="form-label">Fecha</label>
                <input type="date" class="form-control" id="fechaModal" name="fecha">
            </div>
            <div class="mb-3">
                <label for="horarioModal" class="form-label">Horario (opcional)</label>
                <select id="horarioModal" name="id_horario" class="form-select">
                <option value="">Todos los horarios</option>
                </select>
                <small class="form-text text-muted">Si no se selecciona, aplica a todo el día.</small>
            </div>
            </form>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
            <button type="button" class="btn btn-primary" id="btnGuardarDia">Guardar</button>
        </div>
        </div>
    </div>
    </div>
@endsection

@section('scripts')

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            
            const API_URL = '{{ config("app.api_url") }}';
            
            const token = () => localStorage.getItem('sanctum_token');


             function cargarEcoparques(selectorId) {
                $.ajax({
                    headers: { 'Accept': 'application/json', 'Authorization': 'Bearer ' + token() },
                    url: `${API_URL}/ecoparques-dias-sin-servicio`, 
                    type: 'GET',
                    success: function(res) {
                        const $selector = $(selectorId);
                        $selector.empty();
                        if (res.length > 0) {
                            $selector.append('<option value="">Seleccione un Ecoparque</option>');
                            res.forEach(item => {
                                $selector.append(new Option(item.name, item.id));
                            });
                        } else {
                            $selector.append('<option value="">No tiene permisos</option>').prop('disabled', true);
                        }
                    }
                });
            }

                cargarEcoparques('#ecoSelectSinServicio');
                cargarEcoparques('#ecoSelectModal');

            // dias_sin_servicio.blade.php

            
            function cargarDiasSinServicio(ecoparqueId, fecha) {
                const $tbody = $('#tblDiasSinServicio tbody');
                $tbody.empty().append(`<tr><td colspan="3" class="text-center">Cargando...</td></tr>`);

                if (!ecoparqueId || !fecha) {
                    $tbody.empty().append(`<tr><td colspan="3" class="text-center">Seleccione un ecoparque y una fecha.</td></tr>`);
                    return;
                }

                const fechaObj = new Date(fecha + 'T00:00:00');
                const year = fechaObj.getFullYear();
                const month = fechaObj.getMonth() + 1;

                $.ajax({
                    headers: { 'Accept': 'application/json', 'Authorization': 'Bearer ' + token() },
                    url: `${API_URL}/dias-sin-servicio/${ecoparqueId}/mes/${year}/${month}`,
                    type: 'GET',
                    success: function(res) {
                        $tbody.empty();
                        if (res.length > 0) {
                            const rows = res.map(item => `
                                <tr>
                                    <td>${item.fecha}</td>
                                    <td>${item.horario ? item.horario : 'Todos los horarios'}</td> <td>
                                        <button class="btn btn-sm btn-muted btn-delete-sin-servicio" data-id="${item.id}"><i class="ti ti-trash"></i> Eliminar</button>
                                    </td>
                                </tr>
                            `).join('');
                            $tbody.append(rows);
                        } else {
                            $tbody.append(`<tr><td colspan="3" class="text-center">No hay días sin servicio registrados para el mes seleccionado.</td></tr>`);
                        }
                    },
                    error: function() {
                        Swal.fire('Error', 'No se pudieron cargar los días sin servicio.', 'error');
                        $tbody.empty().append(`<tr><td colspan="3" class="text-center">Error al cargar los datos</td></tr>`);
                    }
                });
            }
            
            $('#ecoSelectSinServicio, #fechaSinServicio').on('change', function() {
                const ecoparqueId = $('#ecoSelectSinServicio').val();
                const fecha = $('#fechaSinServicio').val();
                if (ecoparqueId && fecha) {
                    cargarDiasSinServicio(ecoparqueId, fecha);
                }
            });

            // Lógica de eliminación (ejemplo, necesitarías la ruta y el método en el backend)
           /*  $(document).on('click', '.btn-delete-sin-servicio', function() {
                const id = $(this).data('id');
                if (confirm('¿Estás seguro de que deseas eliminar este registro?')) {
                    // Aquí iría la llamada AJAX para eliminar el registro
                    // $.ajax({ url: `${API_URL}/dias-sin-servicio/${id}`, type: 'DELETE', ... });
                    Swal.fire('Info', 'La lógica de eliminación aún no está implementada.', 'info');
                }
            }); */


              function cargarHorarios(ecoparqueId) {
                alert("entrok");
                    const $selector = $('#horarioModal');
                    $selector.empty();
                    
                    if (!ecoparqueId) {
                        $selector.append('<option value="">Seleccione primero un Ecoparque</option>');
                        return;
                    }

                    $.ajax({
                        headers: { 'Accept': 'application/json', 'Authorization': 'Bearer ' + token() },
                        url: `${API_URL}/ecoparques/${ecoparqueId}/horarios`,
                        type: 'GET',
                        success: function(res) {
                            if (res.length > 0) {
                                $selector.append('<option value="">Seleccione un Horario</option>');
                                res.forEach(item => {
                                    $selector.append(new Option(item.horario, item.id));
                                });
                            } else {
                                $selector.append('<option value="">No hay horarios disponibles</option>').prop('disabled', true);
                            }
                        },
                        error: function() {
                            Swal.fire('Error', 'No se pudieron cargar los horarios para el selector.', 'error');
                        }
                    });
              }


               $('#ecoSelectModal').on('change', function() {
                 //alert("entramol");
                    const ecoparqueId = $(this).val();
                    const $horarioSelect = $('#horarioModal');
                    $horarioSelect.empty().append('<option value="">Todos los horarios</option>');
                    
                    if (ecoparqueId) {
                        $.ajax({
                            headers: { 'Accept': 'application/json', 'Authorization': 'Bearer ' + token() },
                            url: `${API_URL}/ecoparques/${ecoparqueId}/horarios`,
                            type: 'GET',
                            success: function(res) {
                                res.forEach(item => {
                                    $horarioSelect.append(new Option(item.horario, item.id));
                                });
                            },
                            error: function() {
                                Swal.fire('Error', 'No se pudieron cargar los horarios.', 'error');
                            }
                        });
                    }
               });





               // 💡 Lógica para guardar un nuevo día sin servicio
                $('#btnGuardarDia').on('click', function() {
                    const data = {
                        ecoparque_id: $('#ecoSelectModal').val(),
                        fecha: $('#fechaModal').val(),
                        id_horario: $('#horarioModal').val() || null,
                    };

                    $.ajax({
                        headers: { 
                            'Accept': 'application/json', 
                            'Authorization': 'Bearer ' + token(),
                            'Content-Type': 'application/json'
                        },
                        url: `${API_URL}/dias-sin-servicio`,
                        type: 'POST',
                        data: JSON.stringify(data),
                        success: function(res) {
                            Swal.fire('Éxito', res.message, 'success');
                            // Oculta el modal
                            $('#agregarDiaModal').modal('hide'); 
                            // 💡 LÍNEA CLAVE: Asegura la eliminación del backdrop
                            $('body').removeClass('modal-open');
                            $('.modal-backdrop').remove();
                            
                            if ($('#ecoSelectSinServicio').val() == data.ecoparque_id && $('#fechaSinServicio').val() == data.fecha) {
                                cargarDiasSinServicio(data.ecoparque_id, data.fecha);
                            }
                        },
                        error: function(jqXHR) {
                            const message = jqXHR.responseJSON?.message || 'Ocurrió un error al guardar.';
                            Swal.fire('Error', message, 'error');
                        }
                    });
                });

                // 💡 Lógica para eliminar un día sin servicio
                $(document).on('click', '.btn-delete-sin-servicio', function() {
                    const id = $(this).data('id');
                    if (confirm('¿Estás seguro de que deseas eliminar este registro?')) {
                        $.ajax({
                            headers: { 
                                'Accept': 'application/json', 
                                'Authorization': 'Bearer ' + token()
                            },
                            url: `${API_URL}/dias-sin-servicio/${id}`,
                            type: 'DELETE',
                            success: function(res) {
                                Swal.fire('Éxito', res.message, 'success');
                                const ecoparqueId = $('#ecoSelectSinServicio').val();
                                const fecha = $('#fechaSinServicio').val();
                                cargarDiasSinServicio(ecoparqueId, fecha);
                            },
                            error: function(jqXHR) {
                                const message = jqXHR.responseJSON?.message || 'Ocurrió un error al eliminar.';
                                Swal.fire('Error', message, 'error');
                            }
                        });
                    }
                });


        });



              

    </script>
@endsection