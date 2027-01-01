{{-- Tajuk lajur boleh disusun: tekan sekali A-Z, tekan lagi Z-A. Carian dan penapis dikekalkan. --}}
@php
    $active = request('sort') === $key;
    $next = $active && request('dir') !== 'desc' ? 'desc' : 'asc';
@endphp
<a href="{{ request()->fullUrlWithQuery(['sort' => $key, 'dir' => $next, 'page' => null]) }}"
   class="text-reset text-decoration-none text-nowrap" title="Susun ikut {{ mb_strtolower($label) }}">
    {{ $label }} <i class="bi {{ $active ? (request('dir') === 'desc' ? 'bi-caret-down-fill' : 'bi-caret-up-fill') : 'bi-arrow-down-up opacity-50' }} small"></i>
</a>
