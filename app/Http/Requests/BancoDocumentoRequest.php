<?php

namespace App\Http\Requests;

use App\Models\Archivo;
use Illuminate\Foundation\Http\FormRequest;

/** Validaciones para subir un documento base de un banco. */
class BancoDocumentoRequest extends FormRequest
{
    /** Errores aparte, para no confundirlos con los del formulario del banco. */
    protected $errorBag = 'documento';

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
            'archivo' => ['required', ...Archivo::reglas()],
        ];
    }

    public function messages(): array
    {
        return [
            'nombre.required' => 'Escribe el nombre del documento.',
            'nombre.max'      => 'El nombre admite máximo 60 caracteres.',
        ] + Archivo::mensajes();
    }
}
