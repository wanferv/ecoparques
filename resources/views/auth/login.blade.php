<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width="device-width, initial-scale=1.0">
    <title>Acceso EcoParques - Autenticación Federada</title>
    <link href="https://cdn.jsdelivr.net/npm/@tabler/core@latest/dist/css/tabler.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css" rel="stylesheet">
    <style>
        .gradient-background {
            background: linear-gradient(135deg, #14288c 0%, #1e40af 100%);
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 0.75rem;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 100%;
            margin: 0 auto;
        }
        .pulse-animation {
            animation: pulse 2s infinite;
        }
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }
        .fade-in {
            animation: fadeIn 1s ease-in;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body class="gradient-background min-vh-100 d-flex align-items-center justify-content-center p-3">
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-xl-4 col-lg-5 col-md-6 col-sm-11">
                <div class="glass-card p-3 p-sm-4 fade-in">
                    <div class="text-center mb-3">
                        <img src="{{ asset('images/ecoparques.png') }}" alt="EcoParques Logo" class="mb-3 img-fluid" style="max-height: 50px">
                        <h1 class="h4 text-primary mb-2">Bienvenido a EcoParques</h1>
                        <div class="text-secondary mb-3 small">
                            Sistema de Gestión Integrado de Reservas y Servicios
                        </div>
                    </div>

                    <div class="alert alert-info bg-light-lt border-0 mb-3">
                        <div class="d-flex">
                            <div>
                                <i class="ti ti-info-circle fs-3 me-2"></i>
                            </div>
                            <div>
                                <h4 class="alert-title h5">Autenticación Federada</h4>
                                <div class="text-secondary small">
                                    Este sistema utiliza autenticación centralizada. Para acceder, por favor inicie sesión a través del portal principal.
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="text-center">
                        <a href="{{ config('app.parent_url', 'http://localhost:8000') }}" 
                           class="btn btn-primary w-100 w-sm-auto px-4 pulse-animation">
                            <i class="ti ti-login me-2"></i>
                            <span class="d-none d-sm-inline">Iniciar Sesión en Portal Principal</span>
                            <span class="d-sm-none">Iniciar Sesión</span>
                        </a>

                        <div class="mt-3 text-secondary small">
                            <i class="ti ti-shield-lock me-1"></i>
                            Conexión segura mediante SSO
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/@tabler/core@latest/dist/js/tabler.min.js"></script>

    <script>
        // Prevenir navegación hacia atrás después del logout
        window.addEventListener('load', function() {
            console.log("aqui 1");
            if (performance.navigation.type === 2) { // 2 = navegación hacia atrás
                if (!getToken()) {
                    console.log("Redirigiendo al login");
                    window.location.href = '{{ route("login") }}';
                }
            }
        });

        function getToken() {
            return localStorage.getItem('token');
        }

        function cerrarSesion() {
            // Limpiar el almacenamiento local
            localStorage.removeItem('token');
            localStorage.removeItem('user');
            // Redirigir al usuario a la página de login
            window.location.href = '{{ route("login") }}';
        }
    </script>
</body>
</html>
