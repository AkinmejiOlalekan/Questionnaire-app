<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, SoftDeletes, HasFactory;

    protected $fillable = [
        'name', 'username', 'email', 'password', 'first_name', 
        'last_name', 'role_id', 'organization_id', 'is_active'
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'organization_id' => 'integer',
        'role_id' => 'integer',
        'is_active' => 'boolean',
    ];

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($user) {
            if (empty($user->name)) {
                $user->name = trim(($user->first_name ?? '') . ' ' . ($user->last_name ?? ''));
            }
        });

        static::updating(function ($user) {
            if ($user->isDirty(['first_name', 'last_name'])) {
                $user->name = trim(($user->first_name ?? '') . ' ' . ($user->last_name ?? ''));
            }
        });
    }

    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public function scopeForOrganization($query, self $user)
    {
        return $user->organization_id ? $query->where('organization_id', $user->organization_id) : $query;
    }

    public function hasPermission($permission)
    {
        return $this->role->hasPermission($permission);
    }

    public function isAdministrator()
    {
        return $this->role->slug === 'administrator';
    }

    public function isExaminer()
    {
        return $this->role->slug === 'examiner';
    }

    public function isStudent()
    {
        return $this->role->slug === 'student';
    }

    public function assignedQuestionnaires()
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
}