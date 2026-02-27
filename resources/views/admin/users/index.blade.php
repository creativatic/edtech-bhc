@extends('layouts.admin')

@section('title', 'Usuarios')

@section('content')
<div class="bg-white p-6 rounded shadow">
    <div class="flex justify-between mb-4">
        <h2 class="text-xl font-bold">Usuarios</h2>
        <a href="{{ route('admin.users.create') }}"
           class="bg-blue-600 text-white px-4 py-2 rounded">
            + Nuevo Usuario
        </a>
    </div>

    <table class="w-full table-auto border">
        <thead class="bg-gray-100">
            <tr>
                <th class="p-2">Nombre</th>
                <th class="p-2">Email</th>
                <th class="p-2">Rol</th>
                <th class="p-2">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
                <tr class="border-t">
                    <td class="p-2">{{ $user->name }}</td>
                    <td class="p-2">{{ $user->email }}</td>
                    <td class="p-2">
                        {{ $user->roles->pluck('name')->join(', ') }}
                    </td>
                    <td class="p-2 space-x-2">
                        <a href="{{ route('admin.users.edit', $user) }}" class="text-blue-600">Editar</a>
                        <form action="{{ route('admin.users.destroy', $user) }}"
                              method="POST" class="inline">
                            @csrf @method('DELETE')
                            <button class="text-red-600"
                                onclick="return confirm('¿Eliminar usuario?')">
                                Eliminar
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="mt-4">
        {{ $users->links() }}
    </div>
</div>
@endsection
