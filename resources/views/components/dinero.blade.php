{{--
    Muestra un monto en colones: <x-dinero :monto="300000" />  →  ₡300 000
    Si el monto viene vacío muestra un guion.
--}}
@props(['monto' => null])
@if ($monto === null || $monto === '')
<span class="text-gray-400">—</span>
@else
<span {{ $attributes }}>₡{{ number_format((float) $monto, 0, ',', ' ') }}</span>
@endif
