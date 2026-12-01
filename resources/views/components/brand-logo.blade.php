{{--
    Logo de la marca.
    layout:  horizontal | vertical | isotipo | texto (isotipo + nombre escrito)
    theme:   auto (cambia con el modo claro/oscuro) | dark (siempre la versión para fondos oscuros)
    compact: solo en layout "texto", oculta el nombre en pantallas pequeñas
--}}
@props(['layout' => 'horizontal', 'theme' => 'auto', 'alt' => 'Tendejón Azael', 'compact' => false])

@if($layout === 'texto')
    {{-- "notranslate" evita que el traductor cambie el nombre del negocio --}}
    <span translate="no" {{ $attributes->class('notranslate flex items-center') }}>
        <x-brand-logo layout="isotipo" :theme="$theme" :alt="$compact ? $alt : ''" class="h-8 w-auto" />
        <span @class([
            'ml-2 text-base sm:text-lg font-bold whitespace-nowrap',
            'text-gray-900 dark:text-white' => $theme === 'auto',
            'text-white' => $theme === 'dark',
            'hidden sm:block' => $compact,
        ])>Tendejón <span @class([
            'text-brand-600 dark:text-brand-400' => $theme === 'auto',
            'text-brand-400' => $theme === 'dark',
        ])>AZAEL</span></span>
    </span>
@else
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
@endif
