<?php

namespace Tests\Feature;

use App\Models\Archivo;
use App\Models\Banco;
use App\Models\Machote;
use App\Models\Usuario;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/** Listar, crear, editar y desactivar bancos. No deja datos en la base. */
class BancoCrudTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(Usuario::crearCuenta([
            'correo' => 'bancos-' . uniqid() . '@prueba.test', 'nombre' => 'Prueba', 'apellidos' => 'Bancos', 'activo' => true,
        ], 'super_admin', 'clave-de-prueba-123'));
    }

    public function test_crear_listar_editar_y_desactivar(): void
    {
        $nombre = 'Banco Prueba ' . uniqid();
        $datos = ['nombre' => $nombre, 'siglas' => 'BP1', 'tipo' => 'banco', 'activo' => '1'];

        $this->post('/bancos', $datos)->assertRedirect('/bancos');
        $banco = Banco::where('nombre', $nombre)->firstOrFail();
        $this->get('/bancos')->assertOk()->assertSee($nombre);

        // Guardar sin cambiar el nombre no debe marcarlo como repetido.
        $this->put("/bancos/{$banco->id}", ['siglas' => 'BP2'] + $datos)->assertSessionHasNoErrors();
        $this->assertSame('BP2', $banco->refresh()->siglas);

        $this->delete("/bancos/{$banco->id}")->assertRedirect('/bancos');
        $this->assertFalse($banco->refresh()->activo); // sigue existiendo
    }

    public function test_elimina_un_banco_sin_uso_con_sus_documentos(): void
    {
        Storage::fake('local');
        $banco = Banco::create(['nombre' => 'Borrar ' . uniqid(), 'tipo' => 'banco']);
        $this->post("/bancos/{$banco->id}/documentos", [
            'nombre' => 'Requisitos', 'archivo' => UploadedFile::fake()->create('a.pdf', 1, 'application/pdf'),
        ])->assertSessionHasNoErrors();
        $archivo = $banco->documentos()->firstOrFail()->archivo;

        $this->delete("/bancos/{$banco->id}/eliminar")->assertRedirect('/bancos');

        $this->assertNull(Banco::find($banco->id));
        $this->assertNull(Archivo::find($archivo->id));
        Storage::disk('local')->assertMissing($archivo->clave_almacenamiento);
    }

    public function test_no_elimina_un_banco_en_uso(): void
    {
        $banco = Banco::create(['nombre' => 'En uso ' . uniqid(), 'tipo' => 'banco']);
        $archivo = Archivo::create(['clave_almacenamiento' => 'machotes/' . uniqid(), 'nombre_original' => 'a.pdf', 'tamano_bytes' => 1]);
        Machote::create(['nombre' => 'Usa el banco', 'banco_id' => $banco->id, 'archivo_id' => $archivo->id]);

        $this->delete("/bancos/{$banco->id}/eliminar")->assertSessionHas('error');

        $this->assertNotNull(Banco::find($banco->id));
    }

    public function test_rechaza_nombre_y_siglas_demasiado_largos(): void
    {
        $this->post('/bancos', ['nombre' => str_repeat('a', 31), 'siglas' => 'ABCDEF', 'tipo' => 'banco', 'activo' => '1'])
            ->assertSessionHasErrors(['nombre', 'siglas']);
    }

    public function test_rechaza_datos_invalidos_y_nombres_repetidos(): void
    {
        $nombre = 'Banco Repetido ' . uniqid();
        Banco::create(['nombre' => $nombre, 'tipo' => 'banco']);

        // followingRedirects: comprueba también que la pantalla con errores se dibuje bien.
        $this->followingRedirects()->from('/bancos')
            ->post('/bancos', ['nombre' => mb_strtoupper($nombre), 'tipo' => 'otro', 'activo' => '1'])
            ->assertOk()
            ->assertSee('Ya existe un banco con ese nombre.')
            ->assertSee('Elige banco o cooperativa.');

        $this->assertSame(1, Banco::whereRaw('lower(nombre) = lower(?)', [$nombre])->count());
    }
}
