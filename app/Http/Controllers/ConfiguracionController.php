<?php

namespace App\Http\Controllers;

use App\Demo\DatosDemo;
use App\Models\EtapaPrestamo;
use App\Models\Prestamo;
use Illuminate\Support\Str;

/**
 * Configuración: catálogos del sistema (una sola página con secciones).
 * Fase 1: cada sección pasa de DatosDemo a la base de a poco.
 *   - Etapas del préstamo: ya sale de la tabla etapas_prestamo.
 *   - Lo demás sigue con DatosDemo hasta su paso.
 */
class ConfiguracionController extends Controller
{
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
            'color'       => Str::ascii($etapa->color),   // 'ámbar' → 'ambar', como en config/sistema.php
            'activa'      => $etapa->activa,
            'final'       => $etapa->cierraPrestamo(),
            'aprobacion'  => mb_strtolower($etapa->nombre) === 'aprobado',
            'prestamos'   => $prestamosPorEtapa[$etapa->id] ?? 0,
        ])->all();
    }
}
