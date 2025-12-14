<!DOCTYPE html>
<html>
<head>
    <title>Cargando...</title>
</head>
<body>
    <script>
        // Guarda el token en el localStorage o sessionStorage
        const token = "{{ $token }}";
        alert('Token recibido: ' + token);
        if (token) {
            localStorage.setItem('sanctum_token', token);
            // Redirige al dashboard
            window.location.replace('/dashboard');
        } else {
            alert('Error: Token de autenticación no válido.');
            window.location.replace('/apilogin3');
        }
    </script>
</body>
</html>