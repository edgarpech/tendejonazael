@extends('layouts.app')

@section('title', 'Dashboard - Tendejón Azael')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Dashboard</h1>
        <p class="mt-2 text-gray-600 dark:text-gray-400">Bienvenido de vuelta, {{ auth()->user()->name }}</p>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6 mb-8">
        <a href="{{ route('admin.products.index') }}" class="bg-white dark:bg-gray-800 shadow-lg rounded-xl p-6 hover:shadow-xl transition-shadow">
            <div class="flex items-center">
                <div class="flex-shrink-0 bg-brand-500 rounded-lg p-3">
                    <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Productos</p>
                    <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $stats['products'] }}</p>
                    <p class="text-xs text-green-600 dark:text-green-400">{{ $stats['active_products'] }} activos</p>
                </div>
            </div>
        </a>

        <a href="{{ route('admin.categories.index') }}" class="bg-white dark:bg-gray-800 shadow-lg rounded-xl p-6 hover:shadow-xl transition-shadow">
            <div class="flex items-center">
                <div class="flex-shrink-0 bg-purple-500 rounded-lg p-3">
                    <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Categorías</p>
                    <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $stats['categories'] }}</p>
                </div>
            </div>
        </a>

        <a href="{{ route('admin.brands.index') }}" class="bg-white dark:bg-gray-800 shadow-lg rounded-xl p-6 hover:shadow-xl transition-shadow">
            <div class="flex items-center">
                <div class="flex-shrink-0 bg-green-500 rounded-lg p-3">
                    <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/></svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Marcas</p>
                    <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $stats['brands'] }}</p>
                </div>
            </div>
        </a>

        <div class="bg-white dark:bg-gray-800 shadow-lg rounded-xl p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0 bg-orange-500 rounded-lg p-3">
                    <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Usuarios</p>
                    <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $stats['users'] }}</p>
                </div>
            </div>
        </div>

        <a href="{{ route('admin.articles.index') }}" class="bg-white dark:bg-gray-800 shadow-lg rounded-xl p-6 hover:shadow-xl transition-shadow">
            <div class="flex items-center">
                <div class="flex-shrink-0 bg-brand-500 rounded-lg p-3">
                    <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Artículos</p>
                    <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $stats['articles'] }}</p>
                    <p class="text-xs text-green-600 dark:text-green-400">{{ $stats['published_articles'] }} publicados</p>
                </div>
            </div>
        </a>
    </div>

    <!-- Visitas -->
    @php
        $months = ['Ene','Feb','Mar','Abr','May','Jun','Jul','Ago','Sep','Oct','Nov','Dic'];
        $monthly = $visits['monthly'];
        $max = max(1, max($monthly));
        $yearly = $visits['yearly'];
        $yearMax = max(1, $yearly ? max($yearly) : 1);
    @endphp
    <div class="bg-white dark:bg-gray-800 shadow-lg rounded-xl p-6 mb-8">
        <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
            <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Visitas al sitio</h2>
            <form method="GET" class="flex items-center gap-2">
                <label for="year" class="text-sm text-gray-500 dark:text-gray-400">Año</label>
                <select id="year" name="year" onchange="this.form.submit()" class="text-sm rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                    @foreach($visits['years'] as $y)
                        <option value="{{ $y }}" @selected($y == $visits['selected_year'])>{{ $y }}</option>
                    @endforeach
                </select>
            </form>
        </div>

        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
            @foreach([['Hoy', $visits['today']], ['Este mes', $visits['month']], ['Este año', $visits['year']], ['Total', $visits['total']]] as [$label, $value])
                <div class="rounded-lg bg-gray-50 dark:bg-gray-700/50 p-4">
                    <p class="text-xs text-gray-500 dark:text-gray-400">{{ $label }}</p>
                    <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ number_format($value) }}</p>
                </div>
            @endforeach
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2">
                <p class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-3">Por mes · {{ $visits['selected_year'] }}</p>
                <div class="flex items-end gap-1.5 sm:gap-2 h-48" role="img" aria-label="Visitas por mes de {{ $visits['selected_year'] }}">
                    @foreach($monthly as $m => $count)
                        <div class="flex-1 flex flex-col items-center justify-end h-full min-w-0" title="{{ $months[$m-1] }}: {{ number_format($count) }} visitas">
                            <span class="text-[10px] sm:text-xs text-gray-500 dark:text-gray-400 mb-1">{{ $count ?: '' }}</span>
                            <div class="w-full rounded-t bg-brand-500 {{ $count ? '' : 'opacity-20' }}" style="height: {{ $count ? max(3, round($count / $max * 100)) : 2 }}%"></div>
                        </div>
                    @endforeach
                </div>
                <div class="flex gap-1.5 sm:gap-2 mt-2">
                    @foreach($months as $label)
                        <span class="flex-1 text-center text-[10px] sm:text-xs text-gray-500 dark:text-gray-400">{{ $label }}</span>
                    @endforeach
                </div>
            </div>

            <div>
                <p class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-3">Por año</p>
                @forelse($yearly as $y => $count)
                    <div class="mb-3">
                        <div class="flex justify-between text-sm text-gray-700 dark:text-gray-300 mb-1">
                            <span>{{ $y }}</span><span class="font-semibold">{{ number_format($count) }}</span>
                        </div>
                        <div class="h-2 rounded bg-gray-100 dark:bg-gray-700">
                            <div class="h-2 rounded bg-brand-500" style="width: {{ max(2, round($count / $yearMax * 100)) }}%"></div>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-gray-500 dark:text-gray-400">Aún no hay visitas registradas.</p>
                @endforelse

                @if($topArticles->count())
                    <p class="text-sm font-medium text-gray-700 dark:text-gray-300 mt-6 mb-2">Artículos más vistos</p>
                    <ul class="space-y-1.5">
                        @foreach($topArticles as $a)
                            <li class="flex justify-between gap-3 text-sm">
                                <span class="truncate text-gray-700 dark:text-gray-300">{{ $a->title }}</span>
                                <span class="font-semibold text-gray-900 dark:text-white flex-shrink-0">{{ number_format($a->views_total) }}</span>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>
        <p class="mt-4 text-xs text-gray-400">Solo visitas reales: no cuenta bots, usuarios con sesión iniciada ni prefetch.</p>
    </div>

    <!-- Recent Products -->
    @if($recent_products->count() > 0)
    <div class="bg-white dark:bg-gray-800 shadow-lg rounded-xl overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700 flex items-center justify-between">
            <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Productos Recientes</h2>
            <a href="{{ route('admin.products.index') }}" class="text-sm text-brand-500 dark:text-brand-400 hover:underline">Ver todos →</a>
        </div>
        <div class="divide-y divide-gray-200 dark:divide-gray-700">
            @foreach($recent_products as $product)
            <div class="flex items-center gap-4 px-6 py-4 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition">
                <img src="{{ $product->main_image_url ? \App\Support\Thumbnail::url($product->main_image_url) : asset('images/brand/avatar.svg') }}" alt="{{ $product->name }}" class="w-12 h-12 rounded-lg object-cover flex-shrink-0">
                <div class="flex-1 min-w-0">
                    <p class="font-semibold text-gray-900 dark:text-white truncate">{{ $product->name }}</p>
                    <p class="text-sm text-gray-500 dark:text-gray-400">{{ $product->category?->name ?? 'Sin categoría' }} · {{ $product->brand?->name ?? 'Sin marca' }}</p>
                </div>
                <div class="text-right flex-shrink-0">
                    <p class="font-bold text-gray-900 dark:text-white">${{ number_format($product->price, 2) }}</p>
                    @if($product->is_active)
                    <span class="text-xs text-emerald-600 dark:text-emerald-400">Activo</span>
                    @else
                    <span class="text-xs text-red-500 dark:text-red-400">Inactivo</span>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif
</div>
@endsection
