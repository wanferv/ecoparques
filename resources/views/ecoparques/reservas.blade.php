@extends('layouts.tabler')

@section('title', 'Gestión de Reservas')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<link rel="icon" href="/favicon.ico" sizes="any">
<style>
 table td {
    font-family: inherit;
    font-size: 12px;
}
</style>


@section('content')
    <div class="page-body">
        <div class="container-xl">
            <div class="row row-deck row-cards">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Listado de Reservas</h3>
                            <div class="card-actions">
                                <a href="#" class="btn btn-primary btn-sm mt-2"  id="btn-crear">
                                    <i class="ti ti-calendar-plus"></i>
                                    Crear Reserva
                                </a>
                                <button class="btn btn-success btn-sm mt-2" id="btn-excel">
                                    <i class="ti ti-file-spreadsheet"></i>
                                    Exportar a Excel
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            {{-- FILTROS --}}
                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <label for="buscar-input">Ecoparque</label>
                                    <select id="ecoSelHor" class="form-select"></select>   
                                </div>
                                <div class="col-md-4">
                                    <label for="buscar-input">Buscar</label>
                                    <input type="text" id="buscar-input" class="form-control" placeholder="Buscar por código de reserva, persona o ecoparque...">
                                </div>
                                <div class="col-md-2 d-flex align-items-end mt-2">
                                    <button class="btn btn-primary" id="btn-buscar">
                                        <i class="ti ti-search"></i>
                                    </button>
                                </div>
                            </div>
                            <!-- Filtros adicionales -->
                            <div class="row mb-3 bg-light p-3  bg-round rounded" id="filtros-reservas-row1" >
                                 <div class="col-md-12 d-flex align-items-end gap-2">
                                        <label class="form-label">Estados</label>
                                        <div id="filtros-estados" class="d-flex flex-wrap gap-2">
                                            <!-- Los checkboxes de estados se llenan dinámicamente -->
                                        </div>
                                       
                                    </div>
                            </div>
                            <div class="row mb-3 bg-light p-3  bg-round rounded" id="filtros-reservas-row">
                                   
                                    <div class="col-md-3">
                                        <label class="form-label">Fecha (intervalo)</label>
                                        <div class="input-group">
                                            <input type="date" id="filtro-fecha-inicio" class="form-control" placeholder="Desde">
                                            <span class="input-group-text">a</span>
                                            <input type="date" id="filtro-fecha-fin" class="form-control" placeholder="Hasta">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label" for="filtro-horario">Horario</label>
                                        <select id="filtro-horario" class="form-select">
                                            <option value="">Todos</option>
                                            <!-- Opciones de horarios se llenan dinámicamente -->
                                        </select>
                                    </div>
                                    <div class="col-md-2 d-flex align-items-end gap-2">
                                        <label  class="form-label">&nbsp;</label>
                                        <button id="btn-limpiar-filtros" class="btn btn-outline-secondary btn-sm ms-2" type="button" title="Limpiar filtros">
                                            <i class="ti ti-broom"></i> Limpiar
                                        </button>
                                        <button id="btn-confirmar-seleccion" class="btn btn-success btn-sm ms-2" type="button" disabled title="Confirmar reservas seleccionadas">
                                            <i class="ti ti-check"></i> Registrar Ingreso
                                        </button>
                                        <button id="btn-registrar-salida" class="btn btn-warning btn-sm ms-2" type="button" disabled title="Registrar salida de reservas seleccionadas">
                                            <i class="ti ti-arrow-right"></i> Registrar Salida
                                        </button>
                                    </div>
                            </div>

                            <div class="table-responsive">
                                <table class="table card-table table-vcenter text-nowrap datatable">
                                    <thead>
                                        <tr>
                                            <th style="width:32px; text-align:center;"><input type="checkbox" id="select-all-reservas" title="Seleccionar todo"></th>
                                            <th>Código Único</th>
                                            <th>Ecoparque</th>
                                            <th>Persona</th>
                                            <th>Fecha</th>
                                            <th>Horario</th>
                                            <th>Cupos</th>
                                            <th>Estado</th>
                                            <th>Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody id="reservas-table-body">
                                        </tbody>
                                </table>
                            </div>
                            <div id="paginacion-links" class="mt-3"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- MODAL PARA CREAR/ --}}
    <div class="modal modal-blur fade" id="modal-reserva" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Crear Nueva Reserva</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="form-reserva" method="POST">
                    <div class="row">
                                                   
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="fecha-input">Fecha de Reserva</label>
                                <input type="date" class="form-control" id="fecha-input">
                                <small class="form-hint">Elige la fecha de tu visita.</small>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="horario-select">Horario de Ingreso</label>
                                <select id="horario-select" class="form-select"></select>
                                <small class="form-hint">Selecciona un horario disponible. Valide el aforo disponible.</small>
                            </div>                         
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="hora_ingreso-input">Hora de Ingreso (opcional)</label>
                                <input type="datetime-local" class="form-control" id="hora_ingreso-input">
                                <small class="form-hint">Registro opcional de la hora de entrada (si aplica).</small>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="hora_salida-input">Hora de Salida (opcional)</label>
                                <input type="datetime-local" class="form-control" id="hora_salida-input">
                                <small class="form-hint">Registro opcional de la hora de salida (si aplica).</small>
                            </div>                         
                                                      
                        </div>
                        
                        <hr>
                        
                        <h5>Datos de la Persona que Reserva</h5>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label" for="tipo-identificacion-select">Tipo de Identificación</label>
                                <select id="tipo-identificacion-select" class="form-select"></select>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label" for="numero-identificacion-input">Número de Identificación</label>                              
                                    <div class="input-group">
                                      <input type="text" class="form-control" id="numero-identificacion-input">
                                      <button class="btn btn-outline-secondary search-person-btn" id="btn-buscar-usuario" type="button">Buscar</button>
                                   </div>
                            </div>
                             <div class="col-md-4 mb-3">
                                <label class="form-label d-block">&nbsp;</label>
                                <div id="confirm_user" class="p-2 border rounded text-center" style="font-size: 12px">
                                    <small class="text-muted">Estado de la validación</small>
                                </div>
                            </div>
                            
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn me-auto" data-bs-dismiss="modal">Cerrar</button>
                    <button type="button" class="btn btn-primary" id="btn-guardar-reserva">Guardar Reserva</button>
                </div>
            </div>
        </div>
    </div>

     {{-- MODAL EDITAR RESERVA --}}
    <div class="modal modal-blur fade" id="modal-edit_reserva" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Editar  Reserva</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="form-reserva" method="POST">
                    <input type="hidden" id="reserva-id">
                    <div class="row">
                                                   
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="fecha-input-edit">Fecha de Reserva</label>
                                <input type="date" class="form-control" id="fecha-input-edit">
                                <small class="form-hint">Elige la fecha de tu visita.</small>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="horario-select-edit">Horario de Ingreso</label>
                                <select id="horario-select-edit" class="form-select"></select>
                                <small class="form-hint">Selecciona un horario disponible. Valide el aforo disponible.</small>
                            </div>                         
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="hora_ingreso-input-edit">Hora de Ingreso</label>
                                <input type="datetime-local" class="form-control" id="hora_ingreso-input-edit">
                                <small class="form-hint">Hora de ingreso registrada para esta reserva.</small>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="hora_salida-input-edit">Hora de Salida</label>
                                <input type="datetime-local" class="form-control" id="hora_salida-input-edit">
                                <small class="form-hint">Hora de salida registrada para esta reserva.</small>
                            </div>                         
                                                      
                        </div>
                        
                        <hr>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="estado-select-edit">Estado de la Reserva</label>
                                <select id="estado-select-edit" class="form-select">
                                    <option value="">Seleccione un Estado</option>
                                </select>
                                <small class="form-hint">Selecciona el estado de la reserva.</small>
                            </div>
                        </div>



                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn me-auto" data-bs-dismiss="modal">Cerrar</button>
                    <button type="button" class="btn btn-primary" id="btn-edit-reserva">Guardar Reserva</button>
                </div>
            </div>
        </div>
    </div>


    

<script>
    const API_URL = '/api/v1/ecoparques/reservas';
    const API_URL_w = '/api/v1/opendata';
    let PERSONA_ID = [];

    let currentPage = 1;

    function getToken() {
        return localStorage.getItem('authToken');
    }

    // Convierte una cadena datetime del servidor a formato aceptado por input[type=datetime-local]
    function formatToDatetimeLocal(dt) {
        if(!dt) return '';
        // Acepta formatos: 'YYYY-MM-DD HH:MM:SS' o ISO
        var d = new Date(dt);
        if(isNaN(d.getTime())) {
            // intentar reemplazar espacio por T
            dt = dt.replace(' ', 'T');
            d = new Date(dt);
            if(isNaN(d.getTime())) return '';
        }
        var pad = function(n){ return n<10? '0'+n : n; };
        var y = d.getFullYear();
        var m = pad(d.getMonth()+1);
        var day = pad(d.getDate());
        var hh = pad(d.getHours());
        var min = pad(d.getMinutes());
        return y + '-' + m + '-' + day + 'T' + hh + ':' + min;
    }

    // Hacer esta función global para que tanto fetchReservas (que asigna
    // handlers dinámicamente) como los handlers dentro de document.ready
    // puedan invocarla sin problemas de alcance (scope).
    function toggleConfirmButton() {
        const anyChecked = $('.reserva-select-checkbox:checked').length > 0;
        $('#btn-confirmar-seleccion').prop('disabled', !anyChecked);
        $('#btn-registrar-salida').prop('disabled', !anyChecked);
    }

    function fetchReservas(url = `${API_URL}/ver_reservas?page=${currentPage}`) {
        $('#reservas-table-body').empty().html('<tr><td colspan="8" class="text-center">Cargando...</td></tr>');
        const token = getToken();
        const valor_ecoparque = $('#ecoSelHor').val();

        if (!token) {
            Swal.fire('Error', 'No se encontró el token de autenticación.', 'error');
            return;
        }

        // Obtener el valor del campo de búsqueda y agregarlo a la URL si existe
        const busqueda = $('#buscar-input').val();
        if (busqueda) {
            url += `&buscar=${busqueda}`;
        }
        // Filtros adicionales
        const estados = $('#filtros-estados input[type=checkbox]:checked').map(function(){ return this.value; }).get();
        const fechaInicio = $('#filtro-fecha-inicio').val();
        const fechaFin = $('#filtro-fecha-fin').val();
        const horario = $('#filtro-horario').val();
        if (estados.length > 0) {
            estados.forEach(e => url += `&estados[]=${e}`);
        }
        if (fechaInicio) {
            url += `&fecha_inicio=${fechaInicio}`;
        }
        if (fechaFin) {
            url += `&fecha_fin=${fechaFin}`;
        }
        if (horario) {
            url += `&horario=${horario}`;
        }

        //console.log('ruta reservas from URL:', url);
        $.ajax({
            url: url,
            method: 'GET',
            data: {
                id_ecoparque: valor_ecoparque
            },
            headers: {
                'Authorization': 'Bearer ' + token
            },
            success: function(response) {
                $('#reservas-table-body').empty();
                        if (response.data && response.data.length > 0) {
                    response.data.forEach(reserva => {
                        const row = `
                            <tr>
                                <td class="text-center"><input type="checkbox" class="reserva-select-checkbox" data-id="${reserva.id}"></td>
                                <td>${reserva.codigo_unico_reserva}</td>
                                <td>${reserva.ecoparque ? reserva.ecoparque.name : 'N/A'}</td>
                                <td>${reserva.persona ? reserva.persona.nombre : 'N/A'}</td>
                                <td>${reserva.fecha}</td>
                                <td>${reserva.horario ? reserva.horario.horario : 'N/A'}</td>
                                <td>${reserva.cupos}</td>
                                <td>${reserva.estado_reserva.nombre}</td>
                                <td class="text-end">
                                    <div class="btn-list flex-nowrap">
                                        <a href="#" class="btn btn-icon btn-sm" 
                                            data-id="${reserva.id}"
                                            data-fecha="${reserva.fecha}"  
                                            data-id_estado_reserva="${reserva.id_estado_reserva}"   
                                            data-id_horario="${reserva.id_horario}"   
                                            data-action="edit">
                                            <i class="ti ti-edit"></i>
                                        </a>
                                        <a href="#" class="btn btn-icon btn-sm" 
                                            data-id="${reserva.id}" 
                                            data-action="view" title="Ver reserva">
                                            <i class="ti ti-eye"></i>
                                        </a>
                                        <a href="#" class="btn btn-icon btn-sm" data-id="${reserva.id}" data-action="delete">
                                            <i class="ti ti-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        `;
                        $('#reservas-table-body').append(row);
                    });
                    // After rendering rows, wire up checkbox events
                    $('#select-all-reservas').off('change').on('change', function() {
                        const checked = $(this).is(':checked');
                        $('.reserva-select-checkbox').prop('checked', checked);
                        toggleConfirmButton();
                    });

                    $(document).off('change', '.reserva-select-checkbox').on('change', '.reserva-select-checkbox', function() {
                        // If any checkbox is unchecked, uncheck the select-all
                        const total = $('.reserva-select-checkbox').length;
                        const checkedCount = $('.reserva-select-checkbox:checked').length;
                        $('#select-all-reservas').prop('checked', total > 0 && checkedCount === total);
                        toggleConfirmButton();
                    });
                } else {
                    $('#reservas-table-body').html('<tr><td colspan="8" class="text-center">No se encontraron reservas.</td></tr>');
                }

                renderPagination(response);
            },
            error: function(xhr) {
                const message = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : 'Error al cargar las reservas.';
                Swal.fire('Error1', message, 'error');
            }
        });
    }

    function renderPagination(response) {
        const paginacionDiv = $('#paginacion-links');
        paginacionDiv.empty();
        
        const ul = $('<ul>').addClass('pagination m-0 ms-auto');

        if (response.prev_page_url) {
            ul.append($('<li>').addClass('page-item').append($('<a>').addClass('page-link').attr('href', '#').html('&laquo;').on('click', function() {
                currentPage = response.current_page - 1;
                fetchReservas(response.prev_page_url);
            })));
        }

        for (let i = 1; i <= response.last_page; i++) {
            const li = $('<li>').addClass('page-item').toggleClass('active', i === response.current_page);
            li.append($('<a>').addClass('page-link').attr('href', '#').text(i).on('click', function() {
                currentPage = i;
                fetchReservas(`${API_URL}/ver_reservas?page=${i}`);
            }));
            ul.append(li);
        }

        if (response.next_page_url) {
            ul.append($('<li>').addClass('page-item').append($('<a>').addClass('page-link').attr('href', '#').html('&raquo;').on('click', function() {
                currentPage = response.current_page + 1;
                fetchReservas(response.next_page_url);
            })));
        }

        paginacionDiv.append($('<nav>').append(ul));
    }

    /* ___________________________________________________________________ */
    //          CREAR RESERVA
    /* ___________________________________________________________________ */

           //BOTON PARA CONFIRMAR RESERVA
        $('#btn-edit-reserva').on('click', function(event) {
            event.preventDefault(); 

            // 1. Deshabilitar el botón para evitar múltiples clics
            const $btn = $(this);
            $btn.prop('disabled', true).text('Guardando...');

            // 2. Recopilar todos los datos del formulario
            const reservaId = $('#reserva-id').val();
            const fecha = $('#fecha-input-edit').val();
            const horarioId = $('#horario-select-edit').val();
            const estadoReservaId = $('#estado-select-edit').val();

            // 3. Validar que la información esté completa
            if (!reservaId || !fecha || !horarioId) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Datos Incompletos',
                    text: 'Por favor, completa todos los campos requeridos.',
                    confirmButtonText: 'Aceptar'
                });
                $btn.prop('disabled', false).text('Guardar Reserva');
                return;
            }

            // 4. Crear el objeto de datos a enviar
            const data = {
                fecha: fecha,
                id_horario: horarioId,
                id_estado_reserva: estadoReservaId,
                hora_ingreso: $('#hora_ingreso-input-edit').val() || null,
                hora_salida: $('#hora_salida-input-edit').val() || null
            };

            // 5. Enviar la solicitud PUT usando AJAX
            $.ajax({
                url: `/api/v1/ecoparques/reservas/atualizar_reservas/${reservaId}`,
                method: 'PUT',
                headers: {
                    'Authorization': 'Bearer ' + getToken(),
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                },
                contentType: 'application/json',
                data: JSON.stringify(data),
                success: function(response) {
                    Swal.fire('Éxito', 'Reserva actualizada correctamente.', 'success');
                    $('#modal-edit_reserva').modal('hide');
                    fetchReservas();
                },
                error: function(xhr) {
                    const message = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : 'Error al actualizar la reserva.';
                    Swal.fire('Error', message, 'error');
                },
                complete: function() {
                    $btn.prop('disabled', false).text('Guardar Reserva');
                }
            });
        });

    /* ___________________________________________________________________ */
    //        VALIDAR QUE EL USUARIO EXISTA
    /* ___________________________________________________________________ */

         function validarPersonaPorCedula(tipoId, numeroId) {

             let personaEncontrada = null;
            // Validar que ambos campos tengan un valor
            if (!tipoId || !numeroId) {
                return;
            }
            
            
            const token = getToken();
            if (!token) {
                Swal.fire('Error', 'No se encontró el token de autenticación.', 'error');
                return;
            }

            // Muestra un mensaje de "cargando"
            Swal.fire({
                title: 'Validando persona...',
                text: 'Por favor, espere.',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            $.ajax({
                //$.get(`${API_URL_w}/buscar`, { tipo_identificacion_id: tipoId, numero_identificacion: numId })

                url: API_URL_w + '/buscar',
                method: 'GET',
                headers: {
                    'Authorization': 'Bearer ' + token,
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                },
                data: {
                    tipo_identificacion_id: tipoId,
                    numero_identificacion: numeroId
                },
                success: function(response) {
                    //console.log(response);
                    Swal.close();
                    
                    if (response.nombre) {
                        personaEncontrada=response;
                         PERSONA_ID.push(personaEncontrada);
                        Swal.fire({
                            icon: 'success',
                            title: '¡Persona encontrada!',
                            text: `Nombre: ${response.nombre}`
                        });                        
                    
                        $("#confirm_user").html('✅' + response.nombre);
                    } else {
                        Swal.fire({
                            icon: 'info',
                            title: 'Persona no encontrada',
                            text: 'Revisa los datos ingresados y intenta nuevamente.'
                        });
                        // Limpiar campos si la persona no existe                      
                        $("#confirm_user").html('');

                    }
                },
                error: function(xhr) {
                    Swal.close();
                    const message = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : 'Error al validar la persona.';
                    Swal.fire('Error', message, 'error');
                    // Limpiar campos en caso de error
                    $("#confirm_user").html('');
                }
            });
        }
    /* ___________________________________________________________________ */
    //   EVENTO CAMBIAR DE FECHA CARGA HORARIOS
    /* ___________________________________________________________________ */
       $('#fecha-input').on('change', function() {
                const fechac = $('#fecha-input').val();
                const valor_ecoparquec = $('#ecoSelHor').val();
                //const ecoparqueId = $('#ecoSelHor').val();
                if(valor_ecoparquec){
                    cargarSelectHorariosAforo(valor_ecoparquec,fechac);
                }
        });
    /* ___________________________________________________________________ */

        // Cargar la lista de ecoparques
        function cargarEcoparques() {
            $.ajax({
                url: '/api/v1/ecoparques',
                method: 'GET',
                headers: {
                    'Authorization': 'Bearer ' + getToken()
                },
                success: function(response) {
                    const select = $('#ecoparque-select');
                    select.empty().append('<option value="">Seleccione un ecoparque</option>');
                    response.data.forEach(ecoparque => {
                        select.append(`<option value="${ecoparque.id}">${ecoparque.name}</option>`);
                    });
                }
            });
        }

        

        function cargarSelectHorariosAforo(ecoparqueId, fecha, horarioSeleccionadoId = null, estado_SeleccionadoId = null) {
            const $selector_edit = $('#horario-select-edit');
            const $selector = $('#horario-select');            
            const $select_tipo_identificacion = $('#tipo-identificacion-select');
            const $select_estados_reservas = $('#estado-select-edit');

            $selector_edit.empty();
            $selector.empty();
            $select_tipo_identificacion.empty();
            $select_estados_reservas.empty();
            
            if (!ecoparqueId) {
                $selector.append('<option value="">Seleccione primero un Ecoparque</option>');
                $selector_edit.append('<option value="">Seleccione primero un Ecoparque</option>');
                $select_estados_reservas.append('<option value="">Seleccione primero un Ecoparque</option>');
                return; 
            }

            $.ajax({
                headers: { 'Accept': 'application/json', 'Authorization': 'Bearer ' + getToken() },
                url: `${API_URL_w}/horarios-aforo-disponibles?ecoparque_id=${ecoparqueId}&fecha=${fecha}`,
                type: 'GET',
                success: function(res) {
                if (res.disponibilidad.length > 0) {
                    $selector.append('<option value="">Seleccione un Horario</option>');
                    $selector_edit.append('<option value="">Seleccione un Horario</option>');                    

                    // Ensure selects are enabled when we have availability
                    $selector.prop('disabled', false);
                    $selector_edit.prop('disabled', false);

                    res.disponibilidad.forEach(item => {
                        // cupos may be returned under different keys; pick a sensible fallback
                        const cupos = item.cupos_disponibles ?? item.cupos ?? (item.aforo_total ? (item.aforo_total - (item.reservas_totales || 0)) : '');

                        // create two separate option elements (appending the same jQuery element to two parents moves it)
                        const option1 = $('<option>')
                            .val(item.horario_id)
                            .text(`${item.horario} (${cupos} cupos)`)
                            .attr('data-cupos', cupos)
                            .attr('data-horario', item.horario);

                        const option2 = option1.clone();

                        if (horarioSeleccionadoId && item.horario_id === horarioSeleccionadoId) {
                            option1.prop('selected', true);
                            option2.prop('selected', true);
                        }

                        $selector.append(option1);
                        $selector_edit.append(option2);
                    });                  



                } else {
                    $selector.append('<option value="">No hay horarios disponibles</option>').prop('disabled', true);
                    $selector_edit.append('<option value="">No hay horarios disponibles</option>').prop('disabled', true);
                 }
      
                if (res.tipos_identificacion.length > 0) {
                    $select_tipo_identificacion.append('<option value="">Seleccione un Tipo ID</option>');
                    res.tipos_identificacion.forEach(item => {
                    $select_tipo_identificacion.append(
                        $('<option>')
                        .val(item.id)
                        .text(`${item.nombre}`)
                    );
                    });
                } else {
                    $select_tipo_identificacion.append('<option value="">No hay Tipo ID</option>').prop('disabled', true);
                }


                    /* ------------------------------------------------------------------------- */
                    // Cargar estados de reservas   
                    /* ------------------------------------------------------------------------- */
                      if (res.estados_reserva.length > 0) {
                            $select_estados_reservas.append('<option value="">Seleccione un Estado</option>');
                            res.estados_reserva.forEach(item => {
                            const option = $('<option>')
                                .val(item.id)
                                .text(`${item.nombre} `)                           
                            if (estado_SeleccionadoId && item.id === estado_SeleccionadoId) {
                                option.prop('selected', true);
                            }
                            $select_estados_reservas.append(option);
                            });
                     } else {
                            $select_estados_reservas.append('<option value="">No hay estados disponibles</option>').prop('disabled', true);
                     }

                    /* ------------------------------------------------------------------------- */



    },
    error: function() {
      Swal.fire('Error', 'No se pudieron cargar los horarios para el selector.', 'error');
    }
  });
}

      $(document).on('click', '.search-person-btn', function() {
            const tipoId = $('#tipo-identificacion-select').val();
            const numeroId = $('#numero-identificacion-input').val();

            if (!tipoId) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Atención',
                    text: 'Debes seleccionar el Tipo de Identificación primero.',
                });
                $('#tipo-identificacion-select').focus(); // Da foco al select
                return;
            }

            validarPersonaPorCedula(tipoId, numeroId);
        });

    /* ___________________________________________________________________ */


    $(document).ready(function() {

        // Botón limpiar filtros
        $('#btn-limpiar-filtros').on('click', function() {
            // Limpiar checkboxes de estados
            $('#filtros-estados input[type=checkbox]').prop('checked', false);
            // Limpiar fechas
            $('#filtro-fecha-inicio').val('');
            $('#filtro-fecha-fin').val('');
            // Limpiar horario
            $('#filtro-horario').val('');
            // Aplicar filtros (recargar)
            fetchReservas();
        });

        // NOTE: toggleConfirmButton is defined globally above so dynamic
        // elements rendered by fetchReservas can call it without scope issues.

        // Acción de confirmar reservas seleccionadas
        $('#btn-confirmar-seleccion').on('click', function() {
            const selectedIds = $('.reserva-select-checkbox:checked').map(function() { return $(this).data('id'); }).get();
            if (selectedIds.length === 0) return;

            const token = getToken();
            if (!token) { Swal.fire('Error', 'No se encontró el token de autenticación.', 'error'); return; }

            Swal.fire({
                title: 'Confirmar reservas?',
                text: `Vas a confirmar ${selectedIds.length} reserva(s). ¿Continuar?`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Sí, confirmar',
                cancelButtonText: 'Cancelar'
            }).then(result => {
                if (!result.isConfirmed) return;

                $.ajax({
                    url: `${API_URL}/confirmar_grupo`,
                    method: 'POST',
                    headers: { 'Authorization': 'Bearer ' + token },
                    contentType: 'application/json',
                    data: JSON.stringify({ reservas: selectedIds }),
                    success: function(res) {
                        Swal.fire('Éxito', res.message || 'Reservas confirmadas.', 'success');
                        fetchReservas();
                    },
                    error: function(xhr) {
                        const msg = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : 'Error al confirmar reservas.';
                        Swal.fire('Error', msg, 'error');
                    }
                });
            });
        });

        // Acción de registrar salida para reservas seleccionadas
        $('#btn-registrar-salida').on('click', function() {
            const selectedIds = $('.reserva-select-checkbox:checked').map(function() { return $(this).data('id'); }).get();
            if (selectedIds.length === 0) return;

            const token = getToken();
            if (!token) { Swal.fire('Error', 'No se encontró el token de autenticación.', 'error'); return; }

            Swal.fire({
                title: 'Registrar salida?',
                text: `Vas a registrar la salida de ${selectedIds.length} reserva(s). ¿Continuar?`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Sí, registrar',
                cancelButtonText: 'Cancelar'
            }).then(result => {
                if (!result.isConfirmed) return;

                $.ajax({
                    url: `${API_URL}/registrar_salida`,
                    method: 'POST',
                    headers: { 'Authorization': 'Bearer ' + token },
                    contentType: 'application/json',
                    data: JSON.stringify({ reservas: selectedIds }),
                    success: function(res) {
                        Swal.fire('Éxito', res.message || 'Salidas registradas.', 'success');
                        fetchReservas();
                    },
                    error: function(xhr) {
                        const msg = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : 'Error al registrar salidas.';
                        Swal.fire('Error', msg, 'error');
                    }
                });
            });
        });

            cargarEcoparques_permiso();

                // Inicializar filtros dinámicos
                cargarEstadosReservaFiltro();
                cargarHorariosFiltro();

                // Evento para aplicar filtros al cambiar cualquier filtro
                $(document).on('change', '#filtros-estados input[type=checkbox], #filtro-fecha-inicio, #filtro-fecha-fin, #filtro-horario', function() {
                    currentPage = 1;
                    fetchReservas();
                });

                // Cargar dinámicamente los estados de reserva para los filtros
                function cargarEstadosReservaFiltro() {
                    $.ajax({
                        url: '/api/v1/catalogos/estados_reserva',
                        method: 'GET',
                        headers: { 'Authorization': 'Bearer ' + getToken() },
                        success: function(res) {
                            const $filtros = $('#filtros-estados');
                            $filtros.empty();
                            if (res.data && res.data.length > 0) {
                                res.data.forEach(item => {
                                    const id = 'filtro-estado-' + item.id;
                                    $filtros.append(`
                                        <div class="form-check form-check-inline mb-1 btn-sm">
                                            <input class="form-check-input" type="checkbox" value="${item.id}" id="${id}">
                                            <label class="form-check-label" for="${id}">${item.nombre}</label>
                                        </div>
                                    `);
                                });
                            } else {
                                $filtros.append('<span class="text-muted">No hay estados</span>');
                            }
                        },
                        error: function() {
                            $('#filtros-estados').html('<span class="text-danger">Error al cargar estados</span>');
                        }
                    });
                }

                // Cargar dinámicamente los horarios para el filtro
                function cargarHorariosFiltro() {
                    // Poblar horarios según ecoparque y fecha de inicio o fin
                    $('#ecoSelHor, #filtro-fecha-inicio, #filtro-fecha-fin').on('change', function() {
                        const ecoparqueId = $('#ecoSelHor').val();
                        // Usar fecha de inicio si existe, si no, usar fecha de fin
                        let fecha = $('#filtro-fecha-inicio').val();
                        if (!fecha) fecha = $('#filtro-fecha-fin').val();
                        const $select = $('#filtro-horario');
                        $select.empty().append('<option value="">Todos</option>');

                        if (!ecoparqueId) return;

                        $.ajax({
                            url: `/api/v1/catalogos/horarios/${ecoparqueId}`,
                            method: 'GET',
                            headers: { 'Authorization': 'Bearer ' + getToken() },
                            success: function(res) {
                                if (res.data && res.data.length > 0) {
                                    res.data.forEach(item => {
                                        //console.log(item.horario);
                                        $select.append(`<option value="${item.id}">${item.horario}</option>`);
                                    });
                                }
                            }
                        });
                    });
                }
        /* _____________________________________________________ */
          
        /* _____________________________________________________ */
        //  const API_URL = '/api/v1/ecoparques/reservas';
         function cargarEcoparques_permiso() {
                 const API_URL2 = '/api/v1';
                  $.ajax({
                    headers: { 'Accept': 'application/json', 'Authorization': 'Bearer ' + getToken() },
                      url: `${API_URL2}/ecoparques_por_permisos2`,
                      type: 'GET',
                      success: function(res) {
                          const $selector = $('#ecoSelHor');
                          $selector.empty();
                          
                          if (res.length > 0) {
                              $selector.append('<option value="">Seleccione un Ecoparque</option>');
                              res.forEach(item => {
                                  $selector.append(new Option(item.name, item.id));
                              });
                          } else {
                              $selector.append('<option value="">No tiene permisos para gestionar horarios</option>').prop('disabled', true);
                          }
                      },
                      error: function() {
                          Swal.fire('Error', 'No se pudo cargar la lista de ecoparques.', 'error');
                      }
                  });
         }


         //document.getElementById('ecoSelHor')?.addEventListener('change', cargarreservas);

             // Evento al cambiar el ecoparque o la fecha
            $('#ecoSelHor').on('change', function() {
                fetchReservas(); 
            });


           
        /* _____________________________________________________ */
             // Cargar ecoparques al abrir el modal
                $('#btn-crear').on('click', function(e) {
                    // Obtener el valor del select
                    const ecoparqueSeleccionado = $('#ecoSelHor').val();
                    // Comprobar si no hay un ecoparque seleccionado
                    
                    if (ecoparqueSeleccionado) {          
                         $('#modal-reserva').modal('show');          
                       
                    }
                    else {
                        // Mostrar una alerta al usuario
                        Swal.fire({
                            icon: 'warning',
                            title: 'Atención',
                            text: 'Debes seleccionar un Ecoparque para crear una reserva.'
                        });
                    }
                });


                $('#modal-reserva').on('hide.bs.modal', function (e) {
                    // Restablece el formulario a sus valores predeterminados
                    $(this).find('form')[0].reset();
                    
                    // Opcional: Limpiar campos adicionales no controlados por el reset()
                    $('#confirm_user').empty(); // Limpia el mensaje de validación
                    
                    // Habilitar los campos de entrada si estaban deshabilitados
                    $('#nombre-input').prop('disabled', false); 
                    $('#email-input').prop('disabled', false); 
                    $('#telefono-input').prop('disabled', false);
                    $('#numero-identificacion-input').prop('disabled', false);
                    $('#tipo-identificacion-select').prop('disabled', false);

                    // Opcional: Restablecer los selectores que se llenan dinámicamente
                    $('#horario-select').empty().append('<option value="">Seleccione un Horario</option>');
                });

            
             // Lógica de validación and envío del formulario
            $('#btn-guardar-reserva').on('click', function() {

                const data = {
                    id_ecoparque: $('#ecoparque-select').val(),
                    id_horario: $('#horario-select').val(),
                    fecha: $('#fecha-input').val(),
                    hora_ingreso: $('#hora_ingreso-input').val() || null,
                    hora_salida: $('#hora_salida-input').val() || null,
                    cupos: $('#cupos-input').val(),
                    nombre: $('#nombre-input').val(),
                    tipo_identificacion_id: $('#tipo-identificacion-select').val(),
                    numero_identificacion: $('#numero-identificacion-input').val(),
                    email: $('#email-input').val(),
                    numero_contacto: $('#telefono-input').val(),
                };

                // Validación simple
                if (!data.id_ecoparque || !data.id_horario || !data.fecha || !data.cupos || !data.nombre || !data.numero_identificacion) {
                    Swal.fire('Error', 'Por favor, complete todos los campos obligatorios.', 'error');
                    return;
                }
                
                $.ajax({
                    url: API_URL,
                    method: 'POST',
                    headers: {
                        'Authorization': 'Bearer ' + getToken()
                    },
                    data: data,
                    success: function(response) {
                        Swal.fire('Éxito', 'Reserva creada exitosamente.', 'success');
                        $('#modal-reserva').modal('hide');
                        // Opcional: Recargar la tabla de reservas
                    },
                    error: function(xhr) {
                        const message = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : 'Error al crear la reserva.';
                        Swal.fire('Error', message, 'error');
                    }
                });
            });
        /* _____________________________________________________ */

        // Evento para buscar al presionar el botón
        $('#btn-buscar').on('click', function() {
            currentPage = 1; // Reinicia la paginación al buscar
            fetchReservas();
        });

        // Evento para buscar al presionar Enter en el input
        $('#buscar-input').on('keypress', function(e) {
            if (e.which === 13) {
                e.preventDefault();
                $('#btn-buscar').click();
            }
        });

        // Evento para exportar a Excel
        $('#btn-excel').on('click', function() {
            const busqueda = $('#buscar-input').val();
            const ecoparqueId = $('#ecoSelHor').val();
            const estados = $('#filtros-estados input[type=checkbox]:checked').map(function(){ return this.value; }).get();
            const fechaInicio = $('#filtro-fecha-inicio').val();
            const fechaFin = $('#filtro-fecha-fin').val();
            const horario = $('#filtro-horario').val();
            let url = '/api/v1/ecoparques/reservas/reporte/excel';

            // Agregar parámetros de filtro a la URL
            const params = new URLSearchParams();
            if (busqueda) {
                params.append('buscar', busqueda);
            }
            if (ecoparqueId) {
                params.append('id_ecoparque', ecoparqueId);
            }
            if (estados.length > 0) {
                estados.forEach(e => params.append('estados[]', e));
            }
            if (fechaInicio) {
                params.append('fecha_inicio', fechaInicio);
            }
            if (fechaFin) {
                params.append('fecha_fin', fechaFin);
            }
            if (horario) {
                params.append('horario', horario);
            }

            url += `?${params.toString()}`;

            $.ajax({
                url: url,
                method: 'GET',
                headers: {
                    'Authorization': 'Bearer ' + getToken()
                },
                xhrFields: {
                    responseType: 'blob' 
                },
                success: function(blob, status, xhr) {
                    const contentDisposition = xhr.getResponseHeader('Content-Disposition');
                    const fileNameMatch = contentDisposition.match(/filename="(.+)"/);
                    const fileName = fileNameMatch ? fileNameMatch[1] : 'reporte_reservas.xlsx';
                    
                    const url = window.URL.createObjectURL(new Blob([blob]));
                    const a = document.createElement('a');
                    a.href = url;
                    a.download = fileName;
                    document.body.appendChild(a);
                    a.click();
                    document.body.removeChild(a);
                    window.URL.revokeObjectURL(url);
                    
                    Swal.fire('Éxito', 'El reporte se está descargando.', 'success');
                },
                error: function(xhr, status, error) {
                    Swal.fire('Error', 'No se pudo generar el reporte. Asegúrate de tener permisos.', 'error');
                }
            });
        });


        /* ---------------------------------------------------------------------------- */
        //    EDICION DE RESERVAS
        /* ---------------------------------------------------------------------------- */
            // Evento al hacer clic en el botón de editar
      


                 $(document).on('click', 'a[data-action="edit"]', function(e) {
                                const reservaId = $(this).data('id');
                                if (!reservaId) return;
                                // Cargar datos completos de la reserva y abrir el modal de edición
                                cargarDatosReserva(reservaId);
                        });


            // Función para cargar los datos de una reserva específica en el modal
           
            function cargarDatosReserva(reservaId) {

                        const token = getToken();
                        if (!token) {
                            Swal.fire('Error', 'No se encontró el token de autenticación.', 'error');
                            return;
                        }

                    Swal.fire({
                        title: 'Cargando datos...',
                        text: 'Por favor, espere.',
                        allowOutsideClick: false,
                        didOpen: () => {
                        Swal.showLoading();
                        }
                    });

                    $.ajax({
                        // Use the correct route defined in routes/api.php and routes/api_v1/reservas.php
                        // The route for viewing a single reservation is: GET /api/v1/ecoparques/reservas/{id}
                        url: `${API_URL}/${reservaId}`,
                        method: 'GET',
                        headers: {
                        'Authorization': 'Bearer ' + token
                        },
                        success: function(response) {
                        Swal.close();
                        // Support both response shapes:
                        // - { data: { ... } } (API wrapped)
                        // - { ... } (direct reservation object)
                        if (response && (response.data || response.id)) {
                            const reserva = response.data || response;
                            // Poblar modal de edición
                            $('#reserva-id').val(reserva.id);
                            $('#fecha-input-edit').val(reserva.fecha);
                            // Convertir y asignar horas (datetime-local expects YYYY-MM-DDTHH:MM)
                            $('#hora_ingreso-input-edit').val(formatToDatetimeLocal(reserva.hora_ingreso));
                            $('#hora_salida-input-edit').val(formatToDatetimeLocal(reserva.hora_salida));

                            // Cargar los horarios y seleccionar el correcto (esto también llenará el select de estados)
                            cargarSelectHorariosAforo(reserva.id_ecoparque, reserva.fecha, reserva.id_horario, reserva.id_estado_reserva);

                            // Llenar los datos de persona si vienen
                            if (reserva.persona) {
                                $('#tipo-identificacion-select').val(reserva.persona.tipo_identificacion_id);
                                $('#numero-identificacion-input').val(reserva.persona.numero_identificacion);
                                $('#confirm_user').html('✅' + reserva.persona.nombre);
                                PERSONA_ID = [reserva.persona.id];
                            }

                            // Estado (se intentará seleccionar luego cuando se carguen opciones)
                            // Mostrar modal de edición
                            $('#modal-edit_reserva').modal('show');
                        } else {
                            Swal.fire('Error', 'No se encontraron los datos de la reserva.', 'error');
                        }
                        },
                error: function(xhr) {
                Swal.close();
                const message = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : 'Error al cargar los datos de la reserva.';
                Swal.fire('Error', message, 'error');
                }
            });
           }

                      
        /* ---------------------------------------------------------------------------- */
       
    });
</script>

<!-- Modal para VER reserva (solo lectura, visual potente) -->
<div class="modal modal-blur fade" id="modal-view_reserva" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detalles de la Reserva</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row gy-2">
                    <div class="col-12 mb-2 d-flex justify-content-between align-items-center">
                        <div>
                            <h4 id="view_codigo" class="m-0"></h4>
                            <small id="view_created_at" class="text-muted"></small>
                        </div>
                        <div>
                            <span id="view_estado_badge" class="badge bg-success">Estado</span>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Ecoparque</label>
                        <div class="form-control-plaintext" id="view_ecoparque"></div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Fecha</label>
                        <div class="form-control-plaintext" id="view_fecha"></div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Horario</label>
                        <div class="form-control-plaintext" id="view_horario"></div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Cupos</label>
                        <div class="form-control-plaintext" id="view_cupos"></div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Hora de Ingreso</label>
                        <div class="form-control-plaintext" id="view_hora_ingreso"></div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Hora de Salida</label>
                        <div class="form-control-plaintext" id="view_hora_salida"></div>
                    </div>

                    <div class="col-12">
                        <hr>
                        <h6>Datos de la persona</h6>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Nombre</label>
                        <div class="form-control-plaintext" id="view_persona_nombre"></div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Identificación</label>
                        <div class="form-control-plaintext" id="view_persona_identificacion"></div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Email</label>
                        <div class="form-control-plaintext" id="view_persona_email"></div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Teléfono</label>
                        <div class="form-control-plaintext" id="view_persona_telefono"></div>
                    </div>

                    <div class="col-12 mt-3">
                        <label class="form-label">IP de Reserva</label>
                        <div class="form-control-plaintext" id="view_ip"></div>
                    </div>

                    <div class="col-12 mt-2 d-flex gap-2">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="view_switch_confirmada" disabled>
                            <label class="form-check-label" for="view_switch_confirmada">Confirmada</label>
                        </div>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="view_switch_cancelada" disabled>
                            <label class="form-check-label" for="view_switch_cancelada">Cancelada</label>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn me-auto" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

<script>
    // Handler for view action (eye icon)
    const estadosReservaCache = {}; // id -> nombre

    function ensureEstadosCache(token) {
        // If already has entries, resolve immediately
        if (Object.keys(estadosReservaCache).length > 0) return $.Deferred().resolve(estadosReservaCache).promise();
        return $.ajax({
            url: '/api/v1/catalogos/estados_reserva',
            method: 'GET',
            headers: { 'Authorization': 'Bearer ' + token },
        }).then(function(res) {
            if (res.data && Array.isArray(res.data)) {
                res.data.forEach(function(e){ estadosReservaCache[e.id] = e.nombre; });
            }
            return estadosReservaCache;
        }).fail(function(){ return estadosReservaCache; });
    }

    $(document).on('click', 'a[data-action="view"]', function(e) {
        e.preventDefault();
        const reservaId = $(this).data('id');
        if (!reservaId) return;

        const token = getToken();
        if (!token) {
            Swal.fire('Error', 'No se encontró el token de autenticación.', 'error');
            return;
        }

        Swal.fire({ title: 'Cargando reserva...', allowOutsideClick: false, didOpen: () => Swal.showLoading() });

        $.ajax({
            url: `${API_URL}/${reservaId}`,
            method: 'GET',
            headers: { 'Authorization': 'Bearer ' + token },
            success: function(response) {
                Swal.close();
                const reserva = response.data || response;

                $('#view_codigo').text(reserva.codigo_unico_reserva || ('#' + reserva.id));
                $('#view_created_at').text(reserva.created_at ? new Date(reserva.created_at).toLocaleString() : '');

                // Determine estado label: prefer relation, otherwise map by id via cached catalog
                function setEstadoLabel(nombre) {
                    $('#view_estado_badge').text(nombre || 'Sin estado');
                    $('#view_estado_badge').removeClass().addClass('badge ' + (reserva.id_estado_reserva == 1 ? 'bg-success' : (reserva.id_estado_reserva == 2 ? 'bg-warning' : (reserva.id_estado_reserva == 3 ? 'bg-danger' : 'bg-secondary'))));
                }

                if (reserva.estado_reserva && reserva.estado_reserva.nombre) {
                    setEstadoLabel(reserva.estado_reserva.nombre);
                } else if (reserva.id_estado_reserva) {
                    // Ensure catalog is loaded then set label
                    ensureEstadosCache(token).then(function(cache) {
                        const nombre = cache[reserva.id_estado_reserva] || 'Sin estado';
                        setEstadoLabel(nombre);
                    });
                } else {
                    setEstadoLabel('Sin estado');
                }

                $('#view_ecoparque').text(reserva.ecoparque ? reserva.ecoparque.name : '');
                $('#view_fecha').text(reserva.fecha || '');
                $('#view_horario').text(reserva.horario ? reserva.horario.horario : '');
                $('#view_cupos').text(reserva.cupos || '');
                $('#view_hora_ingreso').text(reserva.hora_ingreso ? new Date(reserva.hora_ingreso).toLocaleString() : '-');
                $('#view_hora_salida').text(reserva.hora_salida ? new Date(reserva.hora_salida).toLocaleString() : '-');

                if (reserva.persona) {
                    $('#view_persona_nombre').text(reserva.persona.nombre || '');
                    $('#view_persona_identificacion').text((reserva.persona.tipo_identificacion_id ? reserva.persona.tipo_identificacion_id + ' - ' : '') + (reserva.persona.numero_identificacion || ''));
                    $('#view_persona_email').text(reserva.persona.email || '-');
                    $('#view_persona_telefono').text(reserva.persona.numero_contacto || '-');
                } else {
                    $('#view_persona_nombre').text('-');
                    $('#view_persona_identificacion').text('-');
                    $('#view_persona_email').text('-');
                    $('#view_persona_telefono').text('-');
                }

                $('#view_ip').text(reserva.ip_adress || reserva.ip_address || '-');

                // Switches
                $('#view_switch_confirmada').prop('checked', reserva.id_estado_reserva == 2);
                $('#view_switch_cancelada').prop('checked', reserva.id_estado_reserva == 3);

                $('#modal-view_reserva').modal('show');
            },
            error: function(xhr) {
                Swal.close();
                const message = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : 'No se pudo cargar la reserva.';
                Swal.fire('Error', message, 'error');
            }
        });
    });
</script>
@endsection