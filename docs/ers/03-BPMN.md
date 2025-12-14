# Diagramas BPMN (Mermaid) – Ecoparques (v1.0)

Nota: Se emulan pools/lanes con `subgraph` de Mermaid para representar actores.

## 1) Proceso de Acceso con QR y Alertas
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

## 2) Reserva Autónoma con Control de Aforo
```mermaid
flowchart TD
  subgraph Visitante
    SEL[Selecciona parque/fecha/horario]
    PAGOOPC[Pago (opcional)]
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

## 3) Pago en Línea (Integración Pasarela)
```mermaid
flowchart LR
  subgraph App
    INIT[Iniciar pago (crear referencia)] --> REDIR[Redirigir/abrir pasarela]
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

## 4) Exportación de Reportes (Excel/PDF)
```mermaid
flowchart TD
  FILTROS[Aplicar filtros] --> GEN{Generar dataset}
  GEN --> XLS[Exportar Excel]
  GEN --> PDF[Exportar PDF]
  XLS --> AUD[Registrar auditoría]
  PDF --> AUD
```

## 5) Actualización de Dashboard (Cercano a Real)
```mermaid
flowchart LR
  EVENTO[Ingreso/Salida/Reserva] --> JOB[Job/Evento]
  JOB --> METRIC[Actualizar métricas/aforo]
  METRIC --> CACHE[Cache/Store]
  CACHE --> DASH[Dashboard]
```
