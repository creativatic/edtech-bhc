@extends('layouts.app')

@section('title', 'Evaluación - ' . $course->title)

@section('content')
<div class="container mx-auto px-4 py-8">

    <h1 class="text-2xl font-bold mb-4">
        📝 Evaluación Final
    </h1>

    <p class="text-gray-600 mb-6">
        Curso: <strong>{{ $course->title }}</strong>
    </p>

    <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 rounded mb-6">
        <p class="text-yellow-800">
            Esta evaluación solo puede rendirse cuando el curso está completado.
            Asegúrate de responder con atención.
        </p>
    </div>

    <form method="POST" action="{{ route('colaborador.evaluations.start', $course) }}">
        @csrf
        <button type="submit"
            class="bg-blue-600 text-white px-6 py-3 rounded hover:bg-blue-700">
            ▶ Iniciar Evaluación
        </button>
    </form>

</div>
@endsection