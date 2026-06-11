<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Attempt extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'questionnaire_id',
        'user_id',
        'attempt_number',
        'status',
        'started_at',
        'completed_at',
        'time_spent_seconds',
        'auto_score',
        'manual_score',
        'total_score',
        'max_possible_score',
        'passed',
        'results_published',
        'progress_data',
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
        'auto_score' => 'decimal:2',
        'manual_score' => 'decimal:2',
        'total_score' => 'decimal:2',
        'max_possible_score' => 'decimal:2',
        'passed' => 'boolean',
        'results_published' => 'boolean',
        'progress_data' => 'array',
    ];

    public function questionnaire()
    {
        return $this->belongsTo(Questionnaire::class)->withTrashed();
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
