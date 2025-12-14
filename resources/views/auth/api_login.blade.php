<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Ingreso</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center" style="min-height:100vh">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-5">
        <div class="card shadow-sm">
          <div class="card-body p-4">
            @if(session('err')) <div class="alert alert-danger">{{ session('err') }}</div> @endif
            <h5 class="mb-3">Ingreso federado</h5>
            <p class="text-muted">Serás redirigido al proveedor SSO.</p>
            <a href="{{ $loginUrl }}" class="btn btn-primary w-100">Continuar con SSO</a>
            <hr class="my-4">
            <small class="text-muted d-block">
              Si ya vienes del SSO y tienes <code>jwt_token</code>, pega aquí:
            </small>
            <form class="mt-2" method="GET" action="{{ route('sso.callback') }}">
              <input type="text" name="jwt_token" class="form-control mb-2" placeholder="jwt_token">
              <input type="hidden" name="redirect" value="{{ route('dashboard') }}">
              <button class="btn btn-outline-secondary w-100">Usar jwt_token</button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
