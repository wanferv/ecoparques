<!-- MODAL: Editar Usuario -->
<div class="modal fade" id="modalEditarUsuario" tabindex="-1" aria-labelledby="modalEditarUsuarioLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form id="formEditarUsuario" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalEditarUsuarioLabel">Editar Usuario</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <input type="hidden" id="editUsuarioId">
        <div class="form-group">
          <label>Nombre</label>
          <input type="text" id="editUsuarioNombre" class="form-control" required>
        </div>
        <div class="form-group">
          <label>Email</label>
          <input type="email" id="editUsuarioEmail" class="form-control" required>
        </div>
        <div class="form-group">
          <label>Estado</label>
          <select id="editUsuarioEstado" class="form-control">
            <option value="activo">Activo</option>
            <option value="inactivo">Inactivo</option>
          </select>
        </div>
        <div class="form-group">
          <label>Roles</label>
          <select id="editUsuarioRoles" class="form-control select2" multiple></select>
        </div>
        <div class="form-group">
          <label>Permisos directos</label>
          <select id="editUsuarioPermisos" class="form-control select2" multiple></select>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
        <button type="submit" class="btn btn-primary">Guardar Cambios</button>
      </div>
    </form>
  </div>
</div>


<!-- MODAL: Editar Rol -->
<div class="modal fade" id="modalEditarRol" tabindex="-1" aria-labelledby="modalEditarRolLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form id="formEditarRol" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalEditarRolLabel">Editar Rol</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <input type="hidden" id="editRolId">
        <div class="form-group">
          <label>Nombre</label>
          <input type="text" id="editRolNombre" class="form-control" required>
        </div>
        <div class="form-group">
          <label>Permisos</label>
          <select id="editRolPermisos" class="form-control select2" multiple></select>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
        <button type="submit" class="btn btn-primary">Guardar Cambios</button>
      </div>
    </form>
  </div>
</div>


<!-- MODAL: Editar Permiso -->
<div class="modal fade" id="modalEditarPermiso" tabindex="-1" aria-labelledby="modalEditarPermisoLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form id="formEditarPermiso" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalEditarPermisoLabel">Editar Permiso</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <input type="hidden" id="editPermisoId">
        <div class="form-group">
          <label>Nombre</label>
          <input type="text" id="editPermisoNombre" class="form-control" required>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
        <button type="submit" class="btn btn-primary">Guardar Cambios</button>
      </div>
    </form>
  </div>
</div>


