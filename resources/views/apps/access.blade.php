@extends('layouts.tabler')
@section('title','Accesos de Aplicaciones')

@section('content')
<div class="container-xl">
  <div class="card">
    <div class="card-header">
      <div class="row g-2 w-100">
        <div class="col-md-6">
          <label class="form-label">Aplicación</label>
          <select id="selApp" class="form-select"></select>
        </div>
        {{-- <div class="col-md-6 d-flex align-items-end">
          <div id="msg" class="text-muted">Seleccione una aplicación para gestionar accesos.</div>
        </div> --}}
      </div>
    </div>
    <div class="card-body">
      <ul class="nav nav-tabs" data-bs-toggle="tabs">
        <li class="nav-item"><a href="#tab-roles" class="nav-link active" data-bs-toggle="tab">Roles</a></li>
        <li class="nav-item"><a href="#tab-users" class="nav-link" data-bs-toggle="tab">Usuarios</a></li>
      </ul>
      <div class="tab-content">
        <div class="tab-pane active show" id="tab-roles">
          <div class="my-3">
            <button id="btnAddRole" class="btn btn-primary btn-sm"><i class="ti ti-plus"></i> Agregar rol</button>
          </div>
          <div class="table-responsive">
            <table class="table" id="tblRoles">
              <thead><tr><th>Rol</th><th>Scopes</th><th class="w-1"></th></tr></thead>
              <tbody></tbody>
            </table>
          </div>
        </div>
        <div class="tab-pane" id="tab-users">
          <div class="my-3">
            <button id="btnAddUser" class="btn btn-primary btn-sm"><i class="ti ti-plus"></i> Agregar usuario</button>
          </div>
          <div class="table-responsive">
            <table class="table" id="tblUsers">
              <thead><tr><th>Usuario</th><th>Permitido</th><th>Scopes</th><th>Expira</th><th class="w-1"></th></tr></thead>
              <tbody></tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

{{-- Modales --}}
<div class="modal fade" id="mdlRole" tabindex="-1"><div class="modal-dialog"><div class="modal-content">
  <div class="modal-header"><h5 class="modal-title">Asignar rol a app</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
  <div class="modal-body">
    <div id="errRole" class="alert alert-danger d-none"></div>
    <form id="frmRole">
      <input type="hidden" name="id">
      <div class="mb-3">
        <label class="form-label">Rol</label>
        <select name="role_id" class="form-select" required></select>
      </div>
      <div class="mb-3">
        <label class="form-label">Scopes (JSON)</label>
        <textarea name="scopes" class="form-control" placeholder='["read","write"]'></textarea>
      </div>
    </form>
  </div>
  <div class="modal-footer">
    <button class="btn btn-link" data-bs-dismiss="modal">Cancelar</button>
    <button id="btnSaveRole" class="btn btn-primary">Guardar</button>
  </div>
</div></div></div>

<div class="modal fade" id="mdlUser" tabindex="-1"><div class="modal-dialog"><div class="modal-content">
  <div class="modal-header"><h5 class="modal-title">Asignar usuario a app</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
  <div class="modal-body">
    <div id="errUser" class="alert alert-danger d-none"></div>
    <form id="frmUser">
      <input type="hidden" name="id">
      <div class="mb-3">
        <label class="form-label">Usuario</label>
        <select name="user_id" class="form-select" required></select>
      </div>
      <div class="mb-3">
        <label class="form-label">Permitido</label>
        <select name="allowed" class="form-select">
          <option value="1">Sí</option>
          <option value="0">No</option>
        </select>
      </div>
      <div class="mb-3">
        <label class="form-label">Scopes (JSON)</label>
        <textarea name="scopes" class="form-control" placeholder='["read"]'></textarea>
      </div>
      <div class="mb-3">
        <label class="form-label">Atributos extra (JSON)</label>
        <textarea name="attrs" class="form-control" placeholder='{"dept":"TI"}'></textarea>
      </div>
      <div class="mb-3">
        <label class="form-label">Expira</label>
        <input type="datetime-local" name="expires_at" class="form-control">
      </div>
    </form>
  </div>
  <div class="modal-footer">
    <button class="btn btn-link" data-bs-dismiss="modal">Cancelar</button>
    <button id="btnSaveUser" class="btn btn-primary">Guardar</button>
  </div>
</div></div></div>
@endsection

@section('js')
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script>
            $(function(){
            if(!window.bootstrap){ console.error('Bootstrap no cargado'); return; }
            
            const token = localStorage.getItem('sanctum_token'); 
           // alert(token);
            if(!token){ 
              location.href='/apilogin76'; return; 
            }

            $.ajaxSetup({
                headers:{'Accept':'application/json','Authorization':'Bearer '+token}
            });

            const mdlRole = bootstrap.Modal.getOrCreateInstance('#mdlRole');
            const mdlUser = bootstrap.Modal.getOrCreateInstance('#mdlUser');

            // Helpers
            const toJSONorNull = v => {
                const t=(v||'').trim(); if(!t) return null;
                try{ return JSON.parse(t);}catch{return '__INVALID__';}
            };
            const showErr = ($el,msg)=> $el.removeClass('d-none').text(msg||'Error');

            // Carga apps para selector superior
            function loadApps(){
                // Reutiliza tu endpoint de apps
                return $.get('/api/apps',{ per_page:999 }).then(res=>{
                    //console.log('Apps cargadas:', res);
                const data = res.data || res;
                $('#selApp').html('<option value="">Seleccione…</option>'+ (data||[]).map(a=>`<option value="${a.id}">${a.nombre}</option>`));
                });
            }

            // Cargar roles disponibles (Spatie) para modal
            function loadRolesSelect(){
                return $.get('/api/roles', { per_page:999 }).then(res=>{
                const data = res.data || res;
                $('#frmRole [name="role_id"]').html('<option value="">Seleccione…</option>'+ (data||[]).map(r=>`<option value="${r.id}">${r.name}</option>`));
                }).catch(()=>$('#frmRole [name="role_id"]').html('<option value="">Cargar roles falló</option>'));
            }

            // Cargar usuarios disponibles para modal
            function loadUsersSelect(){
                return $.get('/api/users', { per_page:999, only_active:1 }).then(res=>{
                const data = res.data || res;
                $('#frmUser [name="user_id"]').html('<option value="">Seleccione…</option>'+ (data||[]).map(u=>`<option value="${u.id}">${u.name} — ${u.email}</option>`));
                }).catch(()=>$('#frmUser [name="user_id"]').html('<option value="">Cargar usuarios falló</option>'));
            }

            // Tabla roles
            function loadAppRoles(app_id){
                return $.get('/api/app-access/roles',{ app_id }).then(rows=>{
                const $tb = $('#tblRoles tbody').empty();
                (rows||[]).forEach(r=>{
                    $tb.append(`<tr>
                    <td>${r.role_name}</td>
                    <td><code>${r.scopes ? JSON.stringify(r.scopes) : ''}</code></td>
                    <td class="text-end">
                        <button class="btn btn-sm btn-warning" data-edit-role="${r.id}"><i class="ti ti-edit"></i></button>
                        <button class="btn btn-sm btn-danger"  data-del-role="${r.id}"><i class="ti ti-trash"></i></button>
                    </td>
                    </tr>`);
                });
                });
            }

            // Tabla usuarios
            function loadAppUsers(app_id){
                return $.get('/api/app-access/users',{ app_id }).then(rows=>{
                const $tb = $('#tblUsers tbody').empty();
                (rows||[]).forEach(r=>{
                    $tb.append(`<tr>
                    <td>${r.user_name} <small class="text-muted">${r.user_email??''}</small></td>
                    <td>${r.allowed ? 'Sí':'No'}</td>
                    <td><code>${r.scopes ? JSON.stringify(r.scopes):''}</code></td>
                    <td>${r.expires_at ?? ''}</td>
                    <td class="text-end">
                        <button class="btn btn-sm btn-warning" data-edit-user="${r.id}"><i class="ti ti-edit"></i></button>
                        <button class="btn btn-sm btn-danger"  data-del-user="${r.id}"><i class="ti ti-trash"></i></button>
                    </td>
                    </tr>`);
                });
                });
            }

            // Al elegir app
            $('#selApp').on('change', function(){
                const app_id = $(this).val();
                if(!app_id) return;
                $('#msg').text('Cargando accesos…');
                $.when(loadAppRoles(app_id), loadAppUsers(app_id)).then(()=>$('#msg').text(''));
            });

            // Add Role
            $('#btnAddRole').on('click', async ()=>{
                const app_id = $('#selApp').val(); if(!app_id){ alert('Seleccione la aplicación'); return; }
                $('#errRole').addClass('d-none').text('');
                $('#frmRole')[0].reset();
                $('#frmRole [name="id"]').val('');
                await loadRolesSelect();
                mdlRole.show();
            });

            // Save Role
            $('#btnSaveRole').on('click', ()=>{
                $('#errRole').addClass('d-none').text('');
                const app_id = $('#selApp').val();
                const id     = $('#frmRole [name="id"]').val();
                const role_id= $('#frmRole [name="role_id"]').val();
                const scopes = toJSONorNull($('#frmRole [name="scopes"]').val());
                if(!role_id){ return showErr($('#errRole'),'Seleccione un rol.'); }
                if(scopes==='__INVALID__'){ return showErr($('#errRole'),'El JSON de scopes no es válido.'); }

                const data = { app_id, role_id, scopes };
                const req = id
                ? $.ajax({ url:'/api/app-access/roles/'+id, type:'PUT', data })
                : $.post('/api/app-access/roles', data);

                req.done(()=>{ mdlRole.hide(); loadAppRoles(app_id); })
                .fail(err=>{
                    const r = err.responseJSON||{};
                    showErr($('#errRole'), r.message || 'No se pudo guardar. Verifique duplicados y datos.');
                });
            });

            // Edit/Delete role
            $('#tblRoles').on('click','[data-edit-role]', function(){
                const id = $(this).data('edit-role');
                // No endpoint show; se edita scopes solamente: pedimos fila actual de tabla
                const tr = $(this).closest('tr');
                $('#frmRole [name="id"]').val(id);
                loadRolesSelect().then(()=>{
                // No podemos saber role_id sin buscar; simplificamos: pedir lista y que usuario seleccione de nuevo si requiere
                $('#frmRole [name="scopes"]').val(tr.find('code').text());
                mdlRole.show();
                });
            });
            $('#tblRoles').on('click','[data-del-role]', function(){
                const id = $(this).data('del-role');
                const app_id = $('#selApp').val();
                if(!confirm('Eliminar permiso de rol para esta aplicación?')) return;
                $.ajax({ url:'/api/app-access/roles/'+id, type:'DELETE' })
                .done(()=> loadAppRoles(app_id))
                .fail(err=> alert((err.responseJSON||{}).message || 'No se pudo eliminar.'));
            });

            // Add User
            $('#btnAddUser').on('click', async ()=>{
                const app_id = $('#selApp').val(); if(!app_id){ alert('Seleccione la aplicación'); return; }
                $('#errUser').addClass('d-none').text('');
                $('#frmUser')[0].reset();
                $('#frmUser [name="id"]').val('');
                await loadUsersSelect();
                mdlUser.show();
            });

            // Save User
            $('#btnSaveUser').on('click', ()=>{
                $('#errUser').addClass('d-none').text('');
                const app_id    = $('#selApp').val();
                const id        = $('#frmUser [name="id"]').val();
                const user_id   = $('#frmUser [name="user_id"]').val();
                const allowed   = $('#frmUser [name="allowed"]').val();
                const scopes    = toJSONorNull($('#frmUser [name="scopes"]').val());
                const attrs     = toJSONorNull($('#frmUser [name="attrs"]').val());
                const expires_at= $('#frmUser [name="expires_at"]').val();

                if(!user_id){ return showErr($('#errUser'),'Seleccione un usuario.'); }
                if(scopes==='__INVALID__'){ return showErr($('#errUser'),'El JSON de scopes no es válido.'); }
                if(attrs==='__INVALID__'){ return showErr($('#errUser'),'El JSON de atributos no es válido.'); }

                const payload = { app_id, user_id, allowed, scopes, attrs, expires_at };
                const req = id
                ? $.ajax({ url:'/api/app-access/users/'+id, type:'PUT', data: payload })
                : $.post('/api/app-access/users', payload);

                req.done(()=>{ mdlUser.hide(); loadAppUsers(app_id); })
                .fail(err=>{
                    const r = err.responseJSON||{};
                    showErr($('#errUser'), r.message || 'No se pudo guardar. Revise duplicados y datos.');
                });
            });

            // Edit/Delete user
            $('#tblUsers').on('click','[data-edit-user]', function(){
                // Sin endpoint show individual; se edita basándose en fila visible
                const tr = $(this).closest('tr');
                const id = $(this).data('edit-user');
                $('#frmUser [name="id"]').val(id);
                // Usuario no lo sabemos; requiere recargar select y que el admin lo seleccione si cambia
                loadUsersSelect().then(()=>{
                $('#frmUser [name="allowed"]').val(tr.children().eq(1).text()==='Sí' ? '1':'0');
                $('#frmUser [name="scopes"]').val(tr.children().eq(2).find('code').text());
                $('#frmUser [name="expires_at"]').val('');
                mdlUser.show();
                });
            });
            $('#tblUsers').on('click','[data-del-user]', function(){
                const id = $(this).data('del-user');
                const app_id = $('#selApp').val();
                if(!confirm('Eliminar acceso del usuario para esta aplicación?')) return;
                $.ajax({ url:'/api/app-access/users/'+id, type:'DELETE' })
                .done(()=> loadAppUsers(app_id))
                .fail(err=> alert((err.responseJSON||{}).message || 'No se pudo eliminar.'));
            });

            // Init
            $.when(loadApps()).then(()=> null);
            });
    </script>
@endsection

