<?php

namespace Tests\Feature;

use App\Models\Configuracion;
use App\Models\EstadoCliente;
use App\Models\EtapaPrestamo;
use App\Models\Usuario;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

/**
 * Configuración (Fase 1, Colaborador 1): etapas del préstamo, estados internos,
 * niveles CIC y valores del sistema. No deja datos en la base.
 */
class ConfiguracionTest extends TestCase
{
    use DatabaseTransactions;

    private Usuario $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = Usuario::crearCuenta([
            'correo' => 'config-' . uniqid() . '@prueba.test', 'nombre' => 'Prueba', 'apellidos' => 'Configuración', 'activo' => true,
        ], 'super_admin', 'clave-de-prueba-123');

        $this->actingAs($this->admin);
    }

    public function test_la_pantalla_muestra_los_datos_de_la_base(): void
    {
        $this->get('/configuracion')->assertOk()
            ->assertSee('Desembolsado')                 // etapas_prestamo
            ->assertSee('Sin definir')                  // estados_cliente
            ->assertSee('Más de 2.33 y hasta 3.66')     // buro_rangos
            ->assertSee('intentos_login_max')           // configuracion
            ->assertSee('referidor_externo_id');        // tipos de referidor (columnas de clientes)
    }

    /* ---------- Etapas del préstamo ---------- */

    public function test_crea_y_edita_una_etapa(): void
    {
        $nombre = 'Etapa prueba ' . uniqid();
        $datos = ['nombre' => $nombre, 'descripcion' => 'De prueba', 'orden' => 50, 'color' => 'celeste', 'activa' => '1'];

        $this->post('/configuracion/etapas-prestamo', $datos)->assertSessionHasNoErrors()->assertSessionHas('exito');
        $etapa = EtapaPrestamo::where('nombre', $nombre)->firstOrFail();
        $this->assertSame('celeste', $etapa->color);

        // Guardar sin cambiar el nombre no la marca como repetida; desactivar la conserva.
        $this->put("/configuracion/etapas-prestamo/{$etapa->id}", ['color' => 'ámbar', 'activa' => '0'] + $datos)
            ->assertSessionHasNoErrors();
        $etapa->refresh();
        $this->assertSame('ámbar', $etapa->color);
        $this->assertFalse((bool) $etapa->activa);
    }

    public function test_rechaza_etapa_repetida_color_invalido_y_renombrar_reservada(): void
    {
        $this->post('/configuracion/etapas-prestamo', ['nombre' => 'DESEMBOLSADO', 'orden' => 1, 'color' => 'rosado', 'activa' => '1'])
            ->assertSessionHasErrors(['nombre', 'color']);

        $desembolsado = EtapaPrestamo::whereRaw("lower(nombre) = 'desembolsado'")->firstOrFail();
        $this->put("/configuracion/etapas-prestamo/{$desembolsado->id}", [
            'nombre' => 'Pagado', 'orden' => $desembolsado->orden, 'color' => $desembolsado->color, 'activa' => '1',
        ])->assertSessionHasErrors('nombre');
        $this->assertSame('desembolsado', mb_strtolower($desembolsado->refresh()->nombre));
    }

    /* ---------- Estados internos del cliente ---------- */

    public function test_crea_y_edita_un_estado(): void
    {
        $nombre = 'Estado prueba ' . uniqid();
        $datos = ['nombre' => $nombre, 'descripcion' => null, 'color' => 'verde', 'activo' => '1'];

        $this->post('/configuracion/estados', $datos)->assertSessionHasNoErrors()->assertSessionHas('exito');
        $estado = EstadoCliente::where('nombre', $nombre)->firstOrFail();

        $this->put("/configuracion/estados/{$estado->id}", ['activo' => '0'] + $datos)->assertSessionHasNoErrors();
        $this->assertFalse($estado->refresh()->activo);
    }

    public function test_un_estado_reservado_no_se_renombra_ni_se_desactiva(): void
    {
        $reservado = EstadoCliente::where('reservado', true)->orderBy('id')->firstOrFail();

        $this->put("/configuracion/estados/{$reservado->id}", [
            'nombre' => 'Otro nombre', 'color' => $reservado->color, 'activo' => '0',
        ])->assertSessionHasErrors(['nombre', 'activo']);

        // Sí se le puede cambiar la descripción.
        $this->put("/configuracion/estados/{$reservado->id}", [
            'nombre' => $reservado->nombre, 'descripcion' => 'Nueva descripción', 'color' => $reservado->color, 'activo' => '1',
        ])->assertSessionHasNoErrors();
        $this->assertSame('Nueva descripción', $reservado->refresh()->descripcion);
    }

    /* ---------- Valores del sistema ---------- */

    public function test_edita_un_valor_y_guarda_quien_lo_cambio(): void
    {
        $this->put('/configuracion/valores/intentos_login_max', ['valor' => '6'])
            ->assertSessionHasNoErrors()->assertSessionHas('exito');

        $valor = Configuracion::findOrFail('intentos_login_max');
        $this->assertSame('6', $valor->valor);
        $this->assertSame($this->admin->id, (int) $valor->actualizado_por);
    }

    public function test_rechaza_valores_fuera_de_rango_o_con_decimales(): void
    {
        $antes = Configuracion::valor('intentos_login_max');

        $this->put('/configuracion/valores/intentos_login_max', ['valor' => '99'])->assertSessionHasErrors('valor');
        $this->put('/configuracion/valores/intentos_login_max', ['valor' => '2.5'])->assertSessionHasErrors('valor');
        $this->put('/configuracion/valores/intentos_login_max', ['valor' => ''])->assertSessionHasErrors('valor');

        $this->assertSame($antes, Configuracion::valor('intentos_login_max'));
    }

    public function test_una_clave_que_no_existe_da_404(): void
    {
        $this->put('/configuracion/valores/clave_inventada', ['valor' => '1'])->assertNotFound();
    }
}
