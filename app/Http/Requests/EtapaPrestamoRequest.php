<?php

namespace App\Http\Requests;

use App\Models\EtapaPrestamo;
use Illuminate\Foundation\Http\FormRequest;

/** Validaciones para crear y editar una etapa del préstamo (Configuración). */
class EtapaPrestamoRequest extends FormRequest
{
    /** Etapas que el sistema reconoce por su nombre: no se pueden renombrar. */
    public const RESERVADAS = ['desembolsado', 'finalizado'];

    /**
     * Colores tal como los escribe la base (schema.sql: 'ámbar' con tilde, 'celeste').
     * Se guardan así para no cambiar el formato de los datos. La pantalla los traduce
     * a la paleta de config/sistema.php en ConfiguracionController.
     */
    public const COLORES = [
        'azul' => 'Azul', 'celeste' => 'Celeste', 'verde' => 'Verde', 'ámbar' => 'Ámbar',
        'rojo' => 'Rojo', 'morado' => 'Morado', 'gris' => 'Gris',
    ];

    public function authorize(): bool
    {
        // Todavía no se ha definido qué puede hacer cada rol; la ruta ya exige sesión.
        return true;
    }

    public function rules(): array
    {
        $etapa = $this->route('etapa');   // null al crear

        return [
            'nombre' => ['required', 'string', 'max:40', function ($campo, $valor, $fallar) use ($etapa) {
                // La base no permite repetir nombres, sin importar mayúsculas.
                $repetido = EtapaPrestamo::whereRaw('lower(nombre) = lower(?)', [$valor])
                    ->whereKeyNot($etapa?->id ?? 0)
                    ->exists();

                if ($repetido) {
                    $fallar('Ya existe una etapa con ese nombre.');
                }

                // Desembolsado y Finalizado mueven la lógica del sistema: no se renombran.
                if ($etapa && in_array(mb_strtolower($etapa->nombre), self::RESERVADAS)
                    && mb_strtolower($valor) !== mb_strtolower($etapa->nombre)) {
                    $fallar("La etapa «{$etapa->nombre}» no se puede renombrar: el sistema la reconoce por su nombre.");
                }
            }],
            'descripcion' => ['nullable', 'string', 'max:150'],
            'orden'       => ['required', 'integer', 'min:1', 'max:99'],
            'color'       => ['required', 'in:' . implode(',', array_keys(self::COLORES))],
            'activa'      => ['required', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'nombre.required' => 'Escribe el nombre de la etapa.',
            'nombre.max'      => 'El nombre admite hasta 40 caracteres.',
            'descripcion.max' => 'La descripción admite hasta 150 caracteres.',
            'orden.required'  => 'Indica en qué posición va la etapa.',
            'orden.integer'   => 'El orden debe ser un número entero.',
            'orden.min'       => 'El orden empieza en 1.',
            'color.in'        => 'Elige uno de los colores de la lista.',
        ];
    }

    /** Si algo falla, vuelve a Configuración con la pestaña de etapas abierta. */
    protected function getRedirectUrl(): string
    {
        return route('configuracion.index') . '#etapas-prestamo';
    }
}
