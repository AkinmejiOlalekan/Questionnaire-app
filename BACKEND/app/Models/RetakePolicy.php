<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetakePolicy extends Model
{
    protected $fillable = [
        'questionnaire_id',
        'user_id',
        'max_attempts',
        'score_retention',
        'cooling_off_hours',
    ];

    public function questionnaire()
    {
        return $this->belongsTo(Questionnaire::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
