<?php

namespace Tests\Feature;

use App\Models\Usuario;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

/** Socios: listar, crear, editar y desactivar (usuarios con rol socio). No deja datos en la base. */
class SocioTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(Usuario::crearCuenta([
            'correo' => 'socios-' . uniqid() . '@prueba.test', 'nombre' => 'Prueba', 'apellidos' => 'Socios', 'activo' => true,
        ], 'super_admin', 'clave-de-prueba-123'));
    }

    private function datos(array $cambios = []): array
    {
        return $cambios + [
            'nombre' => 'Socia', 'apellidos' => 'De Prueba ' . uniqid(), 'correo' => 'socia-' . uniqid() . '@prueba.test',
            'cedula' => null, 'telefono' => '8000-0000', 'activo' => '1',
        ];
    }

    public function test_crea_un_socio_con_la_contrasena_cifrada(): void
    {
        $datos = $this->datos(['correo' => 'Socia.' . uniqid() . '@PRUEBA.test', 'contrasena' => 'Clave-inicial-1']);

        $this->post('/socios', $datos)->assertRedirect('/socios')->assertSessionHas('exito');

        $socio = Usuario::where('correo', mb_strtolower($datos['correo']))->firstOrFail();
        $this->assertSame('socio', $socio->rol);
        $this->assertTrue(Hash::check('Clave-inicial-1', $socio->password_hash));
        $this->get('/socios')->assertOk()->assertSee($datos['apellidos']);
    }

    public function test_rechaza_datos_faltantes_y_correo_o_cedula_repetidos(): void
    {
        $existente = Usuario::crearCuenta($this->datos(['cedula' => '9-' . random_int(1000, 9999) . '-0000']), 'socio', 'Clave-inicial-1');

        $this->post('/socios', ['nombre' => '', 'apellidos' => '', 'correo' => 'no-es-correo', 'contrasena' => '123', 'activo' => '1'])
            ->assertSessionHasErrors(['nombre', 'apellidos', 'correo', 'contrasena']);

        $this->post('/socios', $this->datos([
            'correo' => mb_strtoupper($existente->correo), 'cedula' => $existente->cedula, 'contrasena' => 'Clave-inicial-1',
        ]))->assertSessionHasErrors(['correo', 'cedula']);
    }

    public function test_edita_y_desactiva_sin_borrar(): void
    {
        $socio = Usuario::crearCuenta($this->datos(), 'socio', 'Clave-inicial-1');
        $datos = $this->datos(['correo' => $socio->correo, 'apellidos' => $socio->apellidos]);

        // Guardar con el mismo correo no lo marca como repetido.
        $this->put("/socios/{$socio->id}", ['telefono' => '8111-1111', 'activo' => '0'] + $datos)
            ->assertRedirect('/socios')->assertSessionHasNoErrors();

        $socio->refresh();
        $this->assertSame('8111-1111', $socio->telefono);
        $this->assertFalse($socio->activo);   // sigue existiendo, solo desactivado
    }

    public function test_la_contrasena_no_se_cambia_al_editar(): void
    {
        $socio = Usuario::crearCuenta($this->datos(), 'socio', 'Clave-inicial-1');

        $this->put("/socios/{$socio->id}", $this->datos(['correo' => $socio->correo, 'contrasena' => 'Otra-clave-123']))
            ->assertSessionHasErrors('contrasena');
        $this->assertTrue(Hash::check('Clave-inicial-1', $socio->refresh()->password_hash));
    }

    public function test_no_edita_cuentas_que_no_son_socios(): void
    {
        $ejecutivo = Usuario::crearCuenta($this->datos(), 'ejecutivo', 'Clave-inicial-1');

        $this->put("/socios/{$ejecutivo->id}", $this->datos(['correo' => $ejecutivo->correo]))->assertNotFound();
    }
}
