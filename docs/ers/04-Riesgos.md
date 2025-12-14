# Análisis de Riesgos – Ecoparques (v1.0)

## Metodología
- Probabilidad: Baja/Media/Alta. Impacto: Bajo/Medio/Alto. Severidad = combinación (Rojo/Ámbar/Verde).
- Estrategias: Evitar, Mitigar, Transferir, Aceptar. Dueño asignado.

## Registro de riesgos (extracto)
| ID | Riesgo | Prob. | Impacto | Severidad | Mitigación/Plan | Dueño |
|----|--------|-------|---------|-----------|------------------|-------|
| R-01 | Vulnerabilidades OWASP en módulos críticos | M | A | Rojo | Revisiones estáticas, checklist OWASP, headers de seguridad, pruebas QA | Seguridad |
| R-02 | Caída de pasarela de pagos/timeout | M | M | Ámbar | Reintentos con backoff, conciliación diferida, soporte offline del cupo | Finanzas |
| R-03 | Datos inconsistentes de aforo por fallos de red | B | A | Ámbar | Transacciones atómicas, locks lógicos, colas para actualizaciones | Técnico |
| R-04 | Exportes masivos impactan rendimiento | M | M | Ámbar | Jobs asíncronos, paginación, límites de exporte, caché | Técnico |
| R-05 | Accesos fuera de horario no detectados | B | A | Ámbar | Validaciones de regla/horario, alertas y monitoreo de eventos | Operaciones |
| R-06 | Fuga de información personal (PII) | B | A | Rojo | Principio de mínimo privilegio, mascarado de datos en logs, cifrado | Seguridad |
| R-07 | Errores de interoperabilidad inicial | M | M | Ámbar | Contratos de API claros (OpenAPI), ambientes de prueba, feature flags | Técnico |
| R-08 | Falta de mantenimiento/soporte extendido | M | M | Ámbar | Diseño preparado, documentación, plan de activación futura | Gestión |

## Matriz (esquema Mermaid)
```mermaid
flowchart LR
  subgraph Impacto Alto
    A1[Alta Prob / Alto Impacto (Rojo)]
    A2[Media Prob / Alto Impacto (Ámbar)]
    A3[Baja Prob / Alto Impacto (Ámbar)]
  end
  subgraph Impacto Medio
    B1[Alta Prob / Medio Impacto (Ámbar)]
    B2[Media Prob / Medio Impacto (Ámbar)]
    B3[Baja Prob / Medio Impacto (Verde)]
  end
  subgraph Impacto Bajo
    C1[Alta Prob / Bajo Impacto (Verde)]
    C2[Media Prob / Bajo Impacto (Verde)]
    C3[Baja Prob / Bajo Impacto (Verde)]
  end
```

## Señales de monitoreo
- Aumentos súbitos de errores 5xx/4xx, tiempos de respuesta > SLO, caídas de callbacks de pagos.
- Discrepancias entre aforo contable vs. operativo, picos de exportación concurrente.

## Plan de respuesta
- Ventanas de mantenimiento planificadas, canales de soporte definidos, runbooks de incidentes.
