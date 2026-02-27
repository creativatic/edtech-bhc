@extends('layouts.app')

@section('title', 'Evaluación - ' . $course->title)

@section('content')
<div class="container mx-auto px-4 py-8 max-w-4xl">
    <div class="bg-white rounded-lg shadow-lg p-8">
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-800 mb-2">Evaluación Final</h1>
            <p class="text-gray-600">{{ $course->title }}</p>
        </div>

        <!-- Progress -->
        <div class="bg-gray-100 rounded-lg p-4 mb-8">
            <div class="flex justify-between text-sm mb-2">
                <span class="font-medium text-gray-700">Progreso</span>
                <span id="evaluation-progress-text">0 de {{ count($questions) }} preguntas respondidas</span>
            </div>
            <div class="w-full bg-gray-300 rounded-full h-2">
                <div id="evaluation-progress-bar" class="bg-blue-600 h-2 rounded-full transition-all" style="width: 0%"></div>
            </div>
        </div>

        <form id="evaluation-form" method="POST" action="{{ route('colaborador.evaluations.submit', $course) }}">
            @csrf

            @foreach($questions as $index => $question)
                <div class="mb-8 pb-8 border-b border-gray-200 last:border-b-0">
                    <div class="flex items-start mb-4">
                        <span class="flex-shrink-0 w-8 h-8 bg-blue-600 text-white rounded-full flex items-center justify-center font-bold mr-3">
                            {{ $index + 1 }}
                        </span>
                        <div class="flex-1">
                            <p class="text-lg font-medium text-gray-800">{{ $question->question }}</p>
                        </div>
                    </div>

                    <div class="ml-11 space-y-3">
                        @foreach($question->options as $optionIndex => $option)
                            <label class="flex items-center p-4 border-2 border-gray-200 rounded-lg hover:border-blue-500 hover:bg-blue-50 cursor-pointer transition">
                                <input 
                                    type="radio"
                                    data-question-id="{{ $question->id }}"
                                    name="answers[{{ $question->id }}]"
                                    value="{{ $optionIndex }}"
                                >
                                <span class="ml-3 text-gray-700">{{ $option }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
            @endforeach

            <div class="flex gap-4 pt-6">
                <button 
                    type="button"
                    onclick="window.history.back()"
                    class="flex-1 bg-gray-200 text-gray-800 py-3 px-6 rounded-lg hover:bg-gray-300 font-medium transition"
                >
                    Cancelar
                </button>
                <button 
                    id="submit-evaluation"
                    type="button"
                    class="flex-1 bg-blue-600 text-white py-3 px-6 rounded-lg"
                    disabled
                >
                    Enviar Evaluación
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script src="{{ asset('evaluation.js') }}"></script>

<script>
    const evaluationController = new EvaluationController(
        {{ $existingEvaluation->id }},
        {{ $course->id }},
        @json($questions),
        "{{ route('colaborador.evaluations.submit', $course) }}"
    );
</script>
@endpush

@endsection