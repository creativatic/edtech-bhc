@extends('layouts.admin')

@section('title', 'Editar curso')

@section('content')
<div class="bg-white p-6 rounded shadow">
    <div class="mb-6">
        <h2 class="text-xl font-bold">Editar curso</h2>
        <p class="text-gray-600">
            Modifica la información del curso
        </p>
    </div>

    @if ($errors->any())
        <div class="mb-4 p-3 bg-red-100 text-red-700 rounded">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST"
          action="{{ route('admin.courses.update', $course) }}"
          class="space-y-5">
        @csrf
        @method('PUT')

        {{-- Título --}}
        <div>
            <label class="block font-semibold mb-1">
                Título del curso
            </label>
            <input type="text"
                   name="title"
                   value="{{ old('title', $course->title) }}"
                   class="w-full border rounded px-3 py-2"
                   required>
        </div>

        {{-- Descripción --}}
        <div>
            <label class="block font-semibold mb-1">
                Descripción
            </label>
            <textarea name="description"
                      rows="4"
                      class="w-full border rounded px-3 py-2"
                      required>{{ old('description', $course->description) }}</textarea>
        </div>

        {{-- Thumbnail --}}
        <div>
            <label class="block font-semibold mb-1">
                Thumbnail (URL)
            </label>
            <input type="text"
                   name="thumbnail"
                   value="{{ old('thumbnail', $course->thumbnail) }}"
                   class="w-full border rounded px-3 py-2">
        </div>

        {{-- Estado --}}
        <div class="flex items-center space-x-2">
            <input type="checkbox"
                   name="is_active"
                   value="1"
                   id="is_active"
                   {{ old('is_active', $course->is_active) ? 'checked' : '' }}>
            <label for="is_active" class="font-semibold">
                Curso activo
            </label>
        </div>

        {{-- Acciones --}}
        <div class="flex justify-between pt-4">
            <a href="{{ route('admin.courses.index') }}"
               class="text-gray-600 hover:underline">
                ← Volver a cursos
            </a>

            <button type="submit"
                    class="bg-blue-600 text-white px-6 py-2 rounded">
                Actualizar curso
            </button>
        </div>
    </form>
</div>
@endsection