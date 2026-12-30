<?php

namespace App\Http\Controllers;

use App\Http\Requests\EtapaPrestamoRequest;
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
 * Todas las secciones leen de la base. El controlador prepara todo lo que la vista
 * muestra (datos de cada fila, de "Nuevo" y de "Editar", y el formulario que falló);
 * la vista solo dibuja.
 *   - Etapas del préstamo: tabla etapas_prestamo.
 *   - Estados internos: tabla estados_cliente.
 *   - Niveles CIC: tabla buro_rangos (solo lectura).
 *   - Valores del sistema: tabla configuracion.
 *   - Tipos de referidor: fijos por la tabla clientes (solo lectura, con conteos de la base).
 */
class ConfiguracionController extends Controller
{
    /** Secciones del menú (clave => texto). La clave es el nombre del archivo en configuracion/secciones. */
    private const SECCIONES = [
        'etapas-prestamo' => 'Etapas del préstamo',
        'estados'         => 'Estados internos',
        'cic'             => 'Niveles CIC (SUGEF)',
        'referidor'       => 'Tipos de referidor',
        'valores'         => 'Valores del sistema',
    ];

    /** Significado de cada nivel según la SUGEF (texto fijo: buro_rangos solo guarda el puntaje). */
    private const SIGNIFICADO_CIC = [
        1 => ['significado' => 'Bueno',      'riesgo' => 'Bajo',  'detalle' => 'Pagó a tiempo o con muy pocos días de atraso.'],
        2 => ['significado' => 'Aceptable',  'riesgo' => 'Medio', 'detalle' => 'Tuvo algunos atrasos en sus pagos.'],
        3 => ['significado' => 'Deficiente', 'riesgo' => 'Alto',  'detalle' => 'Atrasos graves o deudas en mora. Puede tardar años en mejorar.'],
    ];

    public function index()
    {
        $etapas = $this->etapasPrestamo();
        $estados = $this->estadosCliente();
        $valores = $this->valoresSistema();

        return view('modulos.configuracion.index', [
            'secciones'      => self::SECCIONES,
            'colores'        => ColoresCatalogo::OPCIONES,   // los mismos nombres de color que usa la base
            'etapasPrestamo' => $etapas,
            'nuevaEtapa'     => [
                'titulo' => 'Nueva etapa del préstamo', 'url' => route('configuracion.etapas.store'), 'metodo' => 'POST',
                'orden'  => collect($etapas)->max('orden') + 1,   // por defecto, al final
                'color'  => 'azul', 'activa' => '1',
            ],
            'estados'        => $estados,
            'nuevoEstado'    => [
                'titulo' => 'Nuevo estado', 'url' => route('configuracion.estados.store'), 'metodo' => 'POST',
                'color'  => 'azul', 'activo' => '1',
            ],
            'nivelesCic'     => $this->nivelesCic(),
            'valoresSistema' => collect($valores)->groupBy('grupo')->all(),
            'tiposReferidor' => $this->tiposReferidor(),
            'formularioConError' => $this->formularioConError($etapas, $estados, $valores),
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
            // Valores para llenar el modal "Editar"
            'formulario'  => [
                'titulo'      => 'Editar etapa del préstamo',
                'url'         => route('configuracion.etapas.update', $etapa->id),
                'metodo'      => 'PUT',
                'id'          => $etapa->id,
                'nombre'      => $etapa->nombre,
                'descripcion' => $etapa->descripcion,
                'orden'       => $etapa->orden,
                'color'       => $etapa->color,
                'activa'      => $etapa->activa ? '1' : '0',
                'reservada'   => in_array(mb_strtolower($etapa->nombre), EtapaPrestamoRequest::RESERVADAS),
            ],
        ])->all();
    }

    /**
     * Clasificaciones del cliente: primero la reservada ("Sin definir"), después las demás.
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
            // Valores para llenar el modal "Editar"
            'formulario'    => [
                'titulo'      => $estado->reservado ? 'Editar estado reservado' : 'Editar estado',
                'url'         => route('configuracion.estados.update', $estado->id),
                'metodo'      => 'PUT',
                'id'          => $estado->id,
                'nombre'      => $estado->nombre,
                'descripcion' => $estado->descripcion,
                'color'       => $estado->color,
                'activo'      => $estado->activo ? '1' : '0',
                'reservado'   => $estado->reservado,
            ],
        ])->all();
    }

    /**
     * Niveles del CIC según el puntaje SUGEF (solo lectura).
     * Cada nivel aplica desde el puntaje máximo del anterior (sin incluirlo) hasta el suyo, inclusive.
     * El nivel 1 empieza en 0.00, que es "sin historial".
     */
    private function nivelesCic(): array
    {
        $anterior = null;

        return BuroRango::orderBy('nivel')->get()->map(function (BuroRango $rango) use (&$anterior) {
            $nivel = [
                'nivel'         => $rango->nivel,
                'nombre'        => $rango->nombre,
                // "Hasta 2.33" en el nivel 1; "Más de 2.33 y hasta 3.66" en los demás
                'puntaje'       => $anterior === null
                    ? "Hasta {$rango->puntaje_max}"
                    : "Más de {$anterior} y hasta {$rango->puntaje_max}",
                'colorEtiqueta' => ColoresCatalogo::enPantalla($rango->color),
            ] + (self::SIGNIFICADO_CIC[$rango->nivel] ?? ['significado' => $rango->nombre, 'riesgo' => null, 'detalle' => '']);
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
                    // Valores para llenar el modal "Editar"
                    'formulario'     => [
                        'titulo'      => 'Editar valor',
                        'url'         => route('configuracion.valores.update', $fila->clave),
                        'clave'       => $fila->clave,
                        'descripcion' => $fila->descripcion,
                        'valor'       => $fila->valor,
                        'unidad'      => $info['unidad'],
                        'min'         => $info['min'],
                        'max'         => $info['max'],
                    ],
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

    /* ---------- Formulario con error ---------- */

    /**
     * Si falló la validación de algún formulario: cuál modal reabrir y con qué datos
     * (lo que se había escrito). El campo oculto "formulario" dice cuál fue.
     * Devuelve ['modal' => id del modal, 'datos' => valores] o null.
     */
    private function formularioConError(array $etapas, array $estados, array $valores): ?array
    {
        if (! session('errors')?->getBag('default')->any()) {
            return null;
        }

        $editando = old('_method') === 'PUT';

        return match (old('formulario')) {
            'etapa_prestamo' => ['modal' => 'etapaPrestamo', 'datos' => [
                'titulo'      => $editando ? 'Editar etapa del préstamo' : 'Nueva etapa del préstamo',
                'url'         => $editando ? route('configuracion.etapas.update', (int) old('etapa_id')) : route('configuracion.etapas.store'),
                'metodo'      => old('_method', 'POST'),
                'id'          => old('etapa_id'),
                'nombre'      => old('nombre'),
                'descripcion' => old('descripcion'),
                'orden'       => old('orden'),
                'color'       => old('color'),
                'activa'      => old('activa'),
                'reservada'   => (bool) (collect($etapas)->firstWhere('id', (int) old('etapa_id'))['formulario']['reservada'] ?? false),
            ]],
            'estado_cliente' => ['modal' => 'estadoCliente', 'datos' => [
                'titulo'      => $editando ? 'Editar estado' : 'Nuevo estado',
                'url'         => $editando ? route('configuracion.estados.update', (int) old('estado_id')) : route('configuracion.estados.store'),
                'metodo'      => old('_method', 'POST'),
                'id'          => old('estado_id'),
                'nombre'      => old('nombre'),
                'descripcion' => old('descripcion'),
                'color'       => old('color'),
                'activo'      => old('activo'),
                'reservado'   => (bool) (collect($estados)->firstWhere('id', (int) old('estado_id'))['reservado'] ?? false),
            ]],
            'valor_sistema' => ($fila = collect($valores)->firstWhere('clave', old('clave')))
                ? ['modal' => 'valorSistema', 'datos' => ['valor' => old('valor')] + $fila['formulario']]
                : null,
            default => null,
        };
    }
}
