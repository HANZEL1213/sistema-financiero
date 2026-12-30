<?php

namespace App\Http\Requests;

use App\Models\Archivo;
use App\Models\Banco;
use Illuminate\Foundation\Http\FormRequest;

/** Validaciones para crear y editar un machote. */
class MachoteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Los roles aún no están definidos.
    }

    public function rules(): array
    {
        $machote = $this->route('machote'); // null al crear

        return [
            'nombre' => ['required', 'string', 'max:60'],

            // El banco es opcional. Debe estar activo, salvo que el machote ya lo tuviera.
            'banco_id' => ['nullable', 'integer', function ($campo, $valor, $fallar) use ($machote) {
                $banco = Banco::find($valor);

                if (! $banco || (! $banco->activo && $banco->id !== $machote?->banco_id)) {
                    $fallar('Elige un banco de la lista.');
                }
            }],

            // Obligatorio al crear; al editar solo si se quiere reemplazar.
            'archivo' => [$machote ? 'nullable' : 'required', ...Archivo::reglas()],
        ];
    }

    public function messages(): array
    {
        return [
            'nombre.required' => 'Escribe el nombre del machote.',
            'nombre.max'      => 'El nombre admite máximo 60 caracteres.',
        ] + Archivo::mensajes();
    }
}
