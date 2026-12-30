<?php

namespace App\Http\Controllers;

use App\Demo\DatosDemo;
use App\Models\EtapaPrestamo;
use App\Models\Prestamo;

/**
 * Configuración: catálogos del sistema (una sola página con secciones).
 * Fase 1: cada sección pasa de DatosDemo a la base de a poco.
 *   - Etapas del préstamo: ya sale de la tabla etapas_prestamo.
 *   - Lo demás sigue con DatosDemo hasta su paso.
 */
class ConfiguracionController extends Controller
{
    /**
     * Colores de la base que se llaman distinto en la paleta de config/sistema.php.
     * Solo cambian cómo se pintan; en la base quedan como están.
     */
    private const COLOR_EN_PANTALLA = ['ámbar' => 'ambar'];

    public function index()
    {
        return view('modulos.configuracion.index', [
            'etapasProceso'  => DatosDemo::etapasProceso(),
            'etapasPrestamo' => $this->etapasPrestamo(),
            'estados'        => DatosDemo::estadosInternos(),
            'codigosCic'     => DatosDemo::codigosCic(),
            'tiposReferidor' => DatosDemo::tiposReferidor(),
        ]);
    }

    /**
     * Etapas en el orden de la línea de tiempo, con los nombres que ya usa la vista:
     *   final      = Desembolsado o Finalizado (cierran el préstamo)
     *   aprobacion = la etapa "Aprobado"
     *   prestamos  = cuántos préstamos están en esa etapa
     *   color / colorEtiqueta = el color guardado / el color con que se pinta
     */
    private function etapasPrestamo(): array
    {
        $prestamosPorEtapa = Prestamo::selectRaw('etapa_id, count(*) as total')
            ->groupBy('etapa_id')
            ->pluck('total', 'etapa_id');

        return EtapaPrestamo::orderBy('orden')->get()->map(fn (EtapaPrestamo $etapa) => [
            'id'          => $etapa->id,
            'nombre'      => $etapa->nombre,
            'descripcion' => $etapa->descripcion,
            'orden'       => $etapa->orden,
            'color'       => $etapa->color,                        // tal cual está en la base (lo usa el formulario)
            'colorEtiqueta' => $this->colorEnPantalla($etapa->color), // el que se usa para pintar la etiqueta
            'activa'      => $etapa->activa,
            'final'       => $etapa->cierraPrestamo(),
            'aprobacion'  => mb_strtolower($etapa->nombre) === 'aprobado',
            'prestamos'   => $prestamosPorEtapa[$etapa->id] ?? 0,
        ])->all();
    }

    /** Traduce un color de la base al nombre de la paleta; si no existe, gris. */
    private function colorEnPantalla(string $color): string
    {
        $color = self::COLOR_EN_PANTALLA[$color] ?? $color;

        return config("sistema.paleta.$color") ? $color : 'gris';
    }
}
