# SLO/SLA y Observabilidad (v1.0)

## SLOs propuestos
- Autenticación API: p95 < 400 ms, tasa de error < 0.5%
- Accesos (validación/confirmación): p95 < 600 ms, error < 0.5%, frescura del dashboard < 60 s
- Reservas: p95 < 800 ms, error < 1%
- Exportes: tiempo < 30 s (p95) o asíncrono; error < 1%
- Pagos: p95 < 1000 ms, error < 1%; conciliación diferida ≤ 15 min
- Disponibilidad mensual: 99.5%

## SLAs (externos/negocio)
- Incidentes críticos: TTR ≤ 2 h, comunicación ≤ 30 min
- Soporte horario laboral; escalamiento 24/7 para pagos y accesos

## Métricas a recolectar
- Latencias p50/p95/p99 por endpoint, tasa errores (4xx/5xx), throughput rps
- Jobs: cola, tiempo en cola, fallos, reintentos
- Pagos: aprobados/rechazados, callbacks recibidos, tiempo de confirmación
- Aforo: discrepancias entre contador y registros, eventos de alerta

## Dashboards sugeridos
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

## Instrumentación
- Logs estructurados (json), IDs de correlación por request.
- Exportadores Prometheus/StatsD (p. ej., Laravel Prometheus + Grafana).
- Trazas (OpenTelemetry opcional) para pagos y accesos.

## Alertas (ejemplos)
- Error rate > 1% por 5 min (warning), > 3% (critical)
- Latencia p95 Accesos > 1s por 5 min
- Callbacks pagos caen a 0 por 10 min en horario operativo
