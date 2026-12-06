<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\QuizAttempt;

class Note extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'original_name',
        'file_path',
        'file_type',
        'content',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    public function quizAttempts()
{
    return $this->hasMany(QuizAttempt::class);
}
}
