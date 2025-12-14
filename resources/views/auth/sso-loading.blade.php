<!DOCTYPE html>
<html>
<head>
    <title>Cargando sesión...</title>
{{--     /* ---------------------------ESTA NO SE EST AUSANDO--------------------------------------------------------- */
 --}}
</head>
<body>
    <h1>Iniciando sesión...</h1>
    <p>Por favor, espere mientras validamos su acceso.</p>

    <script>
        (async () => {
            const urlParams = new URLSearchParams(window.location.search);
            const jwtToken = urlParams.get('jwt_token');

            if (!jwtToken) {
                console.error('No se encontró JWT en la URL. Redirigiendo.');
                window.location.href = '/apilogin3';
                return;
            }

            try {
                // Llama a la nueva API de federación para procesar el token
                const response = await fetch('/api/v1/sso/federate', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({ jwt_token: jwtToken }),
                });

                const data = await response.json();

                if (response.ok && data.status === 'success') {
                    // Guarda el token en localStorage y redirige al dashboard
                    localStorage.setItem('sanctum_token', data.token);
                    window.location.href = '/dashboard';
                } else {
                    console.error('Error de autenticación:', data.message || 'Error desconocido.');
                    window.location.href = '/apilogin1';
                }

            } catch (error) {
                console.error('Fallo en la comunicación con la API:', error);
                window.location.href = '/apilogin2';
            }
        })();
    </script>
</body>
</html>