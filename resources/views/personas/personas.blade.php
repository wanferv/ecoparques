@extends('layouts.tabler')

@section('title', 'Gestión de Personas')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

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
                            <h3 class="card-title">Listado de Personas</h3>
                            <div class="card-actions">
                                <a href="#" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modal-persona" id="btn-crear">
                                    <i class="ti ti-user-plus"></i>
                                    Crear Persona
                                </a>
                                <button class="btn btn-success btn-sm" id="btn-excel">
                                    <i class="ti ti-file-spreadsheet"></i>
                                    Exportar a Excel
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            {{-- FILTROS --}}
                            <div class="row mb-3 g-2">
                               <div class="col-md-3">
                                    <div class="form-floating position-relative">
                                        <input type="text" id="buscar" class="form-control" placeholder="Buscar..." autocomplete="off">
                                        <label for="buscar">Buscar</label>
                                        <div class="input-icon-end">
                                            <i id="search-icon" class="ti ti-search" style="display: none;"></i>
                                            <i id="clear-icon" class="ti ti-x" style="display: none;"></i>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-floating">
                                        <select class="form-select" id="filtro-genero"></select>
                                        <label for="filtro-genero">Género</label>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-floating">
                                        <select class="form-select" id="filtro-pais"></select>
                                        <label for="filtro-pais">País</label>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-floating">
                                        <select class="form-select" id="filtro-ciudad"></select>
                                        <label for="filtro-ciudad">Ciudad</label>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-floating">
                                        <select class="form-select" id="filtro-ocupacion"></select>
                                        <label for="filtro-ocupacion">Ocupación</label>
                                    </div>
                                </div>
                            </div>
                            <div id="accessTableWrap" class="table-responsive">
                                <table class="table table-striped table-hover">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Nombre</th>
                                            <th>N° Identificación</th>
                                            <th>Género</th>
                                            <th>País Residencia</th>
                                            <th>Ciudad Residencia</th>
                                            <th>Ocupación</th>
                                            <th>Celular</th>
                                            <th>Email</th>
                                            <th>Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tabla-personas">
                                    </tbody>
                                </table>
                            </div>
                            <div id="paginacion" class="mt-4">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal modal-blur fade" id="modal-persona" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modal-title"></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                {{-- FORMULARIO --}}
                <form id="form-persona">
                    <div class="modal-body">
                        <input type="hidden" id="persona-id">

                        <h5 class="mb-3">Datos Personales 👤</h5>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control" id="nombre" name="nombre" placeholder="Nombre completo" required>
                                    <label for="nombre">Nombre*</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <select class="form-control" id="tipo_identificacion_id" name="tipo_identificacion_id" required></select>
                                    <label for="tipo_identificacion_id">Tipo de Identificación*</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control" id="numero_identificacion" name="numero_identificacion" placeholder="Número de identificación" required>
                                    <label for="numero_identificacion">N° Identificación*</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="date" class="form-control" id="fecha_nacimiento" name="fecha_nacimiento">
                                    <label for="fecha_nacimiento">Fecha de Nacimiento</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <select class="form-control" id="genero_id" name="genero_id" required></select>
                                    <label for="genero_id">Género*</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <select class="form-control" id="ocupacion_id" name="ocupacion_id" required></select>
                                    <label for="ocupacion_id">Ocupación*</label>
                                </div>
                            </div>
                        </div>

                        <hr class="my-4">

                        <h5 class="mb-3">Ubicación de Residencia 📍</h5>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <select class="form-control" id="pais_residencia_id" name="pais_residencia_id" required></select>
                                    <label for="pais_residencia_id">País de Residencia*</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <select class="form-control" id="id_ciudad_reside" name="id_ciudad_reside" required></select>
                                    <label for="id_ciudad_reside">Ciudad de Residencia</label>
                                </div>
                            </div>
                            {{-- <div class="col-md-6">
                                <div class="form-floating">
                                    <select class="form-control" id="id_comuna" name="id_comuna"></select>

                                    <label for="id_comuna">Comuna</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control" id="id_barrio" name="id_barrio" placeholder="Barrio">
                                    <label for="id_barrio">Barrio</label>
                                </div>
                            </div> --}}
                        </div>

                        <hr class="my-4">

                        <h5 class="mb-3">Datos de Contacto 📞</h5>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control" id="numero_contacto" name="numero_contacto" placeholder="Número de celular" required>
                                    <label for="numero_contacto">Celular*</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="email" class="form-control" id="email" name="email" placeholder="Correo electrónico" required>
                                    <label for="email">Email*</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary" id="btn-submit-form">Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const API_URL = '/api/personas';
        const API_URL_X = '/api/v1/catalogos';

        const modalPersona = new bootstrap.Modal(document.getElementById('modal-persona'));
        const formPersona = document.getElementById('form-persona');
        const tablaPersonas = $('#tabla-personas');
        const paginacionDiv = $('#paginacion');

        // Función para obtener el token de autenticación desde el localStorage
        const getToken = () => localStorage.getItem('sanctum_token');

        // Función auxiliar para poblar selects
        function poblarSelect(selectId, items, placeholder = 'Seleccione...') {
            const $select = $(`#${selectId}`);
            $select.empty();
            $select.append(`<option value="">${placeholder}</option>`);
            if (items) {
                items.forEach(item => {
                    const id = item.id || item.id_ciudad; // Manejar diferentes nombres de IDs
                    const nombre = item.nombre || item.nombre_ciudad; // Manejar diferentes nombres de etiquetas
                    $select.append(new Option(nombre, id));
                });
            }
        }

        // Función para cargar todos los catálogos estáticos para los filtros
        async function cargarCatalogosFiltros() {
            try {
                const [
                    generos,
                    paises,
                    ocupaciones
                ] = await Promise.all([
                    $.ajax({ url: `${API_URL_X}/generos`, headers: { 'Authorization': 'Bearer ' + getToken() } }),
                    $.ajax({ url: `${API_URL_X}/paises`, headers: { 'Authorization': 'Bearer ' + getToken() } }),
                    $.ajax({ url: `${API_URL_X}/ocupaciones`, headers: { 'Authorization': 'Bearer ' + getToken() } })
                ]);

                poblarSelect('filtro-genero', generos, 'Filtrar por Género');
                poblarSelect('filtro-pais', paises, 'Filtrar por País');
                poblarSelect('filtro-ocupacion', ocupaciones, 'Filtrar por Ocupación');
                // Inicialmente, el filtro de ciudad está vacío
                poblarSelect('filtro-ciudad', [], 'Filtrar por Ciudad');

            } catch (error) {
                console.error('Error al cargar catálogos de filtros:', error);
                Swal.fire('Error', 'No se pudieron cargar los filtros.', 'error');
            }
        }

        // Función para cargar ciudades dado un país para los filtros
        async function cargarCiudadesFiltro(paisId) {
            const $select = $('#filtro-ciudad');
            if (!paisId) {
                poblarSelect('filtro-ciudad', [], 'Filtrar por Ciudad');
                $select.prop('disabled', true);
                return;
            }
            try {
                const ciudades = await $.ajax({
                    url: `${API_URL_X}/paises/${paisId}/ciudades`,
                    headers: { 'Authorization': 'Bearer ' + getToken() }
                });
                poblarSelect('filtro-ciudad', ciudades, 'Filtrar por Ciudad');
                $select.prop('disabled', false);
            } catch (error) {
                console.error('Error al cargar ciudades para filtro:', error);
                $select.empty().append('<option value="">Error al cargar</option>');
            }
        }

        // Eventos de cambio para los selectores de filtro
        $('#filtro-genero, #filtro-ocupacion').on('change', function() {
            fetchPersonas();
        });

        $('#filtro-pais').on('change', function() {
            const paisId = $(this).val();
            cargarCiudadesFiltro(paisId); // Carga las ciudades para el filtro
            fetchPersonas();
        });

        $('#filtro-ciudad').on('change', function() {
            fetchPersonas();
        });


        // Función para cargar todos los catálogos estáticos para el formulario
        async function cargarCatalogosFormulario() {
            try {
                const [
                    tiposIdentificacion,
                    generos,
                    paises,
                    ocupaciones
                ] = await Promise.all([
                    $.ajax({ url: `${API_URL_X}/tipos-identificacion`, headers: { 'Authorization': 'Bearer ' + getToken() } }),
                    $.ajax({ url: `${API_URL_X}/generos`, headers: { 'Authorization': 'Bearer ' + getToken() } }),
                    $.ajax({ url: `${API_URL_X}/paises`, headers: { 'Authorization': 'Bearer ' + getToken() } }),
                    $.ajax({ url: `${API_URL_X}/ocupaciones`, headers: { 'Authorization': 'Bearer ' + getToken() } })
                ]);

                poblarSelect('tipo_identificacion_id', tiposIdentificacion, 'Seleccione un tipo');
                poblarSelect('genero_id', generos, 'Seleccione un género');
                poblarSelect('pais_residencia_id', paises, 'Seleccione un país');
                poblarSelect('ocupacion_id', ocupaciones, 'Seleccione una ocupación');


            } catch (error) {
                Swal.fire('Error', 'No se pudieron cargar los catálogos.', 'error');
            }
        }

        // Función para cargar ciudades dado un país en el formulario
        async function cargarCiudadesFormulario(paisId, selectedCiudadId = null) {
            const $select = $('#id_ciudad_reside');
            if (!paisId) {
                poblarSelect('id_ciudad_reside', [], 'Seleccione un país primero');
                $select.prop('disabled', true);
                return;
            }

            try {
                const ciudades = await $.ajax({
                    url: `${API_URL_X}/paises/${paisId}/ciudades`,
                    headers: { 'Authorization': 'Bearer ' + getToken() }
                });
                poblarSelect('id_ciudad_reside', ciudades, 'Seleccione una ciudad');
                $select.prop('disabled', false);

                if (selectedCiudadId) {
                    $(`#id_ciudad_reside`).val(selectedCiudadId);
                }

            } catch (error) {
                console.error('Error al cargar ciudades:', error);
                Swal.fire('Error', 'No se pudieron cargar las ciudades.', 'error');
            }
        }

        // Eventos
        $('#modal-persona').on('shown.bs.modal', function () {
            cargarCatalogosFormulario();
        });

        $('#pais_residencia_id').on('change', function() {
            const paisId = $(this).val();
            if (paisId) {
                cargarCiudadesFormulario(paisId);
            } else {
                poblarSelect('id_ciudad_reside', [], 'Seleccione un país primero');
                poblarSelect('id_comuna', [], 'Seleccione una ciudad primero');
            }
        });

        // Evento para abrir el modal de crear
        $('#btn-crear').on('click', function() {
            $('#modal-title').text('Crear Nueva Persona');
            formPersona.reset();
            $('#persona-id').val('');
        });

        // Evento para guardar o actualizar
        $('#form-persona').on('submit', function(e) {
            e.preventDefault();
            const id = $('#persona-id').val();
            const method = id ? 'PUT' : 'POST';
            const url = id ? `${API_URL}/${id}` : API_URL;

            const data = {
                nombre: $('#nombre').val(),
                tipo_identificacion_id: $('#tipo_identificacion_id').val(),
                numero_identificacion: $('#numero_identificacion').val(),
                fecha_nacimiento: $('#fecha_nacimiento').val(),
                genero_id: $('#genero_id').val(),
                pais_residencia_id: $('#pais_residencia_id').val(),
                id_ciudad_reside: $('#id_ciudad_reside').val(),
                id_comuna: $('#id_comuna').val(),
                id_barrio: $('#id_barrio').val(),
                numero_contacto: $('#numero_contacto').val(),
                email: $('#email').val(),
                ocupacion_id: $('#ocupacion_id').val(),
            };

            $.ajax({
                url: url,
                method: method,
                contentType: 'application/json',
                headers: { 'Authorization': 'Bearer ' + getToken() },
                data: JSON.stringify(data),
                success: function(response) {
                    Swal.fire('Éxito', 'Persona guardada correctamente.', 'success');
                    modalPersona.hide();
                    fetchPersonas();
                },
                error: function(xhr) {
                    const message = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : 'Error al guardar la persona.';
                    Swal.fire('Error', message, 'error');
                }
            });
        });

        // Evento para abrir el modal de editar
        tablaPersonas.on('click', '.btn-edit', async function() {
            const id = $(this).data('id');
            modalPersona.show();
            try {
                // Obtener los datos de la persona
                const persona = await $.ajax({
                    url: `${API_URL}/${id}`,
                    method: 'GET',
                    headers: { 'Authorization': 'Bearer ' + getToken() }
                });

                // Llenar los campos de texto
                $('#modal-title').text('Editar Persona');
                $('#persona-id').val(persona.id);
                $('#nombre').val(persona.nombre);
                $('#numero_identificacion').val(persona.numero_identificacion);
                $('#fecha_nacimiento').val(persona.fecha_nacimiento);
                $('#numero_contacto').val(persona.numero_contacto);
                $('#email').val(persona.email);
                $('#id_barrio').val(persona.id_barrio);

                // Cargar todos los selects principales de una vez
                const catalogos = await $.ajax({
                    url: `${API_URL_X}/todos`,
                    method: 'GET',
                    headers: { 'Authorization': 'Bearer ' + getToken() }
                });

                // Poblar y seleccionar los selects principales
                poblarSelect('tipo_identificacion_id', catalogos.tipos_identificacion, 'Tipo de Identificación');
                $('#tipo_identificacion_id').val(persona.tipo_identificacion_id);

                poblarSelect('genero_id', catalogos.generos, 'Género');
                $('#genero_id').val(persona.genero_id);

                poblarSelect('ocupacion_id', catalogos.ocupaciones, 'Ocupación');
                $('#ocupacion_id').val(persona.ocupacion_id);

                poblarSelect('pais_residencia_id', catalogos.paises, 'País de Residencia');
                $('#pais_residencia_id').val(persona.pais_residencia_id);


                // Cargar selects dependientes (ciudades y comunas)
                if (persona.pais_residencia_id) {
                    await cargarCiudadesFormulario(persona.pais_residencia_id, persona.id_ciudad_reside);
                }

            } catch (xhr) {
                const message = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : 'No se pudo obtener la información de la persona.';
                Swal.fire('Error', message, 'error');
            }
        });

        // Función para renderizar la tabla de personas
        function renderTable(data) {
            tablaPersonas.empty();
            if (data.length === 0) {
                tablaPersonas.append('<tr><td colspan="10" class="text-center">No se encontraron personas.</td></tr>');
                return;
            }

            data.forEach(persona => {
                const row = `
                    <tr>
                        <td>${persona.id}</td>
                        <td>${persona.nombre}</td>
                        <td>${persona.numero_identificacion}</td>
                        <td>${persona.genero ? persona.genero.nombre : 'N/A'}</td>
                        <td>${persona.pais_residencia ? persona.pais_residencia.nombre : 'N/A'}</td>
                        <td>${persona.ciudad_residencia ? persona.ciudad_residencia.nombre_ciudad : 'N/A'}</td>
                        <td>${persona.ocupacion ? persona.ocupacion.nombre : 'N/A'}</td>
                        <td>${persona.numero_contacto}</td>
                        <td>${persona.email}</td>
                        <td class="text-end">
                            <button class="btn btn-sm btn-info btn-edit" data-id="${persona.id}" title="Editar"><i class="ti ti-edit"></i></button>
                            <button class="btn btn-sm btn-danger btn-delete" data-id="${persona.id}" title="Eliminar"><i class="ti ti-trash"></i></button>
                        </td>
                    </tr>
                `;
                tablaPersonas.append(row);
            });
        }

        // Función para renderizar la paginación
        function renderPagination(links, apiParams) {
            paginacionDiv.empty();
            const ul = $('<ul>').addClass('pagination justify-content-center');

            links.forEach(link => {
                const li = $('<li>').addClass('page-item');
                if (link.url === null) {
                    li.addClass('disabled');
                }
                if (link.active) {
                    li.addClass('active');
                }
                const a = $('<a>').addClass('page-link').html(link.label);
                
                if (link.url !== null) {
                    a.attr('href', '#').on('click', (e) => {
                        e.preventDefault();
                        const nextUrl = new URL(link.url);
                        // Mantener los parámetros de los filtros en la URL de la paginación
                        Object.keys(apiParams).forEach(key => {
                            if (apiParams[key]) {
                                nextUrl.searchParams.set(key, apiParams[key]);
                            }
                        });
                        fetchPersonas(nextUrl.toString());
                    });
                }
                li.append(a);
                ul.append(li);
            });
            paginacionDiv.append(ul);
        }

        // Función principal para obtener y mostrar personas
        function fetchPersonas(url = API_URL) {
            const searchTerm = $('#buscar').val();
            const generoId = $('#filtro-genero').val();
            const paisId = $('#filtro-pais').val();
            const ciudadId = $('#filtro-ciudad').val();
            const ocupacionId = $('#filtro-ocupacion').val();

            // Parámetros a enviar a la API
            const apiParams = {};
            if (searchTerm) apiParams.buscar = searchTerm;
            if (generoId) apiParams.genero = generoId;
            if (paisId) apiParams.pais = paisId;
            if (ciudadId) apiParams.ciudad = ciudadId;
            if (ocupacionId) apiParams.ocupacion = ocupacionId;
            
            // Si la URL ya es una URL completa de paginación
            if (url.includes('page=')) {
                // Se usa la URL completa tal como la genera Laravel
            } else {
                // Se construye la URL para la búsqueda/filtrado inicial
                const apiUrl = new URL(url, window.location.origin);
                Object.keys(apiParams).forEach(key => {
                    apiUrl.searchParams.set(key, apiParams[key]);
                });
                url = apiUrl.toString();
            }

            $.ajax({
                url: url,
                method: 'GET',
                headers: { 'Authorization': 'Bearer ' + getToken() },
                success: function(response) {
                    renderTable(response.data);
                    renderPagination(response.links, apiParams); 
                },
                error: function(xhr) {
                     const message = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : 'Error al cargar las personas.';
                    Swal.fire('Error', message, 'error')                }
            });
        }

        // Evento de búsqueda en tiempo real
        let typingTimer;
        const doneTypingInterval = 500; // 0.5 segundos

        $('#buscar').on('keyup', function () {
            clearTimeout(typingTimer);
            typingTimer = setTimeout(() => {
                fetchPersonas(); // Al buscar, se reinicia la paginación
            }, doneTypingInterval);
        });

        // Evento para eliminar persona
        tablaPersonas.on('click', '.btn-delete', function() {
            const id = $(this).data('id');
            Swal.fire({
                title: '¿Estás seguro?',
                text: "¡No podrás revertir esto!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: `${API_URL}/${id}`,
                        method: 'DELETE',
                        headers: { 'Authorization': 'Bearer ' + getToken() },
                        success: function(response) {
                            Swal.fire('¡Eliminado!', response.message, 'success');
                            fetchPersonas();
                        },
                        error: function(xhr) {
                            const message = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : 'Error al eliminar la persona.';
                            Swal.fire('Error', message, 'error');
                        }
                    });
                }
            });
        });

        // Evento para exportar a Excel
       $('#btn-excel').on('click', function() {
            const searchTerm = $('#buscar').val(); // Obtiene el valor del campo de búsqueda
            let exportUrl = `${API_URL}/reporte/excel`;

            if (searchTerm) {
                exportUrl += `?buscar=${encodeURIComponent(searchTerm)}`;
            }
            
            $.ajax({
                url: exportUrl,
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
                    const fileName = fileNameMatch ? fileNameMatch[1] : 'reporte_personas.xlsx';
                    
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


        // Inicializar la carga de personas y catálogos al cargar la página
        cargarCatalogosFiltros();
        fetchPersonas();
    });
</script>
@endsection