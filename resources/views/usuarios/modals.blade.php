{{-- Modal Editar Usuario --}}
<div class="modal fade" id="modalEditarUsuario" tabindex="-1" aria-labelledby="modalEditarUsuarioLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form id="formEditarUsuario">
      <input type="hidden" id="editUsuarioId" name="id">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="modalEditarUsuarioLabel"><i class="ti ti-edit me-1"></i> Editar Usuario</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
        </div>
        <div class="modal-body">
          <div id="errorEditarUsuario" class="alert alert-danger d-none"></div>
          <div class="mb-3">
            <label for="editUsuarioNombre" class="form-label"><i class="ti ti-user me-1"></i> Nombre</label>
            <input type="text" class="form-control" id="editUsuarioNombre" name="name" required>
            <small class="form-text text-muted">Actualiza el nombre completo.</small>
          </div>
          <div class="mb-3">
            <label for="editUsuarioEmail" class="form-label"><i class="ti ti-mail me-1"></i> Email</label>
            <input type="email" class="form-control" id="editUsuarioEmail" name="email" required>
            <small class="form-text text-muted">Formato: usuario@dominio.com.</small>
          </div>
          <div class="mb-3">
            <label for="editUsuarioEstado" class="form-label"><i class="ti ti-toggle-left me-1"></i> Estado</label>
            <select class="form-control" id="editUsuarioEstado" name="estado" required>
              <option value="activo">Activo</option>
              <option value="inactivo">Inactivo</option>
            </select>
            <small class="form-text text-muted">Define si el usuario está activo o inactivo.</small>
          </div>
          <div class="mb-3">
            <label for="editUsuarioRoles" class="form-label"><i class="ti ti-shield-check me-1"></i> Roles</label>
            <select class="form-control" id="editUsuarioRoles" name="roles[]" multiple required></select>
            <small class="form-text text-muted">Selecciona roles actuales del usuario.</small>
          </div>
          <div class="mb-3">
            <label for="editUsuarioPermisos" class="form-label"><i class="ti ti-shield-lock me-1"></i> Permisos Directos</label>
            <select class="form-control" id="editUsuarioPermisos" name="permissions[]" multiple></select>
            <small class="form-text text-muted">Permisos asignados específicamente a este usuario.</small>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="ti ti-x me-1"></i> Cancelar</button>
          <button type="submit" class="btn btn-primary"><i class="ti ti-refresh me-1"></i> Guardar Cambios</button>
        </div>
      </div>
    </form>
  </div>
</div>


<!-- Modal Crear Usuario Tabler -->
<div class="modal" id="modalCrearUsuario" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="formCrearUsuario" autocomplete="off">
        <div class="modal-header">
          <h5 class="modal-title">Crear usuario</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" tabindex="-1"></button>
        </div>
        <div class="modal-body">
          <!-- NOMBRE -->
          <div class="mb-3">
            <label class="form-label">
              Nombre
              <span class="form-help" tabindex="0"
                data-bs-toggle="popover"
                data-bs-trigger="focus hover"
                data-bs-placement="top"
                data-bs-content="Ingresa el nombre completo del usuario tal como aparecerá en la plataforma.">
                <i class="ti ti-help-circle"></i>
              </span>
            </label>
            <div class="input-group input-group-flat">
              <span class="input-group-text"><i class="ti ti-user"></i></span>
              <input id="nombreUsuario" class="form-control" required placeholder="Nombre completo">
            </div>
          </div>
          <!-- EMAIL -->
          <div class="mb-3">
            <label class="form-label">
              Email
              <span class="form-help" tabindex="0"
                data-bs-toggle="popover"
                data-bs-trigger="focus hover"
                data-bs-placement="top"
                data-bs-content="Debe ser un correo válido institucional o personal.">
                <i class="ti ti-help-circle"></i>
              </span>
            </label>
            <div class="input-group input-group-flat">
              <span class="input-group-text"><i class="ti ti-mail"></i></span>
              <input id="emailUsuario" class="form-control" type="email" required placeholder="Correo electrónico">
            </div>
          </div>
          <!-- CONTRASEÑA -->
          <div class="mb-3">
            <label class="form-label">
              Contraseña
              <span class="form-help" tabindex="0"
                data-bs-toggle="popover"
                data-bs-trigger="focus hover"
                data-bs-placement="top"
                data-bs-content="Mínimo 8 caracteres, preferible incluir números y letras.">
                <i class="ti ti-help-circle"></i>
              </span>
            </label>
            <div class="input-group input-group-flat">
              <span class="input-group-text"><i class="ti ti-lock"></i></span>
              <input id="passUsuario" class="form-control" type="password" required minlength="8" placeholder="Contraseña">
            </div>
          </div>
          <!-- ROLES -->
          <div class="mb-3">
            <label class="form-label">
              Roles
              <span class="form-help" tabindex="0"
                data-bs-toggle="popover"
                data-bs-trigger="focus hover"
                data-bs-placement="top"
                data-bs-html="true"
                data-bs-content="Selecciona uno o más roles. <br>Un rol define qué puede hacer el usuario en el sistema.">
                <i class="ti ti-help-circle"></i>
              </span>
            </label>
            <div class="input-group input-group-flat">
              <span class="input-group-text"><i class="ti ti-users"></i></span>
              <select id="rolesUsuario" class="form-select" multiple required style="width:100%"></select>
            </div>
          </div>
          <div class="alert alert-danger d-none" id="errorCrearUsuario"></div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
          <button type="submit" class="btn btn-primary">Crear usuario</button>
        </div>
      </form>
    </div>
  </div>
</div>



{{-- Modal Crear Rol --}}
<div class="modal fade" id="modalCrearRol" tabindex="-1" aria-labelledby="modalCrearRolLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form id="formCrearRol">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="modalCrearRolLabel"><i class="ti ti-key me-1"></i> Crear Rol</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
        </div>
        <div class="modal-body">
          <div id="errorCrearRol" class="alert alert-danger d-none"></div>
          <div class="mb-3">
            <label for="nombreRol" class="form-label"><i class="ti ti-key me-1"></i> Nombre del Rol</label>
            <input type="text" class="form-control" id="nombreRol" name="name" required>
            <small class="form-text text-muted">Nombre único para identificar el rol.</small>
          </div>
          <div class="mb-3">
            <label for="permisosRol" class="form-label"><i class="ti ti-shield me-1"></i> Permisos</label>
            <select class="form-control" id="permisosRol" name="permissions[]" multiple></select>
            <small class="form-text text-muted">Elige permisos que pertenecen a este rol.</small>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="ti ti-x me-1"></i> Cancelar</button>
          <button type="submit" class="btn btn-primary"><i class="ti ti-check me-1"></i> Crear Rol</button>
        </div>
      </div>
    </form>
  </div>
</div>

{{-- Modal Editar Rol --}}
<div class="modal fade" id="modalEditarRol" tabindex="-1" aria-labelledby="modalEditarRolLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form id="formEditarRol">
      <input type="hidden" id="editRolId" name="id">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="modalEditarRolLabel"><i class="ti ti-edit me-1"></i> Editar Rol</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
        </div>
        <div class="modal-body">
          <div id="errorEditarRol" class="alert alert-danger d-none"></div>
          <div class="mb-3">
            <label for="editRolName" class="form-label"><i class="ti ti-key me-1"></i> Nombre del Rol</label>
            <input type="text" class="form-control" id="editRolName" name="name" required>
            <small class="form-text text-muted">Actualiza el nombre del rol.</small>
          </div>
          <div class="mb-3">
            <label for="editPermisosRol" class="form-label"><i class="ti ti-shield me-1"></i> Permisos</label>
            <select class="form-control" id="editPermisosRol" name="permissions[]" multiple></select>
            <small class="form-text text-muted">Modifica los permisos asignados a este rol.</small>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="ti ti-x me-1"></i> Cancelar</button>
          <button type="submit" class="btn btn-primary"><i class="ti ti-refresh me-1"></i> Guardar Cambios</button>
        </div>
      </div>
    </form>
  </div>
</div>


{{-- Modal Crear Permiso --}}
<div class="modal fade" id="modalCrearPermiso" tabindex="-1" aria-labelledby="modalCrearPermisoLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form id="formCrearPermiso">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="modalCrearPermisoLabel"><i class="ti ti-shield-lock me-1"></i> Crear Permiso</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
        </div>
        <div class="modal-body">
          <div id="errorCrearPermiso" class="alert alert-danger d-none"></div>
          <div class="mb-3">
            <label for="nombrePermiso" class="form-label"><i class="ti ti-shield-lock me-1"></i> Nombre del Permiso</label>
            <input type="text" class="form-control" id="nombrePermiso" name="name" required>
            <small class="form-text text-muted">Nombre único para identificar el permiso.</small>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="ti ti-x me-1"></i> Cancelar</button>
          <button type="submit" class="btn btn-primary"><i class="ti ti-check me-1"></i> Crear Permiso</button>
        </div>
      </div>
    </form>
  </div>
</div>

{{-- Modal Editar Permiso --}}
<div class="modal fade" id="modalEditarPermiso" tabindex="-1" aria-labelledby="modalEditarPermisoLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form id="formEditarPermiso">
      <input type="hidden" id="editPermisoId" name="id">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="modalEditarPermisoLabel"><i class="ti ti-edit me-1"></i> Editar Permiso</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
        </div>
        <div class="modal-body">
          <div id="errorEditarPermiso" class="alert alert-danger d-none"></div>
          <div class="mb-3">
            <label for="editPermisoNombre" class="form-label"><i class="ti ti-shield-lock me-1"></i> Nombre del Permiso</label>
            <input type="text" class="form-control" id="editPermisoNombre" name="name" required>
            <small class="form-text text-muted">Actualiza el nombre del permiso.</small>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="ti ti-x me-1"></i> Cancelar</button>
          <button type="submit" class="btn btn-primary"><i class="ti ti-refresh me-1"></i> Guardar Cambios</button>
        </div>
      </div>
    </form>
  </div>
</div>

{{-- Modal Asignar Roles/Permisos --}}
<div class="modal fade" id="modalAsignar" tabindex="-1" aria-labelledby="modalAsignarLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form id="formAsignar">
      <input type="hidden" id="asignarUserId" name="user_id">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="modalAsignarLabel"><i class="ti ti-user-check me-1"></i> Asignar Roles y Permisos</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
        </div>
        <div class="modal-body">
          <div id="errorAsignar" class="alert alert-danger d-none"></div>
          <div class="mb-3">
            <label for="asignarRoles" class="form-label"><i class="ti ti-shield-check me-1"></i> Roles</label>
            <select class="form-control" id="asignarRoles" name="roles[]" multiple required></select>
            <small class="form-text text-muted">Selecciona roles para el usuario.</small>
          </div>
          <div class="mb-3">
            <label for="asignarPermisos" class="form-label"><i class="ti ti-shield-lock me-1"></i> Permisos Directos</label>
            <select class="form-control" id="asignarPermisos" name="permissions[]" multiple></select>
            <small class="form-text text-muted">Selecciona permisos directos del usuario.</small>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="ti ti-x me-1"></i> Cancelar</button>
          <button type="submit" class="btn btn-primary"><i class="ti ti-check me-1"></i> Guardar Asignaciones</button>
        </div>
      </div>
    </form>
  </div>
</div>

{{--   Modal de alerta genérica  --}}
<div class="modal modal-sm fade" id="modalAlert" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-sm">
    <div class="modal-content">
      <button type="button" class="btn-close position-absolute end-0 mt-3 me-3"
              data-bs-dismiss="modal"></button>
      <div class="modal-status bg-info"></div>
      <div class="modal-body text-center py-4">
        <svg … class="icon mb-2 text-info icon-lg">…</svg>
        <h3 id="modalAlertTitle">Información</h3>
        <div id="modalAlertText" class="text-secondary">Texto por defecto</div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary w-100" data-bs-dismiss="modal">OK</button>
      </div>
    </div>
  </div>
</div>


{{-- Modal Cambiar Contraseña --}}
<div class="modal fade" id="modalCambiarClave" tabindex="-1" aria-labelledby="modalCambiarClaveLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form id="formCambiarClave">
      <input type="hidden" id="cambiarClaveUserId" name="user_id">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="modalCambiarClaveLabel"><i class="ti ti-key me-1"></i> Cambiar Contraseña</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
        </div>
        <div class="modal-body">
          <div id="errorCambiarClave" class="alert alert-danger d-none"></div>
          <div class="mb-3">
            <label for="nuevaClave" class="form-label"><i class="ti ti-lock me-1"></i> Nueva Contraseña</label>
            <input type="password" class="form-control" id="nuevaClave" name="password" required minlength="8">
            <small class="form-text text-muted">Mínimo 8 caracteres.</small>
          </div>
          <div class="mb-3">
            <label for="confirmClave" class="form-label"><i class="ti ti-lock me-1"></i> Confirmar Contraseña</label>
            <input type="password" class="form-control" id="confirmClave" required minlength="8">
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
            <i class="ti ti-x me-1"></i> Cancelar
          </button>
          <button type="submit" class="btn btn-primary">
            <i class="ti ti-refresh me-1"></i> Cambiar
          </button>
        </div>
      </div>
    </form>
  </div>
</div>




                  
