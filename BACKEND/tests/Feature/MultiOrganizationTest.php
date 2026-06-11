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

    public function test_admin_can_access_examiner_routes()
    {
        $adminRole = Role::create(['name' => 'Administrator', 'slug' => 'administrator']);
        $admin = User::factory()->create([
            'role_id' => $adminRole->id,
        ]);

        $response = $this->actingAs($admin)->get('/examiner/questionnaires');
        $response->assertStatus(200);

        $response = $this->actingAs($admin)->get('/examiner/dashboard');
        $response->assertStatus(200);
    }

    public function test_admin_can_assign_questionnaires_in_all_modes()
    {
        $adminRole = Role::create(['name' => 'Administrator', 'slug' => 'administrator']);
        $studentRole = Role::create(['name' => 'Student', 'slug' => 'student']);
        
        $org = Organization::create(['name' => 'Acme Corp', 'slug' => 'acme-corp']);

        $admin = User::factory()->create([
            'role_id' => $adminRole->id,
            'organization_id' => $org->id,
        ]);

        $student = User::factory()->create([
            'role_id' => $studentRole->id,
            'organization_id' => $org->id,
        ]);

        $questionnaire = Questionnaire::factory()->create([
            'organization_id' => $org->id,
            'status' => 'published',
        ]);

        // 1. Test Individual Mode (with empty organization_ids array as sent by Vue)
        $response = $this->actingAs($admin)->post('/admin/assignments', [
            'assignment_mode' => 'individual',
            'student_ids' => [$student->id],
            'organization_ids' => [],
            'questionnaire_id' => $questionnaire->id,
            'is_mandatory' => true,
        ]);
        $response->assertSessionHasNoErrors();
        $response->assertRedirect();
        $this->assertDatabaseHas('questionnaire_assignments', [
            'user_id' => $student->id,
            'questionnaire_id' => $questionnaire->id,
        ]);

        // Revoke the assignment to test next mode
        \DB::table('questionnaire_assignments')->truncate();

        // 2. Test Organization Mode (with empty student_ids array as sent by Vue)
        $response = $this->actingAs($admin)->post('/admin/assignments', [
            'assignment_mode' => 'organization',
            'student_ids' => [],
            'organization_ids' => [$org->id],
            'questionnaire_id' => $questionnaire->id,
            'is_mandatory' => true,
        ]);
        $response->assertSessionHasNoErrors();
        $response->assertRedirect();
        $this->assertDatabaseHas('questionnaire_assignments', [
            'user_id' => $student->id,
            'questionnaire_id' => $questionnaire->id,
        ]);

        // Revoke the assignment to test next mode
        \DB::table('questionnaire_assignments')->truncate();

        // 3. Test All Students Mode (with empty arrays as sent by Vue)
        $response = $this->actingAs($admin)->post('/admin/assignments', [
            'assignment_mode' => 'all',
            'student_ids' => [],
            'organization_ids' => [],
            'questionnaire_id' => $questionnaire->id,
            'is_mandatory' => true,
        ]);
        $response->assertSessionHasNoErrors();
        $response->assertRedirect();
        $this->assertDatabaseHas('questionnaire_assignments', [
            'user_id' => $student->id,
            'questionnaire_id' => $questionnaire->id,
        ]);
    }

    public function test_examiner_questionnaire_access_scoping()
    {
        $examinerRole = Role::create(['name' => 'Examiner', 'slug' => 'examiner']);
        
        $orgA = Organization::create(['name' => 'Organization A', 'slug' => 'organization-a']);
        $orgB = Organization::create(['name' => 'Organization B', 'slug' => 'organization-b']);

        // Examiner in Org A
        $examiner = User::factory()->create([
            'role_id' => $examinerRole->id,
            'organization_id' => $orgA->id,
        ]);

        // Questionnaires
        // 1. Created by examiner (Org A)
        $qOwn = Questionnaire::factory()->create([
            'created_by' => $examiner->id,
            'organization_id' => $orgA->id,
        ]);

        // 2. Global (organization_id is null)
        $qGlobal = Questionnaire::factory()->create([
            'organization_id' => null,
        ]);

        // 3. Same organization, created by someone else
        $qOrgA = Questionnaire::factory()->create([
            'organization_id' => $orgA->id,
        ]);

        // 4. Different organization (Org B)
        $qOrgB = Questionnaire::factory()->create([
            'organization_id' => $orgB->id,
        ]);

        // --- View Questionnaire Tests ---
        // Access owned questionnaire
        $this->actingAs($examiner)->get("/examiner/questionnaires/{$qOwn->id}")->assertStatus(200);
        
        // Access global questionnaire
        $this->actingAs($examiner)->get("/examiner/questionnaires/{$qGlobal->id}")->assertStatus(200);
        
        // Access same org questionnaire
        $this->actingAs($examiner)->get("/examiner/questionnaires/{$qOrgA->id}")->assertStatus(200);
        
        // Access different org questionnaire should abort 404
        $this->actingAs($examiner)->get("/examiner/questionnaires/{$qOrgB->id}")->assertStatus(404);

        // --- Edit Questionnaire Tests ---
        // Edit owned
        $this->actingAs($examiner)->get("/examiner/questionnaires/{$qOwn->id}/edit")->assertStatus(200);
        
        // Edit global
        $this->actingAs($examiner)->get("/examiner/questionnaires/{$qGlobal->id}/edit")->assertStatus(200);
        
        // Edit same org
        $this->actingAs($examiner)->get("/examiner/questionnaires/{$qOrgA->id}/edit")->assertStatus(200);
        
        // Edit different org should abort 404
        $this->actingAs($examiner)->get("/examiner/questionnaires/{$qOrgB->id}/edit")->assertStatus(404);

        // --- Update Questionnaire Tests ---
        $updateData = [
            'title' => 'Updated Title',
            'time_limit_minutes' => 30,
            'status' => 'draft',
        ];

        // Update owned
        $response = $this->actingAs($examiner)->put("/examiner/questionnaires/{$qOwn->id}", $updateData);
        $response->assertRedirect();

        // Update global
        $response = $this->actingAs($examiner)->put("/examiner/questionnaires/{$qGlobal->id}", $updateData);
        $response->assertRedirect();

        // Update same org
        $response = $this->actingAs($examiner)->put("/examiner/questionnaires/{$qOrgA->id}", $updateData);
        $response->assertRedirect();

        // Update different org should abort 404
        $response = $this->actingAs($examiner)->put("/examiner/questionnaires/{$qOrgB->id}", $updateData);
        $response->assertStatus(404);

        // --- Delete Questionnaire Tests (examiner can delete any questionnaire they have access to: owned, global, or same org) ---
        // Delete owned (should work)
        $this->actingAs($examiner)->delete("/examiner/questionnaires/{$qOwn->id}")->assertRedirect();
        
        // Delete global (should work)
        $this->actingAs($examiner)->delete("/examiner/questionnaires/{$qGlobal->id}")->assertRedirect();
        
        // Delete same org (should work)
        $this->actingAs($examiner)->delete("/examiner/questionnaires/{$qOrgA->id}")->assertRedirect();
    }
}
