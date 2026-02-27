@extends('layouts.app')

@section('title', $video->title)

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
            <li>
                <a href="{{ route('colaborador.courses.show', $video->section->course) }}" 
                   class="text-blue-600 hover:text-blue-800">
                    {{ $video->section->course->title }}
                </a>
            </li>
            <li class="text-gray-500">/</li>
            <li class="text-gray-700">{{ $video->title }}</li>
        </ol>
    </nav>

    <div class="grid lg:grid-cols-3 gap-6">
        
        {{-- REPRODUCTOR DE VIDEO --}}
        <div class="lg:col-span-2">
            <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                
                {{-- Contenedor del video --}}
                <div class="relative bg-black aspect-video">
                    
                    {{-- IFRAME DE YOUTUBE --}}
                    <div class="relative w-full aspect-video bg-black">
                        @if($video->video_provider === 'vimeo')
                            <iframe
                                id="vimeo-player"
                                class="absolute inset-0 w-full h-full"
                                src="https://player.vimeo.com/video/{{ $video->video_id }}"
                                frameborder="0"
                                allow="autoplay; fullscreen; picture-in-picture"
                                allowfullscreen>
                            </iframe>
                        @endif
                    </div>

                    {{-- Overlay de bloqueo --}}
                    <div id="video-blocker" class="hidden absolute inset-0 bg-black bg-opacity-90 flex items-center justify-center z-10">
                        <div class="text-white text-center p-8">
                            <div class="text-6xl mb-4">🔒</div>
                            <h3 class="text-2xl font-bold mb-2">Video Bloqueado</h3>
                            <p class="text-lg">No puedes adelantar el video.</p>
                            <p class="text-sm mt-2 text-gray-300">Debes ver al menos el 95% del contenido.</p>
                        </div>
                    </div>
                </div>

                {{-- Información del video --}}
                <div class="p-6">
                    <h1 class="text-2xl font-bold text-gray-800 mb-2">{{ $video->title }}</h1>
                    <p class="text-gray-600 mb-4">{{ $video->description }}</p>

                    {{-- Barra de progreso --}}
                    <div class="bg-gray-100 rounded-lg p-4 mb-4">
                        <div class="flex justify-between items-center mb-2">
                            <span class="text-sm font-medium text-gray-700">Progreso de visualización</span>
                            <span id="progress-text" class="text-sm font-bold text-blue-600">
                                {{ $progress ? round(($progress->segundos_vistos / $video->duration) * 100) : 0 }}%
                            </span>
                        </div>
                        <div class="w-full bg-gray-300 rounded-full h-3 overflow-hidden">
                            <div 
                                id="progress-bar" 
                                class="bg-blue-600 h-3 rounded-full transition-all duration-300" 
                                style="width: {{ $progress ? round(($progress->segundos_vistos / $video->duration) * 100) : 0 }}%"
                            ></div>
                        </div>
                        <div class="flex justify-between text-xs text-gray-600 mt-1">
                            <span id="current-time">
                                {{ $progress ? gmdate("i:s", $progress->segundos_vistos) : '0:00' }}
                            </span>
                            <span>{{ gmdate("i:s", $video->duration) }}</span>
                        </div>
                    </div>

                    {{-- Mensaje de completado --}}
                    @if($progress && $progress->completado)
                        <div class="bg-green-50 border-l-4 border-green-500 p-4 mb-4">
                            <div class="flex">
                                <div class="flex-shrink-0">✓</div>
                                <div class="ml-3">
                                    <p class="text-sm text-green-700">
                                        <strong>¡Video completado!</strong> Has visto el 95% del contenido.
                                    </p>
                                </div>
                            </div>
                        </div>
                    @else
                        <div id="completion-alert" class="hidden bg-green-50 border-l-4 border-green-500 p-4 mb-4">
                            <div class="flex">
                                <div class="flex-shrink-0">✓</div>
                                <div class="ml-3">
                                    <p class="text-sm text-green-700">
                                        <strong>¡Video completado!</strong> Has visto el 95% del contenido.
                                    </p>
                                </div>
                            </div>
                        </div>
                    @endif

                    {{-- Botones de navegación --}}
                    <div class="flex gap-3">
                        <a 
                            href="{{ route('colaborador.courses.show', $video->section->course) }}" 
                            class="flex-1 bg-gray-200 text-gray-800 py-3 px-4 rounded-lg hover:bg-gray-300 font-medium text-center transition"
                        >
                            ← Volver al curso
                        </a>

                        @php
                            // Encontrar el siguiente video
                            $nextVideo = App\Models\Video::where('section_id', $video->section_id)
                                ->where('order', '>', $video->order)
                                ->orderBy('order')
                                ->first();
                            
                            if (!$nextVideo) {
                                $nextSection = App\Models\Section::where('course_id', $video->section->course_id)
                                    ->where('order', '>', $video->section->order)
                                    ->orderBy('order')
                                    ->first();
                                
                                if ($nextSection) {
                                    $nextVideo = $nextSection->videos()->orderBy('order')->first();
                                }
                            }

                            $canAccessNext = $progress && $progress->completado;
                        @endphp

                        @if($nextVideo)
                            <a
                                id="next-video-btn"
                                href="{{ $canAccessNext ? route('colaborador.videos.show', $nextVideo) : '#' }}"
                                class="flex-1 py-3 px-4 rounded-lg font-medium text-center transition
                                    {{ $canAccessNext 
                                        ? 'bg-blue-600 text-white hover:bg-blue-700' 
                                        : 'bg-gray-300 text-gray-500 cursor-not-allowed pointer-events-none' }}">
                                Siguiente video →
                            </a>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Información importante --}}
            <div class="mt-6 bg-blue-50 border-l-4 border-blue-500 p-4">
                <div class="flex">
                    <div class="flex-shrink-0 text-2xl">ℹ️</div>
                    <div class="ml-3">
                        <h3 class="text-sm font-bold text-blue-900 mb-2">Control de visualización</h3>
                        <ul class="text-sm text-blue-700 space-y-1">
                            <li>• El progreso se guarda automáticamente cada 20 segundos</li>
                            <li>• No puedes adelantar el video, debes verlo completo</li>
                            <li>• Debes ver al menos el 95% para desbloquear el siguiente</li>
                            <li>• Si sales del video, podrás continuar desde donde lo dejaste</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        {{-- SIDEBAR - Lista de videos del curso --}}
        <div class="lg:col-span-1">
            <div class="bg-white rounded-lg shadow-lg overflow-hidden sticky top-6">
                <div class="bg-gray-800 text-white p-4">
                    <h3 class="font-bold text-lg">Contenido del Curso</h3>
                    <p class="text-sm text-gray-300">{{ $video->section->course->title }}</p>
                </div>

                <div class="max-h-[600px] overflow-y-auto">
                    @foreach($video->section->course->sections as $section)
                        <div class="border-b border-gray-200">
                            <div class="p-4 bg-gray-50 font-semibold text-sm">
                                {{ $section->order }}. {{ $section->title }}
                            </div>
                            <div class="divide-y divide-gray-100">
                                @foreach($section->videos as $courseVideo)
                                    @php
                                        $videoProgress = $courseVideo->getProgressForUser(auth()->user());
                                        $isUnlocked = $courseVideo->isUnlockedForUser(auth()->user());
                                        $isCurrentVideo = $courseVideo->id === $video->id;
                                    @endphp
                                    <a 
                                        href="{{ $isUnlocked ? route('colaborador.videos.show', $courseVideo) : '#' }}"
                                        class="block p-3 hover:bg-gray-50 transition
                                            {{ $isCurrentVideo ? 'bg-blue-50 border-l-4 border-blue-600' : '' }}
                                            {{ !$isUnlocked ? 'opacity-50 cursor-not-allowed' : '' }}"
                                        {{ !$isUnlocked ? 'onclick="return false;"' : '' }}
                                    >
                                        <div class="flex items-start">
                                            <div class="flex-shrink-0 mr-3 mt-1">
                                                @if($videoProgress && $videoProgress->completado)
                                                    <span class="text-green-600 text-lg">✓</span>
                                                @elseif($isCurrentVideo)
                                                    <span class="text-blue-600 text-lg">▶</span>
                                                @elseif(!$isUnlocked)
                                                    <span class="text-gray-400 text-lg">🔒</span>
                                                @else
                                                    <span class="text-gray-400 text-lg">○</span>
                                                @endif
                                            </div>
                                            <div class="flex-1 min-w-0">
                                                <p class="text-sm font-medium text-gray-900 truncate">
                                                    {{ $courseVideo->title }}
                                                </p>
                                                <p class="text-xs text-gray-500">
                                                    {{ gmdate("i:s", $courseVideo->duration) }}
                                                    @if($videoProgress && !$videoProgress->completado)
                                                        • {{ round(($videoProgress->segundos_vistos / $courseVideo->duration) * 100) }}%
                                                    @endif
                                                </p>
                                            </div>
                                        </div>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

    </div>
</div>

@push('scripts')
<script src="https://player.vimeo.com/api/player.js"></script>

<script>
    const iframe = document.getElementById('vimeo-player');
    const player = new Vimeo.Player(iframe);

    let maxPositionReached = {{ $progress->segundos_vistos ?? 0 }};
    let lastSavedTime = maxPositionReached;
    const duration = {{ $video->duration }};
    const videoId = {{ $video->id }};

    function saveCompletion() {
        fetch(`/videos/${videoId}/complete`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json'
            }
        });
    }


    player.on('loaded', function () {
        if (maxPositionReached > 0) {
            player.setCurrentTime(maxPositionReached);
        }
    });

    player.on('timeupdate', function (data) {
        const currentTime = Math.floor(data.seconds);
        const percent = Math.floor((currentTime / duration) * 100);

        // 🚫 BLOQUEAR ADELANTO
        if (currentTime > maxPositionReached + 2) {
            player.setCurrentTime(maxPositionReached);
            document.getElementById('video-blocker').classList.remove('hidden');
            return;
        } else {
            document.getElementById('video-blocker').classList.add('hidden');
        }

        // Avance permitido
        if (currentTime > maxPositionReached) {
            maxPositionReached = currentTime;
        }

        // UI
        document.getElementById('progress-bar').style.width = percent + '%';
        document.getElementById('progress-text').textContent = percent + '%';
        document.getElementById('current-time').textContent = formatTime(currentTime);

        // Guardar cada 20s
        if (currentTime - lastSavedTime >= 20) {
            saveProgress(currentTime);
            lastSavedTime = currentTime;
        }
        
        let completedSent = false;

        if (percent >= 95 && !completedSent) {
            completedSent = true;
            markAsCompleted();
        }

    });

    function saveProgress(seconds) {
        fetch(`/videos/${videoId}/progress`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                seconds: seconds,
                position: seconds
            })
        });
    }

    function markAsCompleted() {
        fetch(`/colaborador/videos/${videoId}/complete`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        });

        document.getElementById('completion-alert')?.classList.remove('hidden');

        const nextBtn = document.getElementById('next-video-btn');
        if (nextBtn) {
            nextBtn.classList.remove(
                'pointer-events-none',
                'bg-gray-300',
                'text-gray-500'
            );
            nextBtn.classList.add(
                'bg-blue-600',
                'text-white',
                'hover:bg-blue-700'
            );

            // ✅ REDIRECCIÓN REAL
            const url = nextBtn.dataset.href;
            if (url) {
                window.location.href = url;
            }
        }
    }

    function formatTime(sec) {
        const m = Math.floor(sec / 60);
        const s = sec % 60;
        return `${m}:${s.toString().padStart(2,'0')}`;
    }

</script>
@endpush
