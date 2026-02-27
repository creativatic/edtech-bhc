@extends('layouts.admin')

@section('title', 'Gestión de Cursos')

@section('content')
<div class="container mx-auto px-4 py-8">

    {{-- Header --}}
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold text-gray-800">Cursos</h1>

        <a href="{{ route('admin.courses.create') }}"
           class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg font-medium transition">
            ➕ Nuevo Curso
        </a>
    </div>

    {{-- Flash message --}}
    @if(session('success'))
        <div class="mb-6 bg-green-100 border border-green-300 text-green-800 px-4 py-3 rounded">
            {{ session('success') }}
        </div>
    @endif

    {{-- Tabla --}}
    <div class="bg-white shadow rounded-lg overflow-x-auto">
        <table class="w-full table-auto border">
        <thead class="bg-gray-100">
            <tr>
                <th class="p-2 text-left">Curso</th>
                <th class="p-2 text-center">Secciones</th>
                <th class="p-2 text-center">Preguntas</th>
                <th class="p-2 text-center">Estado</th>
                <th class="p-2 text-center">Acciones</th>
            </tr>
        </thead>

        <tbody>
            @forelse($courses as $course)
                <tr class="border-t">
                    {{-- Curso --}}
                    <td class="p-2">
                        <div class="font-semibold">
                            {{ $course->title }}
                        </div>
                        <div class="text-sm text-gray-500">
                            {{ Str::limit($course->description, 80) }}
                        </div>
                    </td>

                    {{-- Secciones --}}
                    <td class="p-2 text-center">
                        {{ $course->sections_count }}
                    </td>

                    {{-- Preguntas --}}
                    <td class="p-2 text-center">
                        {{ $course->questions_count }}
                    </td>

                    {{-- Estado --}}
                    <td class="p-2 text-center">
                        @if($course->is_active)
                            <span class="text-green-600 font-semibold">Activo</span>
                        @else
                            <span class="text-red-600 font-semibold">Inactivo</span>
                        @endif
                    </td>

                    {{-- Acciones --}}
                    <td class="p-2 text-center space-x-2">
                        <a href="{{ route('admin.courses.edit', $course) }}"
                           class="text-blue-600">
                            Editar
                        </a>

                        <a href="{{ route('admin.courses.assign-users.form', $course) }}"
                           class="text-indigo-600">
                            Asignar
                        </a>

                        <form action="{{ route('admin.courses.destroy', $course) }}"
                              method="POST"
                              class="inline">
                            @csrf
                            @method('DELETE')
                            <button class="text-red-600"
                                onclick="return confirm('¿Eliminar curso?')">
                                Eliminar
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="p-4 text-center text-gray-500">
                        No hay cursos registrados
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
    </div>
</div>
@endsection
