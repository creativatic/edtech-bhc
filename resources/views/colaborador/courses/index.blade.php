@extends('layouts.app')

@section('title', 'Mis Cursos')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-8">Mis Cursos Asignados</h1>

    @if($courses->isEmpty())
        <div class="bg-white rounded-lg shadow-md p-8 text-center">
            <div class="text-6xl mb-4">📚</div>
            <h3 class="text-xl font-bold text-gray-700 mb-2">No tienes cursos asignados</h3>
            <p class="text-gray-600">Contacta a tu administrador para que te asigne cursos.</p>
        </div>
    @else
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($courses as $course)
                <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition cursor-pointer">
                    <div class="h-48 bg-gradient-to-br from-blue-500 to-blue-700 flex items-center justify-center">
                        @if($course->thumbnail)
                            <img src="{{ $course->thumbnail }}" alt="{{ $course->title }}" class="w-full h-full object-cover">
                        @else
                            <svg class="w-20 h-20 text-white" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M10.394 2.08a1 1 0 00-.788 0l-7 3a1 1 0 000 1.84L5.25 8.051a.999.999 0 01.356-.257l4-1.714a1 1 0 11.788 1.838L7.667 9.088l1.94.831a1 1 0 00.787 0l7-3a1 1 0 000-1.838l-7-3z"/>
                            </svg>
                        @endif
                    </div>

                    <div class="p-6">
                        <h3 class="text-xl font-bold text-gray-800 mb-2">{{ $course->title }}</h3>
                        <p class="text-gray-600 text-sm mb-4 line-clamp-2">{{ $course->description }}</p>

                        <!-- Progress Bar -->
                        <div class="mb-4">
                            <div class="flex justify-between text-sm mb-1">
                                <span class="text-gray-600">Progreso</span>
                                <span class="font-bold text-blue-600">{{ round($course->progress) }}%</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-blue-600 h-2 rounded-full transition-all" style="width: {{ $course->progress }}%"></div>
                            </div>
                        </div>

                        <!-- Stats -->
                        <div class="flex justify-between items-center text-sm text-gray-600 mb-4">
                            <span>⏱️ {{ gmdate("H:i", $course->total_duration) }}</span>
                            <span>📹 {{ $course->sections->sum(fn($s) => $s->videos->count()) }} videos</span>
                            <span>📝 {{ $course->questions->count() }} preguntas</span>
                        </div>

                        <a href="{{ route('colaborador.courses.show', $course) }}" 
                           class="block w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 transition text-center font-medium">
                            {{ $course->is_completed ? 'Revisar Curso' : 'Continuar Curso' }}
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection