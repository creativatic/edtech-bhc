@extends('layouts.admin')

@section('title', 'Asignar usuarios')

@section('content')
<div class="bg-white p-6 rounded shadow">
    <div class="mb-6">
        <h2 class="text-xl font-bold mb-1">
            Asignar usuarios al curso
        </h2>
        <p class="text-gray-600">
            Curso: <span class="font-semibold">{{ $course->title }}</span>
        </p>
    </div>

    @if(session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-700 rounded">
            {{ session('success') }}
        </div>
    @endif

    <form method="POST"
          action="{{ route('admin.courses.assign-users', $course) }}">
        @csrf

        <div class="border rounded">
            <table class="w-full table-auto">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="p-2 text-left">Asignar</th>
                        <th class="p-2 text-left">Nombre</th>
                        <th class="p-2 text-left">Email</th>
                        <th class="p-2 text-left">Rol</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($users as $user)
                        <tr class="border-t">
                            <td class="p-2">
                                <input type="checkbox"
                                       name="users[]"
                                       value="{{ $user->id }}"
                                       class="rounded"
                                       {{ in_array($user->id, $assigned) ? 'checked' : '' }}>
                            </td>

                            <td class="p-2">
                                {{ $user->name }}
                            </td>

                            <td class="p-2">
                                {{ $user->email }}
                            </td>

                            <td class="p-2">
                                {{ $user->roles->pluck('name')->join(', ') }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="flex justify-between mt-6">
            <a href="{{ route('admin.courses.index') }}"
               class="text-gray-600 hover:underline">
                ← Volver a cursos
            </a>

            <button type="submit"
                    class="bg-blue-600 text-white px-6 py-2 rounded">
                Guardar asignación
            </button>
        </div>
    </form>
</div>
@endsection
