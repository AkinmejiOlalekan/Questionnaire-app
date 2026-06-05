<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ResponseOption extends Model
{
    protected $fillable = [
        'response_id',
        'question_option_id',
        'selected',
    ];

    protected $casts = [
        'selected' => 'boolean',
    ];

    public function response()
    {
        return $this->belongsTo(Response::class);
    }

    public function questionOption()
    {
        return $this->belongsTo(QuestionOption::class);
    }
}
