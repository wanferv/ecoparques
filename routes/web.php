<?php

use App\Http\Controllers\Api\UserAppsController;
use App\Http\Controllers\AppController;
use App\Http\Controllers\Auth\SsoLoginController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use Tymon\JWTAuth\Facades\JWTAuth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


use App\Http\Controllers\Auth\ChildSsoController;
use App\Http\Controllers\Api\MenuController;
use App\Http\Middleware\ConsumeSsoJwt;
use App\Http\Controllers\ReporteController;

/*
|--------------------------------------------------------------------------
| Rutas Web de la Aplicación Hija
|--------------------------------------------------------------------------
|

|
*/

// La ruta de inicio por defecto de la aplicación.
// Si el usuario ya tiene sesión, lo redirige al dashboard.
// Si no, lo deja en una vista pública o una ruta de login.
Route::get('/', function (Request $request) {
    if (Auth::check()) {
        return redirect()->route('dashboard');
    }
    // Puedes dejar una vista simple o una página de bienvenida.
    return view('welcome');
});


// Este es el punto de entrada de la autenticación.
// La aplicación padre  redirige a esta URL, con el token JWT en el query string.
// El middleware `ConsumeSsoJwt` se encarga de todo:
// 1. Valida el token JWT y extrae los datos del usuario.
// 2. Si el usuario no existe, lo crea en la base de datos local.
// 3. Inicia la sesión de Laravel.
// 4. Limpia el token de la URL.
// Después de que el middleware ha hecho su trabajo, la función de la ruta simplemente
// redirige al usuario al dashboard, que ahora ya tiene una sesión activa.
Route::get('/sso/callback', function() {
    return view('apps.token-bridge');
})->name('sso.callback')->middleware(ConsumeSsoJwt::class);



Route::get('/token-bridge', function() {
    $token = session('sanctum_token');
    session()->forget('sanctum_token'); // Limpiamos el token de la sesión

    if ($token) {
        // Redirigimos a una vista especial que contendrá el script para guardar el token
       // Log::channel('federation')->info(' token:'. $token);
        return view('apps.token-bridge', ['sanctumToken' => $token]);
    }

    return redirect()->route('dashboard');
})->name('token-bridge');

Route::get('/menus', [MenuController::class, 'index'])->name('menus')->middleware('auth');



// Este grupo de rutas está protegido por los middlewares de Laravel
Route::middleware(['web', 'auth',  'log.federation'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->middleware('can:ver_dashboard')->name('dashboard');
});




    Route::view('login', 'auth.login')->name('login');


    // Ruta web para el logout (mantener compatibilidad con formularios)
    Route::post('/logout', [App\Http\Controllers\Auth\LogoutController::class, 'logout'])->name('logout');

/* ------------------------------------------------------------- */
/* ------------------------------------------------------------- */

//Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
//});




//Route::middleware('auth:sanctum')->group(function () {

   // Route::view('apilogin', 'auth.api_login')->name('api.login');
    Route::view('usuarios', 'usuarios.index')->name('usuarios.index');

Route::middleware('auth')->group(function () {
    Route::view('roles-permisos', 'roles-permisos')->middleware('can:rolesypermisos')->name('roles-permisos');
    Route::view('auditoria', 'auditoria.index')->name('auditoria.index');    

});


Route::view('/apps', 'apps.index')->name('apps.spa');



//Route::view('/apps/accesos', 'apps.access')->name('apps.access'); // frontend AJAX
Route::view('/app-permisos', 'apps.access')->name('apps.access');


/* Route::get('/mis-apps', function () {
    return view('apps.presentacion'); // el blade del grid
})->name('mis-apps');
 */
/* _____________________________________________________________________________ */
//   ECOPARQUES
/* _____________________________________________________________________________ */
Route::middleware('web')->get('/ecoparques', fn() => view('ecoparques.index'))->middleware(['auth'])->name('ecoparques.ui');

Route::middleware('web')->get('dias_sin_servicio', fn() => view('ecoparques.dias_sin_servicio'))->name('dias_sin_servicio');

//_____________________________________________________________________________
    Route::get('/ecoparquescali', function () {
        return view('ecoparques.disponibles');
    })->name('ecoparques.disponibles');



Route::middleware('web')->get('lectorqr', fn() => view('ecoparques.ecoparques-acceso'))->name('lectorqr');

Route::middleware(['auth'])->group(function () {
    
    // 💡 Ruta para la vista del módulo de personas
    Route::get('/personas', function () {return view('personas.personas');  })->name('personas');
});
//_____________________________________________________________________________

Route::middleware(['auth'])->group(function () {
    Route::get('/reservas', function () {  return view('ecoparques.reservas');    })->name('reservas');




});

// Ruta para el módulo de Pagos (vista que consume la API)
Route::middleware(['auth'])->group(function () {
    Route::get('/pagos', function () {
        return view('pagos.index');
    })->name('pagos')->middleware('can:pagos.view');
});

// Ruta para mostrar solo la vista del reporte operativo
Route::get('/reporte-operativo', function() {    return view('reportes.operativo');})->middleware(['auth']);
Route::get('/reporte-visitantes', function() {    return view('reportes.visitantes_comunidad');})->middleware(['auth']);
///


// Vistas para reportes de gestión y planeación (SOA)


// Nuevas vistas para reportes históricos y comparativos
Route::middleware(['web', 'auth'])->group(function() {
    Route::view('reporte-historico-ocupacion', 'reportes.historico_ocupacion')->name('reporte-historico-ocupacion');
    Route::view('reporte-comparativo-ecoparques', 'reportes.comparativo_ecoparques')->name('reporte-comparativo-ecoparques');
    
    // Página para reporte de asistencias por ecoparque y horario
    Route::get('/reportes/asistencias', function(){
        return view('reportes.asistencias_ecoparques_horarios');
    })->middleware('auth');
});