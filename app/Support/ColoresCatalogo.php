<?php

namespace App\Support;

/**
 * Colores de los catálogos de Configuración (etapas, estados…).
 *
 * Se guardan con los mismos nombres que usa la base (schema.sql: 'ámbar' con tilde,
 * 'celeste'), para no cambiar el formato de los datos. Para pintar una etiqueta se
 * traducen a la paleta de config/sistema.php con enPantalla().
 */
class ColoresCatalogo
{
    /** Valor que se guarda en la base => texto que ve el usuario. */
    public const OPCIONES = [
        'azul' => 'Azul', 'celeste' => 'Celeste', 'verde' => 'Verde', 'ámbar' => 'Ámbar',
        'rojo' => 'Rojo', 'morado' => 'Morado', 'gris' => 'Gris',
    ];

    /** Colores de la base que se llaman distinto en la paleta de config/sistema.php. */
    private const EN_PALETA = ['ámbar' => 'ambar'];

    /** Regla de validación: solo los colores de la lista. */
    public static function regla(): string
    {
        return 'in:' . implode(',', array_keys(self::OPCIONES));
    }

    /** Traduce un color de la base al nombre de la paleta; si no existe, gris. */
    public static function enPantalla(?string $color): string
    {
        $color = self::EN_PALETA[$color] ?? $color;

        return $color && config("sistema.paleta.$color") ? $color : 'gris';
    }
}
