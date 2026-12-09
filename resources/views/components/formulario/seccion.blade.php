{{--
    Título que separa grupos de campos dentro de un formulario.
    Uso: <x-formulario.seccion titulo="1. Datos personales" />
--}}
@props(['titulo'])
<h4 {{ $attributes->merge(['class' => 'border-t border-gray-100 pt-4 text-xs font-semibold uppercase tracking-wide text-brand-500 first:border-t-0 first:pt-0 dark:border-gray-800']) }}>{{ $titulo }}</h4>
