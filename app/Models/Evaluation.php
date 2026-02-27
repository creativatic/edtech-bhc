<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Evaluation extends Model
{
    protected $fillable = [
        'user_id',
        'course_id',
        'question_ids',
        'user_answers',
        'score',
        'percentage',
        'status',
        'started_at',
        'completed_at',
    ];

    protected $casts = [
        'question_ids' => 'array',
        'user_answers' => 'array',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }
}
