<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'ISAIA') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- CDN de Chart.js (Vital para las gráficas de GAD-7 y PHQ-9) 
        <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>-->

        <!-- Scripts de Tailwind y Laravel -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100">
            
            <!-- Barra de navegación superior de Breeze -->
            @include('layouts.navigation')

            <!-- Encabezado de página  -->
            @isset($header)
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Contenido Principal -->
            <main>
                <!-- 1. Renderiza vistas de Breeze si existen -->
                @if(isset($slot))
                    {{ $slot }}
                @endif

                <!-- 2. Renderiza nuestro Dashboard personalizado -->
                @yield('contenido')
            </main>
        </div>
    </body>
</html>