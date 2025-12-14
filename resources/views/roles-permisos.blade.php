@extends('layouts.tabler')

@section('title', 'Gestión de Roles, Permisos y Asignaciones')



@section('content')
    <div class="card shadow rounded-xl">
        <div class="card-header pb-0">
            <ul class="nav nav-tabs card-header-tabs" id="tabRolesPermisos" role="tablist">
            
                <li class="nav-item" role="presentation">
                    <a class="nav-link active" id="usuarios-tab" data-bs-toggle="tab" href="#usuarios" role="tab">Usuarios</a>
                </li>
                <li class="nav-item" role="presentation">
                    <a class="nav-link " id="tab-roles" data-bs-toggle="tab" href="#panel-roles" role="tab" aria-controls="panel-roles" aria-selected="true">
                        <i class="ti ti-key"></i> Roles
                    </a>
                </li>
                <li class="nav-item" role="presentation">
                    <a class="nav-link" id="tab-permisos" data-bs-toggle="tab" href="#panel-permisos" role="tab" aria-controls="panel-permisos" aria-selected="false">
                        <i class="ti ti-shield-lock"></i> Permisos
                    </a>
                </li>
                <li class="nav-item" role="presentation">
                    <a class="nav-link" id="tab-asignaciones" data-bs-toggle="tab" href="#panel-asignaciones" role="tab" aria-controls="panel-asignaciones" aria-selected="false">
                        <i class="ti ti-users"></i> Asignaciones
                    </a>
                </li>
            </ul>
        </div>
        <div class="card-body">
            <div class="tab-content">

                <!-- TAB USUARIOS -->
                <div class="tab-pane fade show active" id="usuarios" role="tabpanel" aria-labelledby="usuarios-tab">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h3 class="card-title mb-0">Usuarios</h3>
                        <button class="btn btn-white mt-2" onclick="abrirModalUsuario()">
                            <i class="ti ti-user-plus"></i> Nuevo Usuario
                        </button>
                    </div>
                    <div class="mb-3">
                        <input
                            type="text"
                            id="searchUsuarios"
                            class="form-control"
                            placeholder="🔍 Buscar usuarios por nombre o email..."
                        >
                    </div>
                    <div class="table-responsive">
                        <table class="table" id="tablaUsuarios">
                            <thead>
                                <tr>
                                    <th>Nombre</th>
                                    <th>Email</th>
                                    <th>Estado</th>
                                    <th>Intentos</th>
                                    <th>Roles</th>
                                    <th>Permisos</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- JS llenará aquí -->
                            </tbody>
                        </table>
                        <div id="infoUsuarios" class="text-muted mb-2"></div>

                        <div id="paginacionUsuarios" class="d-flex justify-content-center mt-3"></div>
                    </div>
                </div>
                <!-- TAB ROLES -->
                <div class="tab-pane fade" id="panel-roles" role="tabpanel" aria-labelledby="tab-roles">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h3 class="card-title mb-0">Roles</h3>
                        <button class="btn btn-primary" onclick="abrirModalRol()">
                            <i class="ti ti-plus"></i> Nuevo Rol
                        </button>
                    </div>
                    <div id="alert-roles"></div>
                    <div class="table-responsive">
                        <table class="table" id="tablaRoles">
                            <thead>
                                <tr>
                                    <th>Rol</th>
                                    <th>Permisos</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- JS llena aquí -->
                            </tbody>
                        </table>
                    </div>
                    <div id="infoRoles" class="text-muted mb-2"></div>
                    <div id="paginacionRoles" class="d-flex justify-content-center"></div>
                </div>
                <!-- TAB PERMISOS -->
                <div class="tab-pane fade" id="panel-permisos" role="tabpanel" aria-labelledby="tab-permisos">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h3 class="card-title mb-0">Permisos</h3>
                        <button class="btn btn-primary" onclick="abrirModalPermiso()">
                            <i class="ti ti-plus"></i> Nuevo Permiso
                        </button>
                    </div>
                    <div id="alert-permisos"></div>
                    <div class="table-responsive">
                        <table class="table" id="tablaPermisos">
                            <thead>
                                <tr>
                                    <th>Permiso</th>
                                    <th>Roles asignados</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- JS llena aquí -->
                            </tbody>
                        </table>
                    </div>

                    <div id="infoPermisos" class="text-muted mb-2"></div>
                    <div id="paginacionPermisos" class="d-flex justify-content-center"></div>

                </div>
                <!-- TAB ASIGNACIONES -->
                <div class="tab-pane fade" id="panel-asignaciones" role="tabpanel" aria-labelledby="tab-asignaciones">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h3 class="card-title mb-0">Asignaciones</h3>
                    
                    </div>
                    <div id="alert-asignaciones"></div>
                    <div class="table-responsive">
                        <table class="table" id="tablaAsignaciones">
                            <thead>
                                <tr>
                                    <th>Usuario</th>
                                    <th>Roles</th>
                                    <th>Permisos directos</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- JS llena aquí -->
                            </tbody>
                        </table>
                    </div>
                    <div id="infoAsignaciones" class="text-muted mb-2"></div>
                    <div id="paginacionAsignaciones" class="d-flex justify-content-center"></div>
                </div>
            </div>
        </div>
    </div>

    @include('usuarios.modals')

@endsection

@section('js')
    <!-- Bootstrap 5 bundle (incluye Popper) 
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>-->

    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <!-- Tabler Icons CDN -->
    <link href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css" rel="stylesheet">
   
   <script>
    
     window.getToken = function() {
        // alert('sanctum_token:'+localStorage.getItem('sanctum_token'));
          return localStorage.getItem('sanctum_token');
      };


    $(function(){
        // Guardar y restaurar el tab activo
        let activeTab = localStorage.getItem('rolesPermisosTab') || '#panel-roles';
        $('.nav-tabs a[href="' + activeTab + '"]').tab('show');
        $('.nav-tabs a').on('shown.bs.tab', function (e) {
            let tabId = $(e.target).attr('href');
            localStorage.setItem('rolesPermisosTab', tabId);
        });


        let currentSearch = '';    // guarda el término actual
        let typingTimer;           // temporizador para debounce

        // 1) Manejador del input de búsqueda
        $('#searchUsuarios').on('input', function(){
            clearTimeout(typingTimer);
            const v = $(this).val().trim();
            typingTimer = setTimeout(() => {
            currentSearch = v;
            cargarUsuarios(1, currentSearch);
            }, 500);  // espera 500ms tras ultima tecla
        });

    


    function cargarUsuarios(page = 1, search = '') {
                        $.ajax({
                            url: `/api/users?page=${page}&search=${encodeURIComponent(search)}`,
                            headers: { 'Authorization': 'Bearer ' + getToken() },
                            success: function(res) {
                            const rows = (res.data || []).map(u => {
                                // Roles como array de nombres
                                const rolesArr = (u.roles || []).map(r => typeof r === 'string' ? r : r.name);
                                const rolesBadges = rolesArr
                                .map(name => `<span class="badge text-primary bg-btn-outline-muted me-1">${name}</span>`)
                                .join('');

                                // Permisos como array de nombres
                                const permsArr = (u.permissions || []).map(p => typeof p === 'string' ? p : p.name);
                                const permsData = permsArr.join(',');

                                // Elige color del icono según tenga o no permisos
                                const eyeColorClass = permsArr.length
                                ? 'text-primary'
                                : 'text-danger';

                                // No los mostramos todos en la celda, solo el icono
                                const eyeIcon = `
                                <i class="ti ti-eye ${eyeColorClass}"
                                    style="cursor:pointer; font-size:1.2rem;"
                                    data-permissions="${permsData}"
                                    onclick="verPermisos(this)"
                                    title="${permsArr.length ? 'Ver permisos' : 'Sin permisos asignados'}">
                                </i>`;

                                return `
                                <tr>
                                    <td>${u.name}</td>
                                    <td>${u.email}</td>
                                    <td>${u.estado}</td>
                                    <td>${u.intentos_fallidos ?? 0}</td>
                                    <td>${rolesBadges}</td>
                                    <td class="text-center">${eyeIcon}</td>
                                    <td>
                                    <button class="btn btn-sm  btn-primary" onclick="abrirModalEditarUsuario(${u.id})">
                                        <i class="ti ti-edit"></i>
                                    </button>
                                    <button class="btn btn-sm btn-danger" onclick="eliminarUsuario(${u.id})">
                                        <i class="ti ti-trash"></i>
                                    </button>

                                    <button  title=' Cambiar contraseña' class="btn btn-sm btn-primary" onclick="abrirModalCambiarClave(${u.id})">
                                        <i class="ti ti-key"></i>
                                    </button>

                                    <button title='Bloquear usuario'  class="btn btn-sm btn-primary" onclick="bloquearUsuario(${u.id})">
                                        <i class="ti ti-lock"></i>
                                    </button>

                                    </td>
                                </tr>
                                `;
                            }).join('');
                            $('#tablaUsuarios tbody').html(rows);

                    /* ---------------------------------------------------- */

                    // 2) Pinta el resumen “Mostrando X a Y de Z registros”
                        $('#infoUsuarios').text(
                            `Mostrando ${res.from} a ${res.to} de ${res.total} registros`
                        );
                    // 3) Generar la paginación
                        let pg = '';
                        // “‹ Anterior”
                        if (res.prev_page_url) {
                            pg += `<li class="page-item">
                                <a class="page-link" href="#" data-page="${res.current_page - 1}">‹</a>
                            </li>`;
                        } else {
                            pg += `<li class="page-item disabled"><span class="page-link">‹</span></li>`;
                        }
                        // Páginas numeradas
                        for (let i = 1; i <= res.last_page; i++) {
                            pg += `<li class="page-item ${i === res.current_page ? 'active' : ''}">
                                <a class="page-link" href="#" data-page="${i}">${i}</a>
                            </li>`;
                        }
                        // “Siguiente ›”
                        if (res.next_page_url) {
                            pg += `<li class="page-item">
                                <a class="page-link" href="#" data-page="${res.current_page + 1}">›</a>
                            </li>`;
                        } else {
                            pg += `<li class="page-item disabled"><span class="page-link">›</span></li>`;
                        }
                        $('#paginacionUsuarios').html(`<ul class="pagination">${pg}</ul>`);
                    
                    /* ---------------------------------------------------- */
                }
            });
        }

        // 3) Delegar clicks en los enlaces de paginación
        $('#paginacionUsuarios').on('click', 'a.page-link', function(e) {
            e.preventDefault();
            const page = $(this).data('page');
            if (page) cargarUsuarios(page);
        });

        /* window.abrirModalUsuario = function(){
            $.ajax({
                url: '/api/roles',
                headers: {'Authorization':'Bearer '+getToken()},
                success: function(roles){
                    let opciones = roles.map(r => `<option value="${typeof r === 'string' ? r : r.name}">${typeof r === 'string' ? r : r.name}</option>`).join('');
                    Swal.fire({
                        title: 'Crear usuario',
                        html: `
                            <input id="nombreUsuario" class="swal2-input" placeholder="Nombre">
                            <input id="emailUsuario" class="swal2-input" placeholder="Email">
                            <input id="passUsuario" class="swal2-input" type="password" placeholder="Contraseña (mínimo 8)">
                            <select id="rolesUsuario" class="swal2-input" multiple style="width:100%">${opciones}</select>
                        `,
                        showCancelButton: true,
                        didOpen: () => {
                            $('#rolesUsuario').select2({width:'100%',dropdownParent:$('.swal2-container')});
                        },
                        preConfirm: () => {
                            let nombre = $('#nombreUsuario').val();
                            let email = $('#emailUsuario').val();
                            let password = $('#passUsuario').val();
                            let roles = $('#rolesUsuario').val() || [];
                            if(!nombre || !email || !password) {
                                Swal.showValidationMessage('Todos los campos son obligatorios');
                                return false;
                            }
                            if(password.length < 8) {
                                Swal.showValidationMessage('La contraseña debe tener al menos 8 caracteres');
                                return false;
                            }
                            if(roles.length === 0) {
                                Swal.showValidationMessage('Debes asignar al menos un rol');
                                return false;
                            }
                            if(!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)){
                                Swal.showValidationMessage('Debes ingresar un correo electrónico válido');
                                return false;
                            }
                            return {nombre, email, password, roles};
                        }
                    }).then(result => {
                        if(result.isConfirmed && result.value){
                            $.ajax({
                                url: '/api/users',
                                method: 'POST',
                                headers: {'Authorization':'Bearer '+getToken()},
                                contentType: 'application/json',
                                data: JSON.stringify({
                                    name: result.value.nombre,
                                    email: result.value.email,
                                    password: result.value.password,
                                    estado: 'activo',
                                    roles: result.value.roles
                                }),
                                success: function(){
                                    cargarUsuarios();
                                    Swal.fire('¡Usuario creado!', '', 'success');
                                },
                                error: function(xhr){
                                    let mensaje = 'Error desconocido';
                                    if(xhr.responseJSON && xhr.responseJSON.errors){
                                        mensaje = Object.values(xhr.responseJSON.errors).join('<br>');
                                    } else if(xhr.responseJSON && xhr.responseJSON.message) {
                                        mensaje = xhr.responseJSON.message;
                                    }
                                    Swal.fire('Error', mensaje, 'error');
                                }
                            });
                        }
                    });
                }
            });
        }
    */

    window.abrirModalUsuario = function() {
            // … reset de formulario …
            $.ajax({
                url: '/api/roles?all=true',          // <— aquí
                headers: { 'Authorization': 'Bearer ' + getToken() },
                success: function(rolesArray) {
                // rolesArray es un array plano de roles
                const opciones = rolesArray
                    .map(r => `<option value="${r.name}">${r.name}</option>`)
                    .join('');
                $('#rolesUsuario').html(opciones)
                                    .select2({ width:'100%', dropdownParent: $('#modalCrearUsuario') });
                $('#modalCrearUsuario').modal('show');
                },
                error: function() {
                Swal.fire('Error', 'No se pudieron cargar los roles.', 'error');
                }
            });
    };



    $('#formCrearUsuario').submit(function(e) {
            e.preventDefault();
            $('#errorCrearUsuario').addClass('d-none').text('');

            // 1) Leer valores del formulario
            let nombre   = $('#nombreUsuario').val().trim();
            let email    = $('#emailUsuario').val().trim();
            let password = $('#passUsuario').val();
            let roles    = $('#rolesUsuario').val() || [];

            // 2) Validaciones básicas (inline)
            if (!nombre || !email || !password) {
                $('#errorCrearUsuario').removeClass('d-none').text('Todos los campos son obligatorios.');
                return;
            }
            if (password.length < 8) {
                $('#errorCrearUsuario').removeClass('d-none').text('La contraseña debe tener al menos 8 caracteres.');
                return;
            }
            if (roles.length === 0) {
                $('#errorCrearUsuario').removeClass('d-none').text('Debes asignar al menos un rol.');
                return;
            }
            if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
                $('#errorCrearUsuario').removeClass('d-none').text('Debes ingresar un correo electrónico válido.');
                return;
            }

            // 3) Confirmación antes de enviar
            Swal.fire({
                title: 'Crear usuario',
                text: '¿Estás seguro de que deseas crear este usuario?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Sí, crear',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (!result.isConfirmed) return;

                // 4) Envío AJAX
                $.ajax({
                url: '/api/users',
                method: 'POST',
                headers: { 'Authorization': 'Bearer ' + getToken() },
                contentType: 'application/json',
                data: JSON.stringify({
                    name: nombre,
                    email: email,
                    password: password,
                    estado: 'activo',
                    roles: roles
                })
                })
                .done(function() {
                $('#modalCrearUsuario').modal('hide');
                cargarUsuarios();
                Swal.fire({
                    icon: 'success',
                    title: '¡Usuario creado!',
                    timer: 1500,
                    showConfirmButton: false
                });
                })
                .fail(function(xhr) {
                let mensaje = 'Error al crear el usuario.';
                if (xhr.responseJSON?.errors) {
                    mensaje = Object.values(xhr.responseJSON.errors).join('\n');
                } else if (xhr.responseJSON?.message) {
                    mensaje = xhr.responseJSON.message;
                }
                // mostramos el error en inline y también con SweetAlert
                $('#errorCrearUsuario').removeClass('d-none').html(mensaje);
                Swal.fire({
                    icon: 'error',
                    title: 'No se pudo crear',
                    text: mensaje
                });
                });
            });
        });


        window.abrirModalEditarUsuario = function(id){
            $.ajax({
                url: `/api/users/${id}`,
                headers: {'Authorization':'Bearer '+getToken()},
                success: function(u){
                    $('#editUsuarioId').val(u.id);
                    $('#editUsuarioNombre').val(u.name);
                    $('#editUsuarioEmail').val(u.email);
                    $('#editUsuarioEstado').val(u.estado);

                    // Cargar roles y marcar los del usuario
                    $.ajax({
                        url: '/api/roles?all=true',
                        headers: {'Authorization':'Bearer '+getToken()},
                        success: function(roles){
                            let html = roles.map(r=>`<option value="${r.name}">${r.name}</option>`).join('');
                            $('#editUsuarioRoles').html(html).val(u.roles ? u.roles.map(x=>x.name) : []).trigger('change');
                        }
                    });

                    // Cargar permisos y marcar los DIRECTOS del usuario
                    $.ajax({
                        url: '/api/permissions?all=true',
                        headers: {'Authorization':'Bearer '+getToken()},
                        success: function(perms){
                            let html = perms.map(p=>`<option value="${p.name}">${p.name}</option>`).join('');
                            $('#editUsuarioPermisos').html(html).val((u.permissions || []).map(x=>x.name)).trigger('change');
                        }
                    });

                    $('#modalEditarUsuario').modal('show');
                    setTimeout(function(){
                        $('#editUsuarioRoles').select2({
                            width: '100%',
                            dropdownParent: $('#modalEditarUsuario')
                        });
                        $('#editUsuarioPermisos').select2({
                            width: '100%',
                            dropdownParent: $('#modalEditarUsuario')
                        });
                    }, 100);
                }
            });
        }


        window.eliminarUsuario = function(id){
            Swal.fire({
                title: '¿Eliminar usuario?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Sí, eliminar'
            }).then(result => {
                if(result.isConfirmed){
                    $.ajax({
                        url: `/api/users/${id}`,
                        method: 'DELETE',
                        headers: {'Authorization':'Bearer '+getToken()},
                        success: function(){
                            cargarUsuarios();
                            Swal.fire('¡Usuario eliminado!', '', 'success');
                        }
                    });
                }
            });
        }

    
        // Manejo del submit para el formulario de Editar Usuario
        $('#formEditarUsuario').submit(function(e) {
            e.preventDefault();

            // 1) Leer valores del formulario
            const id          = $('#editUsuarioId').val();
            const name        = $('#editUsuarioNombre').val().trim();
            const email       = $('#editUsuarioEmail').val().trim();
            const estado      = $('#editUsuarioEstado').val();
            const roles       = $('#editUsuarioRoles').val() || [];
            const permissions = $('#editUsuarioPermisos').val() || [];

            // 2) Validaciones básicas
            if (!name || !email) {
                return Swal.fire({
                icon: 'warning',
                title: 'Campos incompletos',
                text: 'El nombre y el email son obligatorios.'
                });
            }
            if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
                return Swal.fire({
                icon: 'error',
                title: 'Email inválido',
                text: 'Por favor ingresa un correo electrónico válido.'
                });
            }

            // 3) Confirmación antes de enviar
            Swal.fire({
                title: '¿Guardar cambios?',
                text: 'Se aplicarán los cambios al usuario.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Sí, guardar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (!result.isConfirmed) return;

                // 4) Petición AJAX para actualizar
                $.ajax({
                url: `/api/users/${id}`,
                method: 'PUT',
                headers: { 'Authorization': 'Bearer ' + getToken() },
                contentType: 'application/json',
                data: JSON.stringify({ name, email, estado, roles, permissions })
                })
                .done(function() {
                $('#modalEditarUsuario').modal('hide');
                cargarUsuarios();
                Swal.fire({
                    icon: 'success',
                    title: '¡Usuario actualizado!',
                    timer: 1500,
                    showConfirmButton: false
                });
                })
                .fail(function(xhr) {
                let msg = 'Error al actualizar el usuario.';
                if (xhr.responseJSON?.errors) {
                    msg = Object.values(xhr.responseJSON.errors).join('\n');
                } else if (xhr.responseJSON?.message) {
                    msg = xhr.responseJSON.message;
                }
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: msg
                });
                });
            });
            });


    /* ------------------------------------------------------------------ */

        window.abrirModalRol = function() {
                // limpia form
                $('#formCrearRol')[0].reset();
                $('#errorCrearRol').addClass('d-none').text('');
                // carga permisos para elegir
                $.ajax({
                url: '/api/permissions?all=true',
                headers: { 'Authorization': 'Bearer ' + getToken() },
                success: function(res) {
                    const perms = res.data || res;
                    $('#permisosRol').html(perms.map(p=>`<option value="${p.name}">${p.name}</option>`).join(''));
                    $('#permisosRol').select2({ width:'100%', dropdownParent: $('#modalCrearRol') });
                    $('#modalCrearRol').modal('show');
                }
                });
        };

    $('#formCrearRol').submit(function(e){
        e.preventDefault();
        const name = $('#nombreRol').val().trim();
        const perms = $('#permisosRol').val() || [];
        if (!name) {
        $('#errorCrearRol').removeClass('d-none').text('El nombre del rol es obligatorio.');
        return;
        }
        Swal.fire({
        title: 'Crear rol',
        text: `¿Confirmas crear el rol "${name}"?`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Sí, crear',
        cancelButtonText: 'Cancelar'
        }).then(result=>{
        if (!result.isConfirmed) return;
        $.ajax({
            url: '/api/roles',
            method: 'POST',
            headers: { 'Authorization': 'Bearer ' + getToken() },
            contentType: 'application/json',
            data: JSON.stringify({ name, permissions: perms })
        })
        .done(()=> {
            $('#modalCrearRol').modal('hide');
            cargarRoles();
            Swal.fire({ icon:'success', title:'¡Rol creado!', timer:1500, showConfirmButton:false });
        })
        .fail(xhr=>{
            let msg = xhr.responseJSON?.message || 'Error al crear rol.';
            $('#errorCrearRol').removeClass('d-none').text(msg);
            Swal.fire('Error', msg, 'error');
        });
        });
    });

    window.editarRol = function(id) {
        $('#formEditarRol')[0].reset();
        $('#errorEditarRol').addClass('d-none').text('');
        $.ajax({
        url: `/api/roles/${id}`,
        headers: { 'Authorization': 'Bearer ' + getToken() },
        success: function(r) {
            $('#editRolId').val(r.id);
            $('#editRolName').val(r.name);
            // cargar todos permisos y marcar los asignados
            $.ajax({
            url: '/api/permissions?all=true',
            headers: { 'Authorization': 'Bearer ' + getToken() },
            success: function(res) {
                const perms = res.data || res;
                $('#editPermisosRol').html(perms.map(p=>`<option value="${p.name}">${p.name}</option>`).join(''));
                $('#editPermisosRol').val(r.permissions.map(p=>p.name)).select2({ width:'100%', dropdownParent: $('#modalEditarRol') });
                $('#modalEditarRol').modal('show');
            }
            });
        }
        });
    };

    $('#formEditarRol').submit(function(e){
        e.preventDefault();
        const id   = $('#editRolId').val();
        const name = $('#editRolName').val().trim();
        const perms= $('#editPermisosRol').val() || [];
        if (!name) {
        $('#errorEditarRol').removeClass('d-none').text('El nombre del rol es obligatorio.');
        return;
        }
        Swal.fire({
        title: 'Guardar cambios',
        text: `¿Actualizar rol "${name}"?`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Sí, guardar',
        cancelButtonText: 'Cancelar'
        }).then(res=>{
        if (!res.isConfirmed) return;
        $.ajax({
            url: `/api/roles/${id}`,
            method: 'PUT',
            headers: { 'Authorization': 'Bearer ' + getToken() },
            contentType: 'application/json',
            data: JSON.stringify({ name, permissions: perms })
        })
        .done(()=> {
            $('#modalEditarRol').modal('hide');
            cargarRoles();
            Swal.fire({ icon:'success', title:'¡Rol actualizado!', timer:1500, showConfirmButton:false });
        })
        .fail(xhr=>{
            let msg = xhr.responseJSON?.message || 'Error al actualizar rol.';
            $('#errorEditarRol').removeClass('d-none').text(msg);
            Swal.fire('Error', msg, 'error');
        });
        });
    });

    window.eliminarRol = function(id) {
        Swal.fire({
        title: '¿Eliminar rol?',
        text: 'Esta acción es irreversible.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Sí, eliminar'
        }).then(res=>{
        if (!res.isConfirmed) return;
        $.ajax({
            url: `/api/roles/${id}`,
            method: 'DELETE',
            headers: { 'Authorization': 'Bearer ' + getToken() }
        })
        .done(()=>{
            cargarRoles();
            Swal.fire({ icon:'success', title:'Rol eliminado', timer:1500, showConfirmButton:false });
        })
        .fail(xhr=>{
            const msg = xhr.responseJSON?.message || 'Error al eliminar rol.';
            Swal.fire('Error', msg, 'error');
        });
        });
    };

    /* ------------------------------------------------------------------ */

            // -----------------------------------
            // 2) PERMISOS
            // -----------------------------------
        
            window.abrirModalPermiso = function() {
                $('#formCrearPermiso')[0].reset();
                $('#errorCrearPermiso').addClass('d-none').text('');
                $('#modalCrearPermiso').modal('show');
            };

            $('#formCrearPermiso').submit(function(e){
                e.preventDefault();
                const name = $('#nombrePermiso').val().trim();
                if (!name) {
                $('#errorCrearPermiso').removeClass('d-none').text('El nombre del permiso es obligatorio.');
                return;
                }
                Swal.fire({
                title: 'Crear permiso',
                text: `¿Confirmas crear el permiso "${name}"?`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Sí, crear'
                }).then(res=>{
                if (!res.isConfirmed) return;
                $.ajax({
                    url: '/api/permissions',
                    method: 'POST',
                    headers: { 'Authorization': 'Bearer ' + getToken() },
                    contentType: 'application/json',
                    data: JSON.stringify({ name })
                })
                .done(()=>{
                    $('#modalCrearPermiso').modal('hide');
                    cargarPermisos();
                    Swal.fire({ icon:'success', title:'¡Permiso creado!', timer:1500, showConfirmButton:false });
                })
                .fail(xhr=>{
                    let msg = xhr.responseJSON?.message || 'Error al crear permiso.';
                    $('#errorCrearPermiso').removeClass('d-none').text(msg);
                    Swal.fire('Error', msg, 'error');
                });
                });
            });


            window.editarPermiso = function(id) {
                $('#formEditarPermiso')[0].reset();
                $('#errorEditarPermiso').addClass('d-none').text('');
                $.ajax({
                url: `/api/permissions/${id}`,
                headers: { 'Authorization': 'Bearer ' + getToken() },
                success: function(p) {
                    $('#editPermisoId').val(p.id);
                    $('#editPermisoNombre').val(p.name);
                    $('#modalEditarPermiso').modal('show');
                }
                });
            };


            $('#formEditarPermiso').submit(function(e){
                e.preventDefault();
                const id   = $('#editPermisoId').val();
                const name = $('#editPermisoNombre').val().trim();
                if (!name) {
                $('#errorEditarPermiso').removeClass('d-none').text('El nombre del permiso es obligatorio.');
                return;
                }
                Swal.fire({
                title: 'Guardar cambios',
                text: `¿Actualizar permiso "${name}"?`,
                icon: 'question',
                showCancelButton: true
                }).then(res=>{
                if (!res.isConfirmed) return;
                $.ajax({
                    url: `/api/permissions/${id}`,
                    method: 'PUT',
                    headers: { 'Authorization': 'Bearer ' + getToken() },
                    contentType: 'application/json',
                    data: JSON.stringify({ name })
                })
                .done(()=>{
                    $('#modalEditarPermiso').modal('hide');
                    cargarPermisos();
                    Swal.fire({ icon:'success', title:'¡Permiso actualizado!', timer:1500, showConfirmButton:false });
                })
                .fail(xhr=>{
                    let msg = xhr.responseJSON?.message || 'Error al actualizar permiso.';
                    $('#errorEditarPermiso').removeClass('d-none').text(msg);
                    Swal.fire('Error', msg, 'error');
                });
                });
            });


            window.eliminarPermiso = function(id) {
                Swal.fire({
                title: '¿Eliminar permiso?',
                text: 'Esta acción es irreversible.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Sí, eliminar'
                }).then(res=>{
                if (!res.isConfirmed) return;
                $.ajax({
                    url: `/api/permissions/${id}`,
                    method: 'DELETE',
                    headers: { 'Authorization': 'Bearer ' + getToken() }
                })
                .done(()=>{
                    cargarPermisos();
                    Swal.fire({ icon:'success', title:'Permiso eliminado', timer:1500, showConfirmButton:false });
                })
                .fail(xhr=>{
                    const msg = xhr.responseJSON?.message || 'Error al eliminar permiso.';
                    Swal.fire('Error', msg, 'error');
                });
                });
            };
                                
    
    /* ------------------------------------------------------------------ */
        

        // Funciones para cada tab conectadas a API SOA
        function cargarRoles(page = 1){
            $.ajax({
                url: '/api/roles?page=' + page,  
                headers: { 'Authorization': 'Bearer ' + getToken() },
                success: function(data){
                    let roles = data.data || data;
                    let html = roles.map(r =>
                    `<tr>
                        <td class="text-primary" >${r.name}</td>
                        <td>${
                            (r.permissions || []).map(p =>
                                `<span class="badge   me-1">${typeof p === 'string' ? p : (p.name || '')}</span>`
                            ).join('')
                        }</td>
                        <td>
                        <button class="btn btn-primary btn-sm" onclick="editarRol(${r.id})"><i class="ti ti-edit"></i></button>
                        <button class="btn btn-primary btn-sm" onclick="eliminarRol(${r.id})"><i class="ti ti-trash"></i></button>
                        </td>
                    </tr>`
                    ).join('');
                    $('#tablaRoles tbody').html(html);

                    // 2) Resumen “Mostrando X a Y de Z roles”
                    $('#infoRoles').text(
                        `Mostrando ${data.from} a ${data.to} de ${data.total} roles`
                    );

                    // 3) Generar paginación Bootstrap
                    let pg = '';
                    // Anterior
                    if (data.prev_page_url) {
                        pg += `<li class="page-item">
                        <a class="page-link" href="#" data-page="${data.current_page-1}">‹</a>
                        </li>`;
                    } else {
                        pg += `<li class="page-item disabled"><span class="page-link">‹</span></li>`;
                    }
                    // Números
                    for (let i = 1; i <= data.last_page; i++) {
                        pg += `<li class="page-item ${i===data.current_page?'active':''}">
                        <a class="page-link" href="#" data-page="${i}">${i}</a>
                        </li>`;
                    }
                    // Siguiente
                    if (data.next_page_url) {
                        pg += `<li class="page-item">
                        <a class="page-link" href="#" data-page="${data.current_page+1}">›</a>
                        </li>`;
                    } else {
                        pg += `<li class="page-item disabled"><span class="page-link">›</span></li>`;
                    }
                    $('#paginacionRoles').html(`<ul class="pagination">${pg}</ul>`);
                }
            });
        }

        // Delegación de clicks en paginación de roles
        $('#paginacionRoles').on('click', 'a.page-link', function(e) {
            e.preventDefault();
            const page = $(this).data('page');
            if (page) cargarRoles(page);
        });

    
        function cargarPermisos(page = 1){
            $.ajax({
                url: '/api/permissions?page=' + page,
                headers: { 'Authorization': 'Bearer ' + getToken() },
                success: function(data){
                    let permisos = data.data || data;
                    let html = permisos.map(p =>
                    `<tr>
                        <td class="text-primary">${p.name}</td>
                        <td>${
                            (p.roles || []).map(r =>
                                `<span class="badge text-black   me-1">${typeof r === 'string' ? r : (r.name || '')}</span>`
                            ).join('')
                        }</td>
                        <td>
                        <button class="btn btn-primary btn-sm" onclick="editarPermiso(${p.id})"><i class="ti ti-edit"></i></button>
                        <button class="btn btn-danger btn-sm" onclick="eliminarPermiso(${p.id})"><i class="ti ti-trash"></i></button>
                        </td>
                    </tr>`
                    ).join('');
                    $('#tablaPermisos tbody').html(html);


                    // 2) Resumen (opcional)
                    $('#infoPermisos').text(`Mostrando ${data.from} a ${data.to} de ${data.total} permisos`);

                    // 3) Paginación (igual que en roles)
                    let pg = '';
                    if (data.prev_page_url) {
                        pg += `<li class="page-item">
                                <a class="page-link" href="#" data-page="${data.current_page-1}">‹</a>
                            </li>`;
                    } else {
                        pg += `<li class="page-item disabled"><span class="page-link">‹</span></li>`;
                    }
                    for (let i = 1; i <= data.last_page; i++) {
                        pg += `<li class="page-item ${i===data.current_page?'active':''}">
                                <a class="page-link" href="#" data-page="${i}">${i}</a>
                            </li>`;
                    }
                    if (data.next_page_url) {
                        pg += `<li class="page-item">
                                <a class="page-link" href="#" data-page="${data.current_page+1}">›</a>
                            </li>`;
                    } else {
                        pg += `<li class="page-item disabled"><span class="page-link">›</span></li>`;
                    }
                    $('#paginacionPermisos').html(`<ul class="pagination">${pg}</ul>`);
                }
            });
        }

        // Delegar clicks en paginación de permisos
        $('#paginacionPermisos').on('click', 'a.page-link', function(e) {
            e.preventDefault();
            const page = $(this).data('page');
            if (page) cargarPermisos(page);
        });


        // -----------------------------------
            // 3) ASIGNACIONES
            // -----------------------------------
            function cargarAsignaciones(page = 1) {
                $.ajax({
                url: `/api/users?page=${page}`,
                headers: { 'Authorization': 'Bearer ' + getToken() },
                success: function(res) {
                    const usuarios = res.data || [];
                    const html = usuarios.map(u => `
                    <tr>
                        <td>
                        ${u.name}<br>
                        <small class="text-muted">${u.email}</small>
                        </td>
                        <td>
                        ${(u.roles || [])
                            .map(r => `<span class="badge text-black  me-1">${r.name}</span>`)
                            .join('')}
                        </td>
                        <td>
                        ${(u.permissions || [])
                            .map(p => `<span class="badge text-black  me-1">${p.name}</span>`)
                            .join('')}
                        </td>
                        <td>
                        <button class="btn btn-sm btn-info" onclick="abrirModalAsignar(${u.id})">
                        <i class="ti ti-user-edit"></i>
                        </button>
                        </td>
                    </tr>
                    `).join('');
                    $('#tablaAsignaciones tbody').html(html);

                    // Resumen
                    $('#infoAsignaciones').text(
                    `Mostrando ${res.from} a ${res.to} de ${res.total} usuarios`
                    );

                    // Paginación
                    let pg = '';
                    if (res.prev_page_url) {
                    pg += `<li class="page-item">
                            <a class="page-link" href="#" data-page="${res.current_page-1}">‹</a>
                            </li>`;
                    } else {
                    pg += `<li class="page-item disabled"><span class="page-link">‹</span></li>`;
                    }
                    for (let i = 1; i <= res.last_page; i++) {
                    pg += `<li class="page-item ${i===res.current_page?'active':''}">
                            <a class="page-link" href="#" data-page="${i}">${i}</a>
                            </li>`;
                    }
                    if (res.next_page_url) {
                    pg += `<li class="page-item">
                            <a class="page-link" href="#" data-page="${res.current_page+1}">›</a>
                            </li>`;
                    } else {
                    pg += `<li class="page-item disabled"><span class="page-link">›</span></li>`;
                    }
                    $('#paginacionAsignaciones').html(`<ul class="pagination">${pg}</ul>`);
                }
                });
            }

            // Delegar clicks en paginación de asignaciones
            $('#paginacionAsignaciones').on('click', 'a.page-link', function(e){
                e.preventDefault();
                const page = $(this).data('page');
                if (page) cargarAsignaciones(page);
            });

            window.abrirModalAsignar = function(userId) {
                //console.log('Abrir modal asignar para usuario:', userId);
                // Reset formulario y errores
                $('#formAsignar').trigger('reset');
                $('#errorAsignar').addClass('d-none').text('');
                $('#asignarUserId').val(userId);

                // Cargar datos necesarios en paralelo url: '/api/permissions?all=true',
                $.when(
                $.ajax({ url: '/api/roles?all=true',       headers: {'Authorization':'Bearer '+getToken()} }),
                $.ajax({ url: '/api/permissions?all=true', headers: {'Authorization':'Bearer '+getToken()} }),
                $.ajax({ url: `/api/users/${userId}`, headers: {'Authorization':'Bearer '+getToken()} })
                ).done(function(rRoles, rPerms, rUser){
                const rolesList = rRoles[0].data || rRoles[0];
                const permsList = rPerms[0].data || rPerms[0];
                const user      = rUser[0];

                // Poblar select de roles
                $('#asignarRoles').html(
                    rolesList.map(r => `<option value="${r.name}">${r.name}</option>`).join('')
                ).val(user.roles.map(r => r.name));

                // Poblar select de permisos
                $('#asignarPermisos').html(
                    permsList.map(p => `<option value="${p.name}">${p.name}</option>`).join('')
                ).val(user.permissions.map(p => p.name));

                // Inicializar Select2
                $('#asignarRoles, #asignarPermisos').select2({
                    width: '100%',
                    dropdownParent: $('#modalAsignar')
                });

                // Mostrar modal
                $('#modalAsignar').modal('show');
                }).fail(function(){
                Swal.fire('Error', 'No se pudieron cargar datos para asignar.', 'error');
                });
            };


            $('#formAsignar').submit(function(e){
                e.preventDefault();
                const userId = $('#asignarUserId').val();
                const roles  = $('#asignarRoles').val() || [];
                const perms  = $('#asignarPermisos').val() || [];

                Swal.fire({
                title: 'Guardar asignaciones',
                text: '¿Confirmas asignar estos roles y permisos?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Sí, guardar',
                cancelButtonText: 'Cancelar'
                }).then(result => {
                if (!result.isConfirmed) return;

                // 1) Actualizar roles
                $.ajax({
                    url: `/api/users/${userId}/roles`,
                    method: 'POST',
                    headers: { 'Authorization': 'Bearer ' + getToken() },
                    contentType: 'application/json',
                    data: JSON.stringify({ roles })
                }).always(() => {
                    // 2) Actualizar permisos
                    $.ajax({
                    url: `/api/users/${userId}/permissions`,
                    method: 'POST',
                    headers: { 'Authorization': 'Bearer ' + getToken() },
                    contentType: 'application/json',
                    data: JSON.stringify({ permissions: perms })
                    })
                    .done(() => {
                    $('#modalAsignar').modal('hide');
                    cargarAsignaciones();
                    Swal.fire({ icon:'success', title:'Asignaciones guardadas', timer:1500, showConfirmButton:false });
                    })
                    .fail(xhr => {
                    const msg = xhr.responseJSON?.message || 'Error al guardar permisos.';
                    $('#errorAsignar').removeClass('d-none').text(msg);
                    Swal.fire('Error', msg, 'error');
                    });
                });
                });
            });
            
            
            /* ------------------------------------------------------------------ */




        cargarUsuarios();
        cargarRoles();
        cargarPermisos();
        cargarAsignaciones();
    

        window.verPermisos = function(iconElem) {
            // 1) Extraer permisos
            const perms = $(iconElem).data('permissions')
                                .toString()
                                .split(',')
                                .filter(p => p);

            // 2) Construir badges
            const html = perms.length
                ? perms.map(p => `<span class="badge text-white bg-info me-1">${p}</span>`).join('')
                : '<span class="text-muted">Sin permisos asignados</span>';

            // 3) Inyectar en el modal Tabler
            $('#modalAlertTitle').text('Permisos del usuario');
            $('#modalAlertText').html(html);
            // Opcional: ajustar color de la barra superior
            $('#modalAlert .modal-status').attr('class','modal-status bg-info');

            // 4) Mostrar modal con jQuery
            $('#modalAlert').modal('show');
        };


        /* -------------------------------------------------- */

            // 1) Abrir modal Cambiar Contraseña
            window.abrirModalCambiarClave = function(userId) {
                $('#formCambiarClave')[0].reset();
                $('#errorCambiarClave').addClass('d-none').text('');
                $('#cambiarClaveUserId').val(userId);
                $('#modalCambiarClave').modal('show');
            };

            // 2) Procesar formulario Cambiar Contraseña
            $('#formCambiarClave').submit(function(e) {
                e.preventDefault();
                const userId = $('#cambiarClaveUserId').val();
                const pass   = $('#nuevaClave').val();
                const confirm= $('#confirmClave').val();

                // Validaciones
                if (pass.length < 8) {
                $('#errorCambiarClave').removeClass('d-none').text('La contraseña debe tener al menos 8 caracteres.');
                return;
                }
                if (pass !== confirm) {
                $('#errorCambiarClave').removeClass('d-none').text('Las contraseñas no coinciden.');
                return;
                }

                // Confirmación
                Swal.fire({
                title: 'Cambiar contraseña?',
                text: 'Se actualizará la contraseña del usuario.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Sí, cambiar',
                cancelButtonText: 'Cancelar'
                }).then(result => {
                if (!result.isConfirmed) return;

                // AJAX PATCH al endpoint de actualización de usuario
                $.ajax({
                    url: `/api/users/${userId}`,
                    method: 'PUT',
                    headers: { 'Authorization': 'Bearer ' + getToken() },
                    contentType: 'application/json',
                    data: JSON.stringify({ password: pass })
                })
                .done(() => {
                    $('#modalCambiarClave').modal('hide');
                    Swal.fire({ icon:'success', title:'Contraseña actualizada', timer:1500, showConfirmButton:false });
                })
                .fail(xhr => {
                    let msg = xhr.responseJSON?.message || 'Error al cambiar la contraseña.';
                    $('#errorCambiarClave').removeClass('d-none').text(msg);
                    Swal.fire('Error', msg, 'error');
                });
                });
            });

            // 3) Bloquear usuario
            window.bloquearUsuario = function(userId) {
                Swal.fire({
                title: 'Bloquear usuario?',
                text: 'El usuario no podrá iniciar sesión hasta reactivar.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Bloquear',
                cancelButtonText: 'Cancelar'
                }).then(result => {
                if (!result.isConfirmed) return;

                // AJAX para actualizar estado a "bloqueado"
                $.ajax({
                    url: `/api/users/${userId}`,
                    method: 'PUT',
                    headers: { 'Authorization': 'Bearer ' + getToken() },
                    contentType: 'application/json',
                    data: JSON.stringify({ estado: 'bloqueado' })
                })
                .done(() => {
                    cargarUsuarios(); // refresca la tabla
                    Swal.fire({ icon:'success', title:'Usuario bloqueado', timer:1500, showConfirmButton:false });
                })
                .fail(xhr => {
                    const msg = xhr.responseJSON?.message || 'Error al bloquear usuario.';
                    Swal.fire('Error', msg, 'error');
                });
                });
            };
        /* -------------------------------------------------- */


    });
 </script>
@endsection
