# Documento Técnico – Arquitectura, UML, APIs iniciales y UI/UX (Ecoparques)

Versión: 1.0  
Fecha: Nov 2025

---

﻿# Documento de Arquitectura de Software – Ecoparques

Versión: 1.0  
Estado: Borrador estructurado  
Fecha: Nov 2025

---

## 1. Introducción y objetivos

### 1.1 Propósito del documento
- Describir de forma clara y verificable la arquitectura de Ecoparques.
- Servir como referencia para decisiones técnicas, operación y evolución.
- Alinear negocio, desarrollo, seguridad y operación sobre una misma vista.

### 1.2 Alcance
- Incluye: reservas, accesos, reportes, dashboard, pagos en línea, auditoría, integración con SSO y BI.
- Excluye: operación detallada de BI/Data Lake, canales presenciales no soportados por la app, sistemas heredados externos.

### 1.3 Objetivos de negocio (resumen)
- Incrementar uso y ocupación controlada de los ecoparques.
- Mejorar experiencia ciudadana (autogestión de reservas y pagos).
- Disminuir fraudes y accesos no autorizados.
- Proveer trazabilidad y reportes operativos/financieros confiables.

### 1.4 Stakeholders
- Producto / Secretaría de Deporte.
- Operaciones de Ecoparques.
- Seguridad de la información.
- Equipo de desarrollo / DevOps.
- Soporte / Mesa de ayuda.

### 1.5 Documentos de referencia
- ERS – Requerimientos: `docs/ers/01-ERS-Requerimientos.md`.
- Historias de usuario: `docs/ers/02-Historias-Usuario.md`.
- BPMN de procesos: `docs/ers/03-BPMN.md`.
- Riesgos: `docs/ers/04-Riesgos.md`.
- KPIs y reportes: `docs/ers/07-KPIs-Reportes.md`.
- OpenAPI pagos/accesos: `docs/ers/08-OpenAPI-Pagos-Accesos.yaml`.
- SLO/Observabilidad: `docs/ers/09-SLO-Observabilidad.md`.

---

## 2. Restricciones y supuestos

### 2.1 Restricciones técnicas
- Backend sobre framework tipo Laravel/PHP y base de datos relacional.
- Uso de tokens Sanctum para APIs internas/externas.
- Integración con una única pasarela de pago aprobada por la entidad.

### 2.2 Restricciones organizacionales/regulatorias
- Cumplimiento de lineamientos de seguridad de la Alcaldía de Cali.
- Protección de datos personales según normatividad aplicable.
- Propiedad y custodia de la información en infraestructura de la entidad o proveedor certificado.

### 2.3 Supuestos
- Conectividad estable entre componentes internos (app–DB) y hacia la pasarela.
- Capacidad operativa para gestionar usuarios, roles y auditoría.

---

## 3. Contexto y alcance (C4 – Nivel 1)

### 3.1 Vista de contexto
```mermaid
graph LR
  Ciudadano((Visitante))
  Operador((Operador de acceso))
  Admin((Administradores))
  SSO[(IdP/SSO)]
  Pasarela[(Pasarela de pagos)]
  BI[(Data Lake/BI)]
  APP[Aplicación Ecoparques]

  Ciudadano -->|Reservas/Pagos| APP
  Operador -->|Validar QR/PIN| APP
  Admin -->|Gestión/Reportes| APP
  APP -->|Autenticación| SSO
  APP -->|Transacciones| Pasarela
  APP -->|Exportes/APIs| BI
```

### 3.2 Límites del sistema
- Límite lógico: Ecoparques expone APIs REST y UI web; no gestiona lógica interna de la pasarela ni del SSO.
- Límite físico: la base de datos y servidores de aplicación se consideran parte del dominio Ecoparques.

---

## 4. Estrategia de solución y estilos

### 4.1 Estilo arquitectónico
- Aplicación web modular (monolito modular) con capas bien definidas:
  - Presentación: Blade/Tailwind + JS.
  - API: controladores REST.
  - Dominio/servicios: lógica de negocio (reservas, accesos, pagos, reportes).
  - Persistencia: Eloquent/consultas específicas.

### 4.2 Principios de diseño
- Mantener las reglas de negocio en servicios de dominio, no en controladores.
- Endpoints REST consistentes, versionados (`/api/v1`).
- Seguridad y auditoría como capacidades transversales.
- Preferir configuraciones declarativas (archivos de config) sobre “magia”.

### 4.3 Cumplimiento de requisitos de calidad
- Latencia controlada mediante cachés, índices y consultas optimizadas.
- Disponibilidad apoyada en despliegues controlados y monitoreo.
- Seguridad basada en roles/permisos finos y controles OWASP.

---

## 5. Vista de contenedores (C4 – Nivel 2)

```mermaid
graph TD
  subgraph Web
    UI[UI Web Blade/Tailwind]
  end

  subgraph Backend[API Ecoparques]
    C[Controllers]
    S[Services]
    R[Repositories]
    M[Models]
  end

  DB[(Base de datos relacional)]
  Pay[(Pasarela de pagos)]
  SSO[(IdP/SSO)]

  UI --> C
  C --> S
  S --> R
  R --> M
  M --> DB
  S --> Pay
  C --> SSO
```

### 5.1 Contenedores y responsabilidades
- `UI Web`: interacción con usuarios, formularios, tablas, reportes, pagos.
- `API Ecoparques`: lógica de negocio, validaciones, autorización, auditoría.
- `DB`: persistencia de reservas, accesos, catálogos, pagos, logs.
- `Pasarela`: procesamiento de pagos, callbacks a Ecoparques.
- `SSO`: autenticación centralizada (futuro/actual según despliegue).

---

## 6. Vista de componentes (C4 – Nivel 3)

### 6.1 Componentes principales
- Módulo Reservas: creación, consulta, cancelación, control de aforo.
- Módulo Accesos: lectura de QR/PIN, registro de entrada/salida.
- Módulo Reportes: consultas y exportes a Excel/PDF.
- Módulo Pagos: integración con TuCompra, conciliación básica.
- Módulo Usuarios y Roles: gestión de permisos (ej. `ver_reservas`, `pagos.view`).
- Módulo Auditoría: `AuditLog` y jobs asociados.

### 6.2 Patrones internos
- Controllers delgados → delegan en servicios.
- Servicios transaccionales cuando se modifique aforo o estado de pagos.
- Repositorios para consultas complejas o reportes.

---

## 7. Modelo de dominio y datos

### 7.1 Diagrama de clases (simplificado)
```mermaid
classDiagram
  class Ecoparque {
    +int id
    +string nombre
    +int capacidad
  }
  class Horario {
    +int id
    +time inicio
    +time fin
    +int aforo
  }
  class Persona {
    +int id
    +string nombre
    +string doc
  }
  class Reserva {
    +int id
    +string codigo
    +date fecha
    +string estado
  }
  class Acceso {
    +int id
    +datetime entrada
    +datetime salida
  }
  class Payment {
    +int id
    +string reference
    +decimal amount
    +string status
  }

  Ecoparque "1" --o{ Horario : tiene
  Ecoparque "1" --o{ Reserva : recibe
  Persona "1" --o{ Reserva : realiza
  Reserva "1" --o{ Acceso : registra
  Reserva "1" --o| Payment : asocia
```

### 7.2 Consideraciones de datos
- Índices en campos de búsqueda frecuentes (fecha, ecoparque, estado).
- Retención de logs de auditoría según política de la entidad.
- Datos personales tratados según normativa de protección de datos.

---

## 8. Integraciones externas

### 8.1 Pasarela de pagos
- Flujos: autenticación, inicio de pago, confirmación, consulta de estado.
- Uso de callbacks/webhooks para confirmar transacciones.
- Idempotencia basada en referencia de pago.

### 8.2 SSO / IdP
- Futuro escenario: autenticación centralizada; Ecoparques consume tokens/claims.

### 8.3 BI / Data Lake
- Exportes periódicos o bajo demanda de datos agregados/anónimos.

---

## 9. APIs y contratos

### 9.1 Catálogo mínimo de APIs
- Auth: `POST /api/login`, `POST /api/logout`.
- Reservas: `POST /api/v1/reservas`, `GET /api/v1/reservas`.
- Accesos: `POST /api/v1/reservas/{codigo}/acceso`.
- Pagos: `POST /api/payments/auth`, `POST /api/payments/init`, `POST /api/payments/confirm`, `GET /api/payments/{reference}`.
- Reportes/Dashboard: exportes y métricas de ocupación.

### 9.2 Reglas de interfaz
- Versionado: `/api/v1` para recursos principales; `/api/payments` para pagos.
- Autenticación: `Authorization: Bearer <token>` (Sanctum).
- Formatos: JSON UTF-8; fechas en ISO-8601; decimales con punto.
- Documentación: OpenAPI central más fragmentos por módulo.

---

## 10. Requisitos de calidad (NFRs) y SLOs

### 10.1 Seguridad
- Seguir OWASP Top 10 en módulos críticos.
- Cifrado en tránsito (HTTPS) y gestión de secretos segura.

### 10.2 Disponibilidad y desempeño
- Objetivo: disponibilidad ≥ 99.5% mensual.
- Latencia TTFB < 800 ms en el 95º percentil para endpoints críticos.

### 10.3 Observabilidad
- Logging estructurado de operaciones críticas (reservas, accesos, pagos, exportes).
- Métricas de aforo, reservas activas, errores de pasarela.
- Trazas de flujos de pagos y accesos.

---

## 11. Seguridad

### 11.1 Modelo de amenazas (resumen)
- Accesos no autorizados a reservas o pagos.
- Manipulación de QR/PIN y reuso indebido.
- Ataques a integraciones de pago (replay, callbacks falsos).

### 11.2 Controles
- Autenticación con tokens y roles/permisos finos.
- Validación fuerte de callbacks de pasarela.
- Auditoría exhaustiva de operaciones sensibles.

---

## 12. Despliegue y operación

### 12.1 Vista de despliegue (alto nivel)
- Entornos: desarrollo, pruebas, producción.
- Servidor de aplicación + servidor de base de datos; posible balanceo futuro.

### 12.2 Operación
- Migraciones de base de datos gestionadas por el framework.
- Configuración y secretos externos al código fuente.

---

## 13. Estrategia de pruebas

- Pruebas unitarias para servicios de negocio.
- Pruebas de integración para APIs clave (reservas, accesos, pagos).
- Pruebas E2E para flujos completos (Reserva+Pago+Acceso).

---

## 14. Decisiones arquitectónicas (ADRs)

- Registrar ADRs para las decisiones clave (framework, modelo de pagos, integración con SSO, etc.).

---

## 15. Riesgos y deuda técnica

- Riesgos técnicos y mitigaciones relacionados con seguridad, capacidad y dependencias externas.

---

## 16. Runbooks y continuidad

- Procedimientos para incidentes frecuentes (caída de pasarela, saturación de aforo, fallos de exporte).

---

## 17. Roadmap y evolución

- Hitos para activar y madurar módulos (pagos, notificaciones, SSO completo, etc.).

---

## 18. Glosario

- Definición de términos de dominio (aforo, reserva, ecoparque, visitante, etc.).
