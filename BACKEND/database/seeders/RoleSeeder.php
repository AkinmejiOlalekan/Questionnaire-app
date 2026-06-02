<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        /*
        |--------------------------------------------------------------------------
        | Create Roles
        |--------------------------------------------------------------------------
        | firstOrCreate() takes TWO arguments:
        |
        | 1. Attributes to search for
        | 2. Values to use if no record is found
        |
        | If you put all fields in the first argument, Laravel searches using all
        | of them, which can cause duplicate errors.
        */

        $adminRole = Role::firstOrCreate(
            ['name' => 'Administrator'],
            [
                'slug' => 'administrator',
                'permissions' => [
                    'manage_users',
                    'manage_roles',
                    'view_reports',
                    'manage_settings',
                ],
            ]
        );

        $examinerRole = Role::firstOrCreate(
            ['name' => 'Examiner'],
            [
                'slug' => 'examiner',
                'permissions' => [
                    'create_questionnaires',
                    'grade_responses',
                    'view_reports',
                ],
            ]
        );

        $studentRole = Role::firstOrCreate(
            ['name' => 'Student'],
            [
                'slug' => 'student',
                'permissions' => [
                    'take_questionnaires',
                    'view_results',
                ],
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | Create Test Users
        |--------------------------------------------------------------------------
        | updateOrCreate() prevents duplicate users if the seeder is run again.
        */

        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'System Administrator',
                'username' => 'admin',
                'first_name' => 'System',
                'last_name' => 'Administrator',
                'password' => Hash::make('password123'),
                'role_id' => $adminRole->id,
                'is_active' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'examiner@example.com'],
            [
                'name' => 'Jane Examiner',
                'username' => 'examiner',
                'first_name' => 'Jane',
                'last_name' => 'Examiner',
                'password' => Hash::make('password123'),
                'role_id' => $examinerRole->id,
                'is_active' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'student@example.com'],
            [
                'name' => 'John Student',
                'username' => 'student',
                'first_name' => 'John',
                'last_name' => 'Student',
                'password' => Hash::make('password123'),
                'role_id' => $studentRole->id,
                'is_active' => true,
            ]
        );
    }
}