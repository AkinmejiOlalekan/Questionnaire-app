<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Questionnaire;

class QuestionnairePolicy
{
    public function viewAny(User $user)
    {
        return $user->isExaminer() || $user->isAdministrator();
    }

    public function create(User $user)
    {
        return $user->isExaminer() || $user->isAdministrator();
    }

    public function update(User $user, Questionnaire $questionnaire)
    {
        return $user->isAdministrator() || 
               ($user->isExaminer() && (int)$questionnaire->created_by === (int)$user->id);
    }

    public function delete(User $user, Questionnaire $questionnaire)
    {
        return $user->isAdministrator();
    }

    public function publish(User $user, Questionnaire $questionnaire)
    {
        return $user->isExaminer() && (int)$questionnaire->created_by === (int)$user->id;
    }
}