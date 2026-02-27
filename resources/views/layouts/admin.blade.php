<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Panel Administrativo')</title>

    <!-- Breeze / Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100">

<div class="min-h-screen flex">

    <!-- SIDEBAR -->
    <aside class="w-64 bg-gray-900 text-white">
        <div class="p-6 text-xl font-bold border-b border-gray-700">
            BHC E-Learning
        </div>

        <nav class="mt-6 space-y-2">
            <a href="{{ route('admin.dashboard') }}"
               class="block px-6 py-2 hover:bg-gray-800">
                📊 Dashboard
            </a>

            <a href="{{ route('admin.users.index') }}"
               class="block px-6 py-2 hover:bg-gray-800">
                👥 Usuarios
            </a>

            <a href="{{ route('admin.courses.index') }}"
               class="block px-6 py-2 hover:bg-gray-800">
                📚 Cursos
            </a>
        </nav>
    </aside>

    <!-- CONTENIDO -->
    <main class="flex-1">
        <!-- TOPBAR -->
        <header class="bg-white shadow px-6 py-4 flex justify-between">
            <div class="font-semibold text-gray-700">
                @yield('title')
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="text-red-600 hover:underline">
                    Cerrar sesión
                </button>
            </form>
        </header>

        <section class="p-6">
            @yield('content')
        </section>
    </main>

</div>

</body>
</html>