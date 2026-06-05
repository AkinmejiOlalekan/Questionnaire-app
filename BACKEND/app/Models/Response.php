<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Response extends Model
{
    protected $fillable = [
        'attempt_id',
        'question_id',
        'question_type',
        'text_response',
        'score',
        'max_score',
        'is_correct',
        'is_graded',
        'answered_at',
        'time_spent_seconds',
    ];

    protected $casts = [
        'is_correct' => 'boolean',
        'is_graded' => 'boolean',
        'answered_at' => 'datetime',
        'score' => 'decimal:2',
        'max_score' => 'decimal:2',
    ];

    public function attempt()
    {
        return $this->belongsTo(Attempt::class);
    }

    public function question()
    {
        return $this->belongsTo(Question::class);
    }

    public function selectedOptions()
    {
        return $this->hasMany(ResponseOption::class);
    }
}
