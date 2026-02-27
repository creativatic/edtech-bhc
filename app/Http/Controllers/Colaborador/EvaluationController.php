<?php

namespace App\Http\Controllers\Colaborador;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Video;
use App\Models\VideoProgress;
use App\Models\Course;
use App\Models\Evaluation;

class EvaluationController extends Controller
{
    /**
     * Mostrar el video
     */
    public function show(Course $course)
    {
        if (!$course->isCompletedByUser(auth()->user())) {
            abort(403, 'Debes completar el curso para rendir la evaluación');
        }

        return view('colaborador.evaluations.show', compact('course'));
    }

    public function take(Course $course)
    {
        if (!$course->isCompletedByUser(auth()->user())) {
            abort(403, 'Debes completar todos los videos antes de rendir la evaluación.');
        }

        // Obtener preguntas del curso
        $questions = $course->questions()->inRandomOrder()->get();

        if ($questions->isEmpty()) {
            abort(403, 'Este curso no tiene preguntas configuradas.');
        }

        // Crear o recuperar evaluación en progreso
        $existingEvaluation = Evaluation::firstOrCreate(
            [
                'user_id' => auth()->id(),
                'course_id' => $course->id,
                'status' => 'in_progress',
            ],
            [
                'question_ids' => $questions->pluck('id')->toArray(),
                'started_at' => now(),
            ]
        );

        return view(
            'colaborador.evaluations.take',
            compact('course', 'questions', 'existingEvaluation')
        );
    }


    public function start(Course $course)
    {
        if (!$course->isCompletedByUser(auth()->user())) {
            abort(403, 'Debes completar el curso para iniciar la evaluación.');
        }

        return redirect()->route('colaborador.evaluations.take', $course);
    }

    public function submit(Request $request, Course $course)
    {
        $request->validate([
            'answers' => 'required|array'
        ]);

        $evaluation = Evaluation::where('user_id', auth()->id())
            ->where('course_id', $course->id)
            ->where('status', 'in_progress')
            ->first();

        if (!$evaluation) {
            return response()->json([
                'message' => 'Evaluación no encontrada'
            ], 404);
        }

        $evaluation->answers = $request->answers;
        $evaluation->status = 'completed';
        $evaluation->completed_at = now();
        $evaluation->save();

        return response()->json([
            'redirect' => route('colaborador.evaluations.results', $course)
        ]);
    }

    public function results(Course $course)
    {
        $evaluation = Evaluation::where('user_id', auth()->id())
            ->where('course_id', $course->id)
            ->where('status', 'completed')
            ->latest()
            ->first();

        if (!$evaluation) {
            abort(404);
        }

        return view('colaborador.evaluations.results', compact('course', 'evaluation'));
    }



    /**
     * Guardar progreso del video (AJAX)
     */


}
