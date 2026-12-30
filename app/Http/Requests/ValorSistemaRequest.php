<?php

namespace App\Http\Requests;

use App\Support\ValoresSistema;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Validación al editar un valor del sistema (tabla configuracion).
 * Solo se cambia el valor: la clave y la descripción las define la base.
 * La base lo lee como número entero (cfg_int), así que debe ser un entero dentro del rango de la clave.
 */
class ValorSistemaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $limites = ValoresSistema::de($this->route('valor')->clave);

        return [
            'valor' => ['required', 'integer', 'min:' . $limites['min'], 'max:' . $limites['max']],
        ];
    }

    public function messages(): array
    {
        $limites = ValoresSistema::de($this->route('valor')->clave);

        return [
            'valor.required' => 'Escribe el valor.',
            'valor.integer'  => 'El valor debe ser un número entero, sin decimales ni símbolos.',
            'valor.min'      => 'El valor no puede ser menor que ' . number_format($limites['min'], 0, '.', ',') . '.',
            'valor.max'      => 'El valor no puede ser mayor que ' . number_format($limites['max'], 0, '.', ',') . '.',
        ];
    }

    /** Si falla, vuelve a Configuración con la pestaña de valores abierta. */
    protected function getRedirectUrl(): string
    {
        return route('configuracion.index') . '#valores';
    }
}
