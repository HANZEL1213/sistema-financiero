<?php

namespace App\Http\Requests;

use App\Models\Banco;
use Illuminate\Foundation\Http\FormRequest;

/** Validaciones para crear y editar un banco. */
class BancoRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Todavía no se ha definido qué puede hacer cada rol; la ruta ya exige sesión.
        return true;
    }

    public function rules(): array
    {
        return [
            'nombre' => ['required', 'string', 'max:30', function ($campo, $valor, $fallar) {
                // La base no permite repetir nombres, sin importar mayúsculas.
                $repetido = Banco::whereRaw('lower(nombre) = lower(?)', [$valor])
                    ->whereKeyNot($this->route('banco')?->id ?? 0)
                    ->exists();

                if ($repetido) {
                    $fallar('Ya existe un banco con ese nombre.');
                }
            }],
            'siglas' => ['nullable', 'string', 'max:5'],
            'tipo'   => ['required', 'in:banco,cooperativa'],
            'activo' => ['required', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'nombre.required' => 'Escribe el nombre del banco.',
            'nombre.max'      => 'El nombre admite hasta 30 caracteres.',
            'siglas.max'      => 'Las siglas admiten hasta 5 caracteres.',
            'tipo.in'         => 'Elige banco o cooperativa.',
        ];
    }
}
