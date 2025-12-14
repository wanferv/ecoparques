# ERS VALIDADO – Sistema de Administración de Ecoparques del Distrito de Cali

**Versión:** 1.0  
**Estado:** Validado  
**Fecha:** Noviembre 2025  
**Organización:** Distrito de Cali  

---

## ÍNDICE

1. [Propósito y Alcance](#1-propósito-y-alcance)
2. [Actores y Roles](#2-actores-y-roles)
3. [Supuestos y Restricciones](#3-supuestos-y-restricciones)
4. [Requerimientos Funcionales](#4-requerimientos-funcionales)
5. [Requerimientos No Funcionales](#5-requerimientos-no-funcionales)
6. [Reglas de Negocio](#6-reglas-de-negocio)
7. [Historias de Usuario](#7-historias-de-usuario)
8. [Diagramas BPMN](#8-diagramas-bpmn)
9. [Análisis de Riesgos](#9-análisis-de-riesgos)
10. [Matriz de Trazabilidad](#10-matriz-de-trazabilidad)
11. [KPIs y Reportes](#11-kpis-y-reportes)
12. [Diagramas Complementarios](#12-diagramas-complementarios)
13. [SLO/SLA y Observabilidad](#13-slosla-y-observabilidad)
14. [Plan de Pruebas](#14-plan-de-pruebas)
15. [Criterios de Aceptación](#15-criterios-de-aceptación)
16. [Aprobaciones](#16-aprobaciones)

---

## 1. PROPÓSITO Y ALCANCE

### 1.1 Objetivo
Optimizar, centralizar y hacer más eficiente la administración operativa, administrativa, financiera y logística de los ecoparques del Distrito de Cali, mejorando la experiencia ciudadana y promoviendo la sostenibilidad ambiental.

### 1.2 Alcance Inicial
- **Gestión de Reservas:** Sistema de reservas autónomas con control de aforo
- **Control de Accesos:** Validación QR/PIN en tiempo real
- **Reportes:** Operativos, administrativos y financieros (Excel/PDF)
- **Dashboard:** Indicadores por ecoparque en tiempo cercano a real
- **Integración de Pagos:** Preparada con pasarela TuCompra
- **Auditoría:** Trazabilidad completa de acciones y registros

### 1.3 Fuera de Alcance (v1.0)
- Auditoría OWASP formal completa
- Plan de mantenimiento extendido (diseñado para activación futura)
- Integración con Data Lake/BI (preparada para futuro)

---

## 2. ACTORES Y ROLES

### 2.1 Usuarios del Sistema
- **Visitante:** Realiza reservas y pagos en línea, consulta estado de reservas
- **Operador de Acceso:** Valida QR/PIN, registra ingreso/salida, gestiona alertas
- **Administrador Operativo:** Gestiona aforo, horarios, días sin servicio, reportes operativos
- **Administrador Financiero:** Consulta reportes financieros, conciliaciones e ingresos por pagos
- **Administrador del Sistema:** Gestiona usuarios/roles/permisos, auditoría, parámetros del sistema

### 2.2 Sistemas Externos
- **SSO/IdP:** Sistema de autenticación centralizada
- **Pasarela de Pagos:** TuCompra u otra pasarela compatible
- **Data Lake/BI:** Sistema de inteligencia de negocios (futuro)

---

## 3. SUPUESTOS Y RESTRICCIONES

### 3.1 Supuestos
- Autenticación vía SSO/Token (Laravel Sanctum)
- Base de datos relacional existente
- Infraestructura compatible con Windows/Linux
- Usuarios tienen acceso a internet para uso del sistema

### 3.2 Restricciones
- Trazabilidad obligatoria vía `AuditLog`/jobs
- Compatibilidad con exportación a Excel/PDF
- Interoperabilidad inicial prevista pero no implementada completamente
- Cumplimiento básico OWASP Top 10

---

## 4. REQUERIMIENTOS FUNCIONALES

**Prioridad MoSCoW:** M=Must, S=Should, C=Could, W=Won't for now

### 4.1 Gestión de Accesos
- **RF-001 (M)** Validar QR/PIN y confirmar acceso en tiempo real (válido/inválido)
- **RF-002 (M)** Registrar detalladamente: hora, parque, horario, operador y resultado
- **RF-003 (M)** Generar alertas automáticas ante accesos no autorizados o fuera de horario

### 4.2 Gestión de Reservas
- **RF-004 (M)** Reservas autónomas por ciudadano con control de aforo y asignación de horario
- **RF-005 (M)** Emitir comprobante digital/QR de la reserva

### 4.3 Pagos
- **RF-006 (S)** Integración con pasarela: iniciar y confirmar pagos en línea
- **RF-016 (C)** Webhooks/Callbacks para recepción asíncrona de confirmaciones de pasarela

### 4.4 Reportes
- **RF-007 (M)** Reportes operativos exportables a Excel/PDF con filtros por fecha, parque, horario, estado
- **RF-008 (S)** Reportes administrativos: ocupación, cancelaciones, uso por horario, anulaciones
- **RF-009 (S)** Reportes financieros: ingresos por pagos, conciliaciones, devoluciones

### 4.5 Dashboard y Visualización
- **RF-010 (M)** Dashboard global y por ecoparque con indicadores en tiempo real (visitas, reservas activas, aforo)

### 4.6 Administración
- **RF-011 (M)** Auditoría: registrar acciones de usuario (crear, editar, confirmar, exportar)
- **RF-012 (M)** Gestión de catálogos: ecoparques, horarios, ocupación, países, ciudades, géneros, ocupaciones
- **RF-013 (S)** Gestión de días sin servicio: definir calendarios de cierre por parque
- **RF-014 (M)** Roles y permisos: control de acceso por capacidades

### 4.7 Notificaciones
- **RF-015 (C)** Enviar correo/WhatsApp al crear/cancelar/confirmar reserva

---

## 5. REQUERIMIENTOS NO FUNCIONALES

### 5.1 Seguridad
- **RNF-001 (M)** Seguir OWASP Top 10; cifrado en tránsito; sanitización de entradas
- **RNF-002 (M)** Tokens Sanctum con expiración/rotación; revocación en logout

### 5.2 Disponibilidad y Desempeño
- **RNF-003 (S)** Disponibilidad mensual: 99.5%; degradación controlada en picos
- **RNF-004 (M)** TTFB < 800 ms en percentil 95 para endpoints críticos
- **RNF-005 (S)** Escalabilidad para soportar crecimiento y picos de temporada alta

### 5.3 Observabilidad
- **RNF-006 (M)** Logging estructurado, métricas básicas y trazas de operaciones críticas
- **RNF-007 (M)** Auditabilidad: trazabilidad completa de operaciones que afecten aforo y pagos

### 5.4 Portabilidad y Accesibilidad
- **RNF-008 (S)** Despliegue en Windows/Linux; contenedores opcionales
- **RNF-009 (S)** Niveles AA de accesibilidad para vistas públicas
- **RNF-010 (S)** APIs REST con OpenAPI; preparada para integraciones BI

---

## 6. REGLAS DE NEGOCIO

- **RB-001:** Un acceso fuera de horario permitido dispara alerta y registro en auditoría
- **RB-002:** No se puede confirmar ingreso si el aforo disponible = 0
- **RB-003:** Cada reserva tiene un único comprobante QR válido; reemisión invalida el anterior
- **RB-004:** Estados de reserva: `creada → confirmada → ingresada → salida → cancelada/fallida`
- **RB-005:** Pagos exitosos (pasarela) cambian estado financiero de la reserva a `pagada`

---

## 7. HISTORIAS DE USUARIO

### 7.1 Épicas
- **EP-ACCESO:** Validación y control de accesos
- **EP-RESERVA:** Reserva autónoma con control de aforo
- **EP-PAGO:** Pagos en línea y conciliación
- **EP-REPORTES:** Reportes operativos/administrativos/financieros
- **EP-DASH:** Dashboard global y por ecoparque
- **EP-ADMIN:** Administración de usuarios, roles, catálogos y auditoría

### 7.2 Historias de Usuario Detalladas

#### HU-ACCESO-01 (M) - Validación de QR
**Como** Operador de Acceso  
**Quiero** validar un QR  
**Para** confirmar si una reserva es válida y registrar el ingreso

**Criterios de Aceptación (Gherkin):**
```gherkin
Dado un QR válido
Cuando lo escaneo
Entonces el sistema muestra datos de la reserva y permite confirmar ingreso

Dado que el aforo disponible es 0
Cuando intento confirmar
Entonces el sistema bloquea la acción y muestra alerta
```

#### HU-ACCESO-02 (M) - Registro de Salida
**Como** Operador de Acceso  
**Quiero** registrar la salida de un visitante  
**Para** actualizar el aforo en tiempo real

**Criterios:**
```gherkin
Dado un visitante con ingreso confirmado
Cuando registro su salida
Entonces el aforo disponible aumenta correctamente
```

#### HU-ACCESO-03 (M) - Alertas Automáticas
**Como** Sistema  
**Quiero** generar alertas automáticas  
**Para** detectar accesos fuera de horario o no autorizados

**Criterios:**
```gherkin
Dado un QR fuera del horario permitido
Cuando se intenta ingresar
Entonces se genera alerta y queda trazabilidad en auditoría
```

#### HU-RES-01 (M) - Crear Reserva
**Como** Visitante  
**Quiero** crear una reserva seleccionando ecoparque, fecha y horario  
**Para** recibir un comprobante digital

**Criterios:**
```gherkin
Dado aforo disponible
Cuando reservo
Entonces el sistema crea la reserva y emite QR/confirmación
```

#### HU-RES-02 (S) - Cancelar Reserva
**Como** Visitante  
**Quiero** cancelar mi reserva  
**Para** liberar cupos

**Criterios:**
```gherkin
Dado una reserva futura
Cuando cancelo
Entonces el sistema libera el aforo y registra auditoría
```

#### HU-PAGO-01 (S) - Pago en Línea
**Como** Visitante  
**Quiero** pagar en línea mi reserva  
**Para** garantizar mi cupo

**Criterios:**
```gherkin
Dado una reserva creada
Cuando inicio pago
Entonces se genera referencia y redirección/flujo a la pasarela

Dado un pago aprobado
Cuando retorna el callback
Entonces el estado financiero cambia a pagado
```

#### HU-PAGO-02 (S) - Consulta Financiera
**Como** Administrador Financiero  
**Quiero** consultar ingresos por pagos y conciliaciones  
**Para** realizar seguimiento financiero

#### HU-REP-01 (M) - Exportar Reportes
**Como** Administrador Operativo  
**Quiero** exportar reportes operativos a Excel y PDF  
**Para** análisis externo

**Criterios:**
```gherkin
Dado filtros activos
Cuando exporto
Entonces el archivo respeta dichos filtros y muestra metadatos
```

#### HU-REP-02 (S) - Reportes de Ocupación
**Como** Administrador  
**Quiero** reportes de ocupación por horario y cancelaciones  
**Para** optimizar la operación

#### HU-DASH-01 (M) - Dashboard en Tiempo Real
**Como** Administrador  
**Quiero** un dashboard con visitas actuales, reservas activas y aforo  
**Para** tomar decisiones informadas

**Criterios:**
```gherkin
Dado el sistema en operación
Cuando ingreso al dashboard
Entonces veo indicadores en tiempo cercano a real (<60s)
```

#### HU-ADMIN-01 (M) - Gestión de Roles
**Como** Administrador del Sistema  
**Quiero** gestionar roles y permisos  
**Para** controlar el acceso por capacidades

#### HU-ADMIN-02 (M) - Auditoría
**Como** Auditor  
**Quiero** consultar el registro de acciones  
**Para** rastrear operaciones críticas

**Criterios:**
```gherkin
Dado un período
Cuando consulto auditoría
Entonces obtengo quién, qué, cuándo y contexto de la acción
```

### 7.3 Definición de Hecho (DoD)
- Criterios de aceptación en verde (tests/manuales/automatizados)
- Seguridad básica OWASP: validaciones de entrada, control de errores, logs
- Auditoría registrada para operaciones críticas
- Documentación de API actualizada (OpenAPI)
- Permisos y roles revisados

---

## 8. DIAGRAMAS BPMN

### 8.1 Proceso de Acceso con QR y Alertas
```mermaid
flowchart LR
  subgraph Visitante
    QR[Presenta QR/PIN]
  end
  subgraph Operador
    SCAN[Escanear QR] --> VALIDAR{Valida reserva/horario?}
    VALIDAR -- NO --> ALERTA[Generar alerta y registrar auditoría]
    VALIDAR -- SÍ --> CONFIRMAR[Confirmar ingreso]
    CONFIRMAR --> LOG1[Registrar acceso]
  end
  subgraph Sistema
    AFORO{Aforo disponible?}
    AFORO -- NO --> BLOQUEO[Bloquear ingreso y alertar]
    AFORO -- SÍ --> OK[Retornar válido]
  end

  QR --> SCAN --> VALIDAR
  VALIDAR --> AFORO
  AFORO --> OK --> CONFIRMAR
```

### 8.2 Reserva Autónoma con Control de Aforo
```mermaid
flowchart TD
  subgraph Visitante
    SEL[Selecciona parque/fecha/horario]
    PAGOOPC[Pago opcional]
  end
  subgraph Sistema
    DISP{Hay cupos?}
    CREA[Crear reserva]
    QR[Emitir comprobante/QR]
    AUD[Registrar auditoría]
  end

  SEL --> DISP
  DISP -- NO --> MSG[Sin cupos]
  DISP -- SÍ --> CREA --> QR --> AUD
  CREA --> PAGOOPC
```

### 8.3 Pago en Línea (Integración Pasarela)
```mermaid
flowchart LR
  subgraph App
    INIT[Iniciar pago crear referencia] --> REDIR[Redirigir/abrir pasarela]
  end
  subgraph Pasarela
    AUT[Autenticación/Flujo pasarela]
    RESP{Aprobado?}
  end
  subgraph Backend
    CB[Callback/Webhook]
    UPD[Actualizar estado pago/reserva]
    FIN[Registrar auditoría]
  end

  REDIR --> AUT --> RESP
  RESP -- Sí --> CB --> UPD --> FIN
  RESP -- No --> CB --> UPD
```

### 8.4 Exportación de Reportes
```mermaid
flowchart TD
  FILTROS[Aplicar filtros] --> GEN{Generar dataset}
  GEN --> XLS[Exportar Excel]
  GEN --> PDF[Exportar PDF]
  XLS --> AUD[Registrar auditoría]
  PDF --> AUD
```

### 8.5 Actualización de Dashboard
```mermaid
flowchart LR
  EVENTO[Ingreso/Salida/Reserva] --> JOB[Job/Evento]
  JOB --> METRIC[Actualizar métricas/aforo]
  METRIC --> CACHE[Cache/Store]
  CACHE --> DASH[Dashboard]
```

---

## 9. ANÁLISIS DE RIESGOS

### 9.1 Metodología
- **Probabilidad:** Baja/Media/Alta
- **Impacto:** Bajo/Medio/Alto
- **Severidad:** Combinación (Rojo/Ámbar/Verde)
- **Estrategias:** Evitar, Mitigar, Transferir, Aceptar

### 9.2 Registro de Riesgos

| ID | Riesgo | Prob. | Impacto | Severidad | Mitigación/Plan | Dueño |
|----|--------|-------|---------|-----------|------------------|-------|
| R-01 | Vulnerabilidades OWASP en módulos críticos | M | A | 🔴 Rojo | Revisiones estáticas, checklist OWASP, headers de seguridad, pruebas QA | Seguridad |
| R-02 | Caída de pasarela de pagos/timeout | M | M | 🟡 Ámbar | Reintentos con backoff, conciliación diferida, soporte offline del cupo | Finanzas |
| R-03 | Datos inconsistentes de aforo por fallos de red | B | A | 🟡 Ámbar | Transacciones atómicas, locks lógicos, colas para actualizaciones | Técnico |
| R-04 | Exportes masivos impactan rendimiento | M | M | 🟡 Ámbar | Jobs asíncronos, paginación, límites de exporte, caché | Técnico |
| R-05 | Accesos fuera de horario no detectados | B | A | 🟡 Ámbar | Validaciones de regla/horario, alertas y monitoreo de eventos | Operaciones |
| R-06 | Fuga de información personal (PII) | B | A | 🔴 Rojo | Principio de mínimo privilegio, mascarado de datos en logs, cifrado | Seguridad |
| R-07 | Errores de interoperabilidad inicial | M | M | 🟡 Ámbar | Contratos de API claros (OpenAPI), ambientes de prueba, feature flags | Técnico |
| R-08 | Falta de mantenimiento/soporte extendido | M | M | 🟡 Ámbar | Diseño preparado, documentación, plan de activación futura | Gestión |

### 9.3 Matriz de Riesgos (Mermaid)
```mermaid
flowchart LR
  subgraph Impacto Alto
    A1[Alta Prob / Alto Impacto ROJO]
    A2[Media Prob / Alto Impacto ÁMBAR]
    A3[Baja Prob / Alto Impacto ÁMBAR]
  end
  subgraph Impacto Medio
    B1[Alta Prob / Medio Impacto ÁMBAR]
    B2[Media Prob / Medio Impacto ÁMBAR]
    B3[Baja Prob / Medio Impacto VERDE]
  end
  subgraph Impacto Bajo
    C1[Alta Prob / Bajo Impacto VERDE]
    C2[Media Prob / Bajo Impacto VERDE]
    C3[Baja Prob / Bajo Impacto VERDE]
  end
```

### 9.4 Señales de Monitoreo
- Aumentos súbitos de errores 5xx/4xx
- Tiempos de respuesta > SLO
- Caídas de callbacks de pagos
- Discrepancias entre aforo contable vs. operativo
- Picos de exportación concurrente

### 9.5 Plan de Respuesta
- Ventanas de mantenimiento planificadas
- Canales de soporte definidos
- Runbooks de incidentes documentados

---

## 10. MATRIZ DE TRAZABILIDAD

### 10.1 Tabla de Trazabilidad RF ↔ HU ↔ BPMN ↔ Tests

| RF | Descripción | HU relacionadas | BPMN | Pruebas asociadas |
|----|-------------|-----------------|------|-------------------|
| RF-001 | Gestión de Accesos (validar QR/PIN) | HU-ACCESO-01, HU-ACCESO-03 | BPMN-ACCESO | TC-ACCESO-01..04 |
| RF-002 | Registro detallado de accesos | HU-ACCESO-01, HU-ACCESO-02 | BPMN-ACCESO | TC-ACCESO-05..06 |
| RF-003 | Alertas por accesos no autorizados/fuera horario | HU-ACCESO-03 | BPMN-ACCESO | TC-ACCESO-07 |
| RF-004 | Reservas autónomas con aforo | HU-RES-01 | BPMN-RESERVA | TC-RES-01..04 |
| RF-005 | Comprobante digital/QR | HU-RES-01 | BPMN-RESERVA | TC-RES-05 |
| RF-006 | Integración pasarela de pagos | HU-PAGO-01 | BPMN-PAGO | TC-PAGO-01..05 |
| RF-007 | Reportes operativos (Excel/PDF) | HU-REP-01 | BPMN-REPORTES | TC-REP-01..03 |
| RF-008 | Reportes administrativos | HU-REP-02 | BPMN-REPORTES | TC-REP-04..05 |
| RF-009 | Reportes financieros | HU-PAGO-02 | BPMN-REPORTES | TC-REP-06 |
| RF-010 | Dashboard por ecoparque | HU-DASH-01 | BPMN-DASH | TC-DASH-01..03 |
| RF-011 | Auditoría | HU-ADMIN-02 | BPMN-REPORTES | TC-AUD-01..02 |
| RF-012 | Catálogos | HU-ADMIN-01 | — | TC-CAT-01 |
| RF-013 | Días sin servicio | — | — | TC-DSS-01 |
| RF-014 | Roles y permisos | HU-ADMIN-01 | — | TC-AUTH-01..03 |
| RF-016 | Webhooks/Callbacks de pagos | HU-PAGO-01 | BPMN-PAGO | TC-PAGO-06 |

### 10.2 Grafo de Trazabilidad
```mermaid
graph LR
  subgraph RF
    RF1[RF-001 Accesos]
    RF4[RF-004 Reservas]
    RF6[RF-006 Pagos]
    RF7[RF-007 Reportes]
    RF10[RF-010 Dashboard]
  end
  subgraph HU
    HUA1[HU-ACCESO-01]
    HUR1[HU-RES-01]
    HUP1[HU-PAGO-01]
    HURP1[HU-REP-01]
    HUD1[HU-DASH-01]
  end
  subgraph BPMN
    BACC[BPMN-ACCESO]
    BRES[BPMN-RESERVA]
    BPAG[BPMN-PAGO]
    BREP[BPMN-REPORTES]
    BDASH[BPMN-DASH]
  end
  RF1 --> HUA1 --> BACC
  RF4 --> HUR1 --> BRES
  RF6 --> HUP1 --> BPAG
  RF7 --> HURP1 --> BREP
  RF10 --> HUD1 --> BDASH
```

---

## 11. KPIS Y REPORTES

### 11.1 KPIs de Dashboard

#### KPI-01: Visitas Actuales
- **Definición:** Número de personas dentro (ingreso confirmado sin salida)
- **Cálculo:** `COUNT(accesos WHERE entrada IS NOT NULL AND salida IS NULL)`

#### KPI-02: Aforo Utilizado (%)
- **Definición:** Porcentaje de ocupación actual
- **Cálculo:** `(visitas_actuales / capacidad_total) * 100`

#### KPI-03: Reservas Activas Hoy
- **Definición:** Reservas confirmadas para el día actual
- **Cálculo:** `COUNT(reservas WHERE estado='confirmada' AND fecha=HOY)`

#### KPI-04: Ocupación por Horario
- **Definición:** Reservas confirmadas vs aforo configurado por horario

#### KPI-05: Tasa de No-Show (%)
- **Definición:** Reservas confirmadas que no ingresaron
- **Cálculo:** `(reservas_no_ingresadas / reservas_confirmadas) * 100`

#### KPI-06: Cancelaciones
- **Definición:** Total de reservas canceladas en período

#### KPI-07: Ingresos por Pagos (COP)
- **Definición:** Suma de pagos exitosos
- **Cálculo:** `SUM(payments WHERE status='paid')`

#### KPI-08: Tiempo Medio de Acceso
- **Definición:** Tiempo entre validación y confirmación de ingreso
- **Métrica:** Percentil 95

### 11.2 Consultas de Reportes

#### Reporte: Visitas Actuales por Ecoparque
```sql
SELECT e.id AS ecoparque_id, e.nombre,
       COUNT(*) AS visitas_actuales
FROM accesos a
JOIN reservas r ON r.id = a.reserva_id
JOIN ecoparques e ON e.id = r.ecoparque_id
WHERE a.entrada IS NOT NULL AND a.salida IS NULL
GROUP BY e.id, e.nombre;
```

#### Reporte: Ocupación por Horario
```sql
SELECT h.id AS horario_id, h.inicio, h.fin,
       COUNT(r.id) AS reservas_confirmadas,
       h.aforo AS aforo_configurado,
       (COUNT(r.id)::decimal / NULLIF(h.aforo,0)) * 100 AS ocupacion_pct
FROM reservas r
JOIN horarios h ON h.id = r.horario_id
WHERE r.fecha = :fecha AND r.estado IN ('confirmada','ingresada')
GROUP BY h.id, h.inicio, h.fin, h.aforo
ORDER BY h.inicio;
```

#### Reporte: Ingresos por Pagos
```sql
SELECT e.id AS ecoparque_id, e.nombre,
       SUM(p.amount) AS ingresos
FROM payments p
JOIN reservas r ON r.reference = p.reference
JOIN ecoparques e ON e.id = r.ecoparque_id
WHERE p.status = 'paid' AND p.created_at BETWEEN :ini AND :fin
GROUP BY e.id, e.nombre
ORDER BY ingresos DESC;
```

#### Reporte: Tasa de No-Show
```sql
SELECT e.nombre,
       SUM(CASE WHEN r.estado='confirmada' THEN 1 ELSE 0 END) AS confirmadas,
       SUM(CASE WHEN r.estado='confirmada' AND NOT EXISTS (
            SELECT 1 FROM accesos a WHERE a.reserva_id=r.id AND a.entrada IS NOT NULL)
       THEN 1 ELSE 0 END) AS no_show,
       (SUM(CASE WHEN r.estado='confirmada' AND NOT EXISTS (
            SELECT 1 FROM accesos a WHERE a.reserva_id=r.id AND a.entrada IS NOT NULL)
       THEN 1 ELSE 0 END)::decimal / NULLIF(SUM(CASE WHEN r.estado='confirmada' THEN 1 ELSE 0 END),0)) * 100 AS no_show_pct
FROM reservas r
JOIN ecoparques e ON e.id = r.ecoparque_id
WHERE r.fecha BETWEEN :ini AND :fin
GROUP BY e.nombre;
```

### 11.3 Metadatos de Exportes
Los reportes deben incluir:
- Filtros aplicados
- Usuario que generó el reporte
- Fecha/hora de generación
- Versión del sistema

### 11.4 Segmentación Sugerida
- Por ecoparque
- Por horario
- Por tipo de visitante
- Por canal (web/presencial)
- Por día de la semana

---

## 12. DIAGRAMAS COMPLEMENTARIOS

### 12.1 Diagrama de Contexto (C4-L1)
```mermaid
graph LR
  Ciudadano((Visitante))
  Operador((Operador Acceso))
  Admin((Administradores))
  SSO[(IdP/SSO)]
  Pasarela[(Pasarela de pagos)]
  BI[(Data Lake/BI)]

  Ciudadano -->|Reserva/Pago| APP[Aplicación Ecoparques]
  Operador -->|Validación Accesos| APP
  Admin -->|Gestión/Reportes| APP
  APP -->|Autenticación| SSO
  APP -->|Transacciones| Pasarela
  APP -->|Exportes/API| BI
```

### 12.2 Diagrama de Contenedores (C4-L2)
```mermaid
graph TD
  subgraph Web
    UI[SPA/Blade UI]
  end
  subgraph Backend[Laravel API]
    C1[Controllers]
    S1[Services]
    R1[Repositories]
    M1[Models]
  end
  DB[(RDBMS)]
  Gateway[(Pasarela)]

  UI --> C1 --> S1 --> R1 --> M1 --> DB
  S1 --> Gateway
```

### 12.3 Modelo de Datos (ER Simplificado)
```mermaid
erDiagram
  ECOPARQUE ||--o{ HORARIO : tiene
  ECOPARQUE ||--o{ RESERVA : recibe
  RESERVA ||--o{ ACCESO : registra
  RESERVA ||--o| PAGO : asocia
  PERSONA ||--o{ RESERVA : realiza

  ECOPARQUE { int id PK }
  HORARIO { int id PK }
  RESERVA { int id PK, string codigo, date fecha, enum estado }
  ACCESO { int id PK, datetime entrada, datetime salida }
  PAGO { int id PK, string referencia, decimal monto, enum estado }
  PERSONA { int id PK }
```

### 12.4 Secuencia: Validación de Acceso
```mermaid
sequenceDiagram
  participant O as Operador
  participant UI as Lector QR
  participant API as API Ecoparques
  participant AF as Aforo

  O->>UI: Escanear QR
  UI->>API: GET /api/v1/reservas/{codigo}/acceso
  API->>AF: Verifica aforo/horario
  AF-->>API: Respuesta
  API-->>UI: Válido/Inválido
  UI-->>O: Mostrar resultado
```

### 12.5 Diagrama de Estados: Reserva
```mermaid
stateDiagram-v2
  [*] --> creada
  creada --> confirmada: validación/aforo
  confirmada --> ingresada: control acceso
  ingresada --> salida: registro salida
  creada --> cancelada
  confirmada --> cancelada
  creada --> fallida: pago fallido
  salida --> [*]
  cancelada --> [*]
  fallida --> [*]
```

---

## 13. SLO/SLA Y OBSERVABILIDAD

### 13.1 Service Level Objectives (SLOs)

| Dominio | Métrica | Objetivo | Prioridad |
|---------|---------|----------|-----------|
| Autenticación API | Latencia p95 | < 400 ms | Alta |
| Autenticación API | Tasa de error | < 0.5% | Alta |
| Accesos (validación) | Latencia p95 | < 600 ms | Alta |
| Accesos | Tasa de error | < 0.5% | Alta |
| Dashboard | Frescura | < 60 s | Media |
| Reservas | Latencia p95 | < 800 ms | Alta |
| Reservas | Tasa de error | < 1% | Alta |
| Exportes | Tiempo p95 | < 30 s | Media |
| Exportes | Tasa de error | < 1% | Media |
| Pagos | Latencia p95 | < 1000 ms | Alta |
| Pagos | Tasa de error | < 1% | Alta |
| Pagos | Conciliación | ≤ 15 min | Alta |
| Sistema | Disponibilidad mensual | 99.5% | Crítica |

### 13.2 Service Level Agreements (SLAs)

#### Incidentes Críticos
- **TTR (Time To Resolve):** ≤ 2 horas
- **Comunicación inicial:** ≤ 30 minutos

#### Soporte
- **Horario:** Laboral (lunes a viernes 8am-6pm)
- **Escalamiento 24/7:** Para pagos y accesos críticos

### 13.3 Métricas a Recolectar

#### Latencias
- p50, p95, p99 por endpoint
- Distribución de tiempos de respuesta

#### Errores
- Tasa de errores 4xx y 5xx
- Clasificación por tipo de error

#### Throughput
- Requests por segundo (RPS)
- Distribución temporal

#### Jobs y Colas
- Tiempo en cola
- Tasa de fallos y reintentos
- Latencia de procesamiento

#### Pagos
- Aprobados vs rechazados
- Callbacks recibidos
- Tiempo de confirmación

#### Aforo
- Discrepancias entre contador y registros
- Eventos de alerta generados

### 13.4 Dashboards de Observabilidad

```mermaid
graph TD
  subgraph Panel Accesos
    L1[Latencia p95 Accesos]
    E1[Errores %]
    A1[Aforo actual vs capacidad]
  end
  subgraph Panel Pagos
    L2[Latencia p95 Pagos]
    P1[Aprobados/Rechazados]
    C1[Callbacks/min]
  end
  subgraph Panel Backend
    T1[RPS por endpoint]
    Q1[Cola jobs y fallos]
    U1[Uptime]
  end
```

### 13.5 Instrumentación

#### Logs
- Formato: JSON estructurado
- IDs de correlación por request
- Niveles: DEBUG, INFO, WARNING, ERROR, CRITICAL

#### Métricas
- Exportadores: Prometheus/StatsD
- Visualización: Grafana
- Agregación: Por endpoint, usuario, ecoparque

#### Trazas
- OpenTelemetry (opcional)
- Focus: Pagos y accesos críticos

### 13.6 Alertas

| Condición | Umbral | Duración | Severidad |
|-----------|--------|----------|-----------|
| Error rate > 1% | > 1% | 5 min | Warning |
| Error rate > 3% | > 3% | 5 min | Critical |
| Latencia p95 Accesos | > 1s | 5 min | Warning |
| Callbacks pagos caen a 0 | = 0 | 10 min | Critical |
| Disponibilidad < 99.5% | < 99.5% | — | Critical |

---

## 14. PLAN DE PRUEBAS

### 14.1 Alcance
- **HU Prioritarias:** Accesos, Reservas, Pagos, Reportes, Dashboard
- **Niveles:** Unitarias, Integración, E2E (selectivo), Smoke/Regresión

### 14.2 Criterios de Entrada/Salida

#### Entrada
- Endpoints principales disponibles
- Datos semilla básicos en DB
- Roles y permisos configurados
- Ambiente de pruebas estable

#### Salida
- Criterios de aceptación en verde
- Defectos críticos resueltos
- Documentación de casos actualizada
- Smoke suite ejecutada exitosamente

### 14.3 Matriz de Pruebas

| ID | HU | Tipo | Caso | Prioridad | Resultado Esperado |
|----|----|------|------|-----------|-------------------|
| TC-ACCESO-01 | HU-ACCESO-01 | E2E | Validar QR válido y confirmar | Alta | Ingreso confirmado, aforo actualizado |
| TC-ACCESO-02 | HU-ACCESO-01 | E2E | Aforo=0 bloquea ingreso | Alta | Sistema bloquea y muestra alerta |
| TC-ACCESO-03 | HU-ACCESO-03 | INT | Fuera de horario genera alerta | Media | Alerta generada, auditoría registrada |
| TC-ACCESO-04 | HU-ACCESO-02 | E2E | Registrar salida actualiza aforo | Alta | Aforo incrementa correctamente |
| TC-RES-01 | HU-RES-01 | INT | Crear reserva con cupo | Alta | Reserva creada, QR generado |
| TC-RES-02 | HU-RES-01 | INT | Sin cupo rechaza reserva | Alta | Error mostrado, no se crea |
| TC-RES-03 | HU-RES-02 | INT | Cancelar libera cupo | Media | Cupo liberado, auditoría |
| TC-RES-05 | HU-RES-01 | INT | Emisión de comprobante/QR | Media | QR único generado |
| TC-PAGO-01 | HU-PAGO-01 | INT | Iniciar pago | Alta | Referencia creada |
| TC-PAGO-02 | HU-PAGO-01 | INT | Callback rechazado | Media | Estado=failed |
| TC-PAGO-03 | HU-PAGO-01 | INT | Callback aprobado | Alta | Estado=paid, auditoría |
| TC-PAGO-06 | HU-PAGO-01 | INT | Webhook recibido | Media | Estado actualizado |
| TC-REP-01 | HU-REP-01 | INT | Export respeta filtros | Alta | Excel con datos filtrados |
| TC-REP-02 | HU-REP-01 | INT | Metadatos en export | Media | Usuario, fecha, filtros |
| TC-DASH-01 | HU-DASH-01 | INT | Métricas < 60s | Alta | Datos actualizados |
| TC-DASH-02 | HU-DASH-01 | INT | Aforo en tiempo real | Alta | Coincide con DB |
| TC-AUD-01 | HU-ADMIN-02 | INT | Registro de auditoría | Alta | Evento registrado |

### 14.4 Smoke Suite (Mínima)
1. Login exitoso
2. Crear reserva
3. Validar acceso con QR
4. Exportar reporte simple
5. Iniciar pago
6. Cargar dashboard
7. Logout

### 14.5 Regresión Mínima
- Rutas críticas (accesos, reservas, pagos)
- Permisos por rol
- Auditoría de operaciones
- Exportes con filtros
- Dashboard actualización

### 14.6 Datos de Prueba

#### Usuarios
- Admin: todos los permisos
- Operador: solo accesos
- Visitante: solo reservas

#### Ecoparques
- Mínimo 2 ejemplos con horarios y aforo configurado

#### Reservas
- Dataset básico con factory/seeders
- Estados: creada, confirmada, ingresada, cancelada

### 14.7 Automatización Sugerida

#### Laravel Feature Tests
- Reservas (crear, cancelar)
- Accesos (validar, confirmar)
- Pagos (init, confirm)
- Exportes (filtros, metadatos)

#### Contract Tests
- Newman (Postman CLI) para APIs
- Validación de schemas OpenAPI

### 14.8 Ejemplo Criterios Gherkin
```gherkin
Feature: Validación de Acceso con QR

  Scenario: QR válido con aforo disponible
    Given una reserva confirmada con código "ABC123"
    And el aforo disponible es mayor a 0
    When el operador escanea el código "ABC123"
    Then el sistema muestra los datos de la reserva
    And permite confirmar el ingreso
    And el aforo se reduce en 1
    And se registra auditoría de ingreso

  Scenario: QR válido pero sin aforo
    Given una reserva confirmada con código "XYZ789"
    And el aforo disponible es 0
    When el operador escanea el código "XYZ789"
    Then el sistema bloquea la confirmación
    And muestra alerta "Aforo completo"
    And se registra auditoría del intento
```

---

## 15. CRITERIOS DE ACEPTACIÓN

### 15.1 Generales
- Todas las operaciones críticas generan entrada en el log de auditoría
- Los reportes descargables respetan filtros aplicados y contienen metadatos de generación
- El dashboard refleja métricas en tiempo cercano a real (<60s de retraso para aforo)
- Seguridad básica OWASP implementada en todos los endpoints
- Documentación de API actualizada (OpenAPI)

### 15.2 Por Módulo

#### Accesos
- QR válido permite ingreso cuando hay aforo
- QR fuera de horario genera alerta
- Salida actualiza aforo correctamente
- Todas las operaciones quedan auditadas

#### Reservas
- No se permite reserva sin cupo
- Cada reserva emite QR único
- Cancelación libera cupo inmediatamente
- Estados de reserva siguen flujo definido

#### Pagos
- Integración con pasarela funcional
- Callbacks actualizan estado correctamente
- Conciliación en ventana de 15 min
- Reintentos ante fallos temporales

#### Reportes
- Exportes Excel/PDF con todos los filtros
- Metadatos completos (usuario, fecha, filtros)
- Rendimiento < 30s para reportes estándar
- Jobs asíncronos para exportes masivos

#### Dashboard
- Actualización < 60s
- KPIs reflejan datos reales
- Segmentación por ecoparque funcional

---

## 16. APROBACIONES

### 16.1 Roles que Aprueban
- **Sponsor de Producto:** Validación de requerimientos funcionales y prioridades
- **Líder Técnico:** Validación de arquitectura y requerimientos no funcionales
- **Seguridad de la Información:** Validación de controles de seguridad y privacidad
- **Gestión de Calidad:** Validación de plan de pruebas y criterios de aceptación

### 16.2 Registro de Aprobaciones

| Rol | Nombre | Firma | Fecha |
|-----|--------|-------|-------|
| Sponsor de Producto | | | |
| Líder Técnico | | | |
| Seguridad | | | |
| Calidad | | | |

### 16.3 Control de Versiones

| Versión | Fecha | Autor | Cambios |
|---------|-------|-------|---------|
| 1.0 | Nov 2025 | Equipo Técnico | Versión inicial validada |

---

## ANEXOS

### Anexo A: Glosario
- **Aforo:** Capacidad máxima de visitantes permitidos simultáneamente
- **QR:** Código QR generado como comprobante de reserva
- **Sanctum:** Sistema de autenticación de Laravel para tokens API
- **SSO:** Single Sign-On, autenticación centralizada
- **OWASP:** Open Web Application Security Project
- **SLO:** Service Level Objective
- **SLA:** Service Level Agreement
- **BPMN:** Business Process Model and Notation

### Anexo B: Referencias
- Documentación Laravel Sanctum: https://laravel.com/docs/sanctum
- OWASP Top 10: https://owasp.org/www-project-top-ten/
- API TuCompra: https://desarrolladores.tucompra.net/
- OpenAPI Specification: https://spec.openapis.org/

### Anexo C: Endpoints Principales

#### Autenticación
- `POST /api/login` - Autenticación y obtención de token
- `POST /api/logout` - Revocación de token

#### Reservas
- `POST /api/v1/reservas` - Crear reserva
- `GET /api/v1/reservas` - Listar reservas (con filtros)
- `POST /api/v1/ecoparques/reservas/confirmar_grupo` - Confirmar grupo
- `POST /api/v1/ecoparques/reservas/registrar_salida` - Registrar salida

#### Accesos
- `POST /api/v1/reservas/{codigo}/acceso` - Registrar ingreso/salida

#### Pagos
- `POST /api/payments/auth` - Autenticar con pasarela
- `POST /api/payments/init` - Iniciar pago
- `POST /api/payments/confirm` - Confirmar pago
- `GET /api/payments/{reference}` - Consultar estado

#### Reportes
- `GET /api/v1/ecoparques/reservas/reporte/excel` - Exportar Excel
- `GET /api/v1/reportes/ocupacion-actual` - Ocupación actual
- `GET /api/v1/reportes/visitantes-comunidad` - Reporte sociodemográfico

---

**FIN DEL DOCUMENTO ERS VALIDADO**

*Documento generado para el Sistema de Administración de Ecoparques del Distrito de Cali*  
*Versión 1.0 - Noviembre 2025*
