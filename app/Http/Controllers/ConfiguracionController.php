<?php

namespace App\Http\Controllers;

use App\Demo\DatosDemo;
use App\Models\BuroRango;
use App\Models\Cliente;
use App\Models\EstadoCliente;
use App\Models\EtapaPrestamo;
use App\Models\Prestamo;
use App\Support\ColoresCatalogo;

/**
 * Configuración: catálogos del sistema (una sola página con secciones).
 * Fase 1: cada sección pasa de DatosDemo a la base de a poco.
 *   - Etapas del préstamo: tabla etapas_prestamo.
 *   - Estados internos: tabla estados_cliente.
 *   - Niveles CIC: tabla buro_rangos (solo lectura).
 *   - Lo demás sigue con DatosDemo hasta su paso.
 */
class ConfiguracionController extends Controller
{
    public function index()
    {
        return view('modulos.configuracion.index', [
            'etapasProceso'  => DatosDemo::etapasProceso(),
            'etapasPrestamo' => $this->etapasPrestamo(),
            'estados'        => $this->estadosCliente(),
            'nivelesCic'     => $this->nivelesCic(),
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
            'colorEtiqueta' => ColoresCatalogo::enPantalla($etapa->color), // el que se usa para pintar la etiqueta
            'activa'      => $etapa->activa,
            'final'       => $etapa->cierraPrestamo(),
            'aprobacion'  => mb_strtolower($etapa->nombre) === 'aprobado',
            'prestamos'   => $prestamosPorEtapa[$etapa->id] ?? 0,
        ])->all();
    }

    /**
     * Estados internos del cliente: primero los 4 reservados (ids 1 a 4), después los demás.
     *   clientes = cuántos clientes tienen ese estado (solo para mostrar)
     */
    private function estadosCliente(): array
    {
        // sinFiltroVisible(): cuenta también los clientes en revisión o desactivados
        $clientesPorEstado = Cliente::sinFiltroVisible()
            ->selectRaw('estado_id, count(*) as total')
            ->groupBy('estado_id')
            ->pluck('total', 'estado_id');

        return EstadoCliente::orderByDesc('reservado')->orderBy('id')->get()->map(fn (EstadoCliente $estado) => [
            'id'            => $estado->id,
            'nombre'        => $estado->nombre,
            'descripcion'   => $estado->descripcion,
            'color'         => $estado->color,
            'colorEtiqueta' => ColoresCatalogo::enPantalla($estado->color),
            'activo'        => $estado->activo,
            'reservado'     => $estado->reservado,
            'clientes'      => $clientesPorEstado[$estado->id] ?? 0,
        ])->all();
    }

    /**
     * Niveles del CIC según el puntaje SUGEF (solo lectura).
     * Cada nivel aplica desde el puntaje máximo del anterior (sin incluirlo) hasta el suyo, inclusive.
     *   puntajeDesde = null en el nivel 1 (empieza en 0.00, que es "sin historial")
     */
    private function nivelesCic(): array
    {
        $anterior = null;

        return BuroRango::orderBy('nivel')->get()->map(function (BuroRango $rango) use (&$anterior) {
            $nivel = [
                'nivel'         => $rango->nivel,
                'nombre'        => $rango->nombre,
                'puntajeDesde'  => $anterior,
                'puntajeHasta'  => $rango->puntaje_max,
                'colorEtiqueta' => ColoresCatalogo::enPantalla($rango->color),
            ];
            $anterior = $rango->puntaje_max;

            return $nivel;
        })->all();
    }
}
