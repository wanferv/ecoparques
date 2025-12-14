# Historias de Usuario – Ecoparques (v1.0)

## Roles
- Visitante, Operador de Acceso, Administrador Operativo, Administrador Financiero, Administrador del Sistema.

## Épicas
- EP-ACCESO: Validación y control de accesos.
- EP-RESERVA: Reserva autónoma con control de aforo.
- EP-PAGO: Pagos en línea y conciliación.
- EP-REPORTES: Reportes operativos/administrativos/financieros.
- EP-DASH: Dashboard global y por ecoparque.
- EP-ADMIN: Administración de usuarios, roles, catálogos y auditoría.

## Convenciones
- Prioridad (MoSCoW). Estimación opcional (pts). Formato Gherkin para criterios de aceptación.

---

### HU-ACCESO-01 (M)
Como Operador de Acceso quiero validar un QR para confirmar si una reserva es válida y registrar el ingreso.
- Criterios (Gherkin):
  - Dado un QR válido cuando lo escaneo entonces el sistema muestra datos de la reserva y permite confirmar ingreso.
  - Dado que el aforo disponible es 0 cuando intento confirmar entonces el sistema bloquea la acción y muestra alerta.

### HU-ACCESO-02 (M)
Como Operador quiero registrar la salida de un visitante para actualizar el aforo en tiempo real.
- Criterios:
  - Dado un visitante con ingreso confirmado cuando registro su salida entonces el aforo disponible aumenta correctamente.

### HU-ACCESO-03 (M)
Como Sistema quiero generar alertas automáticas ante accesos fuera de horario o no autorizados.
- Criterios:
  - Dado un QR fuera del horario permitido cuando se intenta ingresar entonces se genera alerta y queda trazabilidad en auditoría.

### HU-RES-01 (M)
Como Visitante quiero crear una reserva seleccionando ecoparque, fecha y horario para recibir un comprobante digital.
- Criterios:
  - Dado aforo disponible cuando reservo entonces el sistema crea la reserva y emite QR/confirmación.

### HU-RES-02 (S)
Como Visitante quiero cancelar mi reserva para liberar cupos.
- Criterios:
  - Dado una reserva futura cuando cancelo entonces el sistema libera el aforo y registra auditoría.

### HU-PAGO-01 (S)
Como Visitante quiero pagar en línea mi reserva para garantizar mi cupo.
- Criterios:
  - Dado una reserva creada cuando inicio pago entonces se genera referencia y redirección/flujo a la pasarela.
  - Dado un pago aprobado cuando retorna el callback entonces el estado financiero cambia a pagado.

### HU-PAGO-02 (S)
Como Administrador Financiero quiero consultar ingresos por pagos y conciliaciones.
- Criterios:
  - Dado filtros de fecha/ecoparque cuando consulto entonces obtengo totales e ingresos detallados.

### HU-REP-01 (M)
Como Administrador Operativo quiero exportar reportes operativos a Excel y PDF.
- Criterios:
  - Dado filtros activos cuando exporto entonces el archivo respetará dichos filtros y mostrará metadatos.

### HU-REP-02 (S)
Como Administrador quiero reportes de ocupación por horario y cancelaciones.
- Criterios:
  - Dado un rango de fechas cuando consulto entonces obtengo estadísticas agregadas y detalle por horario.

### HU-DASH-01 (M)
Como Administrador quiero un dashboard con visitas actuales, reservas activas y aforo por ecoparque.
- Criterios:
  - Dado el sistema en operación cuando ingreso al dashboard entonces veo indicadores en tiempo cercano a real.

### HU-ADMIN-01 (M)
Como Administrador del Sistema quiero gestionar roles y permisos para controlar el acceso por capacidades.
- Criterios:
  - Dado un usuario cuando le asigno un rol entonces obtiene los permisos asociados de forma inmediata.

### HU-ADMIN-02 (M)
Como Auditor quiero consultar el registro de acciones para rastrear operaciones críticas.
- Criterios:
  - Dado un período cuando consulto auditoría entonces obtengo quién, qué, cuándo y contexto de la acción.

---

## Definición de Hecho (DoD) – General
- Criterios de aceptación en verde (tests/manuales/automatizados cuando aplique).
- Seguridad básica OWASP: validaciones de entrada, control de errores, logs.
- Auditoría registrada para operaciones críticas.
- Documentación de API actualizada (OpenAPI).
- Permisos y roles revisados.
