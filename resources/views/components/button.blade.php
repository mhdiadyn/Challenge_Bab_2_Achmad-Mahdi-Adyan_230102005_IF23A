@props([
    'variant' => 'primary',
    'ukuran'  => '',
    'href'    => null,
    'icon'    => null,
    'block'   => false,
    'type'    => 'button',
])

@php
    $variantMap = [
        'primary'   => 'btn-primary',
        'secondary' => 'btn-secondary',
        'outline'   => 'btn-outline-primary',
        'success'   => 'btn-success',
        'danger'    => 'btn-danger',
        'warning'   => 'btn-warning',
        'light'     => 'btn-light',
        'dark'      => 'btn-dark',
    ];

    $kelas  = 'btn ' . ($variantMap[$variant] ?? 'btn-primary');
    $kelas .= $ukuran ? " btn-{$ukuran}" : '';
    $kelas .= $block  ? ' w-100' : '';
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $kelas]) }}>
        @if ($icon)<i class="bi {{ $icon }} me-1"></i>@endif
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $kelas]) }}>
        @if ($icon)<i class="bi {{ $icon }} me-1"></i>@endif
        {{ $slot }}
    </button>
@endif