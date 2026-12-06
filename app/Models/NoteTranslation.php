<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NoteTranslation extends Model
{
    protected $fillable = [
        'note_id',
        'language',
        'translated_content',
    ];

    public function note(): BelongsTo
    {
        return $this->belongsTo(Note::class);
    }
}
