<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuestionnaireAssignment extends Model
{
    protected $fillable = [
        'questionnaire_id',
        'user_id',
        'assigned_by',
        'assigned_at',
        'due_date',
        'is_mandatory',
        'notes',
        'organization_id',
    ];

    protected $casts = [
        'assigned_at' => 'datetime',
        'due_date' => 'datetime',
        'is_mandatory' => 'boolean',
    ];

    public function questionnaire()
    {
        return $this->belongsTo(Questionnaire::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function assignedBy()
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }
}
