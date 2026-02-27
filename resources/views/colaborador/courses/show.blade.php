@extends('layouts.app')

@section('title', $course->title)

@section('content')
<div class="container mx-auto px-4 py-6">
    
    {{-- Breadcrumb --}}
    <nav class="mb-6 text-sm">
        <ol class="flex items-center space-x-2">
            <li>
                <a href="{{ route('colaborador.courses.index') }}" class="text-blue-600 hover:text-blue-800">
                    Mis Cursos
                </a>
            </li>
            <li class="text-gray-500">/</li>
            <li class="text-gray-700 uppercase">{{ $course->title }}</li>
        </ol>
    </nav>

    {{-- 🔥 DEBUG: Descomentar para ver qué datos llegan --}}
    {{-- 
    <div class="bg-yellow-100 border border-yellow-400 p-4 mb-4">
        <strong>DEBUG:</strong><br>
        Secciones: {{ $course->sections->count() }}<br>
        @if($course->sections->count() > 0)
            Videos en primera sección: {{ $course->sections->first()->videos->count() }}<br>
        @endif
        Progreso: {{ $progress }}%<br>
        Completado: {{ $isCompleted ? 'Sí' : 'No' }}
    </div>
    --}}

    {{-- ENCABEZADO DEL CURSO --}}
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <h1 class="text-3xl font-bold text-gray-800 mb-2">{{ $course->title }}</h1>
        <p class="text-gray-600 mb-4">{{ $course->description }}</p>
        
        {{-- Estadísticas del curso --}}
        <div class="grid md:grid-cols-3 gap-4">
            <div class="bg-blue-50 rounded p-4">
                <div class="text-2xl font-bold text-blue-600">{{ round($progress) }}%</div>
                <div class="text-sm text-gray-600">Progreso</div>
            </div>
            <div class="bg-green-50 rounded p-4">
                @php
                    $totalVideos = $course->sections->sum(function($s) { 
                        return $s->videos->count(); 
                    });
                    $completedVideos = $course->sections->sum(function($s) { 
                        return $s->videos->where('is_completed', true)->count(); 
                    });
                @endphp
                <div class="text-2xl font-bold text-green-600">
                    {{ $completedVideos }}/{{ $totalVideos }}
                </div>
                <div class="text-sm text-gray-600">Videos completados</div>
            </div>
            <div class="bg-yellow-50 rounded p-4">
                <div class="text-2xl font-bold text-yellow-600">
                    {{ gmdate("H:i", $course->total_duration) }}
                </div>
                <div class="text-sm text-gray-600">Duración total</div>
            </div>
        </div>
    </div>

    {{-- VERIFICAR SI HAY SECCIONES --}}
    @if($course->sections->isEmpty())
        <div class="bg-yellow-50 border-l-4 border-yellow-400 p-6 rounded">
            <div class="flex">
                <div class="flex-shrink-0 text-2xl">⚠️</div>
                <div class="ml-4">
                    <h3 class="text-lg font-bold text-yellow-800 mb-2">
                        Curso sin contenido
                    </h3>
                    <p class="text-yellow-700">
                        Este curso aún no tiene secciones ni videos disponibles. 
                        Por favor contacta con el administrador.
                    </p>
                </div>
            </div>
        </div>
    @else
        {{-- SECCIONES Y VIDEOS --}}
        <div class="space-y-4">
            @foreach ($course->sections as $section)
                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    
                    {{-- Encabezado de sección --}}
                    <div class="bg-gray-100 px-6 py-4 border-b">
                        <div class="flex justify-between items-center">
                            <div>
                                <h2 class="text-lg font-semibold">
                                    {{ $section->order }}. {{ $section->title }}
                                </h2>
                                <p class="text-sm text-gray-600">
                                    {{ $section->videos->count() }} videos
                                    @if($section->videos->count() > 0)
                                        • {{ gmdate("i:s", $section->videos->sum('duration')) }} min
                                    @endif
                                </p>
                            </div>
                            <div>
                                @php
                                    $completedInSection = $section->videos->where('is_completed', true)->count();
                                    $totalInSection = $section->videos->count();
                                    $sectionProgress = $totalInSection > 0 ? ($completedInSection / $totalInSection) * 100 : 0;
                                @endphp
                                <span class="text-sm font-medium {{ $sectionProgress >= 100 ? 'text-green-600' : 'text-blue-600' }}">
                                    {{ round($sectionProgress) }}% completado
                                </span>
                            </div>
                        </div>
                    </div>

                    {{-- Lista de videos --}}
                    @if($section->videos->isEmpty())
                        <div class="px-6 py-8 text-center text-gray-500">
                            <p>Esta sección aún no tiene videos.</p>
                        </div>
                    @else
                        <div class="divide-y">
                            @foreach ($section->videos as $video)
                                <div class="px-6 py-4 hover:bg-gray-50 transition">
                                    <div class="flex items-center justify-between">
                                        
                                        {{-- INFO VIDEO --}}
                                        <div class="flex items-center flex-1">
                                            
                                            {{-- Icono de estado --}}
                                            <div class="mr-4 text-2xl">
                                                @if($video->is_completed)
                                                    <span class="text-green-600">✓</span>
                                                @elseif($video->is_locked)
                                                    <span class="text-gray-400">🔒</span>
                                                @elseif($video->progress > 0)
                                                    <span class="text-blue-600">▶</span>
                                                @else
                                                    <span class="text-gray-400">○</span>
                                                @endif
                                            </div>

                                            <div class="flex-1">
                                                <p class="font-medium text-gray-800">
                                                    {{ $video->title }}
                                                </p>
                                                <div class="flex items-center gap-4 text-sm text-gray-600 mt-1">
                                                    <span>⏱️ {{ gmdate("i:s", $video->duration) }}</span>
                                                    
                                                    @if($video->progress > 0 && !$video->is_completed)
                                                        <span class="text-blue-600 font-medium">
                                                            {{ $video->progress }}% visto
                                                        </span>
                                                    @endif

                                                    @if($video->is_completed)
                                                        <span class="text-green-600 font-medium">
                                                            ✓ Completado
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>

                                        {{-- BOTÓN DE ACCIÓN --}}
                                        <div>
                                            @if ($video->is_locked)
                                                <button disabled 
                                                        class="bg-gray-300 text-gray-500 px-5 py-2.5 rounded cursor-not-allowed text-sm flex items-center gap-2">
                                                    <span>🔒</span>
                                                    <span>Bloqueado</span>
                                                </button>
                                            @else
                                                <a href="{{ route('colaborador.videos.show', $video) }}"
                                                   class="bg-blue-600 text-white px-5 py-2.5 rounded hover:bg-blue-700 transition text-sm inline-flex items-center gap-2">
                                                    @if ($video->is_completed)
                                                        <span>👁️</span>
                                                        <span>Ver nuevamente</span>
                                                    @elseif($video->progress > 0)
                                                        <span>▶️</span>
                                                        <span>Continuar</span>
                                                    @else
                                                        <span>▶️</span>
                                                        <span>Ver video</span>
                                                    @endif
                                                </a>
                                            @endif
                                        </div>

                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            @endforeach
        </div>

        {{-- INFORMACIÓN SOBRE EVALUACIÓN --}}
        @if($isCompleted)
            <div class="mt-6 bg-green-50 border-l-4 border-green-500 p-6 rounded">
                <div class="flex items-start">
                    <div class="flex-shrink-0 text-3xl">✓</div>
                    <div class="ml-4 flex-1">
                        <h3 class="text-lg font-bold text-green-800 mb-2">
                            ¡Curso completado!
                        </h3>
                        <p class="text-green-700 mb-4">
                            Has completado todos los videos. Ya puedes rendir la evaluación final.
                        </p>
                        <a href="{{ route('colaborador.evaluations.show', $course) }}" 
                           class="inline-block bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700 transition font-medium">
                            Ir a la Evaluación Final
                        </a>
                    </div>
                </div>
            </div>
        @else
            <div class="mt-6 bg-yellow-50 border-l-4 border-yellow-400 p-6 rounded">
                <div class="flex">
                    <div class="flex-shrink-0 text-2xl">⚠️</div>
                    <div class="ml-4">
                        <h3 class="text-sm font-bold text-yellow-800 mb-1">
                            Evaluación bloqueada
                        </h3>
                        <p class="text-sm text-yellow-700">
                            Debes completar el 100% del curso para acceder a la evaluación final.
                            Actualmente has completado el <strong>{{ round($progress) }}%</strong>.
                        </p>
                    </div>
                </div>
            </div>
        @endif
    @endif

</div>
@endsection