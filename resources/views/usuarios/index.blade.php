@extends('layouts.tabler')

@section('title', 'Usuarios')

@section('content')
<div class="card shadow rounded-xl">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title mb-0">Usuarios</h3>
        <button class="btn btn-primary" onclick="abrirModalUsuario()">
            <i class="ti ti-user-plus me-1"></i> Nuevo Usuario
        </button>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table" id="tablaUsuarios">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Email</th>
                        <th>Roles</th>
                        <th>Permisos</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- JS llenará aquí -->
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal básico para crear/editar usuario -->
<div class="modal" id="modalUsuario" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="formUsuario">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalUsuarioTitle">Crear usuario</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="usuarioId">
                    <div class="mb-3">
                        <label class="form-label">Nombre</label>
                        <input id="usuarioNombre" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input id="usuarioEmail" class="form-control" required type="email">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Contraseña</label>
                        <input id="usuarioPassword" class="form-control" type="password">
                    </div>
                    <!-- Puedes agregar selección de roles y permisos aquí -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                    <button type="submit" class="btn btn-primary">Guardar</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('js')
<script>
   window.getToken = function() {
          return localStorage.getItem('sanctum_token');
      };
    
$(function(){
    // Helpers globales: getToken(), getUser(), getRoles(), getPermisos()
     
    cargarUsuarios();


    // Cargar usuarios
    function cargarUsuarios(){
        $.ajax({
            url: '/api/users',
            method: 'GET',
            headers: { 'Authorization': 'Bearer ' + getToken() },            
            success: function(data){
                let users = data.data || data; // Soporta paginación o no
                let html = users.map(u =>
                  `<tr>
                    <td>${u.name}</td>
                    <td>${u.email}</td>
                    <td>${
                        (u.roles || []).map(r =>
                            (typeof r === 'string')
                              ? `<span class="badge bg-primary text-white me-1">${r}</span>`
                              : (r.name ? `<span class="badge text-white bg-primary me-1">${r.name}</span>` : '')
                        ).join('')
                    }</td>
                    <td>${
                        (u.permissions || []).map(p =>
                            (typeof p === 'string')
                              ? `<span class="badge bg-info text-white me-1">${p}</span>`
                              : (p.name ? `<span class="badge text-white bg-info me-1">${p.name}</span>` : '')
                        ).join('')
                    }</td>
                    <td>${u.estado || ''}</td>
                    <td>
                      <button class="btn btn-info btn-sm" onclick="editarUsuario(${u.id})"><i class="ti ti-edit"></i></button>
                      <button class="btn btn-danger btn-sm" onclick="eliminarUsuario(${u.id})"><i class="ti ti-trash"></i></button>
                    </td>
                  </tr>`
                ).join('');
                $('#tablaUsuarios tbody').html(html);
            }
        });
    }

    // Modal nuevo usuario
    window.abrirModalUsuario = function(){
        $('#modalUsuarioTitle').text('Crear usuario');
        $('#usuarioId').val('');
        $('#usuarioNombre').val('');
        $('#usuarioEmail').val('');
        $('#usuarioPassword').val('');
        $('#modalUsuario').modal('show');
    };

    // Guardar usuario
    $('#formUsuario').submit(function(e){
        e.preventDefault();
        // POST o PUT a /api/users
        let isNew = !$('#usuarioId').val();
        let method = isNew ? 'POST' : 'PUT';
        let url = isNew ? '/api/users' : `/api/users/${$('#usuarioId').val()}`;
        $.ajax({
            url: url,
            method: method,
            headers: { 'Authorization': 'Bearer ' + getToken() },
            contentType: 'application/json',
            data: JSON.stringify({
                name: $('#usuarioNombre').val(),
                email: $('#usuarioEmail').val(),
                password: $('#usuarioPassword').val(),
                estado: 'activo',
                roles: [] // Agrega roles si tienes selección en el modal
            }),
            success: function(){
                $('#modalUsuario').modal('hide');
                cargarUsuarios();
            }
        });
    });

    // Eliminar usuario
    window.eliminarUsuario = function(id){
        if(confirm('¿Seguro de eliminar este usuario?')){
            $.ajax({
                url: `/api/users/${id}`,
                method: 'DELETE',
                headers: { 'Authorization': 'Bearer ' + getToken() },
                success: function(){
                    cargarUsuarios();
                }
            });
        }
    };

    // Editar usuario (a completar según tu lógica)
    window.editarUsuario = function(id){
        // Traer usuario por ID, llenar modal y permitir guardar cambios con PUT
        // Puedes implementar aquí según tu API
    };
});
</script>
@endsection
