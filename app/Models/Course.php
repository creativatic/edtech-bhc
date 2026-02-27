<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Course extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'title',
        'description',
        'thumbnail',
        'is_active',
        'total_duration',
    ];

    /* =====================================================
     |  RELACIONES
     ===================================================== */

    public function sections()
    {
        return $this->hasMany(Section::class)->orderBy('order');
    }

    /**
     * 🔑 Relación directa a videos (CRÍTICA)
     */
    public function videos()
    {
        return $this->hasManyThrough(
            Video::class,
            Section::class,
            'course_id',   // FK en sections
            'section_id',  // FK en videos
            'id',
            'id'
        );
    }

    public function users()
    {
        return $this->belongsToMany(User::class)
            ->withPivot(['progress', 'completed_at'])
            ->withTimestamps();
    }

    public function questions()
    {
        return $this->hasMany(Question::class);
    }

    /* =====================================================
     |  PROGRESO DEL CURSO
     ===================================================== */

    /**
     * Porcentaje de avance del curso (por videos)
     */
    public function getProgressForUser(User $user): int
    {
        $totalVideos = $this->videos()->count();

        if ($totalVideos === 0) {
            return 0;
        }

        $completedVideos = VideoProgress::where('user_id', $user->id)
            ->whereIn(
                'video_id',
                $this->videos()->pluck('videos.id') // 👈 FIX
            )
            ->where('completado', true)
            ->count();

        return (int) round(($completedVideos / $totalVideos) * 100);
    }

    public function isCompletedBy(User $user): bool
    {
        $totalVideos = $this->videos()->count();

        if ($totalVideos === 0) {
            return false;
        }

        $completedVideos = VideoProgress::where('user_id', $user->id)
            ->whereIn(
                'video_id',
                $this->videos()->pluck('videos.id') // 👈 FIX
            )
            ->where('completado', true)
            ->count();

        return $completedVideos === $totalVideos;
    }

    /**
     * ⚠️ Alias para compatibilidad (NO BORRAR)
     * Usado en vistas/controladores existentes
     */
    public function isCompletedByUser(User $user): bool
    {
        return $this->isCompletedBy($user);
    }

    /**
     * 🧠 Curso aprobado (videos + evaluación)
     */
    public function isApprovedBy(User $user): bool
    {
        return $this->isCompletedBy($user)
            && Evaluation::where('user_id', $user->id)
                ->where('course_id', $this->id)
                ->where('percentage', '>=', 70)
                ->exists();
    }
}
