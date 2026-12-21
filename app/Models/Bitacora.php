<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Bitácora de auditoría: quién hizo qué y cuándo (tabla `bitacora`).
 * Solo se inserta: la base impide editar o borrar filas.
 *
 * Uso:  Bitacora::registrar('editar', 'clientes', $cliente->id, $antes, $despues);
 *       Bitacora::registrar('acceso_denegado', 'ruta', null, detalle: '/seguridad', resultado: 'denegado');
 */
class Bitacora extends Model
{
    protected $table = 'bitacora';

    const CREATED_AT = 'fecha';
    const UPDATED_AT = null;

    protected $fillable = [
        'usuario_id', 'usuario_correo', 'accion', 'entidad', 'entidad_id',
        'valor_anterior', 'valor_nuevo', 'resultado', 'ip', 'detalle',
    ];

    protected function casts(): array
    {
        return ['valor_anterior' => 'array', 'valor_nuevo' => 'array'];
    }

    public static function registrar(
        string $accion,
        string $entidad,
        string|int|null $entidadId = null,
        ?array $anterior = null,
        ?array $nuevo = null,
        string $resultado = 'ok',
        ?string $detalle = null,
        ?Usuario $usuario = null,
    ): void {
        $usuario ??= auth()->user();

        static::create([
            'usuario_id'     => $usuario?->id,
            'usuario_correo' => $usuario?->correo,
            'accion'         => $accion,
            'entidad'        => $entidad,
            'entidad_id'     => $entidadId === null ? null : (string) $entidadId,
            'valor_anterior' => $anterior,
            'valor_nuevo'    => $nuevo,
            'resultado'      => $resultado,
            'ip'             => request()->ip(),
            'detalle'        => $detalle,
        ]);
    }
}
