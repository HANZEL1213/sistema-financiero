<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Valores ajustables sin reprogramar (tabla `configuracion`): días de los pendientes,
 * intentos de login, meta mensual, etc.
 * Uso: Configuracion::entero('intentos_login_max', 5)
 */
class Configuracion extends Model
{
    protected $table = 'configuracion';
    protected $primaryKey = 'clave';
    public $incrementing = false;
    protected $keyType = 'string';

    const CREATED_AT = null;
    const UPDATED_AT = 'actualizado_en';

    protected $fillable = ['clave', 'valor', 'descripcion', 'actualizado_por'];

    public static function valor(string $clave, ?string $porDefecto = null): ?string
    {
        return static::query()->where('clave', $clave)->value('valor') ?? $porDefecto;
    }

    public static function entero(string $clave, int $porDefecto): int
    {
        return (int) static::valor($clave, (string) $porDefecto);
    }
}
