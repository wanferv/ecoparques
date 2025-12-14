<?php
use App\Http\Controllers\Api\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\RoleController;
use App\Http\Controllers\Api\PermissionController;
use App\Http\Controllers\Api\UserRoleController;
use App\Http\Controllers\Api\UserPermissionController;
use App\Http\Controllers\Api\RolePermissionController;
use App\Http\Controllers\SoapController;

use App\Http\Controllers\Api\AuditLogController;
use App\Http\Controllers\AppController;

use App\Http\Controllers\AppAccessController;

use App\Http\Controllers\Api\UserAppsController;



use App\Http\Controllers\Api\V1\HorarioController;
use App\Http\Controllers\Api\V1\AforoController;
use App\Http\Controllers\Api\V1\Ecoparques\EcoparqueController;
use App\Http\Controllers\Api\V1\StatsController;

use App\Http\Controllers\Api\V1\OpenData\OpenDataController;
use App\Http\Controllers\Api\V1\Reservas\DisponibilidadController;
use App\Http\Controllers\SsoLoginController;



use App\Http\Controllers\Api\V1\Ecoparques\PersonaController;
use App\Http\Controllers\Api\V1\LocalizacionController;

use App\Http\Controllers\Api\V1\Ecoparques\TicketController; // Agrega esta línea
use App\Http\Controllers\Api\V1\Ecoparques\AccesoController;

use App\Http\Controllers\Api\V1\Ecoparques\EcoPersonaController;
use App\Http\Controllers\Api\V1\Ecoparques\ReportePersonaController;

use App\Http\Controllers\Api\CatalogoController;
use App\Http\Controllers\Api\V1\Ecoparques\ReporteReservaController;
use App\Http\Controllers\Api\V1\Ecoparques\ReservaController;
use App\Http\Controllers\ReporteController;

/* ------------------------------------------------------------- */


    // Endpoint de la API para el login federado.
    // Recibe el JWT por POST y devuelve un token de Sanctum
    /* Route::post('/v1/sso/federate', [SsoLoginController::class, 'federate'])
        ->name('api.sso.federate'); */


    // Rutas protegidas por el token Sanctum
    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/v1/me', [UserController::class, 'me'])
            ->name('api.me');
        
    });


    
/* ------------------------------------------------------------- */
//   RUTAS DE GESTIÓN DE USUARIOS, ROLES Y PERMISOS (V1)
/* ------------------------------------------------------------- */

// Versión 1 - Rutas principales
Route::prefix('v1')->middleware(['auth:sanctum', 'throttle:api_authenticated'])->group(function () {
    Route::apiResource('users', UserController::class);
    Route::apiResource('roles', RoleController::class);
    Route::apiResource('permissions', PermissionController::class);

    // Asignación de roles/permisos a usuarios
    Route::get('users/{user}/roles', [UserRoleController::class, 'index']);
    Route::post('users/{user}/roles', [UserRoleController::class, 'assign']);
    Route::delete('users/{user}/roles/{role}', [UserRoleController::class, 'remove']);

    Route::get('users/{user}/permissions', [UserPermissionController::class, 'index']);
    Route::post('users/{user}/permissions', [UserPermissionController::class, 'assign']);
    Route::delete('users/{user}/permissions/{permission}', [UserPermissionController::class, 'remove']);

    // Asignación de permisos a roles
    Route::get('roles/{role}/permissions', [RolePermissionController::class, 'index']);
    Route::post('roles/{role}/permissions', [RolePermissionController::class, 'assign']);
    Route::delete('roles/{role}/permissions/{permission}', [RolePermissionController::class, 'remove']);
});

// ALIASES DE COMPATIBILIDAD - Deprecados, mantener hasta migración frontend completa
// TODO: Eliminar después de actualizar frontend (roles-permisos.blade.php, usuarios/index.blade.php)
Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('users', UserController::class);
    Route::apiResource('roles', RoleController::class);
    Route::apiResource('permissions', PermissionController::class);

    Route::get('users/{user}/roles', [UserRoleController::class, 'index']);
    Route::post('users/{user}/roles', [UserRoleController::class, 'assign']);
    Route::delete('users/{user}/roles/{role}', [UserRoleController::class, 'remove']);

    Route::get('users/{user}/permissions', [UserPermissionController::class, 'index']);
    Route::post('users/{user}/permissions', [UserPermissionController::class, 'assign']);
    Route::delete('users/{user}/permissions/{permission}', [UserPermissionController::class, 'remove']);

    Route::get('roles/{role}/permissions', [RolePermissionController::class, 'index']);
    Route::post('roles/{role}/permissions', [RolePermissionController::class, 'assign']);
    Route::delete('roles/{role}/permissions/{permission}', [RolePermissionController::class, 'remove']);
});

/* ------------------------------------------------------------- */
//   RUTAS DE PERFIL, MENÚS Y AUDITORÍA (V1)
/* ------------------------------------------------------------- */

// Versión 1 - Rutas principales
Route::prefix('v1')->middleware(['auth:sanctum', 'throttle:api_authenticated'])->group(function () {
    // Menús
    Route::get('/menus', [App\Http\Controllers\Api\MenuController::class, 'index']);
    
    // Perfil de usuario
    Route::get('/perfil', function (Request $request) {
        $user = $request->user();
        return response()->json($user);
    });
    Route::put('/perfil', [App\Http\Controllers\Api\PerfilController::class, 'update']);
    Route::put('/perfil/password', [App\Http\Controllers\Api\PerfilController::class, 'updatePassword']);
    Route::post('/perfil/avatar', [App\Http\Controllers\Api\PerfilController::class, 'updateAvatar']);
    
    // Auditoría
    Route::get('/auditoria',            [AuditLogController::class, 'index']);
    Route::get('/auditoria/stats',      [AuditLogController::class, 'stats']);
    Route::get('/auditoria/meta',       [AuditLogController::class, 'meta']);
    Route::get('/auditoria/{id}',       [AuditLogController::class, 'show']);
    Route::get('/auditoria/corr/{cid}', [AuditLogController::class, 'byCorrelation']);
    Route::get('/auditoria/export/csv', [AuditLogController::class, 'exportCsv']);
    
    // Usuario autenticado
    Route::get('/me', function (Request $request) {
        return $request->user();
    });
});

// ALIASES DE COMPATIBILIDAD - Deprecados
// TODO: Eliminar después de actualizar frontend (layouts/tabler.blade.php, auditoria/index.blade.php)
Route::middleware('auth:sanctum')->get('/menus', [App\Http\Controllers\Api\MenuController::class, 'index']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/perfil', function (Request $request) {
        $user = $request->user();
        return response()->json($user);
    });
    Route::put('/perfil', [App\Http\Controllers\Api\PerfilController::class, 'update']);
    Route::put('/perfil/password', [App\Http\Controllers\Api\PerfilController::class, 'updatePassword']);
    Route::post('/perfil/avatar', [App\Http\Controllers\Api\PerfilController::class, 'updateAvatar']);
});

Route::middleware(['auth:sanctum'])->group(function () {
    Route::get('/auditoria',               [AuditLogController::class, 'index']);
    Route::get('/auditoria/stats',         [AuditLogController::class, 'stats']);
    Route::get('/auditoria/meta',          [AuditLogController::class, 'meta']);
    Route::get('/auditoria/{id}',          [AuditLogController::class, 'show']);
    Route::get('/auditoria/corr/{cid}',    [AuditLogController::class, 'byCorrelation']);
    Route::get('/auditoria/export/csv',    [AuditLogController::class, 'exportCsv']);
});

Route::get('/me', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

/* ------------------------------------------------------------- */
//   RUTAS DE APLICACIONES Y ACCESOS (V1)
/* ------------------------------------------------------------- */

// SOAP (sin versión por compatibilidad externa)
Route::post('/soap/{service?}', [SoapController::class, 'handle'])
    ->middleware('soap.audit');

// Versión 1 - Rutas principales
Route::prefix('v1')->middleware(['auth:sanctum', 'throttle:api_authenticated'])->group(function () {
    // Gestión de aplicaciones
    Route::get   ('/apps',            [AppController::class,'index'])->middleware('can:apps.view');
    Route::post  ('/apps',            [AppController::class,'store'])->middleware('can:apps.create');
    Route::get   ('/apps/{app}',      [AppController::class,'show'])->middleware('can:apps.view');
    Route::put   ('/apps/{app}',      [AppController::class,'update'])->middleware('can:apps.update');
    Route::delete('/apps/{app}',      [AppController::class,'destroy'])->middleware('can:apps.delete');
    Route::patch ('/apps/{app}/toggle',[AppController::class,'toggle'])->middleware('can:apps.update');
    
    // Mis aplicaciones
    Route::get('/my-apps', [UserAppsController::class, 'index']);
});

// Control de acceso a aplicaciones
Route::prefix('v1')->middleware(['auth:sanctum', 'throttle:api_authenticated', 'can:gestionar_permisos_app'])->group(function () {
    // Roles ↔ App
    Route::get   ('/app-access/roles',        [AppAccessController::class,'indexRoles']);
    Route::post  ('/app-access/roles',        [AppAccessController::class,'storeRole']);
    Route::put   ('/app-access/roles/{id}',   [AppAccessController::class,'updateRole']);
    Route::delete('/app-access/roles/{id}',   [AppAccessController::class,'destroyRole']);

    // Usuarios ↔ App
    Route::get   ('/app-access/users',        [AppAccessController::class,'indexUsers']);
    Route::post  ('/app-access/users',        [AppAccessController::class,'storeUser']);
    Route::put   ('/app-access/users/{id}',   [AppAccessController::class,'updateUser']);
    Route::delete('/app-access/users/{id}',   [AppAccessController::class,'destroyUser']);
});

// ALIASES DE COMPATIBILIDAD - Deprecados
// TODO: Eliminar después de actualizar frontend (apps/index.blade.php, apps/access.blade.php)
Route::middleware(['auth:sanctum'])->group(function () {
    Route::get   ('/apps',            [AppController::class,'index'])->middleware('can:apps.view');
    Route::post  ('/apps',            [AppController::class,'store'])->middleware('can:apps.create');
    Route::get   ('/apps/{app}',      [AppController::class,'show'])->middleware('can:apps.view');
    Route::put   ('/apps/{app}',      [AppController::class,'update'])->middleware('can:apps.update');
    Route::delete('/apps/{app}',      [AppController::class,'destroy'])->middleware('can:apps.delete');
    Route::patch ('/apps/{app}/toggle',[AppController::class,'toggle'])->middleware('can:apps.update');
    
    Route::get('/my-apps', [UserAppsController::class, 'index']);
});

Route::middleware(['auth:sanctum','can:gestionar_permisos_app'])->group(function () {
    Route::get   ('/app-access/roles',        [AppAccessController::class,'indexRoles']);
    Route::post  ('/app-access/roles',        [AppAccessController::class,'storeRole']);
    Route::put   ('/app-access/roles/{id}',   [AppAccessController::class,'updateRole']);
    Route::delete('/app-access/roles/{id}',   [AppAccessController::class,'destroyRole']);

    Route::get   ('/app-access/users',        [AppAccessController::class,'indexUsers']);
    Route::post  ('/app-access/users',        [AppAccessController::class,'storeUser']);
    Route::put   ('/app-access/users/{id}',   [AppAccessController::class,'updateUser']);
    Route::delete('/app-access/users/{id}',   [AppAccessController::class,'destroyUser']);
});






//__________________________________________________________________________________

// Rutas de la API de Ecoparques
//__________________________________________________________________________________

Route::prefix('v1')->group(function () {

   
        // aforos override
         Route::post('ecoparques/{ecoparque}/aforo-dia', [AforoController::class,'dia']);
        Route::post('ecoparques/{ecoparque}/aforo-dia-horario', [AforoController::class,'diaHorario']); 

        Route::get('ecoparques-aforo', [EcoparqueController::class, 'allEcoparquesAforo'])->middleware(['auth:sanctum']);
       
        Route::apiResource('ecoparques.horarios', HorarioController::class);
        

        Route::post('ecoparques/registrar-acceso', [AccesoController::class, 'registrarAcceso'])
            ->name('ecoparques.registrar.acceso')
            ->middleware(['auth:sanctum']);

    });

Route::get('ecoparques/lector-qr', [AccesoController::class, 'mostrarLectorQr'])->name('ecoparques.lector.qr');

    // En tu archivo routes/api.php


//__________________________________________________________________________________

//RUTAS CUMPLIENDO SOA Y REST Y API
//__________________________________________________________________________________

   
    
        Route::prefix('v1')->middleware(['api','throttle:60,1'])->group(function () {
            foreach (['ecoparques','reservas','pagos','accesos','reportes','opendata','media'] as $f) {
                $path = base_path("routes/api_v1/{$f}.php");
                if (file_exists($path)) { require $path; }
            }
        });


  
        Route::prefix('v1/opendata')->middleware(['throttle:api_public'])->group(function () {
            Route::get('ecoparques', [OpenDataController::class, 'index']);
            Route::get('ecoparques/{id}', [OpenDataController::class, 'show']);
            Route::get('ecoparques-activos', [EcoparqueController::class, 'listActiveEcoparques']);
            Route::get('dias-sin-servicio-publico/{ecoparqueId}/mes/{year}/{month}', [DisponibilidadController::class, 'listDiasSinServicioPorMes']);
            Route::get('aforo-por-mes-publico/{ecoparque}', [DisponibilidadController::class, 'aforoPorMesGeneral']);

            
       
                // NUEVAS RUTAS DE RESERVA PÚBLICA
            Route::get('horarios-aforo-disponibles', [DisponibilidadController::class, 'getHorariosAforo'])->name('api.publica.horarios-aforo');

            Route::get('buscar', [PersonaController::class, 'buscarPersona'])->name('api.publica.personas.buscar');

            Route::post('personas', [PersonaController::class, 'store'])->name('api.publica.personas.store');

            Route::post('reservas2', [ReservaController::class, 'store'])->name('api.publica.reservas.store');

            Route::get('{ecoparque}/reserva-x-usuario', [EcoparqueController::class, 'getReservaXUsuario'])->name('api.publica.reserva-x-usuario');


            Route::get('paises/{paisId}/ciudades', [LocalizacionController::class, 'getCiudadesPorPais']);


            Route::get('tickets/pdf/{codigo_unico_reserva}', [TicketController::class, 'generarPdf']);


            Route::post('tickets/recuperar', [ReservaController::class, 'recuperarTicket']);

            Route::post('reservas/cancelar', [ReservaController::class, 'cancelar']);
            Route::get('reservas/buscar/{codigo_unico_reserva}', [ReservaController::class, 'buscarPorCodigo']);

           // Route::middleware('auth:sanctum')->post('/opendata/persona', [PersonaController::class, 'validar']);

        });

        // Endpoint para ocupación actual por ecoparque (interno)
        Route::get('v1/reportes/ocupacion-actual', [\App\Http\Controllers\Api\V1\Reportes\OccupancyController::class, 'ocupacionActual'])->middleware('auth:sanctum');
  
      
//__________________________________________________________________________________


Route::middleware('auth:sanctum')->group(function () {
    // ... tus otras rutas protegidas

    // 💡 Nueva ruta para el aforo mensual
    Route::get('v1/reservas/aforo-por-mes/{ecoparque}', [DisponibilidadController::class, 'aforoPorMes']);
    
     Route::delete('v1/reservas/aforo-dia/{id}', [DisponibilidadController::class, 'deleteAforoDia']);
     Route::delete('v1/reservas/aforo-horario/{id}', [DisponibilidadController::class, 'deleteAforoHorario']);


});

//  Rutas para Días sin Servicio
Route::middleware('auth:sanctum')->group(function () {
    Route::get('v1/reservas/dias-sin-servicio/{ecoparque}', [DisponibilidadController::class, 'diasSinServicio']);
    Route::get('v1/ecoparques-dias-sin-servicio', [DisponibilidadController::class, 'listForDiasSinServicio']);
   
    Route::get('v1/get_ecoparque_relacion_user', [DisponibilidadController::class, 'list_ecoparque_relacion_user']);

    
    Route::post('v1/dias-sin-servicio', [DisponibilidadController::class, 'storeDiaSinServicio']);
    Route::delete('v1/dias-sin-servicio/{id}', [DisponibilidadController::class, 'destroyDiaSinServicio']);
    Route::get('v1/dias-sin-servicio/{ecoparqueId}/mes/{year}/{month}', [DisponibilidadController::class, 'listDiasSinServicioPorMes']);

});
    
//__________________________________________________________________________________

    // 💡 Agrupa las rutas para el módulo de personas
    Route::middleware('auth:sanctum')->prefix('personas')->group(function () {
        // Endpoints CRUD
        Route::get('/', [EcoPersonaController::class, 'index']);
        Route::post('/', [EcoPersonaController::class, 'store']);
        Route::get('/{id}', [EcoPersonaController::class, 'show']);
        Route::put('/{id}', [EcoPersonaController::class, 'update']);
        Route::delete('/{id}', [EcoPersonaController::class, 'destroy']);
        
        // Endpoints de búsqueda y reportes
        Route::get('/reporte/excel', [ReportePersonaController::class, 'generarReporte']);

       // Route::get('catalogos', [CatalogoController::class, 'index']);
    });




    // 💡 NUEVAS RUTAS PARA LOS CATÁLOGOS
    Route::middleware('auth:sanctum')->prefix('v1/catalogos')->group(function () {
        Route::get('/tipos-identificacion', [CatalogoController::class, 'tiposIdentificacion']);
        Route::get('/generos', [CatalogoController::class, 'generos']);
        Route::get('/paises', [CatalogoController::class, 'paises']);
        Route::get('/ocupaciones', [CatalogoController::class, 'ocupaciones']);
        Route::get('/paises/{pais}/ciudades', [CatalogoController::class, 'ciudades']);
        Route::get('/ciudades/{ciudad}/comunas', [CatalogoController::class, 'comunas']);

        // Nueva ruta para estados de reserva
        Route::get('/estados_reserva', [CatalogoController::class, 'estadosReserva']);

        // Nueva ruta para consultar horarios por id de ecoparque
        Route::get('/horarios/{ecoparque_id}', [CatalogoController::class, 'horariosPorEcoparque']);

        Route::get('todos', [CatalogoController::class, 'index']);
            
        Route::get('/personas/{id}', [PersonaController::class, 'show']);
        

    });

//__________________________________________________________________________________

Route::middleware('auth:sanctum')->prefix('v1/ecoparques/reservas')->group(function () {
    Route::get('/ver_reservas', [ReservaController::class, 'index']); // 💡 Listar reservas
    Route::get('/{id}', [ReservaController::class, 'show']); // 💡 Ver una reserva específica

    Route::put('atualizar_reservas/{id}', [ReservaController::class, 'update'])->name('api.publica.reservas.update');


});


Route::middleware('auth:sanctum')->prefix('v1/ecoparques/reservas')->group(function () {
    // ... tus otras rutas CRUD de reservas
    Route::get('/reporte/excel', [ReporteReservaController::class, 'generarReporte']);
});



//__________________________________________________________________________________
        Route::prefix('v1/reportes')->middleware('auth:sanctum')->group(function () {
            Route::get('/reservas', [ReporteController::class, 'reservasPorFecha']);
            Route::get('/ingresos-horarios', [ReporteController::class, 'ingresosHorarios']);
            Route::get('/estados-reservas', [ReporteController::class, 'estadosReservas']);
            Route::get('/qr-validados', [ReporteController::class, 'qrValidados']);

          Route::get('/reporte-operativo1', [ReporteController::class, 'reporteOperativo'])->name('reportes.operativo');

        });

         Route::prefix('v1/reportes')->middleware('auth:sanctum')->group(function () {
                Route::get('/export/excel/{tipo}', [ReporteController::class, 'exportExcel']);
                Route::get('/export/pdf/{tipo}', [ReporteController::class, 'exportPdf']);

                // Exportar visitantes y comunidad
                Route::get('/visitantes-comunidad', [\App\Http\Controllers\ReporteVisitantesComunidadController::class, 'index']);
                Route::get('/visitantes-comunidad/pdf', [\App\Http\Controllers\ReporteVisitantesComunidadController::class, 'exportPdf']);

             Route::get('/visitantes-comunidad/excel', [\App\Http\Controllers\ReporteVisitantesComunidadController::class, 'exportExcel']);

            });
        
// Reportes de Gestión y Planeación (SOA)
use App\Http\Controllers\Api\V1\Reportes\ReporteGestionController;

Route::prefix('v1/reportes')->middleware('auth:sanctum')->group(function() {
    Route::get('historico-ocupacion', [\App\Http\Controllers\Api\V1\Reportes\ReporteGestionController::class, 'historicoOcupacion']);
    Route::get('comparativo-ecoparques', [\App\Http\Controllers\Api\V1\Reportes\ReporteGestionController::class, 'comparativoEcoparques']);
    Route::get('comparativo-ingresos', [\App\Http\Controllers\Api\V1\Reportes\ReporteGestionController::class, 'comparativoIngresos']);
    Route::get('comparativo-ecoparques/excel', [\App\Http\Controllers\Api\V1\Reportes\ReporteGestionController::class, 'exportComparativoExcel']);
    Route::get('comparativo-ecoparques/pdf', [\App\Http\Controllers\Api\V1\Reportes\ReporteGestionController::class, 'exportComparativoPdf']);
    Route::get('visitas-por-pais', [\App\Http\Controllers\Api\V1\Reportes\ReporteGestionController::class, 'visitasPorPais']);
    Route::get('asistencias-por-ecoparque-horario', [\App\Http\Controllers\Api\V1\Reportes\ReporteGestionController::class, 'asistenciasPorEcoparqueYHorario']);
});