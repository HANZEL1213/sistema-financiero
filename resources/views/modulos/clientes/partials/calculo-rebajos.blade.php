{{--
    Préstamos del cliente con sus rebajos: monto aprobado − rebajos = le queda.
    Muestra TODOS los préstamos (en curso, aprobados y no aprobados) para que
    se vea a cuál se le aplicó cada rebajo. Se actualiza solo al cambiar
    "Se aplica a" en la lista de rebajos ($store.rebajos).
--}}
@php
    $grupos = [
        'En curso'     => ['etapas' => ['Análisis', 'Aprobación'], 'texto' => 'Todavía no aprobados: el rebajo se descuenta cuando se aprueben.'],
        'Aprobados'    => ['etapas' => ['Aprobado'],               'texto' => 'Aquí el rebajo ya se descuenta del monto.'],
        'No aprobados' => ['etapas' => ['No aprobado'],            'texto' => 'No se desembolsan: si tienen rebajos, conviene pasarlos a otro préstamo.'],
    ];
@endphp

<h3 class="mb-1 text-base font-semibold text-gray-800 dark:text-white/90">🧮 Préstamos del cliente</h3>
<p class="mb-4 text-sm text-gray-500 dark:text-gray-400">Cuánto se le rebaja a cada préstamo y cuánto le queda al cliente.</p>

{{-- Aviso: rebajos que todavía no se aplican a ningún préstamo --}}
<div x-show="$store.rebajos.sinAplicar.length" x-cloak class="mb-4">
    <x-nota color="ambar">
        <b x-text="$store.rebajos.sinAplicar.length === 1 ? '1 rebajo sin aplicar' : $store.rebajos.sinAplicar.length + ' rebajos sin aplicar'"></b>:
        <span x-text="$store.rebajos.sinAplicar.map(r => r.acreedor).join(', ')"></span>. Elija a qué préstamo se descuenta.
    </x-nota>
</div>

<div class="space-y-5">
    @foreach ($grupos as $grupo => $info)
        @php $delGrupo = collect($prestamos)->whereIn('etapa', $info['etapas']); @endphp
        @continue($delGrupo->isEmpty())
        <div>
            <div class="mb-2 flex items-baseline gap-2">
                <h4 class="text-sm font-semibold uppercase tracking-wide text-gray-500">{{ $grupo }}</h4>
                <span class="text-xs text-gray-400">{{ $info['texto'] }}</span>
            </div>
            <div class="grid grid-cols-1 gap-3 md:grid-cols-2">
                @foreach ($delGrupo as $p)
                    @php $pid = \Illuminate\Support\Js::from($p['id']); @endphp
                    <div class="rounded-xl border-2 p-4 transition duration-500"
                         :class="[
                             $store.rebajos.rebajosDe({{ $pid }}).length ? 'border-brand-300 bg-brand-50/40 dark:border-brand-500/40 dark:bg-brand-500/5' : 'border-gray-200 dark:border-gray-800',
                             $store.rebajos.cambiado === {{ $pid }} ? 'ring-4 ring-brand-500/20' : ''
                         ]">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="font-semibold text-gray-800 dark:text-white/90">{{ $p['id'] }}</span>
                                    <x-etiqueta catalogo="etapa" :valor="$p['etapa']" />
                                    @if ($prestamoAprobado && $prestamoAprobado['id'] === $p['id'])
                                        <span class="rounded-full bg-brand-500 px-2 py-0.5 text-xs font-medium text-white">1.º aprobado</span>
                                    @endif
                                </div>
                                <p class="mt-0.5 text-xs text-gray-500">{{ $p['banco'] }} · {{ $p['fecha'] }}</p>
                            </div>
                        </div>

                        <div class="mt-3 divide-y divide-gray-200 text-sm dark:divide-gray-800">
                            <div class="flex justify-between py-1.5">
                                <span class="text-gray-600 dark:text-gray-400">{{ $p['etapa'] === 'Aprobado' ? 'Monto aprobado' : 'Monto' }}</span>
                                <x-dinero :monto="$p['monto']" class="font-medium" />
                            </div>
                            <template x-for="r in $store.rebajos.rebajosDe({{ $pid }})" :key="r.id">
                                <div class="flex justify-between py-1.5">
                                    <span x-text="'− ' + r.acreedor"></span>
                                    <span class="font-medium text-red-600" x-text="'− ' + $store.rebajos.colones(r.monto)"></span>
                                </div>
                            </template>
                            <div x-show="!$store.rebajos.rebajosDe({{ $pid }}).length" class="py-1.5 text-gray-400">Sin rebajos</div>
                        </div>

                        <div x-show="$store.rebajos.rebajosDe({{ $pid }}).length" class="mt-1 flex justify-between border-t-2 border-gray-800 pt-2 font-bold dark:border-gray-300">
                            <span>Le queda al cliente</span>
                            @if ($p['monto'])
                                <span :class="$store.rebajos.quedaDe({{ $pid }}) < 0 ? 'text-red-600' : 'text-green-600'"
                                      x-text="$store.rebajos.colones($store.rebajos.quedaDe({{ $pid }}))"></span>
                            @else
                                <span class="text-sm font-medium text-gray-500">Falta el monto</span>
                            @endif
                        </div>
                        <p x-show="$store.rebajos.quedaDe({{ $pid }}) < 0" x-cloak class="mt-2 text-xs font-medium text-amber-600">⚠️ Los rebajos superan el monto.</p>
                        @if ($p['etapa'] === 'No aprobado')
                            <p x-show="$store.rebajos.rebajosDe({{ $pid }}).length" x-cloak class="mt-2 text-xs font-medium text-red-600">⚠️ Este préstamo no se aprobó: pase el rebajo a otro.</p>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    @endforeach
</div>
