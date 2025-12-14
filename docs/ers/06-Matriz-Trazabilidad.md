# Matriz de Trazabilidad RF ↔ HU ↔ BPMN ↔ Pruebas (v1.0)

## Tabla resumida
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

## Grafo de trazabilidad (Mermaid)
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

## Catálogo de casos de prueba (referencias)
- TC-ACCESO-01: Validación QR válido
- TC-ACCESO-02: Aforo=0 bloquea ingreso
- TC-ACCESO-03: QR fuera de horario → alerta
- TC-RES-01: Crear reserva con cupo
- TC-RES-05: Emisión de comprobante
- TC-PAGO-01: Iniciar pago
- TC-PAGO-03: Confirmación aprobada actualiza estado
- TC-REP-01: Export operativo respeta filtros
- TC-DASH-01: Indicadores en ventana <60s
