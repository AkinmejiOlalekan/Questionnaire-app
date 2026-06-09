<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Role;
use App\Models\Questionnaire;
use App\Models\Organization;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

class MultiOrganizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_register_with_role_and_organization()
    {
        // Setup roles to get IDs 1, 2, 3
        Role::create(['name' => 'Administrator', 'slug' => 'administrator']);
        Role::create(['name' => 'Examiner', 'slug' => 'examiner']);
        Role::create(['name' => 'Student', 'slug' => 'student']);

        $response = $this->post('/register', [
            'first_name' => 'John',
            'last_name' => 'Doe',
            'email' => 'john.doe@example.com',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'role_id' => 3, // Student
            'organization_name' => 'Acme Corp',
        ]);

        $response->assertRedirect('/student/dashboard');

        $this->assertDatabaseHas('organizations', [
            'name' => 'Acme Corp',
            'slug' => 'acme-corp',
        ]);

        $organization = Organization::where('slug', 'acme-corp')->first();

        $this->assertDatabaseHas('users', [
            'email' => 'john.doe@example.com',
            'first_name' => 'John',
            'last_name' => 'Doe',
            'role_id' => 3,
            'organization_id' => $organization->id,
        ]);
    }

    public function test_admin_can_assign_questionnaires_across_organizations()
    {
        // Setup roles
        $adminRole = Role::create(['name' => 'Administrator', 'slug' => 'administrator']);
        $studentRole = Role::create(['name' => 'Student', 'slug' => 'student']);

        // Setup organizations
        $orgA = Organization::create(['name' => 'Organization A', 'slug' => 'organization-a']);
        $orgB = Organization::create(['name' => 'Organization B', 'slug' => 'organization-b']);

        // Setup users
        $admin = User::factory()->create([
            'role_id' => $adminRole->id,
            'organization_id' => $orgA->id,
        ]);

        $student = User::factory()->create([
            'role_id' => $studentRole->id,
            'organization_id' => $orgA->id,
        ]);

        // Questionnaire belongs to Org B
        $questionnaire = Questionnaire::factory()->create([
            'organization_id' => $orgB->id,
            'status' => 'published',
        ]);

        // Admin (Org A) assigns Org B's questionnaire to Student (Org A)
        $response = $this->actingAs($admin)
            ->post('/admin/assignments', [
                'student_ids' => [$student->id],
                'questionnaire_id' => $questionnaire->id,
                'is_mandatory' => true,
            ]);

        $response->assertRedirect();
        $response->assertSessionHasNoErrors();

        $this->assertDatabaseHas('questionnaire_assignments', [
            'user_id' => $student->id,
            'questionnaire_id' => $questionnaire->id,
            'organization_id' => $orgB->id,
        ]);
    }
}
