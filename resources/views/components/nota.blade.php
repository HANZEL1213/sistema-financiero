{{--
    Recuadro informativo. Colores: azul (info), ambar (aviso), verde (éxito), rojo (peligro).
    Uso: <x-nota color="azul"><b>Ojo:</b> texto…</x-nota>
--}}
@props(['color' => 'azul'])
<div {{ $attributes->merge(['class' => 'rounded-xl border px-4 py-3 text-sm leading-relaxed ' . config("sistema.paleta.$color.suave") . ' ' . config("sistema.paleta.$color.borde")]) }}>
    {{ $slot }}
</div>
