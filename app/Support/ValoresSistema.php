<?php

namespace App\Support;

/**
 * Datos de presentación y límites de cada valor de la tabla `configuracion`.
 * La base guarda el valor como texto pero lo lee como número entero (función cfg_int),
 * por eso aquí todos se validan como enteros dentro de un rango razonable.
 * Las claves y sus valores iniciales los define la base (schema.sql); esto solo dice
 * en qué grupo se muestran, con qué unidad y entre qué límites se aceptan.
 */
class ValoresSistema
{
    /** clave => [grupo, unidad, mínimo, máximo]. El orden es el de la pantalla. */
    public const CLAVES = [
        'dias_desembolso_sin_comision' => ['grupo' => 'Pendientes', 'unidad' => 'días',    'min' => 1, 'max' => 365],
        'dias_desembolso_sin_datos'    => ['grupo' => 'Pendientes', 'unidad' => 'días',    'min' => 1, 'max' => 365],
        'dias_comision_sin_cobrar'     => ['grupo' => 'Pendientes', 'unidad' => 'días',    'min' => 1, 'max' => 365],
        'dias_cliente_sin_asignar'     => ['grupo' => 'Pendientes', 'unidad' => 'días',    'min' => 1, 'max' => 365],
        'dias_rechazado_sin_eliminar'  => ['grupo' => 'Pendientes', 'unidad' => 'días',    'min' => 1, 'max' => 365],
        'horas_alerta_inactividad'     => ['grupo' => 'Pendientes', 'unidad' => 'horas',   'min' => 1, 'max' => 720],
        'intentos_login_max'           => ['grupo' => 'Acceso',     'unidad' => 'intentos', 'min' => 1, 'max' => 20],
        'minutos_bloqueo_login'        => ['grupo' => 'Acceso',     'unidad' => 'minutos', 'min' => 1, 'max' => 1440],
        'meta_mensual'                 => ['grupo' => 'Dashboard',  'unidad' => 'colones', 'min' => 1, 'max' => 99999999999],
    ];

    /** Para una clave que la base tenga pero que aún no esté aquí. */
    private const GENERICO = ['grupo' => 'Otros', 'unidad' => '', 'min' => 0, 'max' => 999999999];

    public static function de(string $clave): array
    {
        return self::CLAVES[$clave] ?? self::GENERICO;
    }

    /** Posición en pantalla (las claves desconocidas van al final). */
    public static function orden(string $clave): int
    {
        $posicion = array_search($clave, array_keys(self::CLAVES), true);

        return $posicion === false ? PHP_INT_MAX : $posicion;
    }

    /** Valor listo para mostrar: la meta en colones, el resto como número simple. */
    public static function mostrar(string $clave, string $valor): string
    {
        $info = self::de($clave);

        if ($info['unidad'] === 'colones') {
            return '₡' . number_format((int) $valor, 0, '.', ',');
        }

        return trim($valor . ' ' . $info['unidad']);
    }
}
