@extends('layouts.admin')

@section('title', 'Dashboard Administrativo')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-8">Panel de Administración</h1>

    <!-- Stats Grid -->
    <div class="grid md:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center justify-between">
                <div>
                    <div class="text-gray-600 text-sm font-medium">Usuarios Totales</div>
                    <div class="text-3xl font-bold text-blue-600">{{ $stats['total_users'] }}</div>
                </div>
                <div class="text-5xl">👥</div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center justify-between">
                <div>
                    <div class="text-gray-600 text-sm font-medium">Cursos Totales</div>
                    <div class="text-3xl font-bold text-green-600">{{ $stats['total_courses'] }}</div>
                </div>
                <div class="text-5xl">📚</div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center justify-between">
                <div>
                    <div class="text-gray-600 text-sm font-medium">Cursos Activos</div>
                    <div class="text-3xl font-bold text-purple-600">{{ $stats['active_courses'] }}</div>
                </div>
                <div class="text-5xl">✅</div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center justify-between">
                <div>
                    <div class="text-gray-600 text-sm font-medium">Evaluaciones</div>
                    <div class="text-3xl font-bold text-yellow-600">{{ $stats['completed_evaluations'] }}</div>
                </div>
                <div class="text-5xl">📝</div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-xl font-bold mb-6">Acciones Rápidas</h2>
        <div class="grid md:grid-cols-3 gap-4">
            <a href="{{ route('admin.users.create') }}" 
               class="p-6 border-2 border-gray-200 rounded-lg hover:border-blue-500 hover:bg-blue-50 transition">
                <div class="text-3xl mb-2">👤</div>
                <div class="font-bold mb-1">Crear Usuario</div>
                <div class="text-sm text-gray-600">Agregar nuevo colaborador o instructor</div>
            </a>

            <a href="{{ route('admin.courses.create') }}" 
               class="p-6 border-2 border-gray-200 rounded-lg hover:border-blue-500 hover:bg-blue-50 transition">
                <div class="text-3xl mb-2">➕</div>
                <div class="font-bold mb-1">Crear Curso</div>
                <div class="text-sm text-gray-600">Agregar nuevo curso de capacitación</div>
            </a>

            <a href="{{ route('admin.courses.index') }}" 
               class="p-6 border-2 border-gray-200 rounded-lg hover:border-blue-500 hover:bg-blue-50 transition">
                <div class="text-3xl mb-2">📊</div>
                <div class="font-bold mb-1">Ver Reportes</div>
                <div class="text-sm text-gray-600">Progreso y resultados de usuarios</div>
            </a>
        </div>
    </div>
</div>
@endsection