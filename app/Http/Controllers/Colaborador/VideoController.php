<?php

namespace App\Http\Controllers\Colaborador;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Video;
use App\Models\VideoProgress;

class VideoController extends Controller
{
    /**
     * Mostrar el video
     */
    public function show(Video $video)
    {
        $user = auth()->user();

        // 🔐 Verificar acceso al curso
        abort_unless(
            $video->section->course->users->contains($user),
            403
        );

        // 📊 SIEMPRE asegurar registro de progreso del video actual
        $progress = VideoProgress::firstOrCreate(
            [
                'user_id' => $user->id,
                'video_id' => $video->id,
            ],
            [
                'segundos_vistos' => 0,
                'ultima_posicion' => 0,
                'completado' => false,
            ]
        );

        // 🔒 Bloqueo secuencial (DESPUÉS)
        if (!$video->isUnlockedForUser($user)) {
            abort(403, 'Debes completar el video anterior');
        }

        // Sidebar
        $video->load('section.course.sections.videos');

        return view('colaborador.videos.show', compact('video', 'progress'));
    }

    /**
     * Guardar progreso del video (AJAX)
     */
    public function updateProgress(Request $request, Video $video)
    {
        $data = $request->validate([
            'seconds'  => 'required|integer|min:0',
            'position' => 'required|numeric|min:0'
        ]);

        VideoProgress::updateOrCreate(
            [
                'user_id' => auth()->id(),
                'video_id' => $video->id,
            ],
            [
                'segundos_vistos' => $data['seconds'],
                'ultima_posicion' => $data['position'],
                'completado' => $data['seconds'] >= ($video->duration * 0.95),
                'completed_at' => $data['seconds'] >= ($video->duration * 0.95)
                    ? now()
                    : null,
            ]
        );

        return response()->json(['ok' => true]);
    }

    public function complete(Video $video)
    {
        $progress = VideoProgress::firstOrCreate(
            [
                'user_id' => auth()->id(),
                'video_id' => $video->id
            ],
            [
                'segundos_vistos' => 0
            ]
        );

        $progress->update([
            'segundos_vistos' => $video->duration,
            'completado' => true
        ]);

        return response()->json([
            'success' => true
        ]);
    }

}
