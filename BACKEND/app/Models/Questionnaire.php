<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Questionnaire extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'title', 'description', 'instructions', 'status',
        'time_limit_minutes', 'available_from', 'available_until',
        'question_display_mode', 'questions_per_page',
        'shuffle_questions', 'shuffle_options',
        'show_mcq_score_immediately', 'allow_back_navigation',
        'passing_score', 'created_by', 'organization_id'
    ];

    protected $casts = [
        'available_from' => 'datetime',
        'available_until' => 'datetime',
        'shuffle_questions' => 'boolean',
        'shuffle_options' => 'boolean',
        'show_mcq_score_immediately' => 'boolean',
        'allow_back_navigation' => 'boolean',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public function scopeForOrganization($query, User $user)
    {
        return $user->organization_id ? $query->where('organization_id', $user->organization_id) : $query;
    }

    public function questions()
    {
        return $this->belongsToMany(Question::class, 'questionnaire_questions')
            ->withPivot(['order', 'points_override'])
            ->orderBy('order');
    }

    public function assignments()
    {
        return $this->hasMany(QuestionnaireAssignment::class);
    }

    public function attempts()
    {
        return $this->hasMany(Attempt::class);
    }

    public function retakePolicies()
    {
        return $this->hasMany(RetakePolicy::class);
    }

    public function isAvailable()
    {
        $now = now();
        return $this->status === 'published' 
            && $now >= $this->available_from 
            && $now <= $this->available_until;
    }

    public function getTotalPoints()
    {
        return $this->questions->sum(function ($question) {
            return $question->pivot->points_override ?? $question->points;
        });
    }
}