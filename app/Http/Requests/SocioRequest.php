<?php

namespace App\Http\Requests;

use App\Models\Usuario;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validación al crear o editar un socio (tabla usuarios con rol = 'socio').
 * - Correo único sin importar mayúsculas (índice ux_usuarios_correo) y cédula única (ux_usuarios_cedula).
 * - La contraseña inicial solo se pide al crear; cambiarla después es parte de Seguridad.
 * - Cédula y teléfono son opcionales porque la base los permite vacíos.
 */
class SocioRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'correo' => mb_strtolower(trim((string) $this->input('correo'))),
            'cedula' => trim((string) $this->input('cedula')) ?: null,
            'telefono' => trim((string) $this->input('telefono')) ?: null,
        ]);
    }

    public function rules(): array
    {
        $socio = $this->route('socio');   // null al crear
        $creando = $socio === null;

        return [
            'nombre'     => ['required', 'string', 'max:60'],
            'apellidos'  => ['required', 'string', 'max:80'],
            'correo'     => ['required', 'email', 'max:120',
                Rule::unique('usuarios', 'correo')->where(fn ($q) => $q->whereRaw('lower(correo) = ?', [$this->input('correo')]))
                    ->ignore($socio?->id)],
            'cedula'     => ['nullable', 'string', 'max:20', Rule::unique('usuarios', 'cedula')->ignore($socio?->id)],
            'telefono'   => ['nullable', 'string', 'max:20'],
            'contrasena' => $creando ? ['required', 'string', 'min:8', 'max:72'] : ['prohibited'],
            'activo'     => ['required', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'nombre.required'     => 'Escribe el nombre.',
            'nombre.max'          => 'El nombre puede tener hasta 60 letras.',
            'apellidos.required'  => 'Escribe los apellidos.',
            'apellidos.max'       => 'Los apellidos pueden tener hasta 80 letras.',
            'correo.required'     => 'Escribe el correo.',
            'correo.email'        => 'El correo no tiene un formato válido.',
            'correo.unique'       => 'Ya existe una cuenta con ese correo.',
            'cedula.unique'       => 'Ya existe una cuenta con esa cédula.',
            'cedula.max'          => 'La cédula puede tener hasta 20 caracteres.',
            'telefono.max'        => 'El teléfono puede tener hasta 20 caracteres.',
            'contrasena.required' => 'Escribe la contraseña inicial.',
            'contrasena.min'      => 'La contraseña debe tener al menos 8 caracteres.',
            'contrasena.max'      => 'La contraseña puede tener hasta 72 caracteres.',
            'contrasena.prohibited' => 'La contraseña no se cambia desde aquí (se hace en Seguridad).',
            'activo.required'     => 'Elige el estado.',
        ];
    }

    /** Solo se guardan los datos de la cuenta; la contraseña se maneja aparte. */
    public function datosCuenta(): array
    {
        return collect($this->validated())->except('contrasena')->all();
    }

    protected function getRedirectUrl(): string
    {
        return route('socios.index');
    }
}
