<?php

namespace Tests\Feature;

use App\Models\Bitacora;
use App\Models\Cliente;
use App\Models\ClienteTelefono;
use App\Models\Usuario;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

/**
 * Pruebas de login, interruptor LOGIN_ACTIVO, middleware de rol, bitácora y clientes (REQ-001).
 * Todo se hace dentro de una transacción que se deshace sola: no deja datos en la base.
 */
class AccesoTest extends TestCase
{
    use DatabaseTransactions;

    private function crearUsuario(string $rol, array $extra = []): Usuario
    {
        return Usuario::crearCuenta(array_merge([
            'correo'    => $rol . '-' . uniqid() . '@prueba.test',
            'nombre'    => 'Prueba',
            'apellidos' => ucfirst($rol),
            'activo'    => true,
        ], $extra), $rol, 'clave-de-prueba-123');
    }

    private function crearCliente(string $nombre): Cliente
    {
        return Cliente::create(['nombre' => $nombre, 'apellidos' => 'Prueba'])->refresh();
    }

    /* ---------- Login ---------- */

    public function test_sin_sesion_redirige_al_login(): void
    {
        $this->get('/clientes')->assertRedirect('/login');
    }

    public function test_pantalla_de_login_se_muestra_sin_datos_de_ejemplo(): void
    {
        $this->get('/login')->assertOk()->assertDontSee('admin@si.cr')->assertSee('csrf', false)->assertSee('_token', false);
    }

    public function test_login_correcto_entra_al_inicio(): void
    {
        $u = $this->crearUsuario('super_admin');

        $this->post('/login', ['correo' => $u->correo, 'contrasena' => 'clave-de-prueba-123'])
            ->assertRedirect('/');

        $this->assertAuthenticatedAs($u);
    }

    public function test_login_incorrecto_da_mensaje_generico(): void
    {
        $u = $this->crearUsuario('socio');

        $this->from('/login')->post('/login', ['correo' => $u->correo, 'contrasena' => 'mala'])
            ->assertRedirect('/login')
            ->assertSessionHasErrors(['correo' => 'Correo o contraseña incorrectos']);

        // Correo inexistente: exactamente el mismo mensaje
        $this->from('/login')->post('/login', ['correo' => 'no-existe@prueba.test', 'contrasena' => 'x'])
            ->assertSessionHasErrors(['correo' => 'Correo o contraseña incorrectos']);

        $this->assertGuest();
    }

    public function test_cuenta_desactivada_no_entra(): void
    {
        $u = $this->crearUsuario('socio', ['activo' => false]);

        $this->post('/login', ['correo' => $u->correo, 'contrasena' => 'clave-de-prueba-123'])
            ->assertSessionHasErrors(['correo' => 'Tu cuenta está desactivada. Contacta al asesor.']);

        $this->assertGuest();
    }

    public function test_bloqueo_tras_varios_intentos_fallidos(): void
    {
        $u = $this->crearUsuario('socio');

        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', ['correo' => $u->correo, 'contrasena' => 'mala']);
        }

        // Ahora ni con la clave correcta entra
        $this->post('/login', ['correo' => $u->correo, 'contrasena' => 'clave-de-prueba-123'])
            ->assertSessionHasErrors('correo');

        $this->assertGuest();
        $this->assertNotNull($u->fresh()->bloqueado_hasta);
    }

    public function test_cerrar_sesion(): void
    {
        $u = $this->crearUsuario('super_admin');

        $this->actingAs($u)->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_cuenta_desactivada_con_sesion_abierta_se_cierra(): void
    {
        $u = $this->crearUsuario('socio');
        $this->actingAs($u);

        $u->activo = false;
        $u->save();

        $this->get('/clientes')->assertRedirect('/login');
        $this->assertGuest();
    }

    /* ---------- Interruptor LOGIN_ACTIVO ---------- */

    public function test_con_login_apagado_entra_sin_sesion(): void
    {
        config(['sistema.login_activo' => false]);

        $this->get('/clientes')->assertOk();
        $this->get('/login')->assertRedirect('/');
    }

    public function test_en_produccion_el_interruptor_se_ignora(): void
    {
        config(['sistema.login_activo' => false]);
        $this->app['env'] = 'production';

        $this->get('/clientes')->assertRedirect('/login');
    }

    /* ---------- Middleware de rol (mecanismo listo, sin matriz definida) ---------- */

    public function test_middleware_rol_bloquea_anota_y_redirige(): void
    {
        \Illuminate\Support\Facades\Route::middleware(['web', 'acceso', 'rol:super_admin'])
            ->get('/_prueba-rol', fn () => 'ok');

        $socio = $this->crearUsuario('socio');
        $this->actingAs($socio)->get('/_prueba-rol')
            ->assertRedirect('/')
            ->assertSessionHas('error', 'No tienes permisos para ver esta sección');

        $this->assertTrue(
            Bitacora::where('usuario_id', $socio->id)->where('accion', 'acceso_denegado')->where('resultado', 'denegado')->exists()
        );

        $this->actingAs($this->crearUsuario('super_admin'))->get('/_prueba-rol')->assertOk();
    }

    public function test_todos_los_roles_ven_todo_por_ahora(): void
    {
        foreach (['super_admin', 'socio', 'ejecutivo'] as $rol) {
            $this->actingAs($this->crearUsuario($rol));
            foreach (['/', '/clientes', '/seguridad', '/configuracion', '/socios', '/comisiones', '/solicitudes'] as $ruta) {
                $this->get($ruta)->assertOk();
            }
        }
    }

    public function test_un_usuario_no_puede_cambiarse_el_rol_por_formulario(): void
    {
        $socio = $this->crearUsuario('socio');

        // fill() ignora "rol" porque no está en $fillable
        $socio->fill(['rol' => 'super_admin', 'nombre' => 'Nuevo'])->save();

        $this->assertSame('socio', $socio->fresh()->rol);
    }
    /* ---------- Bitácora ---------- */

    public function test_los_cambios_quedan_en_bitacora_sin_secretos(): void
    {
        $admin = $this->crearUsuario('super_admin');
        $this->actingAs($admin);

        $c = $this->crearCliente('Auditado');
        $c->update(['nombre' => 'Auditado 2']);

        $nota = Bitacora::where('entidad', 'clientes')->where('entidad_id', (string) $c->id)->where('accion', 'editar')->first();
        $this->assertNotNull($nota);
        $this->assertSame($admin->id, $nota->usuario_id);
        $this->assertSame('Auditado', $nota->valor_anterior['nombre']);
        $this->assertSame('Auditado 2', $nota->valor_nuevo['nombre']);

        $creacion = Bitacora::where('entidad', 'usuarios')->where('accion', 'crear')->latest('id')->first();
        $this->assertArrayNotHasKey('password_hash', $creacion->valor_nuevo ?? []);
    }

    /* ---------- Clientes ---------- */

    public function test_clientes_por_revisar_no_salen_en_la_lista_normal(): void
    {
        $c = $this->crearCliente('Pendiente');
        $c->update(['estado_id' => Cliente::ESTADO_POR_REVISAR]);

        $this->assertFalse(Cliente::whereKey($c->id)->exists());
        $this->assertTrue(Cliente::sinFiltroVisible()->whereKey($c->id)->exists());
    }

    public function test_buscar_por_nombre_sin_tildes_y_por_telefono(): void
    {
        $c = $this->crearCliente('José');
        ClienteTelefono::create(['cliente_id' => $c->id, 'tipo' => 'celular', 'numero' => '8888-7766']);

        $this->assertTrue(Cliente::buscar('jose')->whereKey($c->id)->exists());
        $this->assertTrue(Cliente::buscar('88887766')->whereKey($c->id)->exists());
        $this->assertFalse(Cliente::buscar('zzzzz')->whereKey($c->id)->exists());
    }
}
