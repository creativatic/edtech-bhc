@extends('layouts.app')

@section('title', 'Resultado de Evaluación')

@section('content')
<div class="container mx-auto px-4 py-8 max-w-4xl">
    <div class="bg-white rounded-lg shadow-lg p-8">
        <div class="text-center mb-8">
            @if($evaluation->percentage >= 70)
                <div class="text-8xl mb-4">🎉</div>
                <h1 class="text-4xl font-bold text-green-600 mb-2">¡Aprobado!</h1>
            @else
                <div class="text-8xl mb-4">📚</div>
                <h1 class="text-4xl font-bold text-red-600 mb-2">No Aprobado</h1>
            @endif
            <p class="text-xl text-gray-600">{{ $course->title }}</p>
        </div>

        <!-- Score Card -->
        <div class="grid md:grid-cols-3 gap-6 mb-8">
            <div class="bg-blue-50 rounded-lg p-6 text-center">
                <div class="text-4xl font-bold text-blue-600 mb-2">{{ $evaluation->score }}/{{ count($evaluation->question_ids) }}</div>
                <div class="text-sm text-gray-600">Respuestas Correctas</div>
            </div>

            <div class="bg-{{ $evaluation->percentage >= 70 ? 'green' : 'red' }}-50 rounded-lg p-6 text-center">
                <div class="text-4xl font-bold text-{{ $evaluation->percentage >= 70 ? 'green' : 'red' }}-600 mb-2">
                    {{ round($evaluation->percentage) }}%
                </div>
                <div class="text-sm text-gray-600">Porcentaje</div>
            </div>

            <div class="bg-purple-50 rounded-lg p-6 text-center">
                <div class="text-4xl font-bold text-purple-600 mb-2">
                    {{ $evaluation->completed_at->diffForHumans($evaluation->started_at, true) }}
                </div>
                <div class="text-sm text-gray-600">Tiempo Total</div>
            </div>
        </div>

        @if($evaluation->percentage >= 70)
            <div class="bg-green-50 border-l-4 border-green-500 p-6 mb-6">
                <p class="text-green-800">
                    <strong>¡Felicidades!</strong> Has completado exitosamente el curso "{{ $course->title }}". 
                    Tu certificado está siendo procesado.
                </p>
            </div>
        @else
            <div class="bg-red-50 border-l-4 border-red-500 p-6 mb-6">
                <p class="text-red-800">
                    <strong>Puntaje insuficiente.</strong> Necesitas al menos 70% para aprobar. 
                    Te recomendamos revisar el material del curso antes de volver a intentarlo.
                </p>
            </div>
        @endif

        <div class="flex gap-4">
            <a href="{{ route('colaborador.courses.show', $course) }}" 
               class="flex-1 bg-blue-600 text-white py-3 px-6 rounded-lg hover:bg-blue-700 font-medium text-center transition">
                Volver al Curso
            </a>
            <a href="{{ route('colaborador.courses.index') }}" 
               class="flex-1 bg-gray-200 text-gray-800 py-3 px-6 rounded-lg hover:bg-gray-300 font-medium text-center transition">
                Mis Cursos
            </a>
        </div>
    </div>
</div>
@endsection