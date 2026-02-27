<?php

namespace App\Http\Controllers\Colaborador;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\Section;

class CourseController extends Controller
{
    /**
     * Cursos asignados al colaborador
     */
    public function index()
    {
        $user = auth()->user();

        // Ajusta esta relación según tu modelo real
        // Ejemplo: belongsToMany courses
        $courses = $user->courses()
            ->with([
                'sections.videos',
                'questions'
            ])
            ->get()
            ->map(function ($course) use ($user) {
                $course->progress = $course->getProgressForUser($user);
                $course->is_completed = $course->progress >= 100;
                return $course;
            });

        return view('colaborador.courses.index', compact('courses'));
    }

    /**
     * Ver curso
     */
    public function show(Course $course)
    {
        $user = auth()->user();

        // Verificar acceso
        if (!$course->users->contains($user->id)) {
            abort(403, 'No tienes acceso a este curso.');
        }

        // 🔥 IMPORTANTE: Cargar relaciones con Eager Loading
        $course->load([
            'sections' => function($query) {
                $query->orderBy('order');
            },
            'sections.videos' => function($query) {
                $query->orderBy('order');
            }
        ]);

        // 🔥 Verificar si hay secciones
        if ($course->sections->isEmpty()) {
            return redirect()
                ->route('colaborador.courses.index')
                ->with('error', 'Este curso aún no tiene contenido disponible.');
        }

        // Agregar información de progreso a cada video
        foreach ($course->sections as $section) {
            foreach ($section->videos as $video) {
                // Obtener progreso del usuario para este video
                $videoProgress = $video->getProgressForUser($user);
                
                // Calcular porcentaje
                if ($videoProgress) {
                    $video->progress = round(($videoProgress->segundos_vistos / $video->duration) * 100);
                    $video->is_completed = $videoProgress->completado;
                } else {
                    $video->progress = 0;
                    $video->is_completed = false;
                }
                
                // Verificar si está bloqueado
                $video->is_locked = !$video->isUnlockedForUser($user);
            }
        }

        // Calcular progreso general del curso
        $progress = $course->getProgressForUser($user);
        $isCompleted = $course->isCompletedByUser($user);

        // 🔥 DEBUG: Descomentar para verificar datos
        // dd([
        //     'course' => $course->title,
        //     'sections_count' => $course->sections->count(),
        //     'first_section_videos' => $course->sections->first()->videos->count(),
        //     'progress' => $progress,
        //     'is_completed' => $isCompleted
        // ]);

        return view('colaborador.courses.show', compact('course', 'progress', 'isCompleted'));
    }

    public function nextVideo(): ?self
    {
        // 1️⃣ Siguiente video en la misma sección
        $next = self::where('section_id', $this->section_id)
            ->where('order', '>', $this->order)
            ->orderBy('order')
            ->first();

        if ($next) {
            return $next;
        }

        // 2️⃣ Primera video de la siguiente sección
        $nextSection = Section::where('course_id', $this->section->course_id)
            ->where('order', '>', $this->section->order)
            ->orderBy('order')
            ->first();

        return $nextSection
            ? $nextSection->videos()->orderBy('order')->first()
            : null;
    }

}
