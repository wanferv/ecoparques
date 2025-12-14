# ERS – Especificación de Requerimientos del Sistema (Ecoparques)

Estado: Validado (v1.0)

## 1. Propósito y alcance
- Objetivo: Optimizar, centralizar y hacer más eficiente la administración operativa, administrativa, financiera y logística de los ecoparques del Distrito de Cali, mejorando la experiencia ciudadana y promoviendo la sostenibilidad ambiental.
- Alcance inicial: reservas, control de accesos, reportes (operativos/administrativos/financieros), dashboard por ecoparque, integración con pasarela de pagos (preparada), auditoría de acciones y registros.

## 2. Actores y roles
- Visitante: realiza reservas y pagos en línea, consulta su estado.
- Operador de Acceso: valida QR/PIN, registra ingreso/salida, gestiona alertas.
- Administrador Operativo: gestiona aforo, horarios, días sin servicio, reportes operativos.
- Administrador Financiero: consulta reportes financieros, conciliaciones e ingresos por pagos.
- Administrador del Sistema: gestiona usuarios/roles/permisos, auditoría, parámetros.
- Sistemas Externos: SSO/IdP, Pasarela de Pagos (TuCompra u otra), Data Lake/BI.

## 3. Supuestos y restricciones
- Autenticación vía SSO/Token (Sanctum) según el backend actual.
- Base de datos relacional existente; trazabilidad vía `AuditLog`/jobs.
- Interoperabilidad inicial prevista, pero auditoría OWASP formal y plan de mantenimiento extendido no incluidos en la versión inicial (diseñados para activación futura).
- Compatibilidad con exportación a Excel/PDF en reportes.

## 4. Requerimientos funcionales (RF)
Prioridad: MoSCoW (M=Must, S=Should, C=Could, W=Won't for now)

- RF-001 (M) Gestión de Accesos: Validar QR/PIN y confirmar acceso en tiempo real (válido/inválido).
- RF-002 (M) Registro Detallado de Accesos: Guardar hora, parque, horario, operador y resultado.
- RF-003 (M) Alertas Automáticas: Generar alerta ante accesos no autorizados o fuera de horario.
- RF-004 (M) Reservas Autónomas: Crear reservas por ciudadano con control de aforo y asignación de horario.
- RF-005 (M) Comprobante Digital: Emitir comprobante/QR de la reserva.
- RF-006 (S) Integración con Pasarela: Iniciar y confirmar pagos en línea; registrar ingresos por pagos.
- RF-007 (M) Reportes Operativos: Exportables a Excel/PDF; filtros por fecha, parque, horario, estado.
- RF-008 (S) Reportes Administrativos: Ocupación, cancelaciones, uso por horario, anulaciones.
- RF-009 (S) Reportes Financieros: Ingresos por pagos, conciliaciones, devoluciones.
- RF-010 (M) Dashboard Global y por Ecoparque: Indicadores en tiempo real (visitas, reservas activas, aforo).
- RF-011 (M) Auditoría: Registrar acciones de usuario (crear, editar, confirmar, exportar).
- RF-012 (M) Gestión de Catálogos: Ecoparques, horarios, ocupación, países, ciudades, géneros, ocupaciones.
- RF-013 (S) Gestión de Días sin Servicio: Definir calendarios de cierre por parque.
- RF-014 (M) Roles y Permisos: Control de acceso por capacidades (e.g., `ver_reservas`, `pagos.view`).
- RF-015 (C) Notificaciones: Enviar correo/WhatsApp al crear/cancelar/confirmar reserva.
- RF-016 (C) Webhooks/Callbacks Pagos: Recepción asíncrona de confirmaciones de pasarela.

## 5. Requerimientos no funcionales (RNF)
- RNF-001 Seguridad (M): Seguir OWASP Top 10; cifrado en tránsito; sanitización de entradas.
- RNF-002 Autenticación (M): Tokens Sanctum; expiración/rotación; revocación en logout.
- RNF-003 Disponibilidad (S): 99.5% mensual; degradación controlada en picos de demanda.
- RNF-004 Desempeño (M): TTFB < 800 ms en 95º percentil para endpoints críticos.
- RNF-005 Escalabilidad (S): Soportar crecimiento de reservas y picos (temporada alta).
- RNF-006 Observabilidad (M): Logging estructurado, métricas básicas y trazas de operaciones críticas.
- RNF-007 Auditabilidad (M): Trazabilidad completa de operaciones que afecten aforo y pagos.
- RNF-008 Portabilidad (S): Despliegue en Windows/Linux; contenedores opcionales.
- RNF-009 Accesibilidad (S): Niveles AA para vistas públicas.
- RNF-010 Interoperabilidad (S): APIs REST con OpenAPI; preparada para futuras integraciones BI.

## 6. Reglas de negocio (RB)
- RB-001: Un acceso fuera de horario permitido dispara alerta y registro en auditoría.
- RB-002: No se puede confirmar ingreso si el aforo disponible = 0.
- RB-003: Cada reserva puede tener un único comprobante QR válido; reemisión invalida el anterior.
- RB-004: Estados de reserva: creada → confirmada → ingresada → salida → cancelada/fallida.
- RB-005: Pagos exitosos (pasarela) cambian estado financiero de la reserva a pagada.

## 7. Trazabilidad (matriz resumida)
- RF-001/002/003 → Historias HU-ACCESO-01..04; BPMN-ACCESO
- RF-004/005 → HU-RES-01..05; BPMN-RESERVA
- RF-006/016 → HU-PAGO-01..05; BPMN-PAGO
- RF-007/008/009 → HU-REP-01..06; BPMN-REPORTES
- RF-010 → HU-DASH-01..03; BPMN-DASH

## 8. Criterios de aceptación generales
- Todas las operaciones críticas generan entrada en el log de auditoría.
- Los reportes descargables respetan filtros aplicados y contienen metadatos de generación.
- El dashboard refleja métricas en tiempo cercano a real (<60s de retraso para aforo).

## 9. Aprobaciones
- Sponsor de producto, Líder técnico, Seguridad de la información.
