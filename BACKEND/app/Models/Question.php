<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Question extends Model
{
    use SoftDeletes, HasFactory;

    protected $fillable = [
        'category_id', 'type', 'text', 'explanation',
        'points', 'is_active', 'multiple_choice_scoring',
        'correct_option_points', 'incorrect_option_penalty',
        'reference_answer', 'grading_rubric',
        'max_words', 'min_words', 'metadata', 'created_by'
    ];

    protected $casts = [
        'points' => 'decimal:2',
        'is_active' => 'boolean',
        'metadata' => 'array',
        'correct_option_points' => 'decimal:2',
        'incorrect_option_penalty' => 'decimal:2',
        'created_by' => 'integer',
        'category_id' => 'integer',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function options()
    {
        return $this->hasMany(QuestionOption::class)->orderBy('order');
    }

    public function questionnaires()
    {
        return $this->belongsToMany(Questionnaire::class, 'questionnaire_questions')
            ->withPivot(['order', 'points_override']);
    }

    public function getCorrectOptions()
    {
        return $this->options()->where('is_correct', true)->get();
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }
}