<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuestionOption extends Model
{
    protected $fillable = [
        'question_id',
        'text',
        'is_correct',
        'order',
        'score_percentage',
    ];

    protected $casts = [
        'is_correct' => 'boolean',
        'score_percentage' => 'decimal:2',
    ];

    public function question()
    {
        return $this->belongsTo(Question::class);
    }
}
