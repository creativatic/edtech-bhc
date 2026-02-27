<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Section;
use App\Models\VideoProgress;

class Video extends Model
{
    protected $fillable = [
        'section_id',
        'title',
        'description',
        'video_url',
        'video_provider',
        'video_id',
        'duration',
        'order',
    ];

    /* ===========================
     | Relaciones
     =========================== */

    public function section()
    {
        return $this->belongsTo(Section::class);
    }

    public function progress()
    {
        return $this->hasMany(VideoProgress::class);
    }

    /* ===========================
     | Lógica de navegación
     =========================== */

    public function previousVideo(): ?self
    {
        return self::where('section_id', $this->section_id)
            ->where('order', '<', $this->order)
            ->orderByDesc('order')
            ->first();
    }

    /* ===========================
     | Progreso
     =========================== */

    public function progressForUser(int $userId): ?VideoProgress
    {
        return $this->progress()
            ->where('user_id', $userId)
            ->first();
    }

    public function getProgressForUser(User $user): ?VideoProgress
    {
        return VideoProgress::where('user_id', $user->id)
            ->where('video_id', $this->id)
            ->first();
    }

    public function isCompletedBy(int $userId): bool
    {
        return VideoProgress::where('video_id', $this->id)
            ->where('user_id', $userId)
            ->where('completado', true)
            ->exists();
    }

    /* ===========================
     | 🔐 BLOQUEO SECUENCIAL (CLAVE)
     =========================== */

    public function isUnlockedForUser(User $user): bool
    {
        $previous = $this->previousVideo();

        // Primer video → siempre desbloqueado
        if (!$previous) {
            return true;
        }

        $progress = VideoProgress::where('video_id', $previous->id)
            ->where('user_id', $user->id)
            ->first();

        // Si no existe progreso → bloqueado
        if (!$progress) {
            return false;
        }

        // 🔒 SOLO se desbloquea si está marcado como completado
        return $progress->completado === true;
    }

    /* ===========================
     | Accesores
     =========================== */

    public function getYoutubeIdAttribute(): ?string
    {
        if ($this->video_provider !== 'youtube') {
            return null;
        }

        return $this->video_id;
    }
}
