@extends('layouts.tabler')
@section('title','Aplicaciones Federadas')

@section('content')
<div class="page-header d-print-none">
  <div class="container-xl">
    <div class="row g-2 align-items-center">
      <div class="col">
        <h2 class="page-title"><i class="ti ti-apps me-2"></i>Aplicaciones Federadas</h2>
        <div class="text-muted">Administración vía API + Sanctum.</div>
      </div>
      <div class="col-auto ms-auto d-print-none">
        <button id="btnCrear" class="btn btn-primary"><i class="ti ti-plus"></i> Nueva</button>
      </div>
    </div>
  </div>
</div>

<div class="page-body">
  <div class="container-xl">
    <div class="card">
      <div class="card-header">
        <div class="input-icon w-100">
          <input type="text" id="search" class="form-control" placeholder="Buscar…">
          <span class="input-icon-addon"><i class="ti ti-search"></i></span>
        </div>
      </div>
      <div class="table-responsive">
        <table class="table card-table table-vcenter text-nowrap" id="tblApps">
          <thead><tr>
            <th>Nombre</th><th>Protocolo</th><th>URL Base</th><th>Visible</th><th class="w-1"></th>
          </tr></thead>
          <tbody></tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<div class="modal modal-blur fade" id="modalApp" tabindex="-1">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Aplicación</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
            {{-- -------------------------------------------------------------------- --}}

            <form id="formApp">@csrf
                <div id="alertaForm" class="alert alert-danger d-none"></div>

                <input type="hidden" id="app_id" name="app_id">
                <div class="row g-3">
                    <div class="col-md-6">
                    <label class="form-label">Nombre <span class="text-danger">*</span></label>
                    <input name="nombre" class="form-control" required>
                    <div class="invalid-feedback" data-err="nombre"></div>
                    </div>

                    <div class="col-md-6">
                    <label class="form-label">Protocolo <span class="text-danger">*</span></label>
                    <select name="tipo_protocolo" class="form-select" required>
                        <option value="">Seleccione…</option>
                        <option value="SAML">SAML</option>
                        <option value="OIDC">OIDC</option>
                        <option value="CAS">CAS</option>
                        <option value="Custom">Custom</option>
                    </select>
                    <div class="invalid-feedback" data-err="tipo_protocolo"></div>
                    </div>

                    <div class="col-md-6">
                    <label class="form-label">URL Base <span class="text-danger">*</span></label>
                    <input type="url" name="url_base" class="form-control" placeholder="https://example.com/inicio" required>
                    <div class="invalid-feedback" data-err="url_base"></div>
                    </div>

                    <div class="col-md-6">
                    <label class="form-label">Icono (clase Tabler)</label>
                    <input name="icono" class="form-control" placeholder="ti ti-apps">
                    <div class="invalid-feedback" data-err="icono"></div>
                    </div>

                    <div class="col-12">
                    <label class="form-label">Descripción</label>
                    <textarea name="descripcion" class="form-control" rows="2"></textarea>
                    <div class="invalid-feedback" data-err="descripcion"></div>
                    </div>

                    {{-- Bloque gestionado por IdP --}}
                    <div class="col-12 d-flex align-items-center gap-3">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="chkManualIdP">
                        <label class="form-check-label" for="chkManualIdP">Gestionar manualmente campos del IdP</label>
                    </div>
                    <button type="button" id="btnSyncIdP" class="btn btn-outline-primary btn-sm">
                        <i class="ti ti-refresh"></i> Sincronizar desde IdP
                    </button>
                    <small class="text-muted">Por defecto se bloquean porque los emite tu IdP.</small>
                    </div>

                    <div class="col-md-6">
                    <label class="form-label">Metadata URL</label>
                    <input type="url" name="metadata_url" class="form-control" placeholder="https://idp/.well-known/openid-configuration o metadata.xml">
                    <div class="invalid-feedback" data-err="metadata_url"></div>
                    </div>

                    <div class="col-md-6">
                    <label class="form-label">Entity ID (SAML) <span class="badge bg-secondary">IdP</span></label>
                    <input name="entity_id" class="form-control" data-managed readonly>
                    <div class="invalid-feedback" data-err="entity_id"></div>
                    </div>

                    <div class="col-md-6">
                    <label class="form-label">Client ID (OIDC) <span class="badge bg-secondary">IdP</span></label>
                    <input name="client_id" class="form-control" data-managed readonly>
                    <div class="invalid-feedback" data-err="client_id"></div>
                    </div>

                    <div class="col-md-6">
                    <label class="form-label">Client Secret (OIDC) <span class="badge bg-secondary">IdP</span></label>
                    <input name="client_secret" class="form-control" placeholder="••••••" data-managed readonly>
                    <div class="invalid-feedback" data-err="client_secret"></div>
                    </div>

                    <div class="col-md-6">
                    <label class="form-label">Claims estáticos (JSON)</label>
                    <textarea name="claims_static" class="form-control" rows="2" placeholder='{"iss":"portal","aud":"app"}'></textarea>
                    <div class="invalid-feedback" data-err="claims_static"></div>
                    </div>

                    <div class="col-md-3">
                    <label class="form-label">Orden de menú</label>
                    <input type="number" name="orden_menu" class="form-control" value="0">
                    <div class="invalid-feedback" data-err="orden_menu"></div>
                    </div>

                    <div class="col-md-3">
                    <label class="form-label">Visible</label>
                    <select name="visible" class="form-select">
                        <option value="1" selected>Sí</option>
                        <option value="0">No</option>
                    </select>
                    <div class="invalid-feedback" data-err="visible"></div>
                    </div>
                </div>
                </form>

            {{-- -------------------------------------------------------------------- --}}

      </div>
      <div class="modal-footer">
        <button class="btn btn-link" data-bs-dismiss="modal">Cancelar</button>
        <button id="btnGuardar" class="btn btn-primary">Guardar</button>
      </div>
    </div>
  </div>
</div>
@endsection

@section('js')
   {{-- Carga jQuery (si no lo tienes ya) --}}
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
    $(function () {
     
            /* ------------------------------------------------------------------------------ */

                // Bloquea/desbloquea campos gestionados por IdP
                function setManagedReadOnly(on){
                $('[data-managed]').prop('readonly', on);
                }
                $('#chkManualIdP').on('change', function(){
                setManagedReadOnly(!this.checked);
                });
                // al cargar, bloqueados
                setManagedReadOnly(true);

                // Sincronizar desde IdP
                $('#btnSyncIdP').on('click', async function(){
                    console.log('Sincronizando desde IdP...');
                    const proto = $('[name="tipo_protocolo"]').val();
                    const meta  = $('[name="metadata_url"]').val()?.trim();
                    $('#alertaForm').addClass('d-none').text('');

                    if(!proto){
                        $('#alertaForm').removeClass('d-none').text('Seleccione el protocolo antes de sincronizar.');
                        return;
                    }
                    if(!meta){
                        $('#alertaForm').removeClass('d-none').text('Ingrese la Metadata URL de su IdP.');
                        return;
                    }

                    try {
                        if (proto === 'SAML') {
                        // Espera metadata XML, extrae EntityID
                        const xml = await fetch(meta, { headers:{'Accept':'application/samlmetadata+xml, text/xml, */*'} }).then(r=>r.text());
                        const parser = new DOMParser();
                        const doc = parser.parseFromString(xml, 'text/xml');
                        const entity = doc.documentElement.getAttribute('entityID') ||
                                        (doc.querySelector('EntityDescriptor')?.getAttribute('entityID')) ||
                                        '';
                        if(entity) $('[name="entity_id"]').val(entity);
                        else throw new Error('No se encontró entityID en la metadata SAML.');

                        // Nota: otros endpoints SAML no están en la tabla; solo llenamos entity_id
                        toastr?.success?.('Metadata SAML sincronizada.') || console.log('SAML OK');
                        }
                        else if (proto === 'OIDC') {
                        // Descubrimiento OIDC: valida que responde. client_id/secret los genera el IdP manualmente
                        const cfg = await fetch(meta, { headers:{'Accept':'application/json'} }).then(r=>r.json());
                        if(!cfg.issuer || !cfg.authorization_endpoint) throw new Error('Documento OIDC inválido.');
                        // Solo feedback visual. client_id/secret se copian desde el IdP si aplican.
                        toastr?.success?.('Documento de descubrimiento OIDC válido.') || console.log('OIDC OK');
                        }
                        else if (proto === 'CAS') {
                        // Nada que sincronizar estándar; solo validamos que la URL sea alcanzable
                        await fetch(meta, { method:'HEAD' });
                        toastr?.success?.('Endpoint CAS verificado.') || console.log('CAS OK');
                        }
                        else {
                        toastr?.info?.('Protocolo Custom: sincronización manual.') || console.log('Custom');
                        }
                    } catch (e) {
                        $('#alertaForm').removeClass('d-none').text(e.message || 'No se pudo sincronizar con el IdP.');
                    }
                });
            /* ------------------------------------------------------------------------------ */
            // Validación del formulario
               function esURL(val){
                    try { const u = new URL(val); return ['http:','https:'].includes(u.protocol); } catch { return false; }
                    }
                    function esJSON(val){
                    if(!val || !val.trim()) return true;
                    try { JSON.parse(val); return true; } catch { return false; }
                    }
                    function clearErrors(){
                    $('#alertaForm').addClass('d-none').text('');
                    $('#formApp .form-control, #formApp .form-select').removeClass('is-invalid');
                    $('#formApp [data-err]').text('');
                    }
                    function showErrors(msg, errs={}){
                    $('#alertaForm').removeClass('d-none').text(msg || 'Revise los campos marcados.');
                    Object.entries(errs).forEach(([k, arr])=>{
                        const $f = $(`[name="${k}"]`);
                        if($f.length){ $f.addClass('is-invalid'); $(`[data-err="${k}"]`).text((arr||[]).join(' ')); }
                    });
                    }
                    function validarForm(){
                    clearErrors();
                    const f = Object.fromEntries(new FormData(document.getElementById('formApp')).entries());
                    const errs = {};

                    if(!f.nombre || !f.nombre.trim()) errs.nombre = ['El nombre es obligatorio.'];

                    const protocolos = ['SAML','OIDC','CAS','Custom'];
                    if(!f.tipo_protocolo || !protocolos.includes(f.tipo_protocolo)) errs.tipo_protocolo = ['Seleccione un protocolo válido.'];

                    if(!f.url_base || !esURL(f.url_base)) errs.url_base = ['La URL base debe ser una URL válida (http o https).'];

                    if(f.metadata_url && !esURL(f.metadata_url)) errs.metadata_url = ['La metadata URL no es válida.'];

                    if(!esJSON(f.claims_static||'')) errs.claims_static = ['El JSON de claims no es válido.'];

                    if(f.orden_menu && isNaN(Number(f.orden_menu))) errs.orden_menu = ['El orden de menú debe ser numérico.'];

                    if(f.visible !== undefined && !['0','1',0,1,'true','false',true,false].includes(f.visible)) errs.visible = ['Valor de visibilidad inválido.'];

                    if(Object.keys(errs).length){
                        showErrors('Hay errores de validación. Corrige e intenta de nuevo.', errs);
                        return false;
                    }
                    return true;
                    }
            /* ------------------------------------------------------------------------------ */



    if (!window.bootstrap) { console.error('Bootstrap JS no cargado'); return; }

    // === Token helpers ===
    const getToken = () => localStorage.getItem('api_token') || '';
    const needLogin = () => !getToken();

    // Header global Authorization: Bearer <token>
    $.ajaxSetup({
        headers: { 'Accept': 'application/json' },
        beforeSend: function (xhr) {
        const t = getToken();
        if (t) xhr.setRequestHeader('Authorization', 'Bearer ' + t);
        }
    });

    // Modal BS5
    const modalEl = document.getElementById('modalApp');
    const modal   = bootstrap.Modal.getOrCreateInstance(modalEl);

    // Guard simple por token
    async function ensureSession(){
        if (needLogin()) { location.href = '/apilogin8'; return; }
        // valida token contra /api/me (opcional pero recomendado)
        $.get('/api/me').fail(() => {
        localStorage.removeItem('api_token');
        location.href = '/apilogin7';
        });
    }

    // Listar
    function loadApps(q=''){
        $.get('/api/apps', { q })
        .done(res => {
            const data = res.data || res;
            const $tb = $('#tblApps tbody').empty();
            (data || []).forEach(a => {
            $tb.append(`
                <tr>
                <td>${a.nombre}</td>
                <td>${a.tipo_protocolo}</td>
                <td>${a.url_base}</td>
                <td>${a.visible ? 'Sí' : 'No'}</td>
                <td class="text-end">
                    <button class="btn btn-sm btn-warning" onclick="editApp(${a.id})"><i class="ti ti-edit"></i></button>
                    <button class="btn btn-sm btn-danger"  onclick="deleteApp(${a.id})"><i class="ti ti-trash"></i></button>
                </td>
                </tr>
            `);
            });
        })
        .fail(err => {
            if (err.status === 401) location.href = '/apilogin9';
            console.error(err.responseText || err.statusText);
        });
    }

    // Exponer para onclick
        window.editApp = function(id){
        $.get('/api/apps/' + id)
            .done(app => {
            ['nombre','tipo_protocolo','url_base','descripcion','icono','entity_id','client_id','client_secret','metadata_url','orden_menu']
                .forEach(k=>{
                const $el = $(`[name="${k}"]`);
                if ($el.length) $el.val(app[k] ?? '');
                });
            // claims_static puede venir como objeto -> pintarlo como JSON
            if (app.claims_static) {
                $('[name="claims_static"]').val(typeof app.claims_static === 'string' ? app.claims_static : JSON.stringify(app.claims_static));
            } else {
                $('[name="claims_static"]').val('');
            }
            if (typeof app.visible !== 'undefined') $('[name="visible"]').val(String(+!!app.visible));
            $('#app_id').val(app.id);
            bootstrap.Modal.getOrCreateInstance(document.getElementById('modalApp')).show();
            })
            .fail(err => console.error(err.responseText || err.statusText));
        };


    window.deleteApp = function(id){
        if (!confirm('Eliminar aplicación?')) return;
        $.ajax({ url:'/api/apps/' + id, type:'DELETE' })
        .done(()=> loadApps($('#search').val()))
        .fail(err => console.error(err.responseText || err.statusText));
    };

    // Crear
    $('#btnCrear').on('click', () => {
        $('#formApp')[0].reset();
        $('#app_id').val('');
        modal.show();
    });

    // Guardar (create/update)
    $('#btnGuardar').on('click', function(){
        if(!validarForm()) return;

        const id = $('#app_id').val();
        const fd = new FormData($('#formApp')[0]);

        const req = id
            ? $.ajax({ url:'/api/apps/' + id + '?_method=PUT', type:'POST', data:fd, processData:false, contentType:false })
            : $.ajax({ url:'/api/apps', type:'POST', data:fd, processData:false, contentType:false });

        req.done(() => {
            bootstrap.Modal.getOrCreateInstance(document.getElementById('modalApp')).hide();
            loadApps($('#search').val());
            })
            .fail(err => {
            // Backend Laravel devuelve { message, errors:{campo:[...]} }
            const resp = err.responseJSON || {};
            showErrors(resp.message || 'No se pudo guardar la aplicación.', resp.errors || {});
            });
    });

    // Búsqueda
    $('#search').on('input', e => loadApps(e.target.value));

    // Boot
    ensureSession();
    loadApps();
    });
</script>

@endsection

