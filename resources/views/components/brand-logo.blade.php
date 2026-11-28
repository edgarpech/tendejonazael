{{--
    Logo de la marca.
    layout: horizontal | vertical | isotipo
    theme:  auto (cambia con el modo claro/oscuro) | dark (siempre la versión para fondos oscuros)
--}}
@props(['layout' => 'horizontal', 'theme' => 'auto', 'alt' => 'Tendejón Azael'])

@php
    [$file, $width, $height] = [
        'horizontal' => ['logo-horizontal', 500, 138],
        'vertical' => ['logo-vertical', 359, 198],
        'isotipo' => ['isotipo', 196, 217],
    ][$layout];
@endphp

@if($theme === 'auto')
    <img src="{{ asset("images/brand/{$file}.svg") }}" alt="{{ $alt }}" width="{{ $width }}" height="{{ $height }}" {{ $attributes->class('dark:hidden') }}>
    <img src="{{ asset("images/brand/{$file}-dark.svg") }}" alt="{{ $alt }}" width="{{ $width }}" height="{{ $height }}" {{ $attributes->class('hidden dark:block') }}>
@else
    <img src="{{ asset("images/brand/{$file}-dark.svg") }}" alt="{{ $alt }}" width="{{ $width }}" height="{{ $height }}" {{ $attributes }}>
@endif
