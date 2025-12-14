@extends('layouts.tabler')
@section('title','Gestión de Ecoparques')

@section('content')
    <div class="card shadow rounded-xl">
    <div class="card-header pb-0">
        <ul class="nav nav-tabs card-header-tabs" role="tablist" id="ecoTabs">
        <li class="nav-item"><a class="nav-link active" data-bs-toggle="tab" href="#tab-lista">Ecoparques</a></li>
        <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#tab-horarios">Horarios</a></li>
        <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#tab-aforo">Aforo</a></li>
        <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#tab-stats">Indicadores</a></li>
        <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#tab-access">Acceso Usuarios</a></li>

        </ul>
    </div>
    <div class="card-body">
        <div class="tab-content">

        {{-- LISTA --}}
        <div class="tab-pane fade show active" id="tab-lista">
            <div class="d-flex justify-content-between align-items-center mb-2">
            <h3 class="card-title mb-0">Ecoparques</h3>
            <button class="btn btn-primary" onclick="abrirModalEcoparque()">
                <i class="ti ti-plus"></i> Nuevo
            </button>
            </div>

            <div class="row g-2 mb-2">
            <div class="col-md-6">
                <input id="searchEco" class="form-control" placeholder="🔍 Buscar por nombre o slug">
            </div>
            </div>

            <div class="table-responsive">
            <table class="table" id="tablaEcoparques">
                <thead>
                <tr>
                    <th>Nombre</th><th>Slug</th><th>Cupo diario</th><th title="# de reservas que puede realizar un usuario">R X Usuario</th><th>Pago</th><th>Activo</th><th>Acciones</th>
                </tr>
                </thead>
                <tbody></tbody>
            </table>
            <div id="infoEco" class="text-muted"></div>
            <div id="paginacionEco" class="d-flex justify-content-center"></div>
            </div>
        </div>

        {{-- HORARIOS --}}
        <div class="tab-pane fade" id="tab-horarios">
            <div class="d-flex align-items-end gap-2 mb-2">
            <div class="w-50">
                <label class="form-label">Ecoparque</label>
                <select id="ecoSelHor" class="form-select"></select>
            </div>
            <button class="btn btn-primary" onclick="abrirModalHorario()"><i class="ti ti-plus"></i> Agregar horario</button>
            </div>
            <div class="table-responsive">
            <table class="table" id="tablaHorarios">
                <thead><tr><th>Horario</th><th>Aforo</th><th>Activo</th><th>Acciones</th></tr></thead>
                <tbody></tbody>
            </table>
            </div>
        </div>

        {{-- AFORO --}}
        <div class="tab-pane fade" id="tab-aforo">
            <div class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label">Ecoparque</label>
                <select id="ecoSelAforo" class="form-select"></select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Fecha</label>
                <input id="aforoFecha" type="date" class="form-control">
            </div>
            <div class="col-md-3">
                <label class="form-label">Aforo día</label>
                <input id="aforoDia" type="number" min="0" class="form-control" placeholder="Override">
            </div>
            <div class="col-md-2">
                <button class="btn btn-primary w-100" onclick="guardarAforoDia()">Guardar</button>
            </div>
            </div>

            <hr>

            <div class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label">Horario</label>
                <select id="aforoHorario" class="form-select"></select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Aforo por horario</label>
                <input id="aforoValorHorario" type="number" min="0" class="form-control">
            </div>
            <div class="col-md-2">
                <button class="btn btn-primary w-100" onclick="guardarAforoHorario()">Guardar</button>
            </div>
            </div>

            <div class="mt-3">
                        <h3 class="card-title mb-2">Aforo Diario</h3>

            {{-- <button class="btn btn-white" onclick="consultarDisponibilidad()"><i class="ti ti-calendar-stats"></i> Ver disponibilidad</button>
            <div id="dispWrap" class="mt-2"></div> --}}
            
            {{-- ------------------------------------------------------------------ --}}
            {{--  tablas de vr aforo de horarios --}}
            {{-- ------------------------------------------------------------------ --}}
                <div class="table-responsive">
                    <table class="table table-striped table-bordered" id="tablaAforoDiario">
                        <thead>
                        <tr>
                            <th>Fecha</th>
                            <th>Aforo Diario</th>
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
                

                <div class="col-md-6">
                    <h3 class="card-title mb-2">Aforo por Horario</h3>
                    <div class="table-responsive">
                    <table class="table table-striped table-bordered" id="tablaAforoHorario">
                        <thead>
                        <tr>
                            <th>Horario</th>
                            <th>Aforo Horario</th>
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

            {{-- ------------------------------------------------------------------ --}}
            </div>
        </div>

        {{-- STATS --}}
        <div class="tab-pane fade" id="tab-stats">
            <div class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label">Ecoparque</label>
                <select id="ecoSelStats" class="form-select"></select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Desde</label>
                <input id="statsFrom" type="date" class="form-control">
            </div>
            <div class="col-md-3">
                <label class="form-label">Hasta</label>
                <input id="statsTo" type="date" class="form-control">
            </div>
            <div class="col-md-2">
                <select id="statsGran" class="form-select">
                <option value="day">Día</option>
                <option value="month">Mes</option>
                <option value="year">Año</option>
                <option value="hour">Hora</option>
                </select>
            </div>
            </div>
            <div class="mt-2">
            <button class="btn btn-primary" onclick="cargarStats()">Generar</button>
            </div>
            <div id="statsWrap" class="mt-3"></div>
        </div>

        {{-- ACCESO USUARIOS --}}
            <div class="tab-pane fade" id="tab-access">
            <div class="my-3 d-flex justify-content-between">
                <h3 class="card-title mb-0">Gestión de Accesos por Ecoparque</h3>
                <button id="btnAddEcoparqueUser" class="btn btn-primary"><i class="ti ti-plus"></i> Asignar Usuario</button>
            </div>
            <div class="mb-3">
                <label class="form-label">Seleccionar Ecoparque</label>
                <select id="selEcoparqueAccess" class="form-select"></select>
            </div>
            <div id="accessTableWrap" class="table-responsive">
                <table class="table" id="tblEcoparqueUsers">
                    <thead>
                        <tr>
                            <th>Usuario</th>
                            <th>E-mail</th>
                            <th>Permisos</th>
                            <th class="w-1"></th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
        {{-- FIN --}}

        </div>
    </div>
    </div>

    {{-- Modal Ecoparque --}}
    <div class="modal" id="modalEcoparque" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
        <div class="modal-status bg-primary"></div>
        <div class="modal-header">
            <h5 class="modal-title" id="modalEcoTitle">Nuevo Ecoparque</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
            <div id="errorEco" class="alert alert-danger d-none"></div>
            <div class="row g-2">
            <div class="col-md-6"><input id="ecoName" class="form-control" placeholder="Nombre"></div>
            <div class="col-md-6"><input id="ecoSlug" class="form-control" placeholder="slug-unico"></div>
            <div class="col-md-12"><textarea id="ecoDesc" class="form-control" placeholder="Descripción"></textarea></div>

            <div class="col-md-6"><input id="ecoDir" class="form-control" placeholder="Dirección"></div>
            <div class="col-md-6"><input id="ecoEmail" type="mail" class="form-control" placeholder="Email contacto"></div>

                {{-- ----------------------------------------------------------- --}}
                    <div class="col-md-6"><input id="ecoLat" type="text" class="form-control" placeholder="Latitud" ></div>
                    <div class="col-md-6"><input id="ecoLon" type="text" class="form-control" placeholder="Longitud" ></div>
                
                {{-- ----------------------------------------------------------- --}}


            <div class="col-md-4"><input id="ecoTel" type="text" class="form-control" placeholder="Teléfono"></div>
                <div class="col-md-4">
                    <select id="ecoPagos" class="form-select">
                    <option value="0">Pagos deshabilitados</option>
                    <option value="1">Pagos habilitados</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <select id="ecoActivo" class="form-select">
                    <option value="1">Activo</option>
                    <option value="0">Inactivo</option>
                    </select>
                </div>

            <div class="col-md-6">
                <label class="form-label">Cupo diario: <span id="lblCupoDia">0</span></label>
                <input id="ecoCupoDia" type="range" min="0" max="2000" step="1" class="form-range">
                <div class="progress mt-1" style="height:8px;">
                        <div id="progDia" class="progress-bar" role="progressbar" style="width:0%"></div>
                </div>
            </div>
            <div class="col-md-6">
                <label class="form-label">Reserva por Usuario: <span id="lblCupoFran">0</span></label>
                <input id="ecoCupoFran" type="range" min="1" max="100" step="1" class="form-range">
                <div class="progress mt-1" style="height:8px;">
                    <div id="progFran" class="progress-bar" role="progressbar" style="width:0%"></div>
                </div>
            </div>

            <div class="col-md-6">
                <label class="form-label">Imagen portada</label>
                <input id="ecoPortada" type="file" accept="image/*" class="form-control">
                <img id="previewPortada" class="mt-2 rounded" style="max-height:80px;display:none;">
            </div>
            <div class="col-md-6">
                <label class="form-label">Imagen recomendación</label>
                <input id="ecoRecom" type="file" accept="image/*" class="form-control">
                <img id="previewRecom" class="mt-2 rounded" style="max-height:80px;display:none;">
            </div>

            </div>
        </div>
        <div class="modal-footer">
            <button class="btn btn-link" data-bs-dismiss="modal">Cancelar</button>
            <button class="btn btn-primary" id="btnGuardarEco">Guardar</button>
        </div>
        </div>
    </div>
    </div>

    {{-- Modal Horario --}}
    <div class="modal" id="modalHorario" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
        <div class="modal-status bg-primary"></div>
        <div class="modal-header">
            <h5 class="modal-title">Horario</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
            <div id="errorHor" class="alert alert-danger d-none"></div>
            <input id="horText" class="form-control mb-2" placeholder="Ej: 08:00 - 10:00">
            <input id="horAforo" type="number" min="0" class="form-control mb-2" placeholder="Aforo de franja">
            <select id="horActivo" class="form-select">
            <option value="1">Activo</option>
            <option value="0">Inactivo</option>
            </select>
        </div>
        <div class="modal-footer">
            <button class="btn btn-link" data-bs-dismiss="modal">Cerrar</button>
            <button class="btn btn-primary" id="btnGuardarHor">Guardar</button>
        </div>
        </div>
    </div>
    </div>

    {{-- Modal acceso usuarios --}}
    <div class="modal fade" id="mdlEcoparqueUser" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Asignar permisos a usuario</h5>
                    <button class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div id="errEcoparqueUser" class="alert alert-danger d-none"></div>
                    <form id="frmEcoparqueUser">
                        <input type="hidden" name="id">
                        <div class="mb-3">
                            <label class="form-label">Ecoparque</label>
                            <select name="ecoparque_id" class="form-select" required></select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Usuario</label>
                            <select name="user_id" class="form-select" required></select>
                        </div>
                    <div class="mb-3">
                        <label class="form-label">Permisos</label>
                        <div id="permissionsCheckboxes"></div>
                    </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-link" data-bs-dismiss="modal">Cancelar</button>
                    <button id="btnSaveEcoparqueUser" class="btn btn-primary">Guardar</button>
                </div>
            </div>
        </div>
    </div>
    {{-- fin --}}

@endsection

@section('js')
    <link href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css" rel="stylesheet">
    <script>

    /* ----------------------------------------------------------------------------- */
    //          MAPA DIRIGE
    /* ----------------------------------------------------------------------------- */
        
    /* ----------------------------------------------------------------------------- */


        // configuración
        const API2 = 'http://127.0.0.1:8001/api/v1';
        const API = '{{ config("app.api_url") }}';
        const STORAGE_URL = '{{ asset("storage") }}'; // ruta a /storage
        const token = () => localStorage.getItem('sanctum_token');


        // estado
        let ecoEditId = null;
        let horEditId = null;

        // Notificaciones
        function notifyOk(msg) {
            if (window.Swal) { Swal.fire({ icon:'success', title: msg, timer: 1400, showConfirmButton: false }); return; }
            const el = document.createElement('div'); el.className='alert alert-success position-fixed top-0 end-0 m-3 shadow'; el.style.zIndex=2000; el.textContent=msg; document.body.appendChild(el); setTimeout(()=>el.remove(),1500);
        }
        function notifyWarn(msg) {
            if (window.Swal) { Swal.fire({ icon:'warning', title: msg, timer: 1600, showConfirmButton: false }); return; }
            const el = document.createElement('div'); el.className='alert alert-warning position-fixed top-0 end-0 m-3 shadow'; el.style.zIndex=2000; el.textContent=msg; document.body.appendChild(el); setTimeout(()=>el.remove(),2000);
        }

        // utilidades errores
        function formatearErrores(errors){
            if(!errors) return 'Error';
            const items = Object.values(errors).flat().map(m => `<li>${m}</li>`).join('');
            return `<ul class="text-start m-0">${items}</ul>`;
        }
        function depurarMensaje(raw, status){
            if (/<!DOCTYPE/i.test(raw)) {
                if (status === 401) return 'No autorizado. Revisa el token.';
                if (status === 419) return 'Sesión expirada o CSRF. Usa ruta API.';
                if (status === 302) return 'Redirigido a login. Revisa middleware.';
                return 'La API devolvió HTML (posible 500). Revisa logs del servidor.';
            }
            try {
                const j = JSON.parse(raw);
                if (j.errors) return formatearErrores(j.errors);
                return j.message || raw;
            } catch { return raw?.slice?.(0,500) || 'Error desconocido'; }
        }

        // showErr robusto
        function showErr(sel, j){
            const s = (/^#|\./.test(sel)) ? sel : '#'+sel;
            const el = document.querySelector(s);
            if (!el) return;
            el.classList.remove('d-none');
            if (j?.errors) el.innerHTML = formatearErrores(j.errors);
            else el.innerHTML = j?.message ?? 'Error';
        }

        /* ------------------------------------------------------------------- */
        //  ACCESO USUARIOS
        /* ------------------------------------------------------------------- */
            const API_URL = '/api/v1';
            let predefinedPermissions = [];

            // Función para cargar los ecoparques en el select
            function cargarEcoparquesSelect() {
                return $.get(`${API_URL}/ecoparques-list`).then(res => {
                    $('#selEcoparqueAccess').html('<option value="">Seleccione…</option>' + (res || []).map(e => `<option value="${e.id}">${e.name}</option>`));
                    $('#mdlEcoparqueUser [name="ecoparque_id"]').html('<option value="">Seleccione…</option>' + (res || []).map(e => `<option value="${e.id}">${e.name}</option>`));
                });
            }

            // Función para cargar los usuarios en el select del modal
            function cargarUsuariosSelect() {
                return $.get(`${API_URL}/users`).then(res => {
                    $('#mdlEcoparqueUser [name="user_id"]').html('<option value="">Seleccione…</option>' + (res || []).map(u => `<option value="${u.id}">${u.name} — ${u.email}</option>`));
                });
            }

            // Función para cargar la tabla de relaciones de usuarios/ecoparques
            function loadEcoparqueUsers(ecoparque_id) {
             // alert(ecoparque_id);
                if (!ecoparque_id) return;
                $.get(`${API_URL}/ecoparques/${ecoparque_id}/users`).then(rows => {
                    const $tb = $('#tblEcoparqueUsers tbody').empty();
                    (rows || []).forEach(r => {
                        $tb.append(`<tr>
                            <td>${r.user_name}</td>
                            <td><small class="text-muted">${r.user_email}</small></td>
                            <td><code>${r.permissions ? JSON.stringify(r.permissions) : ''}</code></td>
                            <td class="text-end">
                                <button class="btn btn-sm btn-warning" data-edit-id="${r.id}"><i class="ti ti-edit"></i></button>
                                <button class="btn btn-sm btn-danger" data-del-id="${r.id}"><i class="ti ti-trash"></i></button>
                            </td>
                        </tr>`);
                    });
                });
            }

           // Función para cargar los permisos desde la API y generar los checkboxes
            function loadAndRenderPermissions() {
              return $.get(`${API_URL}/ecoparque-permissions`).then(perms => {
                  predefinedPermissions = perms;
                  const $container = $('#permissionsCheckboxes').empty();
                  predefinedPermissions.forEach(p => {
                      $container.append(`
                          <div class="form-check">
                              <input class="form-check-input permission-checkbox" type="checkbox" value="${p.name}" id="perm-${p.name}">
                              <label class="form-check-label" for="perm-${p.name}">
                                  ${p.name} <small class="text-muted">(${p.description})</small>
                              </label>
                          </div>
                      `);
                  });
              });
          }


          $('#mdlEcoparqueUser').on('show.bs.modal', function(e) {
              if (predefinedPermissions.length === 0) { 
                  loadAndRenderPermissions();
              }
              // ... (rest of your modal event logic)
          });


        /* ------------------------------------------------------------------- */




        // Preview imágenes
        ['ecoPortada','ecoRecom'].forEach(id=>{
            const input = document.getElementById(id);
            if(!input) return;
            input.addEventListener('change', e=>{
                const file = e.target.files?.[0];
                const prev = document.getElementById(id==='ecoPortada'?'previewPortada':'previewRecom');
                if (file) { prev.src = URL.createObjectURL(file); prev.style.display='block'; }
                else { prev.src=''; prev.style.display='none'; }
            });
        });

        // Sliders → labels + progress
        function bindSlider(rangeId, labelId, barId, max){
            const r=document.getElementById(rangeId), l=document.getElementById(labelId), b=document.getElementById(barId);
            if(!r||!l||!b) return;
            const upd=()=>{ l.textContent=r.value; b.style.width = (100*Number(r.value)/max)+'%'; };
            r.addEventListener('input', upd); upd();
        }
        bindSlider('ecoCupoDia','lblCupoDia','progDia',2000);
        bindSlider('ecoCupoFran','lblCupoFran','progFran',100);

        // Persistencia pestaña activa
        document.addEventListener('DOMContentLoaded', ()=>{
            const activeTab = localStorage.getItem('ecoActiveTab') || '#tab-lista';
            const tabEl = document.querySelector(`#ecoTabs a[href="${activeTab}"]`);
            if(tabEl) new bootstrap.Tab(tabEl).show();
            document.querySelectorAll('#ecoTabs a[data-bs-toggle="tab"]').forEach(a=>{
                a.addEventListener('shown.bs.tab', e=>{
                    localStorage.setItem('ecoActiveTab', e.target.getAttribute('href'));
                });
            });
        });

        // LISTADO
        async function cargarEcoparques(page=1, q=''){
            try {
                const res = await fetch(`${API}/ecoparques?page=${page}&search=${encodeURIComponent(q)}`, { headers:{ 'Accept':'application/json','Authorization':'Bearer '+token() }});
                if(!res.ok){ const txt=await res.text(); showErr('#errorEco',{message:depurarMensaje(txt,res.status)}); return; }
              
                const resData  = await res.json();
                const ecoparqueData = resData.data;


            const rows = (ecoparqueData || []).map(e => `
                    <tr>
                    <td class="text-primary">${escapeHtml(e.name)}</td>
                    <td>${escapeHtml(e.slug)}</td>
                    <td>${e.cupos?.diario ?? 0}</td>
                    <td>${e.cupos?.por_franja ?? 0}</td>
                    <td>${e.habilita_pagos == 1 ? 'Sí' : 'No'}</td>
                    <td>${e.activo? 'Sí':'No'}</td>
                    <td>
                        <button class="btn btn-sm btn-primary" onclick="editarEco(${e.id})"><i class="ti ti-edit"></i></button>
                        <button class="btn btn-sm btn-danger" onclick="eliminarEco(${e.id})"><i class="ti ti-trash"></i></button>
                    </td>
                    </tr>`).join('');

                document.querySelector('#tablaEcoparques tbody').innerHTML=rows;
          
                document.querySelector('#infoEco').textContent = resData.meta.total ? `Mostrando ${resData.meta.from} a ${resData.meta.to} de ${resData.meta.total}` : 'Sin resultados';
                
                /* _______________________________________________________________ */
                // paginación
                /* _______________________________________________________________ */
                    // Construir y rellenar la paginación
                    let pg = '';
                    if (resData.last_page > 1) {
                        for (let i = 1; i <= resData.last_page; i++) {
                            pg += `<li class="page-item ${i === resData.current_page ? 'active' : ''}"><a class="page-link" href="#" data-p="${i}">${i}</a></li>`;
                        }
                    }
                    document.querySelector('#paginacionEco').innerHTML = `<ul class="pagination">${pg}</ul>`;

                    // Añadir el manejador de clics para la paginación
                    document.querySelector('#paginacionEco').onclick = (ev) => {
                        const a = ev.target.closest('a.page-link');
                        if (!a) return;
                        ev.preventDefault();
                        cargarEcoparques(parseInt(a.dataset.p || '1'), document.querySelector('#searchEco').value.trim());
                    };
                /* _______________________________________________________________ */

                // llenar selects globales (pero no aquí, se cargan al cambiar de tab)
                // La carga de selectores se hace en los eventos de las tabs
            } catch(e){
                showErr('#errorEco', { message: e.message || 'Error de red' });
                document.querySelector('#tablaEcoparques tbody').innerHTML = `<tr><td colspan="6" class="text-danger text-center">Error de red: ${e.message}</td></tr>`;
                document.querySelector('#infoEco').textContent = 'Sin resultados2';
                document.querySelector('#paginacionEco').innerHTML = '';
            }
        }
        document.querySelector('#searchEco')?.addEventListener('input', e=>{
            clearTimeout(window.__t); window.__t=setTimeout(()=>cargarEcoparques(1,e.target.value.trim()),400);
        });

        function abrirModalEcoparque(){
            // Limpiar modo de edición
            ecoEditId = null;
            document.getElementById('modalEcoTitle').textContent = 'Nuevo Ecoparque';
            
            // Ocultar errores
            hid('#errorEco');
            
            // Limpiar campos de texto
            q('ecoName', '');
            q('ecoSlug', '');
            q('ecoDesc', '');
            q('ecoDir', '');
            q('ecoTel', '');
            q('ecoEmail', '');
            q('ecoLat', '');
            q('ecoLon', '');
            
            // Resetear sliders
            const diaEl = document.getElementById('ecoCupoDia');
            const franEl = document.getElementById('ecoCupoFran');
            diaEl.value = 0;
            franEl.value = 1;
            diaEl.dispatchEvent(new Event('input'));
            franEl.dispatchEvent(new Event('input'));
            
            // Resetear selects
            sel('ecoPagos', '0');
            sel('ecoActivo', '1');
            
            // Limpiar archivos e imágenes preview
            const portadaInput = document.getElementById('ecoPortada');
            const recomInput = document.getElementById('ecoRecom');
            const prevPort = document.getElementById('previewPortada');
            const prevRec = document.getElementById('previewRecom');
            
            if (portadaInput) portadaInput.value = '';
            if (recomInput) recomInput.value = '';
            if (prevPort) { prevPort.src = ''; prevPort.style.display = 'none'; }
            if (prevRec) { prevRec.src = ''; prevRec.style.display = 'none'; }
            
            // Mostrar modal
            new bootstrap.Modal(document.getElementById('modalEcoparque')).show();
        }

        // helper escape
        function escapeHtml(s){ if(s==null) return ''; return String(s).replace(/[&<>"']/g, function(m){ return ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'})[m]; }); }

        // Payload helper (used only for reading values when needed)
        function val(id){ const el=document.getElementById(id); if(!el) return ''; return (el.value||'').toString().trim(); }
        function intVal(id){ return parseInt(val(id)||'0',10)||0; }

        // Guardar (crear/actualizar) con FormData (soporta archivos)
        // Límite y tipos permitidos
        const MAX_FILE_SIZE_MB = 2; // cambia si necesitas
        const IMG_TYPES = ['image/jpeg','image/png','image/webp','image/gif'];

        document.getElementById('btnGuardarEco').onclick = async () => {
            const isEdit = !!ecoEditId;
            const url = isEdit ? `${API}/ecoparques/${ecoEditId}` : `${API}/ecoparques`;

            // Validación previa de archivos
            const portadaEl = document.getElementById('ecoPortada');
            const recomEl   = document.getElementById('ecoRecom');
            const files = [
                { el: portadaEl, label: 'Imagen de portada' },
                { el: recomEl,   label: 'Imagen de recomendación' }
            ];
            for (const {el,label} of files) {
                if (el && el.files && el.files[0]) {
                const f = el.files[0];
                const sizeMB = f.size / (1024*1024);
                if (!IMG_TYPES.includes(f.type)) {
                    Swal.fire({ icon:'error', title:'Archivo no válido', text:`${label}: formato no permitido.` });
                    return;
                }
                if (sizeMB > MAX_FILE_SIZE_MB) {
                    Swal.fire({ icon:'error', title:'Archivo demasiado grande', text:`${label} supera ${MAX_FILE_SIZE_MB} MB.` });
                    return;
                }
                }
            }

            const fd = new FormData();
            fd.append('name', document.getElementById('ecoName').value.trim());
            fd.append('slug', document.getElementById('ecoSlug').value.trim());
            fd.append('descripcion', document.getElementById('ecoDesc').value.trim() || '');
            fd.append('direccion', document.getElementById('ecoDir').value.trim() || '');
            fd.append('telefono', document.getElementById('ecoTel').value.trim() || '');
            fd.append('email_contacto', document.getElementById('ecoEmail').value.trim() || '');
            fd.append('cupo_diario', document.getElementById('ecoCupoDia').value || 0);
            fd.append('reserva_x_usuario', document.getElementById('ecoCupoFran').value || 0);
            fd.append('habilita_pagos', document.getElementById('ecoPagos').value);
            fd.append('activo', document.getElementById('ecoActivo').value);
            
             fd.append('latitude', $('#ecoLat').val());
            fd.append('longitude', $('#ecoLon').val());

            const portada = portadaEl.files[0];
            const recom   = recomEl.files[0];
            if (portada) fd.append('imagen_portada', portada);
            if (recom)   fd.append('imagen_recomendacion', recom);
            if (isEdit) fd.append('_method', 'PUT'); // spoof PUT

            try {
                Swal.fire({ title:'Guardando...', allowOutsideClick:false, didOpen:()=>Swal.showLoading() });

                const res = await fetch(url, {
                method: 'POST', // siempre POST
                headers: {
                    'Authorization': 'Bearer ' + token(),
                    'Accept': 'application/json'
                },
                body: fd
                });

                const raw = await res.text();
                const isJson = (res.headers.get('content-type') || '').includes('application/json');
                const data = isJson ? JSON.parse(raw || '{}') : { message: raw };

                if (!res.ok) {
                const msg = data?.errors ? Object.values(data.errors).flat().join('<br>') : (data?.message || 'Error al guardar');
                Swal.close();
                Swal.fire({ icon:'error', title:'No se pudo guardar', html: msg });
                showErr('#errorEco', { message: msg });
                return;
                }

                Swal.close();
                Swal.fire({
                icon:'success',
                title: data?.message || (isEdit ? 'Ecoparque actualizado' : 'Ecoparque creado'),
                timer: 1500,
                showConfirmButton: false
                });

                const modal = document.getElementById('modalEcoparque');
                const inst = bootstrap.Modal.getInstance(modal) || new bootstrap.Modal(modal);
                inst.hide();
                cargarEcoparques();

            } catch (e) {
                Swal.close();
                Swal.fire('Error de red', e.message || 'Fallo', 'error');
                showErr('#errorEco', { message: e.message || 'Fallo de red' });
            }
        };


        function validarImagenes() {
            const archivos = [
                { input: 'ecoPortada', nombre: 'Imagen de portada' },
                { input: 'ecoRecom', nombre: 'Imagen de recomendación' }
            ];

            for (let archivo of archivos) {
                const input = document.getElementById(archivo.input);
                if (input && input.files.length > 0) {
                    const file = input.files[0];
                    const sizeMB = file.size / (1024 * 1024);
                    if (sizeMB > MAX_FILE_SIZE_MB) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Archivo demasiado grande',
                            text: `${archivo.nombre} supera el tamaño máximo permitido de ${MAX_FILE_SIZE_MB} MB.`,
                        });
                        return false; // Evita continuar
                    }
                }
            }
            return true; // Todo bien
        }



        // editar: carga datos del ecoparque al modal
        async function editarEco(id){
          try {
              const r = await fetch(`${API}/ecoparques/${id}`, {
              headers: {'Accept':'application/json', 'Authorization':'Bearer '+token()}
              });
              if(!r.ok){
                  
              const txt = await r.text();
              throw new Error(r.status + ' ' + (txt || 'Error al obtener ecoparque'));
              }
    
              const j = await r.json();
              const e = j.data ?? j;
              //console.log('editarEco e', e);


              ecoEditId = id;
              document.getElementById('modalEcoTitle').textContent = 'Editar Ecoparque';
              // campos textuales
              q('ecoName', e.name ?? '');
              q('ecoSlug', e.slug ?? '');
              q('ecoDesc', e.descripcion ?? '');
              q('ecoDir', e.direccion ?? '');
              q('ecoTel', e.telefono ?? '');
              q('ecoEmail', e.email_contacto ?? '');

              // selects / booleans
              sel('ecoPagos', (e.habilita_pagos ? '1' : '0'));
              sel('ecoActivo', (e.activo ? '1' : '0'));

              // sliders (set value + trigger input para actualizar label/progress)
              const diaEl = document.getElementById('ecoCupoDia');
              const franEl = document.getElementById('ecoCupoFran');
              diaEl.value = (e.cupos?.diario ?? 0);
              franEl.value = (e.cupos?.por_franja ?? 0);
              // disparar evento input para que bindSlider actualice label/progress
              diaEl.dispatchEvent(new Event('input'));
              franEl.dispatchEvent(new Event('input'));

              // FILES: no intentar setear value en input file.
              // En su lugar mostrar preview si la API devuelve URL o path.
              const portadaUrl = (e.imagenes && e.imagenes.portada) || e.imagen_portada || e.imagen_portada_url || null;
              const recomUrl   = (e.imagenes && e.imagenes.recomendacion) || e.imagen_recomendacion || e.imagen_recomendacion_url || null;

              const prevPort = document.getElementById('previewPortada');
              const prevRec  = document.getElementById('previewRecom');

              if(portadaUrl){
              prevPort.src = normalizeUrl(portadaUrl);
              prevPort.style.display = 'block';
              } else {
              prevPort.src = ''; prevPort.style.display = 'none';
              }

              if(recomUrl){
              prevRec.src = normalizeUrl(recomUrl);
              prevRec.style.display = 'block';
              } else {
              prevRec.src = ''; prevRec.style.display = 'none';
              }

              // limpiar cualquier input file (no asignarles src)
              const f1 = document.getElementById('ecoPortada'); if(f1) f1.value = null;
              const f2 = document.getElementById('ecoRecom');   if(f2) f2.value = null;

              // mostrar modal correctamente
              const m = new bootstrap.Modal(document.getElementById('modalEcoparque'));
              m.show();

          } catch (err) {
              console.error('editarEco error', err);
              const msg = err.message || 'Error al cargar el ecoparque';
              if(window.Swal) Swal.fire('Error', msg, 'error');
              showErr('#errorEco', { message: msg });
          }
        }

        // helpers (si no existen)
        function q(id,v){ const el=document.getElementById(id); if(el) el.value = v ?? ''; }
        function sel(id,v){ const el=document.getElementById(id); if(el) el.value = v; }

        // normaliza URL devuelta por API (acepta url absoluta o path de storage)
        function normalizeUrl(u){
            if(!u) return '';
            if(/^https?:\/\//i.test(u)) return u;
            // si la API devuelve 'ecoparques/xxx.jpg' o '/storage/ecoparques/xxx.jpg'
            if(u.startsWith('/storage/')) return u;
            return '/storage/' + u.replace(/^\/+/,'');
        }

        // eliminar: pide confirmación y elimina
        async function eliminarEco(id){
            const ok = await (window.Swal ? Swal.fire({title:'¿Eliminar ecoparque?', text:'Esta acción no se puede deshacer', icon:'warning', showCancelButton:true, confirmButtonText:'Sí, eliminar'}) .then(r=>r.isConfirmed) : Promise.resolve(confirm('¿Eliminar ecoparque?')));
            if(!ok) return;
            try {
                const r = await fetch(`${API}/ecoparques/${id}`, { method:'DELETE', headers:{ 'Authorization':'Bearer '+token(), 'Accept':'application/json' }});
                if(!r.ok){ const txt = await r.text(); if(window.Swal) Swal.fire('Error', depurarMensaje(txt,r.status), 'error'); return; }
                notifyOk('Ecoparque eliminado');
                cargarEcoparques();
            } catch(e){
                notifyWarn('Error al eliminar: '+ (e.message||''));
            }
        }

        // HORARIOS
       function cargarHorarios(){
            const eco = document.getElementById('ecoSelHor').value;
            if(!eco) return;
            fetch(`${API}/ecoparques/${eco}`)
                .then(r=>r.json())
                .then(({data})=>{
                const hs = data?.horarios || [];
                const html = hs.map(h=>`
                    <tr>
                    <td>${h.horario}</td>
                    <td>${h.aforo ?? '-'}</td>
                    <td>${h.activo ? 'Sí' : 'No'}</td>
                    <td>
                        <button class="btn btn-sm btn-primary" onclick='editarHorario(${h.id})'>
                        <i class="ti ti-edit"></i>
                        </button>
                        <button class="btn btn-sm btn-danger" onclick='eliminarHorario(${h.id})'>
                        <i class="ti ti-trash"></i>
                        </button>
                    </td>
                    </tr>`).join('');
                document.querySelector('#tablaHorarios tbody').innerHTML = html;
                });
       }

        function abrirModalHorario(){ horEditId=null; clearHor(); new bootstrap.Modal(document.getElementById('modalHorario')).show(); }
        function clearHor(){ hid('#errorHor'); q('horText',''); q('horAforo',''); sel('horActivo','1'); }
        function hid(sel){ const el=document.querySelector(sel); if(!el) return; el.classList.add('d-none'); el.textContent=''; }
        function q(id,v){ const el=document.getElementById(id); if(el) el.value=v??''; }
        function sel(id,v){ const el=document.getElementById(id); if(el) el.value=v; }
        function valHor(id){ return document.getElementById(id)?.value || ''; }
        function int(id){ return parseInt(document.getElementById(id)?.value || '0', 10) || 0; }

        document.getElementById('btnGuardarHor').onclick= async ()=>{
            const eco = document.getElementById('ecoSelHor')?.value;
            if(!eco){ showErr('#errorHor',{message:'Seleccione un ecoparque'}); return; }
            const payload={horario: valHor('horText'), aforo: int('horAforo'), activo: parseInt(valHor('horActivo')||'1')};
            const url = horEditId? `${API}/ecoparques/${eco}/horarios/${horEditId}` : `${API}/ecoparques/${eco}/horarios`;
            const method = horEditId? 'PUT' : 'POST';
            try {
                const r = await fetch(url, { method, headers:{ 'Content-Type':'application/json','Authorization':'Bearer '+token(), 'Accept':'application/json' }, body: JSON.stringify(payload) });
                const txt = await r.text();
                const data = (r.headers.get('content-type')||'').includes('application/json') ? JSON.parse(txt) : { message: txt };
                if(!r.ok){ showErr('#errorHor', { errors: data.errors, message: data.message || depurarMensaje(txt,r.status) }); return; }
                bootstrap.Modal.getInstance(document.getElementById('modalHorario')).hide();
                cargarHorarios(); cargarHorariosSelect();
            } catch(e){ showErr('#errorHor',{message:e.message}); }
        };

    /*     function editarHorario(id){
            const eco = document.getElementById('ecoSelHor').value;
            fetch(`${API}/ecoparques/${eco}`)
                .then(r=>r.json())
                .then(({data})=>{
                const h = (data?.horarios || []).find(x=>x.id===id);
                if(!h) return;
                q('horText', h.horario);
                q('horAforo', h.aforo ?? 0);
                sel('horActivo', h.activo ? '1' : '0');
                new bootstrap.Modal('#modalHorario').show();
                });
        } */

        function editarHorario(id){
            try{
                    const eco = document.getElementById('ecoSelHor').value;
                    horEditId = id;
                    fetch(`${API}/ecoparques/${eco}/horarios/${id}`)
                    //fetch(`${API}/ecoparques/${eco}`)
                        .then(r=>r.json())
                        .then(h=>{                       
                        if(!h) return;
                            q('horText', h.horario);
                            q('horAforo', h.aforo ?? 0);
                            sel('horActivo', h.activo ? '1' : '0');
                            new bootstrap.Modal('#modalHorario').show();
                        });
            } catch(e){ showErr('#errorHor',{message:e.message}); }
            
        }

        async function eliminarHorario(id){
            if(!confirm('¿Eliminar horario?')) return;
            const eco=document.getElementById('ecoSelHor')?.value;
            try {
                const r = await fetch(`${API}/ecoparques/${eco}/horarios/${id}`, { method:'DELETE', headers:{ 'Authorization':'Bearer '+token(), 'Accept':'application/json' }});
                if(!r.ok){ const txt=await r.text(); alert(depurarMensaje(txt,r.status)); return; }
                cargarHorarios(); cargarHorariosSelect();
            } catch(e){ alert('Error: '+e.message); }
        }

        function cargarHorariosSelect(){
            const eco = document.getElementById('ecoSelAforo').value;
            if(!eco) return;
            fetch(`${API}/ecoparques/${eco}`)
                .then(r=>r.json())
                .then(({data})=>{
                const hs = data?.horarios || [];
                document.getElementById('aforoHorario').innerHTML =
                    hs.map(h=>`<option value="${h.id}">${h.horario}</option>`).join('');
                });
        }


        //document.getElementById('ecoSelAforo')?.addEventListener('change', cargarHorariosSelect);

        // AFORO
        async function guardarAforoDia(){
            const eco=document.getElementById('ecoSelAforo')?.value;
            const fecha=document.getElementById('aforoFecha')?.value;
            const aforo=parseInt(document.getElementById('aforoDia')?.value||'0');
            try {
                const r = await fetch(`${API}/ecoparques/${eco}/aforo-dia`, { method:'POST', headers:{ 'Content-Type':'application/json','Authorization':'Bearer '+token(), 'Accept':'application/json' }, body: JSON.stringify({fecha,aforo})});
                if(!r.ok){ const txt=await r.text(); alert(depurarMensaje(txt,r.status)); return; }
                notifyOk('Aforo día actualizado');

                const ecoparqueId = $('#ecoSelAforo').val();
                const fecha2 = $('#aforoFecha').val();
                if (ecoparqueId && fecha2) {
                    cargarAforoPorMes(ecoparqueId, fecha2);
                }
            } catch(e){ notifyWarn('Error: '+e.message); }
        }

        async function guardarAforoHorario(){
            const eco=document.getElementById('ecoSelAforo')?.value;
            const fecha=document.getElementById('aforoFecha')?.value;
            const id_horario=parseInt(document.getElementById('aforoHorario')?.value);
            const aforo=parseInt(document.getElementById('aforoValorHorario')?.value||'0');
            try {
                const r = await fetch(`${API}/ecoparques/${eco}/aforo-dia-horario`, { method:'POST', headers:{ 'Content-Type':'application/json','Authorization':'Bearer '+token(), 'Accept':'application/json' }, body: JSON.stringify({fecha,id_horario,aforo})});
                if(!r.ok){ const txt=await r.text(); alert(depurarMensaje(txt,r.status)); return; }
                notifyOk('Aforo horario actualizado');

                const ecoparqueId = $('#ecoSelAforo').val();
                const fecha2 = $('#aforoFecha').val();
                  if (ecoparqueId && fecha2) {
                      cargarAforoPorMes(ecoparqueId, fecha2);
                  }

            } catch(e){ notifyWarn('Error: '+e.message); }
        }

        async function consultarDisponibilidad(){
            const eco=document.getElementById('ecoSelAforo')?.value;
            const fecha=document.getElementById('aforoFecha')?.value;
            if(!eco||!fecha){ notifyWarn('Seleccione ecoparque y fecha'); return; }
            try {
                const r = await fetch(`${API}/ecoparques/${eco}/disponibilidad?fecha=${encodeURIComponent(fecha)}`, { headers:{ 'Accept':'application/json','Authorization':'Bearer '+token() }});
                if(!r.ok){ const txt=await r.text(); showErr('#infoEco',{message:depurarMensaje(txt,r.status)}); return; }
                const res = await r.json();
                const html = `
                    <div class="alert alert-info">Cupo diario: <b>${res.cupo_diario}</b> | Fecha: ${escapeHtml(res.fecha)}</div>
                    <div class="table-responsive">
                    <table class="table">
                        <thead><tr><th>Horario</th><th>Aforo</th><th>Ocupado</th><th>Disponible</th></tr></thead>
                        <tbody>${(res.horarios||[]).map(h=>`
                        <tr>
                            <td>${escapeHtml(h.horario)}</td><td>${h.aforo}</td><td>${h.ocupado}</td>
                            <td class="${h.disponible===0?'text-danger':''}">${h.disponible}</td>
                        </tr>`).join('')}
                        </tbody>
                    </table>
                    </div>`;
                document.getElementById('dispWrap').innerHTML = html;
            } catch(e){ showErr('#infoEco',{message:e.message}); }
        }

        // STATS
        async function cargarStats(){
            const eco=document.getElementById('ecoSelStats')?.value;
            const from=document.getElementById('statsFrom')?.value;
            const to=document.getElementById('statsTo')?.value;
            const gran=document.getElementById('statsGran')?.value;
            const qs=new URLSearchParams({from,to,granularity:gran}).toString();
            try {
                const r = await fetch(`${API}/ecoparques/${eco}/stats?${qs}`, { headers:{ 'Accept':'application/json','Authorization':'Bearer '+token() }});
                if(!r.ok){ const txt=await r.text(); showErr('#statsWrap',{message:depurarMensaje(txt,r.status)}); return; }
                const res = await r.json();
                const html = `
                    <div class="table-responsive">
                    <table class="table">
                        <thead><tr><th>Bucket</th><th>Reservas</th><th>Cupos</th></tr></thead>
                        <tbody>${(res.series||[]).map(s=>`<tr><td>${escapeHtml(s.bucket)}</td><td>${s.reservas}</td><td>${s.cupos}</td></tr>`).join('')}</tbody>
                    </table>
                    </div>`;
                document.getElementById('statsWrap').innerHTML=html;
            } catch(e){ showErr('#statsWrap',{message:e.message}); }
        }

        // init
        document.addEventListener('DOMContentLoaded',()=>{ cargarEcoparques(); });


        /* ----------------------------------------------------------------- */
           // Lógica de los eventos
            $(function() {
                // Si tienes un $.ajaxSetup, asegúrate de que el token esté correcto.
                const token = localStorage.getItem('sanctum_token');
                if (token) {
                    $.ajaxSetup({ headers: { 'Accept': 'application/json', 'Authorization': 'Bearer ' + token } });
                }

                // Al cambiar el selector de Ecoparque en la pestaña de acceso
                $('#selEcoparqueAccess').on('change', function() {
                    //alert($(this).val());
                    loadEcoparqueUsers($(this).val());
                });

                // Abrir modal para crear
                $('#btnAddEcoparqueUser').on('click', async () => {
                    const ecoparque_id = $('#selEcoparqueAccess').val();
                    if (!ecoparque_id) { 
                      //alert('Seleccione un ecoparque primero.');
                      Swal.fire('Error', 'Seleccione un ecoparque primero.', 'error');

                     return; }

                    $('#errEcoparqueUser').addClass('d-none');
                    $('#frmEcoparqueUser')[0].reset();
                    $('#frmEcoparqueUser [name="id"]').val('');
                    $('#frmEcoparqueUser [name="ecoparque_id"]').val(ecoparque_id);
                    
                    // Deshabilitar el select de ecoparques en modo de creación
                    $('#mdlEcoparqueUser [name="ecoparque_id"]').prop('disabled', false);
                    $('#mdlEcoparqueUser [name="user_id"]').prop('disabled', false);

                    await cargarUsuariosSelect();
                    $('#mdlEcoparqueUser').modal('show');
                });

              // Modifica el evento de guardar
               $('#btnSaveEcoparqueUser').on('click', () => {
                    const id = $('#frmEcoparqueUser [name="id"]').val();
                    const user_id = $('#frmEcoparqueUser [name="user_id"]').val();
                    const ecoparque_id = $('#selEcoparqueAccess').val();

                    if (!ecoparque_id) {
                        Swal.fire('Error', 'Debe seleccionar un ecoparque en el filtro de la página para continuar.', 'error');
                        return;
                    }

                    const selectedPermissions = [];
                    $('#permissionsCheckboxes input.permission-checkbox:checked').each(function() {
                        selectedPermissions.push($(this).val());
                    });

                    const data = { user_id, ecoparque_id, permissions: selectedPermissions };

                    // Construimos la petición AJAX. La lógica de PUT o POST se basa en si hay un 'id'
                    const req = id
                        ? $.ajax({ url: `${API_URL}/ecoparques/${ecoparque_id}/users/${id}`, type: 'PUT', data: { permissions: selectedPermissions } })
                        : $.post(`${API_URL}/ecoparques/${ecoparque_id}/users`, data);

                    // Manejador de la promesa para éxito o fracaso
                    req.done(res => {
                        // En caso de éxito:
                        Swal.fire('¡Éxito!', res.message, 'success'); // Muestra el mensaje de éxito del backend
                        $('#mdlEcoparqueUser').modal('hide'); // Cierra el modal
                        cargarTablaEcoparqueUser(ecoparque_id); // Recarga la tabla para mostrar los cambios
                    }).fail(jqXHR => {
                        // En caso de error:
                        const message = jqXHR.responseJSON?.message || 'Ocurrió un error inesperado.';
                        Swal.fire('Error', message, 'error'); // Muestra el mensaje de error del backend
                    });
              });
              
              // Modifica el evento de editar para marcar los checkboxes
              $('#tblEcoparqueUsers').on('click', '[data-edit-id]', function() {
                 $('#mdlEcoparqueUser').modal('show');

                const id = $(this).data('edit-id');
                const tr = $(this).closest('tr');
                const ecoparque_id = $('#selEcoparqueAccess').val();

                // 💡 Paso 1: Reinicia el formulario
                $('#frmEcoparqueUser')[0].reset();
                $('#permissionsCheckboxes input.permission-checkbox').prop('checked', false);
                
                // 💡 Paso 2: Llenar los campos de usuario y ecoparque
                $('#frmEcoparqueUser [name="id"]').val(id);
                $('#frmEcoparqueUser [name="ecoparque_id"]').val(ecoparque_id).prop('disabled', true);
                $('#mdlEcoparqueUser [name="user_id"]').prop('disabled', true);

             
                
                // Obtener los datos del usuario de la tabla
                const userIdFromTable = tr.data('user-id');
                const userNameFromTable = tr.find('td:eq(1)').text();
                const userEmailFromTable = tr.find('td:eq(2)').text();

                $('#mdlEcoparqueUser [name="user_id"]').html(new Option(`${userNameFromTable} (${userEmailFromTable})`, userIdFromTable, true, true));

                // Obtener los permisos del JSON de la fila de la tabla
                const permissions = JSON.parse(tr.find('code').text() || '[]'); // Fallback a un array vacío
                
                // 💡 Paso 3: Asegurar que los checkboxes están renderizados ANTES de marcarlos
                // Si los permisos ya se cargaron, se ejecuta de inmediato.
                const promise = predefinedPermissions.length > 0 ? $.Deferred().resolve().promise() : loadAndRenderPermissions();

                promise.then(() => {
                    if (Array.isArray(permissions)) {
                        permissions.forEach(p => {
                            const checkboxId = `#perm-${p}`;
                            if ($(checkboxId).length) { // Verificamos que el checkbox exista
                                $(checkboxId).prop('checked', true);
                            }
                        });
                    }
                });

            });
                
                // Eliminar relación
                $('#tblEcoparqueUsers').on('click', '[data-del-id]', function() {
                    const id = $(this).data('del-id');
                    const ecoparque_id = $('#selEcoparqueAccess').val();
                    if (!confirm('¿Desea eliminar el acceso de este usuario a este ecoparque?')) return;
                    
                    $.ajax({ url: `${API_URL}/ecoparques/${ecoparque_id}/users/${id}`, type: 'DELETE' })
                        .done(() => loadEcoparqueUsers(ecoparque_id))
                        .fail(err => alert((err.responseJSON || {}).message || 'No se pudo eliminar.'));
                });

                // Inicialización: cargar los ecoparques disponibles
                cargarEcoparquesSelect();
            });


    
            // Asegúrate de que esta función esté definida antes del manejador del botón de guardar
            function cargarTablaEcoparqueUser(ecoparqueId) {
                if (!ecoparqueId) {
                    // Limpiamos la tabla si no hay un ecoparque seleccionado
                    $('#tblEcoparqueUsers tbody').empty();
                    return;
                }

                const API_URL = '/api/v1';
                
                // Realizamos la llamada AJAX a la API para obtener los usuarios del ecoparque
                $.ajax({
                    url: `${API_URL}/ecoparques/${ecoparqueId}/users`,
                    type: 'GET'
                }).done(res => {
                    const tbody = $('#tblEcoparqueUsers tbody');
                    tbody.empty();

                    if (res.length > 0) {
                        res.forEach(item => {
                            // 💡 Código corregido: Mostramos el array como una cadena de texto simple
                            const permissionsString = Array.isArray(item.permissions) ? item.permissions.join(', ') : '';


                         const newRow = `<tr>
                            <td>${item.user_name}</td>
                            <td><small class="text-muted">${item.user_email}</small></td>
                            <td><code>${item.permissions ? JSON.stringify(item.permissions) : ''}</code></td>
                            <td class="text-end">
                                <button class="btn btn-sm btn-warning" data-edit-id="${item.id}"><i class="ti ti-edit"></i></button>
                                <button class="btn btn-sm btn-danger" data-del-id="${item.id}"><i class="ti ti-trash"></i></button>
                            </td>
                        </tr>`;

                            tbody.append(newRow);
                        });
                    } else {
                        const noDataRow = `<tr><td colspan="5" class="text-center">No hay usuarios asignados a este ecoparque.</td></tr>`;
                        tbody.append(noDataRow);
                    }
                }).fail(jqXHR => {
                    const message = jqXHR.responseJSON?.message || 'Error al cargar la tabla.';
                    Swal.fire('Error', message, 'error');
                    $('#tblEcoparqueUsers tbody').empty().append(`<tr><td colspan="5" class="text-danger text-center">${message}</td></tr>`);
                });
            }
        /* ----------------------------------------------------------------- */
        //const API_URL = '/api/v1';
        /* ----------------------------------------------------------------- */
              function cargarEcoparquesHorarios() {

                  $.ajax({
                    headers: { 'Accept': 'application/json', 'Authorization': 'Bearer ' + token() },
                      url: `${API_URL}/ecoparques-horarios`,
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

              // 💡 Evento que se dispara al hacer clic en la pestaña de Horarios
            $('#ecoTabs a[href="#tab-horarios"]').on('shown.bs.tab', function (e) {
                cargarEcoparquesHorarios();
            });
            
            // Evento para cargar horarios cuando se selecciona un ecoparque en el tab de horarios
            $('#ecoSelHor').on('change', function() {
                const ecoId = $(this).val();
                if (ecoId) {
                    cargarHorarios();
                } else {
                    $('#tablaHorarios tbody').html('<tr><td colspan="4" class="text-center text-muted">Seleccione un ecoparque</td></tr>');
                }
            });


            function cargarEcoparquesAforo() {
                $.ajax({
                    headers: { 'Accept': 'application/json', 'Authorization': 'Bearer ' + token() },
                    url: `${API_URL}/ecoparques-horarios`,
                    type: 'GET',
                    success: function(res) {
                        const $selector = $('#ecoSelAforo');
                        $selector.empty();
                        
                        if (res.length > 0) {
                            $selector.append('<option value="">Seleccione un Ecoparque</option>');
                            res.forEach(item => {
                                $selector.append(new Option(item.name, item.id));
                            });
                        } else {
                            $selector.append('<option value="">No tiene permisos para gestionar aforo</option>').prop('disabled', true);
                        }
                    },
                    error: function() {
                        Swal.fire('Error', 'No se pudo cargar la lista de ecoparques para aforo.', 'error');
                    }
                });
            }

            $('#ecoTabs a[href="#tab-aforo"]').on('shown.bs.tab', function (e) {
                cargarEcoparquesAforo();
            });
            
            // Evento para cargar horarios del selector de aforo cuando se selecciona un ecoparque
            $('#ecoSelAforo').on('change', function() {
                const ecoparqueId = $(this).val();
                if (ecoparqueId) {
                    // Cargar los horarios en el selector
                    cargarSelectHorariosAforo(ecoparqueId);
                    
                    // Si también hay una fecha seleccionada, cargar las tablas de aforo
                    const fecha = $('#aforoFecha').val();
                    if (fecha) {
                        cargarAforoPorMes(ecoparqueId, fecha);
                    }
                } else {
                    // Limpiar el selector de horarios
                    $('#aforoHorario').html('<option value="">Seleccione primero un Ecoparque</option>');
                    
                    // Limpiar las tablas
                    $('#tablaAforoDiario tbody').html('<tr><td colspan="3" class="text-center">Seleccione un ecoparque y una fecha.</td></tr>');
                    $('#tablaAforoHorario tbody').html('<tr><td colspan="3" class="text-center">Seleccione un ecoparque y una fecha.</td></tr>');
                }
            });


        /* ----------------------------------------------------------------- */
        //aforos creados por mes

              /**
             * Carga el aforo de un ecoparque para un mes y llena las tablas.
             * @param {string|number} ecoparqueId
             * @param {string} fecha
             */
            function cargarAforoPorMes(ecoparqueId, fecha) {
                const $tablaDiario = $('#tablaAforoDiario tbody');
                const $tablaHorario = $('#tablaAforoHorario tbody');

                $tablaDiario.empty().append(`<tr><td colspan="3" class="text-center">Cargando...</td></tr>`);
                $tablaHorario.empty().append(`<tr><td colspan="3" class="text-center">Cargando...</td></tr>`);
                $('#cupoDiarioDisplay').hide();

                if (!ecoparqueId || !fecha) {
                    $tablaDiario.empty().append(`<tr><td colspan="3" class="text-center">Seleccione un ecoparque y una fecha.</td></tr>`);
                    $tablaHorario.empty().append(`<tr><td colspan="3" class="text-center">Seleccione un ecoparque y una fecha.</td></tr>`);
                    return;
                }

                $.ajax({
                    headers: { 'Accept': 'application/json', 'Authorization': 'Bearer ' + token() },
                    url: `${API_URL}/reservas/aforo-por-mes/${ecoparqueId}?fecha=${fecha}`,
                    type: 'GET',
                    success: function(res) {
                        // Llenar tabla de Aforo Diario
                        $tablaDiario.empty();
                        if (res.length > 0) {
                              const aforoDiarioFiltrado = res.filter(item => item.cupo_diario > 0);
                              if (aforoDiarioFiltrado.length > 0) {
                                  const rows = aforoDiarioFiltrado.map(item => `
                                      <tr>
                                          <td>${item.fecha}</td>
                                          <td>${item.cupo_diario}</td>
                                          <td>
                                              <button class="btn btn-sm btn-danger btn-delete-aforo-dia" data-id="${item.id_aforo_dia}" data-ecoparque="${ecoparqueId}" data-fecha="${item.fecha}"><i class="ti ti-trash"></i></button>
                                          </td>
                                      </tr>
                                  `).join('');
                                $tablaDiario.append(rows);

                             } else {
                                $tablaDiario.append(`<tr><td colspan="3" class="text-center">No hay aforo diario registrado para este mes.</td></tr>`);
                            }
                        } else {
                            $tablaDiario.append(`<tr><td colspan="3" class="text-center">No hay aforo diario registrado para este mes.</td></tr>`);
                        }

                        // Llenar tabla de Aforo por Horario
                        $tablaHorario.empty();
                        let allHorarioRows = '';
                        if (res.length > 0) {
                            res.forEach(item => {
                                if (item.horarios.length > 0) {
                                    allHorarioRows += `<tr><td colspan="3" class="table-secondary fw-bold text-center">Horarios para ${item.fecha}</td></tr>`;
                                    const horarioRows = item.horarios.map(h => `
                                        <tr>
                                            <td>${h.horario}</td>
                                            <td>${h.aforo}</td>
                                            <td>
                                                <button class="btn btn-sm btn-danger btn-delete-aforo-horario" data-id="${h.id}" data-ecoparque="${ecoparqueId}" data-horario-id="${h.id_horario}" data-fecha="${item.fecha}"><i class="ti ti-trash"></i></button>
                                            </td>
                                        </tr>
                                    `).join('');
                                    allHorarioRows += horarioRows;
                                }
                            });
                            $tablaHorario.append(allHorarioRows);
                        } else {
                            $tablaHorario.append(`<tr><td colspan="3" class="text-center">No hay aforo por horario registrado en este mes.</td></tr>`);
                        }
                    },
                    error: function() {
                        Swal.fire('Error', 'No se pudo cargar el aforo mensual.', 'error');
                        $tablaDiario.empty().append(`<tr><td colspan="3" class="text-danger text-center">Error al cargar los datos</td></tr>`);
                        $tablaHorario.empty().append(`<tr><td colspan="3" class="text-danger text-center">Error al cargar los datos</td></tr>`);
                    }
                });
            }

            // 💡 Evento que se dispara al cambiar la fecha (el cambio de ecoparque ya está manejado arriba)
            $('#aforoFecha').on('change', function() {
              
                const ecoparqueId = $('#ecoSelAforo').val();
                const fecha = $(this).val();
                if (ecoparqueId && fecha) {
                    cargarAforoPorMes(ecoparqueId, fecha);
                }
            });


            // Evento para eliminar un aforo diario
            $(document).on('click', '.btn-delete-aforo-dia', function() {
                const id = $(this).data('id');
                const ecoparqueId = $('#ecoSelAforo').val();
                const fecha = $('#fechaAforo').val();
                
                if (confirm('¿Estás seguro de que deseas eliminar este aforo diario?')) {
                    $.ajax({
                        headers: { 'Accept': 'application/json', 'Authorization': 'Bearer ' + token() },
                        url: `${API_URL}/reservas/aforo-dia/${id}`,
                        type: 'DELETE',
                        success: function() {
                            Swal.fire('Eliminado!', 'El aforo diario ha sido eliminado.', 'success');
                            cargarAforoPorMes(ecoparqueId, fecha); // Recargar la tabla

                                  const fecha2 = $('#aforoFecha').val();
                                  if (ecoparqueId && fecha2) {
                                      cargarAforoPorMes(ecoparqueId, fecha2);
                                  }

                        },
                        error: function() {
                            Swal.fire('Error', 'No se pudo eliminar el aforo diario.', 'error');
                        }
                    });
                }
            });

            // Evento para eliminar un aforo por horario
            $(document).on('click', '.btn-delete-aforo-horario', function() {
                const id = $(this).data('id');
                const ecoparqueId = $('#ecoSelAforo').val();
                const fecha = $('#fechaAforo').val();

                if (confirm('¿Estás seguro de que deseas eliminar este aforo por horario?')) {
                    $.ajax({
                        headers: { 'Accept': 'application/json', 'Authorization': 'Bearer ' + token() },
                        url: `${API_URL}/reservas/aforo-horario/${id}`,
                        type: 'DELETE',
                        success: function() {
                            Swal.fire('Eliminado!', 'El aforo por horario ha sido eliminado.', 'success');
                            cargarAforoPorMes(ecoparqueId, fecha); // Recargar la tabla

                            const fecha2 = $('#aforoFecha').val();
                              if (ecoparqueId && fecha2) {
                                  cargarAforoPorMes(ecoparqueId, fecha2);
                              }
                        },
                        error: function() {
                            Swal.fire('Error', 'No se pudo eliminar el aforo por horario.', 'error');
                        }
                    });
                }
            });
        /* ----------------------------------------------------------------- */


        /* ----------------------------------------------------------------- */
        // FUNCIONALIDAD ESPECÍFICA: LLENAR SELECT DE HORARIOS EN TAB DE AFORO
        /* ----------------------------------------------------------------- */

        /**
         * Carga los horarios de un ecoparque y los muestra en el select de aforo.
         * @param {string|number} ecoparqueId
         */
        function cargarSelectHorariosAforo(ecoparqueId) {
            const $selector = $('#aforoHorario');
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
    </script>
@endsection
