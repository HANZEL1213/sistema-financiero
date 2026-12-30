<?php

use App\Demo\DatosDemo;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\ConfiguracionController;
use App\Http\Controllers\EstadoClienteController;
use App\Http\Controllers\SocioController;
use App\Http\Controllers\ValorSistemaController;
use App\Http\Controllers\EtapaPrestamoController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rutas del frontend
|--------------------------------------------------------------------------
| Cada ruta abre una vista de resources/views/modulos y le pasa datos
| de ejemplo (app/Demo/DatosDemo.php). Cuando exista el backend, estas
| funciones se cambian por controladores que manden los datos reales
| con los mismos nombres de variables; las vistas no cambian.
*/

/* ---------- Acceso ---------- */
// 'guest' = si ya hay sesión, redirige al inicio. 'throttle:10,1' = máximo 10 intentos por minuto por IP.
Route::get('/login', [LoginController::class, 'formulario'])->middleware('guest')->name('login');
Route::post('/login', [LoginController::class, 'entrar'])->middleware(['guest', 'throttle:10,1'])->name('login.entrar');
Route::post('/logout', [LoginController::class, 'salir'])->middleware('auth')->name('logout');

/* ---------- Formulario público que llena el cliente (sin iniciar sesión) ----------
   Para probar: /registro/demo (formulario), /registro/usado y /registro/vencido.
   En el backend, el {token} se busca en la tabla de enlaces y se valida que
   no esté usado, vencido ni anulado. */
Route::get('/registro/{token}', function (string $token) {
    if (in_array($token, ['usado', 'vencido', 'anulado'])) {
        return view('modulos.registro.no-disponible', ['motivo' => $token]);
    }

    return view('modulos.registro.formulario', [
        'token'    => $token,
        'opciones' => DatosDemo::opcionesRegistro(),
    ]);
})->middleware('throttle:30,1')->name('registro.formulario');

Route::view('/registro/{token}/gracias', 'modulos.registro.gracias')->middleware('throttle:30,1')->name('registro.gracias');

/*
| ---------- Zona privada ----------
| El middleware 'acceso' exige sesión iniciada y cuenta activa. Si en el .env
| está LOGIN_ACTIVO=false, deja pasar sin login (solo fuera de producción).
| Todavía NO hay restricciones por rol: todos los roles ven todo. Cuando se defina
| qué ve cada rol, se agrega a la ruta, por ejemplo: ->middleware('rol:super_admin')
*/
Route::middleware('acceso')->group(function () {

/* ---------- Dashboard ---------- */
Route::get('/', fn () => view('modulos.dashboard.index', [
    'clientes'   => DatosDemo::clientes(),
    'comisiones' => DatosDemo::comisiones(),
    'socios'     => DatosDemo::socios(),
    'buro'       => DatosDemo::buro(),
    'prestamos'  => DatosDemo::prestamos(),
    'panel'      => DatosDemo::dashboard(),
]))->name('dashboard');

/* ---------- Clientes ---------- */
Route::get('/clientes', fn () => view('modulos.clientes.index', [
    'clientes' => DatosDemo::clientes(),
    'socios'   => DatosDemo::socios(),
]))->name('clientes.index');

Route::get('/clientes/{id}', function (string $id) {
    $cliente = DatosDemo::cliente($id) ?? abort(404);

    return view('modulos.clientes.show', [
        'cliente'         => $cliente,
        'historialSocios' => DatosDemo::historialSocios($id),
        'carpetas'        => DatosDemo::carpetas($id),
        'prestamos'       => DatosDemo::prestamosDe($id),
        'rebajos'         => DatosDemo::rebajos($id),
        'buro'            => DatosDemo::buroDe($id),
        'referidos'       => DatosDemo::referidosDe($cliente['nombre']),
        'socios'          => DatosDemo::socios(),
        'bancos'          => DatosDemo::bancos(),
    ]);
})->name('clientes.show');

Route::get('/clientes/{id}/carpetas/{carpeta}', function (string $id, string $carpeta) {
    return view('modulos.carpetas.show', [
        'cliente'  => DatosDemo::cliente($id) ?? abort(404),
        'carpeta'  => DatosDemo::carpeta($id, $carpeta) ?? abort(404),
        'archivos' => DatosDemo::archivos($id, $carpeta),
    ]);
})->name('carpetas.show');

/* ---------- Solicitudes de registro (enlaces para clientes) ---------- */
Route::get('/solicitudes', fn () => view('modulos.solicitudes.index', [
    'solicitudes' => DatosDemo::solicitudes(),
    'enlaces'     => DatosDemo::enlaces(),
]))->name('solicitudes.index');

Route::get('/solicitudes/{id}', fn (string $id) => view('modulos.solicitudes.show', [
    'solicitud' => DatosDemo::solicitud($id) ?? abort(404),
    'socios'    => DatosDemo::socios(),
]))->name('solicitudes.show');

/* ---------- Préstamos ---------- */
Route::get('/prestamos', fn () => view('modulos.prestamos.index', [
    'prestamos' => DatosDemo::prestamos(),
    'bancos'    => DatosDemo::bancos(),
    'clientes'  => DatosDemo::clientes(),
    'etapas'    => DatosDemo::etapasPrestamo(),
]))->name('prestamos.index');

/* ---------- Socios ---------- */
// Socios: cuentas de usuarios con rol socio. Crear, editar y desactivar; no se borran (SocioController)
Route::get('/socios', [SocioController::class, 'index'])->name('socios.index');
Route::post('/socios', [SocioController::class, 'store'])->name('socios.store');
Route::put('/socios/{socio}', [SocioController::class, 'update'])
    ->whereNumber('socio')
    ->name('socios.update');

/* ---------- Referidos ---------- */
Route::get('/referidos', fn () => view('modulos.referidos.index', [
    'referidos' => DatosDemo::referidos(),
]))->name('referidos.index');

/* ---------- Comisiones ---------- */
Route::get('/comisiones', fn () => view('modulos.comisiones.index', [
    'comisiones' => DatosDemo::comisiones(),
]))->name('comisiones.index');

/* ---------- Catálogos ---------- */
Route::get('/buro', fn () => view('modulos.buro.index', [
    'registros' => DatosDemo::buro(),
]))->name('buro.index');

require __DIR__ . '/modulos/bancos.php';

require __DIR__ . '/modulos/machotes.php';

/* ---------- Administración ---------- */
// Configuración: catálogos del sistema (ConfiguracionController)
Route::get('/configuracion', [ConfiguracionController::class, 'index'])->name('configuracion.index');

// Configuración → Etapas del préstamo: crear y editar (EtapaPrestamoController)
Route::post('/configuracion/etapas-prestamo', [EtapaPrestamoController::class, 'store'])
    ->name('configuracion.etapas.store');
Route::put('/configuracion/etapas-prestamo/{etapa}', [EtapaPrestamoController::class, 'update'])
    ->whereNumber('etapa')
    ->name('configuracion.etapas.update');

// Configuración → Estados internos del cliente: crear y editar (EstadoClienteController)
Route::post('/configuracion/estados', [EstadoClienteController::class, 'store'])
    ->name('configuracion.estados.store');
Route::put('/configuracion/estados/{estado}', [EstadoClienteController::class, 'update'])
    ->whereNumber('estado')
    ->name('configuracion.estados.update');

// Valores del sistema (tabla configuracion): solo se edita el valor, las claves las define la base
Route::put('/configuracion/valores/{valor}', [ValorSistemaController::class, 'update'])
    ->where('valor', '[a-z_]+')
    ->name('configuracion.valores.update');

Route::get('/seguridad', fn () => view('modulos.seguridad.index', [
    'usuarios' => DatosDemo::usuarios(),
]))->name('seguridad.index');

});
