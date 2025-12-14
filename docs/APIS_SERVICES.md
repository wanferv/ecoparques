# Documentación de APIs - Servicios (carpeta app/Services)

Este documento describe los servicios implementados en `app/Services` y su mapeo recomendado a endpoints HTTP (rutas), parámetros y ejemplos de consumo (cURL). Está pensado como documentación de referencia rápida para front-end y QA.

NOTA: Los servicios aquí descritos son la lógica del negocio; algunos endpoints pueden ya existir en controladores. Esta guía propone rutas REST convencionales basadas en los métodos públicos encontrados.

---

## Convenciones
- Auth: la mayoría requiere autenticación (Laravel Sanctum). Agregar header `Authorization: Bearer <TOKEN>` o usar cookie-based session (fetch credentials: 'include').
- Fecha: usar formato ISO `YYYY-MM-DD` o `YYYY-MM-DDTHH:mm:ss` según contexto.

---

## Resumen por servicio

### 1) ReservaService (app/Services/Ecoparques/ReservaService.php)
Responsable de crear reservas, registrar accesos (ingreso/salida), cancelar y listar reservas.

Métodos principales y rutas sugeridas:

- POST /api/v1/reservas
  - Acción: Crear reservas (puede crear múltiples entradas a partir de `personas`)
  - Body (JSON): { id_ecoparque, id_horario, fecha, personas: [id_persona, ...], ... }
  - Respuesta: 201 array de reservas creadas
  - Ejemplo cURL:
    ```powershell
    curl -X POST http://localhost/api/v1/reservas -H "Authorization: Bearer $TOKEN" -H "Content-Type: application/json" -d '{"id_ecoparque":1,"id_horario":2,"fecha":"2025-09-20","personas":[10,11]}'
    ```

- GET /api/v1/reservas/{id}
  - Acción: Obtener una reserva por ID
  - Respuesta: objeto reserva con relaciones (persona, ecoparque, horario)

- DELETE /api/v1/reservas/{codigo_unico_reserva}
  - Acción: cancelar reserva (según lógica del servicio)
  - Respuesta: 200/204

- POST /api/v1/reservas/{codigo_unico_reserva}/acceso
  - Acción: registrar acceso; body: { tipo: "ingreso"|"salida" }
  - Respuesta: { message, estado }
  - Ejemplo cURL:
    ```powershell
    curl -X POST http://localhost/api/v1/reservas/ABC123/acceso -H "Authorization: Bearer $TOKEN" -H "Content-Type: application/json" -d '{"tipo":"ingreso"}'
    ```

- GET /api/v1/reportes/ocupacion-actual
  - Acción: devuelve la ocupación actual por ecoparque (método `ocupacionActualPorEcoparque()`)
  - Respuesta: [ { id, name, count }, ... ]

- GET /api/v1/reservas (listar) → usa `listarReservas(Request $request)`
  - Parámetros query: id_ecoparque, buscar, estados (array), fecha_inicio, fecha_fin, horario, page
  - Respuesta: paginación

---

### 2) EcoparqueService (app/Services/Ecoparques/EcoparqueService.php)
Operaciones relacionadas con ecoparques: crear/editar, stats, disponibilidad y aforo.

Rutas sugeridas:

- GET /api/v1/ecoparques?page=1&search=xxx
  - Lista paginada (método `list($search)`)

- POST /api/v1/ecoparques
  - Crea ecoparque (soporta uploads `portada`, `recom`)

- PUT /api/v1/ecoparques/{id}
  - Actualiza ecoparque (soporta uploads)

- DELETE /api/v1/ecoparques/{id}
  - Elimina ecoparque

- GET /api/v1/ecoparques/{id}/stats?from=YYYY-MM-DD&to=YYYY-MM-DD&granularity=day
  - Llama a `stats(Ecoparque $eco, array $data)`
  - Respuesta: series para gráficas

- GET /api/v1/ecoparques/{id}/disponibilidad?fecha=YYYY-MM-DD
  - Llama a `disponibilidadPorFecha` o `getDisponibilidadPorFecha`
  - Respuesta: { ecoparque, fecha, cupo_diario, horarios: [...] }

- GET /api/v1/ecoparques/{id}/aforo-mes?fecha=YYYY-MM-DD
  - Llama a `getAforoEspecificoPorMes` o `calcularAforoPorMes`

- POST /api/v1/ecoparques/{id}/dias-sin-servicio
  - Crea día sin servicio (`createDiaSinServicio`)
  - Body: { fecha, id_horario? }

- GET /api/v1/ecoparques/limite-reservas/{id}
  - `getLimiteReservas(int $ecoparqueId)`

---

### 3) ReporteService (app/Services/Ecoparques/ReporteService.php)
Funciones de reporte para reservas e ingresos, y data para exportes.

Rutas sugeridas:

- GET /api/v1/reportes/reservas?ecoparque_id=&fecha=
  - Usa `getReservasPorFecha` (devuelve total y filas)

- GET /api/v1/reportes/ingresos-horarios?ecoparque_id=&fecha=
  - `getIngresosHorarios`

- GET /api/v1/reportes/estados-reservas?ecoparque_id=&fecha=
  - `getEstadosReservas`

- GET /api/v1/reportes/export?tipo=reservas&ecoparque_id=&fecha=
  - Internamente usa `getDataForExport(tipo, request)`; los endpoints de export en UI usan rutas separadas (excel/pdf). Ejemplo:
    - GET /api/v1/reportes/comparativo-ecoparques/excel?anio=2025
    - GET /api/v1/reportes/comparativo-ecoparques/pdf?anio=2025

---

### 4) ReporteGestionService (app/Services/Reportes/ReporteGestionService.php)
Funciones históricas y comparativos por ecoparque.

Rutas sugeridas:

- GET /api/v1/reportes/comparativo-ingresos?desde=YYYY-MM-DD&hasta=YYYY-MM-DD
  - `comparativoIngresos`
  - Respuesta: { labels, datasets, tabla }

- GET /api/v1/reportes/comparativo-ecoparques?desde=&hasta=&anio=
  - `comparativoEcoparques` (ya usado por la vista `comparativo_ecoparques.blade.php`)

- GET /api/v1/reportes/historico-ocupacion?desde=&hasta=
  - `historicoOcupacion`

---

### 5) TicketService (app/Services/Ecoparques/TicketService.php)
Genera el PDF del ticket y código QR.

Rutas sugeridas:

- GET /api/v1/tickets/{codigo_unico_reserva}/pdf
  - Llama a `generarPdf(EcoReserva $reserva)` y devuelve descarga del PDF
  - Ejemplo:
    ```powershell
    curl -L -H "Authorization: Bearer $TOKEN" http://localhost/api/v1/tickets/ABC123/pdf --output ticket-ABC123.pdf
    ```

---

### 6) ReporteVisitantesComunidadService (app/Services/ReporteVisitantesComunidadService.php)
Reportes sociodemográficos: género, edad, ocupación, procedencia.

Ruta sugerida:

- GET /api/v1/reportes/visitantes-comunidad?ecoparque_id=&fecha_inicio=&fecha_fin=
  - Respuesta: { visitantes_unicos, visitantes_recurrentes, distribucion_genero, distribucion_edad, distribucion_ocupacion, procedencia }
  - Ejemplo cURL:
    ```powershell
    curl -H "Authorization: Bearer $TOKEN" "http://localhost/api/v1/reportes/visitantes-comunidad?fecha_inicio=2025-01-01&fecha_fin=2025-01-31"
    ```

---

### 7) CatalogoService (app/Services/Ecoparques/CatalogoService.php)
Catálogos: géneros, ocupaciones, países, tipos de identificación y horarios por ecoparque.

Rutas sugeridas:

- GET /api/v1/catalogos/principales
  - Respuesta: { tipos_identificacion, generos, ocupaciones, paises }

- GET /api/v1/ecoparques/{id}/horarios
  - `obtenerHorariosPorEcoparque`

---

### 8) DisponibilidadService (app/Services/Ecoparques/DisponibilidadService.php)
Devuelve horarios, aforos y listas auxiliares (tipos identificacion, generos, paises, ocupaciones, estados_reserva) para una fecha.

Ruta sugerida:

- GET /api/v1/disponibilidad?ecoparque_id=&fecha=
  - Respuesta: { disponibilidad: [{horario_id, horario, aforo_total, reservas_totales, cupos_disponibles}], tipos_identificacion, generos, paises, ocupaciones, estados_reserva }

---

### 9) PersonaService, EcoPersonaService (app/Services/Ecoparques/PersonaService.php y EcoPersonaService.php)
Funciones para buscar, crear y gestionar personas.

Rutas sugeridas:

- GET /api/v1/personas?buscar=...&page=1  → `EcoPersonaService::listar`
- GET /api/v1/personas/buscar?campo=nombre&valor=xxx  → `EcoPersonaService::buscar`
- POST /api/v1/personas  → `PersonaService::storeSingle` (registro con validación)
- POST /api/v1/personas/batch → `PersonaService::storeBatch` (array de personas)
- PUT /api/v1/personas/{id} → `EcoPersonaService::update`
- DELETE /api/v1/personas/{id} → `EcoPersonaService::destroy`

---

### 10) MediaService (app/Services/Media/MediaService.php)
Funciones internas para almacenar y eliminar imágenes.

No expuesto directamente como API público (usado por `EcoparqueService` para subir imágenes), pero si se desea:

- POST /api/v1/media/upload (multipart/form-data) devolvería la ruta almacenada.

---

## Cómo convertir esto en OpenAPI / Postman
1. Tomar los endpoints propuestos y completar parámetros requeridos y schemas de respuesta.
2. Importar a Swagger Editor o Postman.
3. Añadir seguridad (bearerAuth) y ejemplos de respuestas (200, 401, 422, 500).

Si quieres, puedo:
- Generar un `docs/openapi.yaml` ampliado con todos los endpoints arriba (con schemas básicos), o
- Crear una colección Postman (`docs/postman_collection.json`) lista para importar.

---

## Recomendaciones para el equipo
- Añadir docblocks en controladores que exponen estos servicios para mantener sincronía entre implementación y documentación.
- Añadir tests de contrato (API tests) para los endpoints más críticos: reservas, registro de accesos y ocupación actual.

---

Archivo generado automáticamente en el workspace. Puedo ampliar cualquiera de los endpoints con ejemplos de request/responses más completos si me indicas cuáles priorizar.
