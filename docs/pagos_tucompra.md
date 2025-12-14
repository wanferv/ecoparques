# Integración con TuCompra

Este módulo implementa un flujo básico para integrar pagos con el servicio TuCompra (según la documentación pública de TuCompra).

Contenido
- `app/Services/Payments/TuCompraService.php` — cliente HTTP para la API de TuCompra.
- `app/Http/Controllers/Api/PaymentsController.php` — endpoints API para administrar pagos.
- `app/Models/Payment.php` — modelo Eloquent para registrar transacciones locales.
- `database/migrations/2025_09_21_000000_create_payments_table.php` — migración de la tabla `payments`.
- `config/tucompra.php` — configuración (usuario, clave, terminal, base_url).

Requerimientos y configuración
1. Añadir variables en `.env`:

```
TUCOMPRA_BASE_URL=https://ws.tucompra.net/tcWSDRest/api
TUCOMPRA_USUARIO=tu_usuario
TUCOMPRA_CLAVE=tu_clave
TUCOMPRA_TERMINAL=tu_terminal
```

2. Ejecutar migraciones:

```bash
php artisan migrate
```

Endpoints principales (API)
- POST /api/payments/auth
  - Descripción: solicita autenticación a TuCompra y devuelve la respuesta (tokenSeguridad).
  - Body: ninguno.
  - Respuesta: JSON con `codigoRespuesta`, `mensaje`, `tokenSeguridad` (según TuCompra).

- POST /api/payments/init
  - Descripción: crea un registro local de pago (no inicia necesariamente la transacción remota).
  - Body JSON:
    - amount (required)
    - currency (optional, default COP)
    - descripcion (optional)
  - Respuesta: payment (objeto creado) con `reference`.

- POST /api/payments/confirm
  - Descripción: intenta confirmar la transacción en TuCompra usando `confirmarTransaccion` (ejemplo).
  - Body JSON:
    - reference (required) - referencia local del pago
    - tx_id (optional) - identificador de transacción externo
  - Respuesta: respuesta original de TuCompra y estado guardado en `payments`.

- GET /api/payments/{reference}
  - Descripción: devuelve el registro local del pago.

Notas
- Este módulo entrega una implementación básica; debes confirmar con el equipo de TuCompra los paths exactos para iniciar/confirmar pagos (los nombres de métodos en `TuCompraService::request` pueden necesitar ajuste).
- `TuCompraService::autenticar` devuelve la estructura tal como la API de TuCompra la retorne. El código de aceptación es `codigoRespuesta === '0'`.
- Manejo de errores: el servicio captura excepciones HTTP y devuelve `codigoRespuesta = '99'` con mensaje de error.

Siguientes mejoras sugeridas
- Implementar un flujo completo de inicio de transacción (crear URL de pago o token de pago) según el API real de TuCompra.
- Añadir verificación de firma / callback (webhook) para notificaciones de pago.
- Añadir tests y validación más estricta de la respuesta de TuCompra.

Si quieres, puedo:
- Mapear los endpoints reales de TuCompra (ConfirmarTransaccion, IniciarTransaccion, etc.) en `TuCompraService` si me pasas la especificación exacta.
- Generar la colección Postman para probar el módulo.

---
Documento generado automáticamente por el asistente.
