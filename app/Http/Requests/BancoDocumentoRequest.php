<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/** Validaciones para subir un documento base de un banco. */
class BancoDocumentoRequest extends FormRequest
{
    /** Errores aparte, para no confundirlos con los del formulario del banco. */
    protected $errorBag = 'documento';

    public const EXTENSIONES = 'pdf,docx,xlsx,jpg,jpeg,png';

    public function authorize(): bool
    {
        return true; // Los roles aún no están definidos.
    }

    public function rules(): array
    {
        return [
            'nombre' => ['required', 'string', 'max:60', function ($campo, $valor, $fallar) {
                $repetido = $this->route('banco')->documentos()
                    ->whereRaw('lower(nombre) = lower(?)', [$valor])
                    ->exists();

                if ($repetido) {
                    $fallar('Ya hay un documento con ese nombre.');
                }
            }],
            // "extensions" revisa el nombre del archivo y "mimes" revisa su contenido real.
            'archivo' => ['required', 'file', 'extensions:' . self::EXTENSIONES, 'mimes:' . self::EXTENSIONES, 'max:10240'],
        ];
    }

    public function messages(): array
    {
        return [
            'nombre.required'    => 'Escribe el nombre del documento.',
            'nombre.max'         => 'El nombre admite máximo 60 caracteres.',
            'archivo.required'   => 'Adjunta un archivo.',
            'archivo.uploaded'   => 'No se pudo subir el archivo. Puede que pese más de lo que permite el servidor.',
            'archivo.extensions' => 'Solo se permiten PDF, DOCX, XLSX, JPG o PNG.',
            'archivo.mimes'      => 'El contenido del archivo no es PDF, DOCX, XLSX, JPG ni PNG.',
            'archivo.max'        => 'El archivo no puede pesar más de 10 MB.',
        ];
    }
}
