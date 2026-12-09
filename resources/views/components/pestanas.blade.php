{{--
    Menú de pestañas. Va dentro de x-data="pestanas('primera')".
    Uso:
      <x-pestanas :pestanas="['datos' => 'Datos', 'rebajos' => ['texto' => 'Rebajos', 'contador' => 2]]" />
      <div x-show="actual === 'datos'">…</div>
--}}
@props(['pestanas' => []])
<div {{ $attributes->merge(['class' => 'mb-5 flex gap-1 overflow-x-auto border-b border-gray-200 dark:border-gray-800']) }}>
    @foreach ($pestanas as $clave => $pestana)
        @php $pestana = is_array($pestana) ? $pestana : ['texto' => $pestana]; @endphp
        <button type="button" @click="ir('{{ $clave }}')"
            :class="actual === '{{ $clave }}' ? 'border-brand-500 text-brand-600 dark:text-brand-400' : 'border-transparent text-gray-500 hover:text-gray-700 dark:text-gray-400'"
            class="-mb-px inline-flex items-center gap-2 whitespace-nowrap border-b-2 px-3 py-2.5 text-sm font-medium transition-colors">
            {{ $pestana['texto'] }}
            @if (! empty($pestana['contador']))
                <span class="inline-flex min-w-5 items-center justify-center rounded-full bg-red-500 px-1.5 text-[10px] font-bold text-white">{{ $pestana['contador'] }}</span>
            @endif
        </button>
    @endforeach
</div>
