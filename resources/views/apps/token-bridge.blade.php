<!DOCTYPE html>
<html>
<head>
    <title>Iniciando sesión...</title>
</head>
<body>
    <script>
        // Obtenemos el token que el backend nos pasó a la vista
        const sanctumToken = '{{ session('sanctum_token_yal') }}';
      
       // console.log('sanctumToken1:'+sanctumToken);
        if (sanctumToken) {
            // Guardamos el token en localStorage para que el JS del frontend lo pueda usar
            localStorage.setItem('sanctum_token', sanctumToken);
           // alert('sanctum_token:'+localStorage.getItem('sanctum_token'));
        }
        // Redirigimos a la página de las aplicaciones.
       window.location.href = "{{ route('dashboard') }}";
    </script>
</body>
</html>