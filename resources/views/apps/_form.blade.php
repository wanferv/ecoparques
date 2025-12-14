@csrf
<div class="row g-3">
  <div class="col-md-6">
    <label class="form-label">Nombre</label>
    <input name="nombre" value="{{ old('nombre',$app->nombre ?? '') }}" class="form-control" required>
  </div>
  <div class="col-md-6">
    <label class="form-label">Icono (clase Tabler)</label>
    <input name="icono" value="{{ old('icono',$app->icono ?? 'ti-apps') }}" class="form-control">
  </div>
  <div class="col-12">
    <label class="form-label">Descripción</label>
    <textarea name="descripcion" class="form-control" rows="2">{{ old('descripcion',$app->descripcion ?? '') }}</textarea>
  </div>

  <div class="col-md-6">
    <label class="form-label">URL base</label>
    <input type="url" name="url_base" value="{{ old('url_base',$app->url_base ?? '') }}" class="form-control" required>
  </div>
  <div class="col-md-6">
    <label class="form-label">Protocolo</label>
    <select name="tipo_protocolo" class="form-select" required>
      @foreach(['SAML','OIDC','CAS','Custom'] as $opt)
        <option value="{{ $opt }}" @selected(old('tipo_protocolo',$app->tipo_protocolo ?? '')===$opt)>{{ $opt }}</option>
      @endforeach
    </select>
  </div>

  <div class="col-md-6">
    <label class="form-label">Entity ID (SAML)</label>
    <input name="entity_id" value="{{ old('entity_id',$app->entity_id ?? '') }}" class="form-control">
  </div>
  <div class="col-md-3">
    <label class="form-label">Client ID (OIDC)</label>
    <input name="client_id" value="{{ old('client_id',$app->client_id ?? '') }}" class="form-control">
  </div>
  <div class="col-md-3">
    <label class="form-label">Client Secret (OIDC)</label>
    <input name="client_secret" value="{{ old('client_secret') }}" class="form-control" placeholder="••••••">
    <small class="form-hint">Se guarda cifrado</small>
  </div>

  <div class="col-md-6">
    <label class="form-label">Metadata URL</label>
    <input type="url" name="metadata_url" value="{{ old('metadata_url',$app->metadata_url ?? '') }}" class="form-control">
  </div>
  <div class="col-md-3">
    <label class="form-label">Orden menú</label>
    <input type="number" name="orden_menu" value="{{ old('orden_menu',$app->orden_menu ?? 0) }}" class="form-control">
  </div>
  <div class="col-md-3">
    <label class="form-label">Visible</label>
    <select name="visible" class="form-select">
      <option value="1" @selected(old('visible',($app->visible ?? true))==1)>Sí</option>
      <option value="0" @selected(old('visible',($app->visible ?? true))==0)>No</option>
    </select>
  </div>

  <div class="col-12">
    <label class="form-label">Claims estáticos (JSON)</label>
    <textarea name="claims_static" class="form-control" rows="3"
      placeholder='{"iss":"portal","aud":"app"}'>{{ old('claims_static', isset($app)? json_encode($app->claims_static) : '') }}</textarea>
  </div>

  <div class="col-12 text-end">
    <a href="{{ route('apps.index') }}" class="btn btn-outline-secondary">Cancelar</a>
    <button class="btn btn-primary" type="submit">Guardar</button>
  </div>
</div>
