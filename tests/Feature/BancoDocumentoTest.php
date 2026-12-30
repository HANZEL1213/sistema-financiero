<?php

namespace Tests\Feature;

use App\Models\Archivo;
use App\Models\Banco;
use App\Models\Usuario;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/** Subir, descargar y eliminar documentos de un banco. No deja datos en la base ni en el disco. */
class BancoDocumentoTest extends TestCase
{
    use DatabaseTransactions;

    private Banco $banco;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');

        $this->actingAs(Usuario::crearCuenta([
            'correo' => 'docs-' . uniqid() . '@prueba.test', 'nombre' => 'Prueba', 'apellidos' => 'Documentos', 'activo' => true,
        ], 'super_admin', 'clave-de-prueba-123'));

        $this->banco = Banco::create(['nombre' => 'Docs ' . uniqid(), 'tipo' => 'banco']);
    }

    private function subir(string $nombre, UploadedFile $archivo)
    {
        return $this->post("/bancos/{$this->banco->id}/documentos", ['nombre' => $nombre, 'archivo' => $archivo]);
    }

    public function test_subir_descargar_y_eliminar(): void
    {
        $this->subir('Solicitud', UploadedFile::fake()->create('mi solicitud.pdf', 20, 'application/pdf'))
            ->assertRedirect('/bancos')
            ->assertSessionHasNoErrors();

        $documento = $this->banco->documentos()->firstOrFail();
        $archivo = $documento->archivo;

        $this->assertStringStartsWith("bancos/{$this->banco->id}/", $archivo->clave_almacenamiento);
        $this->assertStringNotContainsString('solicitud', $archivo->clave_almacenamiento); // nombre aleatorio
        $this->assertSame('mi solicitud.pdf', $archivo->nombre_original);
        Storage::disk('local')->assertExists($archivo->clave_almacenamiento);

        $url = "/bancos/{$this->banco->id}/documentos/{$documento->id}";
        $this->get($url)->assertOk()->assertDownload('Solicitud.pdf');
        $this->get('/bancos')->assertOk()->assertSee($url);

        // Desde otro banco no se puede ver ni eliminar.
        $otro = Banco::create(['nombre' => 'Otro ' . uniqid(), 'tipo' => 'banco']);
        $this->get("/bancos/{$otro->id}/documentos/{$documento->id}")->assertNotFound();
        $this->delete("/bancos/{$otro->id}/documentos/{$documento->id}")->assertNotFound();

        $this->delete($url)->assertRedirect('/bancos');
        $this->assertSame(0, $this->banco->documentos()->count());
        $this->assertNull(Archivo::find($archivo->id));
        Storage::disk('local')->assertMissing($archivo->clave_almacenamiento);
    }

    public function test_rechaza_archivos_no_permitidos_y_nombres_repetidos(): void
    {
        // Extensión no permitida.
        $this->subir('Script', UploadedFile::fake()->create('virus.php', 1))
            ->assertSessionHasErrorsIn('documento', 'archivo');

        // Contenido PHP disfrazado de PDF: se revisa el contenido real, no solo el nombre.
        $ruta = tempnam(sys_get_temp_dir(), 'doc');
        file_put_contents($ruta, "<?php echo 'hola';");
        $this->subir('Disfrazado', new UploadedFile($ruta, 'informe.pdf', null, null, true))
            ->assertSessionHasErrorsIn('documento', 'archivo');
        unlink($ruta);

        $pdf = fn () => UploadedFile::fake()->create('a.pdf', 1, 'application/pdf');
        $this->subir('Requisitos', $pdf())->assertSessionHasNoErrors();

        $this->followingRedirects()->from('/bancos')
            ->post("/bancos/{$this->banco->id}/documentos", [
                'documento_banco_id' => $this->banco->id, 'nombre' => 'REQUISITOS', 'archivo' => $pdf(),
            ])
            ->assertOk()
            ->assertSee('Ya hay un documento con ese nombre.');

        $this->assertSame(1, $this->banco->documentos()->count());
        $this->assertCount(1, Storage::disk('local')->allFiles());
    }
}
