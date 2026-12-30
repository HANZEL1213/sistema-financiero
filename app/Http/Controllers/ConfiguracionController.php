<?php

namespace App\Http\Controllers;

use App\Demo\DatosDemo;
use App\Models\BuroRango;
use App\Models\Cliente;
use App\Models\Configuracion;
use App\Models\EstadoCliente;
use App\Models\EtapaPrestamo;
use App\Models\Prestamo;
use App\Models\ReferidorExterno;
use App\Support\ColoresCatalogo;
use App\Support\ValoresSistema;
use Illuminate\Support\Facades\DB;

/**
 * Configuración: catálogos del sistema (una sola página con secciones).
 * Fase 1: cada sección pasa de DatosDemo a la base de a poco.
 *   - Etapas del préstamo: tabla etapas_prestamo.
 *   - Estados internos: tabla estados_cliente.
 *   - Niveles CIC: tabla buro_rangos (solo lectura).
 *   - Valores del sistema: tabla configuracion.
 *   - Tipos de referidor: fijos por la tabla clientes (solo lectura, con conteos de la base).
 *   - Etapas del proceso sigue con DatosDemo (no tiene tabla; pendiente de confirmar).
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
            'valoresSistema' => $this->valoresSistema(),
            'tiposReferidor' => $this->tiposReferidor(),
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

    /**
     * Valores ajustables (tabla configuracion), en el orden y grupo de App\Support\ValoresSistema.
     * Incluye quién y cuándo lo cambió por última vez.
     */
    private function valoresSistema(): array
    {
        return Configuracion::query()
            ->leftJoin('usuarios', 'usuarios.id', '=', 'configuracion.actualizado_por')
            ->select('configuracion.*', DB::raw("trim(usuarios.nombre || ' ' || coalesce(usuarios.apellidos, '')) as actualizado_nombre"))
            ->get()
            ->sortBy(fn (Configuracion $fila) => ValoresSistema::orden($fila->clave))
            ->map(function (Configuracion $fila) {
                $info = ValoresSistema::de($fila->clave);

                return [
                    'clave'          => $fila->clave,
                    'valor'          => $fila->valor,
                    'valorPantalla'  => ValoresSistema::mostrar($fila->clave, $fila->valor),
                    'descripcion'    => $fila->descripcion,
                    'grupo'          => $info['grupo'],
                    'unidad'         => $info['unidad'],
                    'min'            => $info['min'],
                    'max'            => $info['max'],
                    // La app trabaja en UTC; solo para mostrar se pasa a la hora de Costa Rica
                    'actualizadoEn'  => $fila->actualizado_en?->copy()->timezone('America/Costa_Rica')->format('d/m/Y H:i'),
                    'actualizadoPor' => $fila->actualizado_nombre ?: null,
                ];
            })
            ->values()
            ->all();
    }

    /**
     * Tipos de referidor (solo lectura). No tienen tabla propia: la base los fija con una
     * columna por tipo en clientes (referidor_usuario_id, referidor_cliente_id, referidor_externo_id)
     * y solo una puede tener dato. De la base salen los conteos.
     *   clientes  = cuántos clientes refirió cada tipo
     *   externos  = personas externas activas en referidores_externos
     */
    private function tiposReferidor(): array
    {
        $conteo = Cliente::sinFiltroVisible()
            ->selectRaw('count(referidor_usuario_id) as usuario, count(referidor_cliente_id) as cliente, count(referidor_externo_id) as externo')
            ->first();

        return [
            [
                'tipo' => 'Usuario', 'columna' => 'referidor_usuario_id', 'cuenta' => true, 'color' => 'morado',
                'descripcion' => 'Alguien con cuenta en el sistema: socio, ejecutivo o Super admin.',
                'clientes' => (int) $conteo->usuario, 'externos' => null,
            ],
            [
                'tipo' => 'Cliente', 'columna' => 'referidor_cliente_id', 'cuenta' => false, 'color' => 'azul',
                'descripcion' => 'Otro cliente registrado que recomendó a alguien. Está en el sistema, pero no inicia sesión.',
                'clientes' => (int) $conteo->cliente, 'externos' => null,
            ],
            [
                'tipo' => 'Externo', 'columna' => 'referidor_externo_id', 'cuenta' => false, 'color' => 'ambar',
                'descripcion' => 'Persona de fuera que recomienda clientes. Se guarda en referidores_externos; no inicia sesión.',
                'clientes' => (int) $conteo->externo, 'externos' => ReferidorExterno::where('activo', true)->count(),
            ],
        ];
    }
}
