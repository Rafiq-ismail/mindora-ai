<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QuizQuestionResult extends Model
{
    protected $fillable = [
        'quiz_attempt_id',
        'question',
        'topic',
        'difficulty',
        'selected_answer',
        'correct_answer',
        'is_correct',
    ];

    protected function casts(): array
    {
        return [
            'selected_answer' => 'integer',
            'correct_answer' => 'integer',
            'is_correct' => 'boolean',
        ];
    }

    public function quizAttempt(): BelongsTo
    {
        return $this->belongsTo(QuizAttempt::class);
    }
}
