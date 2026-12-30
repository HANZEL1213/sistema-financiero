<?php

namespace App\Http\Requests;

use App\Models\EstadoCliente;
use App\Support\ColoresCatalogo;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Validaciones para crear y editar un estado interno del cliente (Configuración).
 * Los estados reservados (Sin definir, Rechazado, Por revisar, Corrección pedida)
 * los usa el sistema por su número: no se renombran ni se desactivan.
 */
class EstadoClienteRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Todavía no se ha definido qué puede hacer cada rol; la ruta ya exige sesión.
        return true;
    }

    public function rules(): array
    {
        $estado = $this->route('estado');   // null al crear

        return [
            'nombre' => ['required', 'string', 'max:40', function ($campo, $valor, $fallar) use ($estado) {
                // La base no permite repetir nombres, sin importar mayúsculas.
                $repetido = EstadoCliente::whereRaw('lower(nombre) = lower(?)', [$valor])
                    ->whereKeyNot($estado?->id ?? 0)
                    ->exists();

                if ($repetido) {
                    $fallar('Ya existe un estado con ese nombre.');
                }

                if ($estado?->reservado && mb_strtolower($valor) !== mb_strtolower($estado->nombre)) {
                    $fallar("El estado «{$estado->nombre}» es reservado: no se puede renombrar.");
                }
            }],
            'descripcion' => ['nullable', 'string', 'max:150'],
            'color'       => ['required', ColoresCatalogo::regla()],
            'activo'      => ['required', 'boolean', function ($campo, $valor, $fallar) use ($estado) {
                if ($estado?->reservado && ! filter_var($valor, FILTER_VALIDATE_BOOLEAN)) {
                    $fallar("El estado «{$estado->nombre}» es reservado: no se puede desactivar.");
                }
            }],
        ];
    }

    public function messages(): array
    {
        return [
            'nombre.required' => 'Escribe el nombre del estado.',
            'nombre.max'      => 'El nombre admite hasta 40 caracteres.',
            'descripcion.max' => 'La descripción admite hasta 150 caracteres.',
            'color.in'        => 'Elige uno de los colores de la lista.',
        ];
    }

    /** Si algo falla, vuelve a Configuración con la pestaña de estados abierta. */
    protected function getRedirectUrl(): string
    {
        return route('configuracion.index') . '#estados';
    }
}
