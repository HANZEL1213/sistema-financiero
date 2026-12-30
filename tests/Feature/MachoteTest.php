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

/** Crear, descargar, editar y eliminar machotes. No deja datos en la base ni en el disco. */
class MachoteTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');

        $this->actingAs(Usuario::crearCuenta([
            'correo' => 'machotes-' . uniqid() . '@prueba.test', 'nombre' => 'Prueba', 'apellidos' => 'Machotes', 'activo' => true,
        ], 'super_admin', 'clave-de-prueba-123'));
    }

    private function pdf(string $nombre = 'plantilla.pdf'): UploadedFile
    {
        return UploadedFile::fake()->create($nombre, 5, 'application/pdf');
    }

    private function crear(string $nombre, array $extra = []): Machote
    {
        $this->post('/machotes', $extra + ['nombre' => $nombre, 'banco_id' => '', 'archivo' => $this->pdf()])
            ->assertRedirect('/machotes')
            ->assertSessionHasNoErrors();

        return Machote::where('nombre', $nombre)->firstOrFail();
    }

    public function test_crear_sin_banco_listar_descargar_y_eliminar(): void
    {
        $machote = $this->crear('Sin banco ' . uniqid());
        $ruta = $machote->archivo->clave_almacenamiento;

        $this->assertNull($machote->banco_id);
        $this->assertStringStartsWith('machotes/', $ruta);
        Storage::disk('local')->assertExists($ruta);

        $this->get('/machotes')->assertOk()->assertSee($machote->nombre)->assertSee('plantilla.pdf');
        $this->get("/machotes/{$machote->id}")->assertOk()->assertDownload($machote->nombre . '.pdf');

        $this->delete("/machotes/{$machote->id}")->assertRedirect('/machotes');
        $this->assertNull(Machote::find($machote->id));
        $this->assertNull(Archivo::find($machote->archivo_id));
        Storage::disk('local')->assertMissing($ruta);
    }

    public function test_editar_datos_y_reemplazar_archivo(): void
    {
        $banco = Banco::create(['nombre' => 'Mach ' . uniqid(), 'tipo' => 'banco']);
        $machote = $this->crear('Original ' . uniqid(), ['banco_id' => $banco->id]);
        $anterior = $machote->archivo;
        $nombre = 'Editado ' . uniqid();

        // Sin archivo nuevo: se conserva el que tenía y se puede quitar el banco.
        $this->put("/machotes/{$machote->id}", ['nombre' => $nombre, 'banco_id' => ''])->assertSessionHasNoErrors();
        $machote->refresh();
        $this->assertSame([$nombre, null, $anterior->id], [$machote->nombre, $machote->banco_id, $machote->archivo_id]);

        // Con archivo nuevo: el anterior desaparece.
        $this->put("/machotes/{$machote->id}", [
            'nombre' => $nombre, 'banco_id' => $banco->id,
            'archivo' => UploadedFile::fake()->create('nueva.docx', 5, 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'),
        ])->assertSessionHasNoErrors();

        $machote->refresh();
        $this->assertSame('docx', $machote->archivo->extension);
        $this->assertNull(Archivo::find($anterior->id));
        Storage::disk('local')->assertMissing($anterior->clave_almacenamiento);
        $this->assertCount(1, Storage::disk('local')->allFiles());
    }

    public function test_rechaza_datos_invalidos(): void
    {
        $this->post('/machotes', ['nombre' => ''])->assertSessionHasErrors(['nombre', 'archivo']);

        $this->post('/machotes', ['nombre' => str_repeat('a', 61), 'archivo' => UploadedFile::fake()->create('virus.php', 1)])
            ->assertSessionHasErrors(['nombre', 'archivo']);

        // Un banco desactivado no se puede elegir para un machote nuevo.
        $inactivo = Banco::create(['nombre' => 'Baja ' . uniqid(), 'tipo' => 'banco', 'activo' => false]);
        $this->followingRedirects()->from('/machotes')
            ->post('/machotes', ['nombre' => 'Con banco inactivo', 'banco_id' => $inactivo->id, 'archivo' => $this->pdf()])
            ->assertOk()
            ->assertSee('Elige un banco de la lista.');

        $this->assertSame([], Storage::disk('local')->allFiles());
    }
}
