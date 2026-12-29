<?php

namespace App\Models;

use Closure;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Un archivo físico (tabla `archivos`). Los bytes viven en storage/app/private,
 * NUNCA en una carpeta pública. Para descargarlo se pasa siempre por una ruta
 * del sistema que revise sesión y permiso.
 */
class Archivo extends Model
{
    protected $table = 'archivos';
    public $timestamps = false;

    protected $fillable = [
        'clave_almacenamiento', 'nombre_original', 'extension', 'tipo_mime',
        'tamano_bytes', 'estado', 'subido_por',
    ];

    /** Tipos de archivo que se pueden subir. */
    public const EXTENSIONES = 'pdf,docx,xlsx,jpg,jpeg,png';

    protected function casts(): array
    {
        return ['tamano_bytes' => 'integer', 'subido_en' => 'datetime'];
    }

    /** El máximo real en MB: 10, o menos si el php.ini del servidor permite menos. */
    public static function maximoMb(): int
    {
        return max(1, intdiv(min(10 * 1024 * 1024, UploadedFile::getMaxFilesize()), 1024 * 1024));
    }

    /* ---------- Validación (la usan los Form Request) ---------- */

    public static function reglas(): array
    {
        // "extensions" revisa el nombre del archivo y "mimes" revisa su contenido real.
        return ['file', 'extensions:' . self::EXTENSIONES, 'mimes:' . self::EXTENSIONES, 'max:10240'];
    }

    public static function mensajes(): array
    {
        return [
            'archivo.required'   => 'Adjunta un archivo.',
            'archivo.uploaded'   => 'No se pudo subir el archivo. Puede que pese más de lo que permite el servidor.',
            'archivo.extensions' => 'Solo se permiten PDF, DOCX, XLSX, JPG o PNG.',
            'archivo.mimes'      => 'El contenido del archivo no es PDF, DOCX, XLSX, JPG ni PNG.',
            'archivo.max'        => 'El archivo no puede pesar más de 10 MB.',
        ];
    }

    /* ---------- Guardar, descargar y borrar ---------- */

    /**
     * Guarda el archivo en el disco y su registro en la base. Dentro de la misma
     * transacción, $ligar lo une a su dueño (documento, machote…). Si algo falla,
     * no queda nada: ni registro ni archivo suelto.
     */
    public static function guardar(UploadedFile $subido, string $carpeta, Closure $ligar): void
    {
        $extension = strtolower($subido->getClientOriginalExtension());

        // En disco lleva un nombre aleatorio; el nombre original solo se guarda como dato.
        $ruta = $subido->storeAs($carpeta, Str::uuid() . ".{$extension}", 'local');
        abort_if($ruta === false, 500, 'No se pudo guardar el archivo.');

        try {
            DB::transaction(function () use ($subido, $extension, $ruta, $ligar) {
                $ligar(static::create([
                    'clave_almacenamiento' => $ruta,
                    'nombre_original'      => $subido->getClientOriginalName(),
                    'extension'            => $extension,
                    'tipo_mime'            => $subido->getMimeType(),
                    'tamano_bytes'         => $subido->getSize(),
                    'subido_por'           => auth()->id(),
                ]));
            });
        } catch (\Throwable $error) {
            Storage::disk('local')->delete($ruta);
            throw $error;
        }
    }

    /** Descarga con el nombre que el usuario le puso. */
    public function descargar(string $nombre)
    {
        abort_unless(Storage::disk('local')->exists($this->clave_almacenamiento), 404);

        $nombre = str_replace(['/', '\\'], '-', $nombre) . '.' . $this->extension;

        return Storage::disk('local')->download($this->clave_almacenamiento, $nombre, [
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    /**
     * Borra el registro y el archivo del disco. No se puede deshacer.
     * Llamar dentro de DB::transaction y DESPUÉS de borrar o cambiar a su dueño.
     */
    public function borrarTodo(): void
    {
        $this->delete();

        // Va de último: si el disco falla, la base se deshace.
        if (! Storage::disk('local')->delete($this->clave_almacenamiento)) {
            throw new \RuntimeException('No se pudo borrar el archivo del disco.');
        }
    }
}
