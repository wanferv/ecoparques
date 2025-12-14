# Plan de Pruebas – Ecoparques (v1.0)

## Alcance
- HU prioritarias: Accesos, Reservas, Pagos, Reportes y Dashboard.
- Niveles: Unitarias, Integración, End-to-End (selectivo) y Smoke/Regresión mínima.

## Criterios de entrada/salida
- Entrada: endpoints principales disponibles, datos semilla básicos, roles/permisos.
- Salida: criterios de aceptación en verde, defectos críticos resueltos.

## Matriz de pruebas (extracto)
| ID | HU | Tipo | Caso | Prioridad | Resultado |
|----|----|------|------|-----------|-----------|
| TC-ACCESO-01 | HU-ACCESO-01 | E2E | Validar QR válido y confirmar | Alta | |
| TC-ACCESO-02 | HU-ACCESO-01 | E2E | Aforo=0 bloquea ingreso | Alta | |
| TC-ACCESO-03 | HU-ACCESO-03 | INT | Fuera de horario genera alerta | Media | |
| TC-RES-01 | HU-RES-01 | INT | Crear reserva con cupo | Alta | |
| TC-RES-05 | HU-RES-01 | INT | Emisión de comprobante/QR | Media | |
| TC-PAGO-01 | HU-PAGO-01 | INT | Iniciar pago | Alta | |
| TC-PAGO-03 | HU-PAGO-01 | INT | Confirmación aprobada actualiza estado | Alta | |
| TC-REP-01 | HU-REP-01 | INT | Export operativo respeta filtros | Alta | |
| TC-DASH-01 | HU-DASH-01 | INT | Métricas reflejadas < 60s | Alta | |

## Smoke suite (mínima)
- Autenticación, Crear reserva, Validar acceso, Exportar reporte, Iniciar/confirmar pago, Cargar dashboard.

## Regresión mínima
- Rutas críticas, permisos, auditoría, pagos, accesos y exportes.

## Datos de prueba
- Usuarios: Admin, Operador, Visitante.
- Ecoparques: 2 ejemplos con horarios y aforo.
- Reservas: dataset básico creado con factory/seeders.

## Automatización sugerida
- Feature tests Laravel para reservas/accesos/pagos.
- Contract tests de API con Newman (Postman CLI).

## Criterios de aceptación (ejemplo Gherkin)
```
Dado una reserva confirmada y aforo disponible
Cuando el operador escanea el QR y confirma ingreso
Entonces el sistema registra acceso y el aforo se actualiza
```
