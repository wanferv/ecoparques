# Documentación rápida de APIs - Ecoparques

Este documento resume los endpoints principales que usamos para el dashboard y ejemplos de consumo (cURL / Postman). Está pensado para desarrolladores front-end o integradores.

## Requisitos de autenticación

La mayoría de los endpoints utilizan Laravel Sanctum (Bearer token o cookie-based session). Opciones para consumir:

- Token Bearer (recomendado para pruebas), incluir header:
  Authorization: Bearer <TOKEN>

- Cookie / sesión (SPA): si tu frontend tiene el cookie de sesión de Laravel, utiliza `fetch(..., { credentials: 'include' })` y configura CORS y SameSite según la guía de Sanctum.


## Endpoints importantes

1) Obtener ocupación actual por ecoparque

- Ruta: GET /api/v1/reportes/ocupacion-actual
- Auth: sí (Sanctum)
- Respuesta: Array de objetos con forma aproximada:
  ```json
  [
    { "id": 1, "name": "Ecoparque A", "count": 12 },
    { "id": 2, "name": "Ecoparque B", "count": 5 }
  ]
  ```
- Uso (curl):
  ```powershell
  $token = 'TU_TOKEN'
  curl -H "Accept: application/json" -H "Authorization: Bearer $token" -X GET http://localhost/api/v1/reportes/ocupacion-actual
  ```

2) Comparativo de ecoparques (reservas)

- Ruta: GET /api/v1/reportes/comparativo-ecoparques
- Parámetros: `anio` (requerido), otros filtros según implementación
- Auth: sí
- Respuesta: objeto con `labels`, `datasets`, `tabla` (ver uso en `resources/views/reportes/comparativo_ecoparques.blade.php`)

3) Exportes

- Excel: GET /api/v1/reportes/comparativo-ecoparques/excel?anio=2025
- PDF: GET /api/v1/reportes/comparativo-ecoparques/pdf?anio=2025


## Tips para Postman / Insomnia

- Añadir header `Authorization: Bearer <TOKEN>` en la colección o entorno.
- Para pruebas sin token, puedes crear una ruta temporal en backend (solo local) o usar `php artisan tinker` para generar un token para un usuario de prueba.

## Debug rápido

- Si obtienes 401: revisa token o cookies.
- Si obtienes CORS error: revisa `config/cors.php` y la configuración de Sanctum.
- Para ver SQL ejecutado en un endpoint, añade temporalmente `DB::listen()` en el controlador o usa `Log::info()`.


## Importar OpenAPI

En `docs/openapi.yaml` encontrarás un OpenAPI (mínimo) que puedes importar en Postman o Swagger UI.

---
Generado automáticamente desde el workspace. Puedes ampliar los esquemas y añadir respuestas de error estándar.
