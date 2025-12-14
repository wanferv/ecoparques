# KPIs del Dashboard y Consultas de Reportes (v1.0)

## 1) KPIs de Dashboard (por ecoparque y global)
- KPI-01 Visitas actuales: número de personas dentro (ingreso confirmado sin salida)
  - Def: count(accesos where entrada not null and salida is null)
- KPI-02 Aforo utilizado (%): visitas actuales / capacidad total * 100
- KPI-03 Reservas activas hoy: count(reservas con estado confirmada para hoy)
- KPI-04 Ocupación por horario: reservas confirmadas/aforo horario
- KPI-05 Tasa de no-show (%): (reservas no ingresadas / reservas confirmadas) * 100
- KPI-06 Cancelaciones: count(reservas canceladas en período)
- KPI-07 Ingresos por pagos (COP): sum(payments.status='paid')
- KPI-08 Tiempo medio de acceso: p95(tiempo entre validación y confirmación)

## 2) Consultas de reportes (SQL genérico)
Nota: Ajustar nombres a tablas reales.

- Reporte Operativo (visitas actuales por ecoparque)
```sql
SELECT e.id AS ecoparque_id, e.nombre,
       COUNT(*) AS visitas_actuales
FROM accesos a
JOIN reservas r ON r.id = a.reserva_id
JOIN ecoparques e ON e.id = r.ecoparque_id
WHERE a.entrada IS NOT NULL AND a.salida IS NULL
GROUP BY e.id, e.nombre;
```

- Ocupación por horario (día X)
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

- Ingresos por pagos (por ecoparque, rango fechas)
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

- Tasa de no-show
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

## 3) Metadatos de exportes
- Debe incluir: filtros aplicados, usuario, fecha/hora de generación, versión del sistema.

## 4) Segmentación sugerida
- Por ecoparque, horario, tipo de visitante, canal (web/presencial), día de la semana.
