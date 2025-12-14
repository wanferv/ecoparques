@extends('layouts.tabler')
@section('title','Auditoría del Sistema')

@section('content')
<style>
/* --------- Responsive & UX tweaks --------- */
@media (max-width: 992px){
  .filters-inline-actions { display: none !important; }
  #tbl-audit { font-size:.875rem; }
  #tbl-audit td, #tbl-audit th { padding:.45rem .5rem; }
  .card .form-label{ font-size:.8rem; }
}

  /* Opcional: que el header no “salte” al abrir filtros en móvil */
  .card-header{ display:block; }
  
  @media (max-width: 991.98px){
    #filtros .form-label{ font-size:.82rem; }
  }
.table thead th{ position:sticky; top:0; background:var(--tblr-bg-surface,#fff); z-index:1; }
.text-truncate-140{ max-width:140px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap; }
.text-truncate-160{ max-width:160px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap; }
.empty-state{ padding:2rem; text-align:center; color:var(--tblr-muted); }
</style>

<div class="card shadow rounded-xl">
  <div class="card-header pb-2">

  <!-- Búsqueda rápida + acciones -->
  <div class="row g-2 align-items-center">
    <div class="col-12 col-lg-6">
      <div class="input-group">
        <span class="input-group-text"><i class="ti ti-search"></i></span>
        <input id="f-text" class="form-control" placeholder="Buscar… (servicio, operación, ruta, usuario, error)">
      </div>
    </div>

    <!-- Acciones (desktop) -->
    <div class="col-12 col-lg-6 d-none d-lg-flex justify-content-end gap-2">
      <button id="btn-search" class="btn btn-primary">
        <i class="ti ti-filter-search"></i> Buscar
      </button>
      <button id="btn-clear" class="btn btn-white">
        <i class="ti ti-eraser"></i> Limpiar
      </button>
      <div class="btn-group">
        <button id="btn-exp-csv" class="btn btn-white">
          <i class="ti ti-file-type-csv"></i> CSV
        </button>
      </div>
      <button class="btn btn-white d-lg-none" data-bs-toggle="collapse" data-bs-target="#filtros">
        <i class="ti ti-adjustments"></i> Filtros
      </button>
    </div>

    <!-- Toggle filtros (móvil) -->
    <div class="col-12 d-flex d-lg-none justify-content-between">
      <button class="btn btn-white" data-bs-toggle="collapse" data-bs-target="#filtros">
        <i class="ti ti-adjustments"></i> Filtros
      </button>
      <div class="d-flex gap-2">
        <button id="btn-search-xs" class="btn btn-primary"><i class="ti ti-search"></i></button>
        <button id="btn-clear-xs" class="btn btn-white"><i class="ti ti-eraser"></i></button>
        <button id="btn-exp-csv-xs" class="btn btn-white"><i class="ti ti-file-type-csv"></i></button>
      </div>
    </div>
  </div>

  <!-- Filtros -->
  <div id="filtros" class="collapse show mt-3">
    <div class="row g-2">
      <div class="col-6 col-md-3 col-lg-2">
        <label class="form-label mb-1">Canal</label>
        <select id="f-channel" class="form-select">
          <option value="">Todos</option>
          <option>soap</option><option>db</option><option>http</option><option>job</option><option>cli</option>
        </select>
      </div>

      <div class="col-6 col-md-3 col-lg-2">
        <label class="form-label mb-1">Servicio</label>
        <select id="f-service" class="form-select"><option value="">Todos</option></select>
      </div>

      <div class="col-6 col-md-3 col-lg-2">
        <label class="form-label mb-1">Operación</label>
        <select id="f-operation" class="form-select"><option value="">Todas</option></select>
      </div>

      <div class="col-6 col-md-3 col-lg-2">
        <label class="form-label mb-1">Éxito</label>
        <select id="f-success" class="form-select">
          <option value="">Todos</option><option value="1">OK</option><option value="0">Error</option>
        </select>
      </div>

      <div class="col-6 col-md-3 col-lg-2">
        <label class="form-label mb-1">Usuario</label>
        <input id="f-username" type="text" class="form-control" placeholder="usuario@dominio">
      </div>

      <div class="col-6 col-md-3 col-lg-2">
        <label class="form-label mb-1">IP</label>
        <input id="f-ip" type="text" class="form-control" placeholder="x.x.x.x">
      </div>

      <div class="col-12 col-lg-4">
        <label class="form-label mb-1">Correlación (UUID)</label>
        <input id="f-cid" type="text" class="form-control" placeholder="correlation_id">
      </div>

      <div class="col-6 col-md-3 col-lg-2">
        <label class="form-label mb-1">Desde</label>
        <input id="f-from" type="datetime-local" class="form-control">
      </div>

      <div class="col-6 col-md-3 col-lg-2">
        <label class="form-label mb-1">Hasta</label>
        <input id="f-to" type="datetime-local" class="form-control">
      </div>

      <div class="col-4 col-md-2 col-lg-2">
        <label class="form-label mb-1">Orden</label>
        <select id="f-sort" class="form-select">
          <option value="created_at">Fecha</option>
          <option value="duration_ms">Duración</option>
          <option value="service">Servicio</option>
          <option value="operation">Operación</option>
          <option value="status_code">Código</option>
        </select>
      </div>

      <div class="col-4 col-md-2 col-lg-1">
        <label class="form-label mb-1">Dir</label>
        <select id="f-dir" class="form-select">
          <option value="desc">Desc</option><option value="asc">Asc</option>
        </select>
      </div>

      <div class="col-4 col-md-2 col-lg-1">
        <label class="form-label mb-1">Por pág.</label>
        <select id="f-per" class="form-select">
          <option>20</option><option>50</option><option>100</option>
        </select>
      </div>
    </div>
  </div>

  <!-- KPIs -->
  <div class="mt-3">
    <div class="row g-2 row-deck">
      <div class="col-6 col-md-3">
        <div class="card card-sm h-100">
          <div class="card-body py-2">
            <div class="text-muted">Totales</div>
            <div id="k-total" class="h3 mb-0">0</div>
          </div>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="card card-sm h-100">
          <div class="card-body py-2">
            <div class="text-green">Éxitos</div>
            <div id="k-ok" class="h3 mb-0">0</div>
          </div>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="card card-sm h-100">
          <div class="card-body py-2">
            <div class="text-danger">Errores</div>
            <div id="k-fail" class="h3 mb-0">0</div>
          </div>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="card card-sm h-100">
          <div class="card-body py-2">
            <div class="">P95 ms</div>
            <div id="k-p95" class="h3 mb-0">0</div>
          </div>
        </div>
      </div>
    </div>
  </div>

</div>

  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-hover" id="tbl-audit">
        <thead>
          <tr>
            <th>Fecha</th><th>Canal</th><th>Servicio</th><th>Operación</th>
            <th>Acción</th><th>Usuario</th><th>IP</th><th>Estado</th>
            <th>ms</th><th>Código</th><th>Correlación</th><th></th>
          </tr>
        </thead>
        <tbody></tbody>
      </table>
    </div>
    <div id="audit-info" class="text-muted mt-2"></div>
    <div id="audit-pag" class="d-flex justify-content-center mt-2"></div>
  </div>
</div>

<!-- Modal detalle -->
<div class="modal modal-blur fade" id="modalAudit" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header"><h5 class="modal-title"><i class="ti ti-clipboard-text"></i> Detalle</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button></div>
      <div class="modal-body">
        <div class="row g-3">
          <div class="col-md-6">
            <div class="card card-sm"><div class="card-body small" id="audit-meta"></div></div>
            <div class="card mt-2">
              <div class="card-header"><b>Cambios (BD)</b></div>
              <div class="card-body"><pre id="audit-changes" class="mb-0" style="white-space:pre-wrap"></pre></div>
            </div>
          </div>
          <div class="col-md-6">
            <div class="card card-sm">
              <div class="card-header d-flex justify-content-between align-items-center">
                <b>Headers / Hash</b>
                <button id="btn-open-corr" class="btn btn-sm btn-primary"><i class="ti ti-link"></i> Correlación</button>
              </div>
              <div class="card-body"><pre id="audit-headers" class="mb-0"></pre></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Modal correlación -->
<div class="modal modal-blur fade" id="modalCorr" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header"><h5 class="modal-title"><i class="ti ti-route"></i> Flujo por correlación</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button></div>
      <div class="modal-body">
        <div class="table-responsive">
          <table class="table" id="tbl-corr">
            <thead><tr><th>Fecha</th><th>Canal</th><th>Servicio</th><th>Operación</th><th>Acción</th><th>ms</th><th>Estado</th></tr></thead>
            <tbody></tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@section('js')


<script>
(function(){
    function getToken() {
        return localStorage.getItem('sanctum_token');
    }

    //alert(getToken());
  const H = {'Authorization':'Bearer '+getToken()};
  let page=1;

  function params(){
    return {
      page,
      per_page: $('#f-per').val(),
      sort: $('#f-sort').val(),
      dir: $('#f-dir').val(),
      text: $('#f-text').val().trim(),
      channel: $('#f-channel').val(),
      service: $('#f-service').val(),
      operation: $('#f-operation').val(),
      success: $('#f-success').val(),
      username: $('#f-username').val().trim(),
      ip: $('#f-ip').val().trim(),
      cid: $('#f-cid').val().trim(),
      date_from: $('#f-from').val(),
      date_to: $('#f-to').val(),
    };
  }
  function qs(o){
    return Object.entries(o)
      .filter(([k,v])=>v!==''&&v!=null&&!(Array.isArray(v)&&!v.length))
      .map(([k,v])=>Array.isArray(v)?v.map(x=>`${encodeURIComponent(k)}[]=${encodeURIComponent(x)}`).join('&'):`${encodeURIComponent(k)}=${encodeURIComponent(v)}`)
      .join('&');
  }

  function fillSelect(sel, arr){
    const curr=$(sel).val()||'';
    const $s=$(sel); $s.empty().append('<option value="">Todos</option>');
    (arr||[]).forEach(x=>$s.append(`<option value="${x}">${x}</option>`));
    if(curr) $s.val(curr);
  }

  function loadMeta(){
    const q = qs({date_from:$('#f-from').val(), date_to:$('#f-to').val()});
    $.ajax({ 
      url:'/api/auditoria/meta'+(q?'?'+q:''), 
        headers: {
          'Authorization': 'Bearer ' + getToken()
        },
     })
      .done(m=>{
        if(m.channels?.length){
          const $c=$('#f-channel'); const curr=$c.val()||'';
          $c.empty().append('<option value="">Todos</option>');
          m.channels.forEach(x=>$c.append(`<option value="${x}">${x}</option>`));
          if(curr) $c.val(curr);
        }
        fillSelect('#f-service', m.services);
        fillSelect('#f-operation', m.operations);
      });
  }

  function loadStats(){
    const q = qs({date_from:$('#f-from').val(), date_to:$('#f-to').val()});
    $.ajax({ url:'/api/auditoria/stats'+(q?'?'+q:''), headers:H })
      .done(s=>{
        $('#k-total').text(s.total||0);
        $('#k-ok').text(s.success||0);
        $('#k-fail').text(s.failed||0);
        $('#k-p95').text(s.p95_ms||0);
      });
  }

  function loadLogs(){
    const q = qs(params());
    const $body = $('#tbl-audit tbody');
    $body.html(`<tr><td colspan="12" class="text-center py-4">
      <div class="spinner-border" role="status" aria-label="Cargando"></div>
    </td></tr>`);

    $.ajax({ url:'/api/auditoria?'+q, headers:H }).done(res=>{
      const rows = (res.data||[]).map(r=>{
        const ok = r.success ? '<span class="badge bg-success">OK</span>' : '<span class="badge bg-danger">ERR</span>';
        return `<tr>
          <td>${r.created_at}</td>
          <td><span class="badge bg-muted text-white">${r.channel??''}</span></td>
          <td class="text-truncate-140" title="${r.service??''}">${r.service??''}</td>
          <td class="text-truncate-160" title="${r.operation??''}">${r.operation??''}</td>
          <td>${r.action??''}</td>
          <td class="text-truncate-140" title="${r.username??''}">${r.username??''}</td>
          <td>${r.client_ip??''}</td>
          <td>${ok}</td>
          <td>${r.duration_ms??''}</td>
          <td>${r.status_code??''}</td>
          <td><code title="${r.correlation_id||''}">${(r.correlation_id||'').slice(0,8)}…</code></td>
          <td><button class="btn btn-sm btn-white" data-id="${r.id}" data-cid="${r.correlation_id}" onclick="AUD.view(this)" title="Ver detalle"><i class="ti ti-eye"></i></button></td>
        </tr>`;
      }).join('');

      if(!rows){
        $body.html(`<tr><td colspan="12"><div class="empty-state">
          <i class="ti ti-database-search" style="font-size:2rem"></i><br>No hay resultados con los filtros actuales
        </div></td></tr>`);
      } else {
        $body.html(rows);
      }

      $('#audit-info').text(`Mostrando ${res.from} a ${res.to} de ${res.total}`);

      // paginación
      let pg=''; const cp=res.current_page, lp=res.last_page;
      if(cp>1) pg+=`<li class="page-item"><a class="page-link" href="#" data-p="${cp-1}">‹</a></li>`;
      const maxPages = Math.min(lp, 9);
      let start = Math.max(1, cp-4), end = Math.min(lp, start+maxPages-1);
      if (end-start<maxPages-1) start = Math.max(1, end-maxPages+1);
      for(let i=start;i<=end;i++)
        pg+=`<li class="page-item ${i===cp?'active':''}"><a class="page-link" href="#" data-p="${i}">${i}</a></li>`;
      if(cp<lp) pg+=`<li class="page-item"><a class="page-link" href="#" data-p="${cp+1}">›</a></li>`;
      $('#audit-pag').html(`<ul class="pagination">${pg}</ul>`);
    });
  }

  // Events
  $('#audit-pag').on('click','a.page-link',function(e){e.preventDefault(); page=parseInt($(this).data('p')); loadLogs();});
  $('#btn-search').on('click',()=>{ page=1; loadLogs(); loadStats(); });
  $('#btn-clear').on('click',()=>{ 
    $('#f-text,#f-username,#f-ip,#f-cid,#f-from,#f-to').val('');
    $('#f-channel,#f-service,#f-operation,#f-success').val('');
    $('#f-sort').val('created_at'); $('#f-dir').val('desc'); $('#f-per').val('20');
    page=1; loadMeta(); loadStats(); loadLogs();
  });
  let t; $('#f-text').on('input',()=>{ clearTimeout(t); t=setTimeout(()=>{ page=1; loadLogs(); },400); });
  $('#f-from,#f-to').on('change',()=>{ loadMeta(); loadStats(); });
  $('#btn-exp-csv').on('click',()=>{ window.open('/api/auditoria/export/csv?'+qs(params()), '_blank'); });

  // Mobile buttons
  $('#btn-search-xs').on('click',()=>{ page=1; loadLogs(); loadStats(); });
  $('#btn-clear-xs').on('click',()=>{ $('#btn-clear').trigger('click'); });
  $('#btn-exp-csv-xs').on('click',()=>{ $('#btn-exp-csv').trigger('click'); });

  // Detail + correlation
  window.AUD = {
    view(btn){
      const id=$(btn).data('id'), cid=$(btn).data('cid');
      $.ajax({ url:'/api/auditoria/'+id, headers:H }).done(r=>{
        const L=r.log;
        $('#audit-meta').html(`
          <div><b>Fecha:</b> ${L.created_at}</div>
          <div><b>Canal:</b> ${L.channel??''}</div>
          <div><b>Servicio:</b> ${L.service??''}</div>
          <div><b>Operación:</b> ${L.operation??''}</div>
          <div><b>Acción:</b> ${L.action??''}</div>
          <div><b>Usuario:</b> ${L.username??''}</div>
          <div><b>IP:</b> ${L.client_ip??''}</div>
          <div><b>Estado:</b> ${L.success?'OK':'ERR'} (${L.status_code??''})</div>
          <div><b>Duración:</b> ${L.duration_ms??''} ms</div>
          <div><b>Correlación:</b> <code>${L.correlation_id??''}</code></div>
          <div><b>Hash:</b> <code>${(L.row_hash||'').slice(0,16)}…</code></div>
        `);
        $('#audit-changes').text(JSON.stringify(L.changes ?? {}, null, 2));
        const headers = {request_hash:L.request_hash, request_size:L.request_size, user_agent:L.user_agent, roles:L.roles};
        $('#audit-headers').text(JSON.stringify(headers, null, 2));
        $('#btn-open-corr').off('click').on('click',()=>AUD.corr(r.correlation?.correlation_id));
        new bootstrap.Modal(document.getElementById('modalAudit')).show();
      });
    },
    corr(cid){
      if(!cid) return;
      $.ajax({ url:'/api/auditoria/corr/'+cid, headers:H }).done(list=>{
        const rows=(list||[]).map(r=>`
          <tr>
            <td>${r.created_at}</td><td>${r.channel}</td><td>${r.service??''}</td>
            <td>${r.operation??''}</td><td>${r.action??''}</td>
            <td>${r.duration_ms??''}</td>
            <td>${r.success?'<span class="badge bg-success">OK</span>':'<span class="badge bg-danger">ERR</span>'}</td>
          </tr>`).join('');
        $('#tbl-corr tbody').html(rows);
        new bootstrap.Modal(document.getElementById('modalCorr')).show();
      });
    }
  };

  // Initial loads
  loadMeta(); loadStats(); loadLogs();
})();
</script>
@endsection
