{{--
    Pestaña: rebajos (deudas o manchas que se descuentan de un préstamo)
    ------------------------------------------------------------------
    1. Lista de rebajos: en cada uno el asesor elige a qué préstamo se aplica.
    2. Préstamos del cliente (en curso, aprobados y no aprobados) con lo que
       se les rebaja y lo que le queda al cliente.
    Usa el store $store.rebajos (public/assets/js/modulos/rebajos.js).
--}}
<div class="mb-4 flex flex-wrap items-end justify-between gap-3">
    <div>
        <div class="text-xs font-medium uppercase tracking-wide text-gray-500">Total a rebajar</div>
        <x-dinero :monto="$totalRebajos" class="text-2xl font-bold text-red-600" />
    </div>
    <x-ui.button size="sm" @click="$store.modal.abrir('rebajo', { titulo: 'Agregar rebajo' })">
        <x-svg.plus class="size-4" /> Agregar rebajo
    </x-ui.button>
</div>

@if (count($rebajos))
    <x-nota color="azul" class="mb-4">
        <b>¿A qué préstamo se aplica?</b> Cada rebajo se descuenta del préstamo que usted elija.
        @if ($prestamoAprobado)
            Si no elige, se propone el <b>primer préstamo aprobado</b> ({{ $prestamoAprobado['id'] }} · {{ $prestamoAprobado['banco'] }}).
        @else
            Todavía no hay préstamos aprobados: puede elegir uno en curso o dejarlo sin aplicar por ahora.
        @endif
    </x-nota>
@endif

{{-- 1. Lista de rebajos --}}
<div class="mb-6 space-y-3">
    @forelse ($rebajos as $rebajo)
        @php $rid = \Illuminate\Support\Js::from($rebajo['id']); @endphp
        <div class="rounded-xl border border-gray-200 border-s-4 border-s-red-500 p-4 dark:border-gray-800 dark:border-s-red-500">
            <div class="flex items-start gap-3">
                <div class="min-w-0 flex-1">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <span class="font-semibold text-gray-800 dark:text-white/90">{{ $rebajo['acreedor'] }}</span>
                        <span class="font-bold text-red-600">− <x-dinero :monto="$rebajo['monto']" /></span>
                    </div>
                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400"><span class="font-medium text-gray-500">De qué es:</span> {{ $rebajo['motivo'] }}</p>
                    <p class="mt-1 text-xs text-gray-400">Agregado {{ $rebajo['fecha'] }}</p>
                </div>
                <x-acciones-fila editar="rebajo" eliminar="eliminarRebajo" :datos="[
                    'titulo' => 'Editar rebajo', 'acreedor' => $rebajo['acreedor'], 'monto' => $rebajo['monto'],
                    'motivo' => $rebajo['motivo'], 'nombre' => $rebajo['acreedor'], 'detalle' => '₡' . number_format($rebajo['monto'], 0, ',', ' '),
                ]" />
            </div>

            {{-- A qué préstamo se aplica --}}
            <div class="mt-3 flex flex-wrap items-center gap-3 border-t border-gray-100 pt-3 dark:border-gray-800">
                <label for="aplicar-{{ $rebajo['id'] }}" class="text-sm font-medium text-gray-700 dark:text-gray-300">Se aplica a:</label>
                <select id="aplicar-{{ $rebajo['id'] }}"
                    :value="$store.rebajos.asignado[{{ $rid }}]"
                    @change="$store.rebajos.aplicar({{ $rid }}, $event.target.value)"
                    class="h-10 min-w-0 flex-1 rounded-lg border border-gray-300 bg-white px-3 text-sm text-gray-800 shadow-theme-xs outline-hidden focus:border-brand-300 focus:ring-3 focus:ring-brand-500/20 sm:max-w-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                    <option value="">— Sin aplicar todavía —</option>
                    @foreach (['En curso' => ['Análisis', 'Aprobación'], 'Aprobados' => ['Aprobado'], 'No aprobados' => ['No aprobado']] as $grupo => $etapas)
                        @php $delGrupo = collect($prestamos)->whereIn('etapa', $etapas); @endphp
                        @if ($delGrupo->isNotEmpty())
                            <optgroup label="{{ $grupo }}">
                                @foreach ($delGrupo as $p)
                                    <option value="{{ $p['id'] }}">
                                        {{ $p['id'] }} · {{ $p['banco'] }}{{ $p['monto'] ? ' · ₡' . number_format($p['monto'], 0, ',', ' ') : '' }}{{ $prestamoAprobado && $prestamoAprobado['id'] === $p['id'] ? ' (primer aprobado)' : '' }}
                                    </option>
                                @endforeach
                            </optgroup>
                        @endif
                    @endforeach
                </select>
                <span class="rounded-full px-2.5 py-1 text-xs font-medium"
                      :class="{{ \Illuminate\Support\Js::from($coloresSuaves) }}[$store.rebajos.estado({{ $rid }}).color]"
                      x-text="$store.rebajos.estado({{ $rid }}).texto"></span>
            </div>
        </div>
    @empty
        <x-vacio icono="check-circle" texto="Este cliente no tiene rebajos." />
    @endforelse
</div>

{{-- 2. Préstamos del cliente y cómo quedan con los rebajos --}}
@if (count($rebajos))
    @include('modulos.clientes.partials.calculo-rebajos')
@endif
