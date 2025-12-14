# Guía de Migración Frontend - API v1

## 📋 Resumen de Cambios

Se han migrado todas las rutas principales a `/api/v1/` para cumplir con estándares RESTful y facilitar versionamiento futuro.

**IMPORTANTE**: Las rutas antiguas **siguen funcionando** como aliases de compatibilidad. Esta migración NO rompe el frontend existente.

---

## 🔄 Rutas Migradas

### 1. Usuarios, Roles y Permisos

| Ruta Antigua | Ruta Nueva | Estado |
|-------------|-----------|---------|
| `GET /api/users` | `GET /api/v1/users` | ✅ Ambas funcionan |
| `POST /api/users` | `POST /api/v1/users` | ✅ Ambas funcionan |
| `GET /api/users/{id}` | `GET /api/v1/users/{id}` | ✅ Ambas funcionan |
| `PUT /api/users/{id}` | `PUT /api/v1/users/{id}` | ✅ Ambas funcionan |
| `DELETE /api/users/{id}` | `DELETE /api/v1/users/{id}` | ✅ Ambas funcionan |
| `GET /api/roles` | `GET /api/v1/roles` | ✅ Ambas funcionan |
| `POST /api/roles` | `POST /api/v1/roles` | ✅ Ambas funcionan |
| `GET /api/permissions` | `GET /api/v1/permissions` | ✅ Ambas funcionan |
| `GET /api/users/{id}/roles` | `GET /api/v1/users/{id}/roles` | ✅ Ambas funcionan |
| `POST /api/users/{id}/roles` | `POST /api/v1/users/{id}/roles` | ✅ Ambas funcionan |
| `DELETE /api/users/{id}/roles/{roleId}` | `DELETE /api/v1/users/{id}/roles/{roleId}` | ✅ Ambas funcionan |

### 2. Perfil de Usuario

| Ruta Antigua | Ruta Nueva | Estado |
|-------------|-----------|---------|
| `GET /api/perfil` | `GET /api/v1/perfil` | ✅ Ambas funcionan |
| `PUT /api/perfil` | `PUT /api/v1/perfil` | ✅ Ambas funcionan |
| `PUT /api/perfil/password` | `PUT /api/v1/perfil/password` | ✅ Ambas funcionan |
| `POST /api/perfil/avatar` | `POST /api/v1/perfil/avatar` | ✅ Ambas funcionan |

### 3. Menús

| Ruta Antigua | Ruta Nueva | Estado |
|-------------|-----------|---------|
| `GET /api/menus` | `GET /api/v1/menus` | ✅ Ambas funcionan |

### 4. Auditoría

| Ruta Antigua | Ruta Nueva | Estado |
|-------------|-----------|---------|
| `GET /api/auditoria` | `GET /api/v1/auditoria` | ✅ Ambas funcionan |
| `GET /api/auditoria/stats` | `GET /api/v1/auditoria/stats` | ✅ Ambas funcionan |
| `GET /api/auditoria/meta` | `GET /api/v1/auditoria/meta` | ✅ Ambas funcionan |
| `GET /api/auditoria/{id}` | `GET /api/v1/auditoria/{id}` | ✅ Ambas funcionan |
| `GET /api/auditoria/corr/{cid}` | `GET /api/v1/auditoria/corr/{cid}` | ✅ Ambas funcionan |
| `GET /api/auditoria/export/csv` | `GET /api/v1/auditoria/export/csv` | ✅ Ambas funcionan |

### 5. Aplicaciones (Apps)

| Ruta Antigua | Ruta Nueva | Estado |
|-------------|-----------|---------|
| `GET /api/apps` | `GET /api/v1/apps` | ✅ Ambas funcionan |
| `POST /api/apps` | `POST /api/v1/apps` | ✅ Ambas funcionan |
| `GET /api/apps/{id}` | `GET /api/v1/apps/{id}` | ✅ Ambas funcionan |
| `PUT /api/apps/{id}` | `PUT /api/v1/apps/{id}` | ✅ Ambas funcionan |
| `DELETE /api/apps/{id}` | `DELETE /api/v1/apps/{id}` | ✅ Ambas funcionan |
| `GET /api/my-apps` | `GET /api/v1/my-apps` | ✅ Ambas funcionan |

### 6. Usuario Autenticado

| Ruta Antigua | Ruta Nueva | Estado |
|-------------|-----------|---------|
| `GET /api/me` | `GET /api/v1/me` | ✅ Ambas funcionan |

### 7. Ecoparques (Normalización de Nombres)

| Ruta Antigua | Ruta Nueva | Estado |
|-------------|-----------|---------|
| `GET /api/v1/ecoparques_por_permisos2` | `GET /api/v1/ecoparques-por-permisos` | ✅ Ambas funcionan |

---

## 📝 Plan de Migración Frontend

### Fase 1: Identificar Archivos (Completado)

Archivos que usan rutas antiguas:
- ✅ `resources/views/roles-permisos.blade.php` (32 llamadas)
- ✅ `resources/views/usuarios/index.blade.php` (6 llamadas)
- ✅ `resources/views/layouts/tabler.blade.php` (7 llamadas)
- ✅ `resources/views/auditoria/index.blade.php` (6 llamadas)
- ✅ `resources/views/apps/index.blade.php` (5 llamadas)
- ✅ `resources/views/apps/access.blade.php` (3 llamadas)
- ✅ `resources/views/pagos/index.blade.php` (1 llamada)

### Fase 2: Actualización Progresiva (Recomendado)

#### Opción A: Migración Inmediata (Todas las vistas a la vez)

```javascript
// Buscar y reemplazar en todos los archivos blade.php:
// Antes:
'/api/users'          → '/api/v1/users'
'/api/roles'          → '/api/v1/roles'
'/api/permissions'    → '/api/v1/permissions'
'/api/perfil'         → '/api/v1/perfil'
'/api/menus'          → '/api/v1/menus'
'/api/auditoria'      → '/api/v1/auditoria'
'/api/apps'           → '/api/v1/apps'
'/api/me'             → '/api/v1/me'
```

#### Opción B: Migración Gradual (Archivo por archivo)

1. **Actualizar `roles-permisos.blade.php`** (Prioridad Alta)
   - Reemplazar 32 llamadas a `/api/users`, `/api/roles`, `/api/permissions`
   - Probar funcionalidad completa de gestión de RBAC

2. **Actualizar `layouts/tabler.blade.php`** (Prioridad Alta)
   - Reemplazar llamadas a `/api/perfil` y `/api/menus`
   - Probar header y menú lateral

3. **Actualizar `auditoria/index.blade.php`** (Prioridad Media)
   - Reemplazar llamadas a `/api/auditoria/*`
   - Probar reportes y filtros

4. **Actualizar `apps/*.blade.php`** (Prioridad Media)
   - Reemplazar llamadas a `/api/apps`
   - Probar gestión de aplicaciones

5. **Actualizar `usuarios/index.blade.php`** (Prioridad Baja)
   - Reemplazar llamadas a `/api/users`
   - Probar CRUD de usuarios

### Fase 3: Ejemplo de Actualización

**Antes** (`resources/views/roles-permisos.blade.php`):
```javascript
$.ajax({
    url: '/api/users?page=' + page,
    headers: {'Authorization': 'Bearer ' + getToken()}
});
```

**Después**:
```javascript
$.ajax({
    url: '/api/v1/users?page=' + page,
    headers: {'Authorization': 'Bearer ' + getToken()}
});
```

### Fase 4: Crear Constante de API Base (Recomendado)

Crear un archivo JavaScript compartido para centralizar la URL base:

**`resources/js/api-config.js`**:
```javascript
// Configuración centralizada de API
const API_VERSION = 'v1';
const API_BASE = `/api/${API_VERSION}`;

// Helper para construir URLs
function apiUrl(endpoint) {
    return `${API_BASE}/${endpoint.replace(/^\//, '')}`;
}

// Ejemplos de uso:
// apiUrl('users') → '/api/v1/users'
// apiUrl('/roles') → '/api/v1/roles'
// apiUrl('users/1/permissions') → '/api/v1/users/1/permissions'
```

**Uso en vistas**:
```javascript
// En lugar de:
$.ajax({ url: '/api/v1/users' });

// Usar:
$.ajax({ url: apiUrl('users') });
```

---

## ✅ Verificación Post-Migración

### Checklist por Vista

#### `roles-permisos.blade.php`
- [ ] Listar usuarios funciona
- [ ] Crear/editar usuario funciona
- [ ] Asignar roles a usuario funciona
- [ ] Asignar permisos a usuario funciona
- [ ] Listar roles funciona
- [ ] Crear/editar rol funciona
- [ ] Asignar permisos a rol funciona
- [ ] Listar permisos funciona
- [ ] Crear/editar permiso funciona

#### `layouts/tabler.blade.php`
- [ ] Menú lateral carga correctamente
- [ ] Perfil de usuario se muestra
- [ ] Actualizar perfil funciona
- [ ] Cambiar contraseña funciona
- [ ] Subir avatar funciona

#### `auditoria/index.blade.php`
- [ ] Listar logs funciona
- [ ] Filtros funcionan
- [ ] Estadísticas cargan
- [ ] Ver detalle de log funciona
- [ ] Ver logs por correlación funciona
- [ ] Exportar CSV funciona

#### `apps/index.blade.php`
- [ ] Listar apps funciona
- [ ] Crear app funciona
- [ ] Editar app funciona
- [ ] Eliminar app funciona
- [ ] Toggle estado funciona

#### `usuarios/index.blade.php`
- [ ] Listar usuarios funciona
- [ ] Crear usuario funciona
- [ ] Editar usuario funciona
- [ ] Eliminar usuario funciona

---

## 🗑️ Eliminación de Aliases (Futuro)

**ADVERTENCIA**: Solo ejecutar después de completar migración frontend al 100%

Los aliases de compatibilidad se pueden eliminar buscando y eliminando en `routes/api.php`:

```php
// BUSCAR Y ELIMINAR ESTAS SECCIONES:
// "ALIASES DE COMPATIBILIDAD - Deprecados"
```

**Archivos afectados**:
- `routes/api.php` (líneas con comentario "ALIASES DE COMPATIBILIDAD")
- `routes/api_v1/ecoparques.php` (ruta `ecoparques_por_permisos2`)

---

## 📊 Métricas de Migración

| Categoría | Rutas Antiguas | Rutas Nuevas | Aliases Activos |
|-----------|---------------|--------------|-----------------|
| Usuarios/Roles/Permisos | 11 | 11 | 11 |
| Perfil | 4 | 4 | 4 |
| Menús | 1 | 1 | 1 |
| Auditoría | 6 | 6 | 6 |
| Apps | 6 | 6 | 6 |
| Usuario autenticado | 1 | 1 | 1 |
| Ecoparques | 1 | 1 | 1 |
| **TOTAL** | **30** | **30** | **30** |

---

## 🚀 Comandos Útiles

### Verificar rutas disponibles
```bash
php artisan route:list --path=api/v1
```

### Verificar rutas específicas
```bash
php artisan route:list --path=api/v1/users
php artisan route:list --path=api/v1/perfil
php artisan route:list --path=api/v1/apps
```

### Limpiar caché de rutas
```bash
php artisan route:clear
php artisan route:cache
```

---

## 📞 Soporte

Si encuentras problemas durante la migración:

1. **Verificar aliases**: Las rutas antiguas deben seguir funcionando
2. **Revisar console del navegador**: Buscar errores 404
3. **Probar con Postman/Insomnia**: Verificar que endpoint responda
4. **Revisar logs de Laravel**: `storage/logs/laravel.log`

---

## 🎯 Beneficios de la Migración

✅ **Versionamiento claro**: Facilita cambios futuros sin romper clientes  
✅ **Estándar RESTful**: Cumple con convenciones de API modernas  
✅ **Mantenibilidad**: Código más organizado y predecible  
✅ **Documentación**: Rutas versionadas son más fáciles de documentar  
✅ **Escalabilidad**: Permite coexistencia de v1, v2, etc.

---

**Última actualización**: Noviembre 2025  
**Estado**: ✅ Fase 2 completada - Aliases activos - Frontend funcionando sin cambios
