# Diagramas Complementarios – Ecoparques (v1.0)

## 1) Diagrama de Contexto (C4-L1, Mermaid)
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

## 2) Diagrama de Contenedores (C4-L2 simplificado)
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

## 3) Modelo de Datos (ER simplificado)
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

## 4) Secuencia – Validación de Acceso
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

## 5) Estado – Reserva
```mermaid
stateDiagram-v2
  [*] --> creada
  creada --> confirmada: validación/aforo
  confirmada --> ingresada: control acceso
  ingresada --> salida: registro salida
  creada --> cancelada
  confirmada --> cancelada
  creada --> fallida: pago fallido
```
