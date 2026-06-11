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
        
        // Access global questionnaire should abort 404 (since examiner did not create it)
        $this->actingAs($examiner)->get("/examiner/questionnaires/{$qGlobal->id}")->assertStatus(404);
        
        // Access same org questionnaire should abort 404 (since examiner did not create it)
        $this->actingAs($examiner)->get("/examiner/questionnaires/{$qOrgA->id}")->assertStatus(404);
        
        // Access different org questionnaire should abort 404
        $this->actingAs($examiner)->get("/examiner/questionnaires/{$qOrgB->id}")->assertStatus(404);

        // --- Edit Questionnaire Tests ---
        // Edit owned
        $this->actingAs($examiner)->get("/examiner/questionnaires/{$qOwn->id}/edit")->assertStatus(200);
        
        // Edit global should abort 404
        $this->actingAs($examiner)->get("/examiner/questionnaires/{$qGlobal->id}/edit")->assertStatus(404);
        
        // Edit same org should abort 404
        $this->actingAs($examiner)->get("/examiner/questionnaires/{$qOrgA->id}/edit")->assertStatus(404);
        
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

        // Update global should abort 404
        $response = $this->actingAs($examiner)->put("/examiner/questionnaires/{$qGlobal->id}", $updateData);
        $response->assertStatus(404);

        // Update same org should abort 404
        $response = $this->actingAs($examiner)->put("/examiner/questionnaires/{$qOrgA->id}", $updateData);
        $response->assertStatus(404);

        // Update different org should abort 404
        $response = $this->actingAs($examiner)->put("/examiner/questionnaires/{$qOrgB->id}", $updateData);
        $response->assertStatus(404);

        // --- Delete Questionnaire Tests ---
        // Delete owned (should work)
        $this->actingAs($examiner)->delete("/examiner/questionnaires/{$qOwn->id}")->assertRedirect();
        
        // Delete global should abort 404
        $this->actingAs($examiner)->delete("/examiner/questionnaires/{$qGlobal->id}")->assertStatus(404);
        
        // Delete same org should abort 404
        $this->actingAs($examiner)->delete("/examiner/questionnaires/{$qOrgA->id}")->assertStatus(404);
    }

    public function test_student_organization_data_isolation()
    {
        $studentRole = Role::create(['name' => 'Student', 'slug' => 'student']);
        
        $orgA = Organization::create(['name' => 'Organization A', 'slug' => 'organization-a']);
        $orgB = Organization::create(['name' => 'Organization B', 'slug' => 'organization-b']);

        // Student A in Org A
        $studentA = User::factory()->create([
            'role_id' => $studentRole->id,
            'organization_id' => $orgA->id,
        ]);

        // Student B in Org B
        $studentB = User::factory()->create([
            'role_id' => $studentRole->id,
            'organization_id' => $orgB->id,
        ]);

        // Questionnaire A belongs to Org A
        $qA = Questionnaire::factory()->create([
            'organization_id' => $orgA->id,
            'status' => 'published',
        ]);

        // Questionnaire B belongs to Org B
        $qB = Questionnaire::factory()->create([
            'organization_id' => $orgB->id,
            'status' => 'published',
        ]);

        // Assign both quizzes to Student A
        $qA->assignments()->create([
            'user_id' => $studentA->id,
            'assigned_by' => User::factory()->create()->id,
            'assigned_at' => now(),
        ]);
        $qB->assignments()->create([
            'user_id' => $studentA->id,
            'assigned_by' => User::factory()->create()->id,
            'assigned_at' => now(),
        ]);

        // 1. Assert Student A only sees qA on the dashboard, not qB
        $response = $this->actingAs($studentA)->get('/student/dashboard');
        $response->assertStatus(200);
        $response->assertInertia(fn (\Inertia\Testing\AssertableInertia $page) => $page
            ->component('Student/Dashboard')
            ->has('availableQuestionnaires', 1)
            ->where('availableQuestionnaires.0.id', $qA->id)
        );

        // 2. Assert Student A cannot start an attempt on qB
        $response = $this->actingAs($studentA)->postJson('/student/attempts/start', [
            'questionnaire_id' => $qB->id,
        ]);
        $response->assertStatus(422);

        // 3. Assert Student A cannot resume an attempt on qB
        $attemptOnQB = \App\Models\Attempt::create([
            'questionnaire_id' => $qB->id,
            'user_id' => $studentA->id,
            'attempt_number' => 1,
            'status' => 'in_progress',
            'started_at' => now(),
        ]);

        $response = $this->actingAs($studentA)->get("/student/take/{$attemptOnQB->id}");
        $response->assertRedirect('/student/dashboard');
        $response->assertSessionHasErrors(['error']);
    }

    public function test_admin_assignments_page_receives_organization_id()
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

        $response = $this->actingAs($admin)->get('/admin/assignments');
        $response->assertStatus(200);
        $response->assertInertia(fn (\Inertia\Testing\AssertableInertia $page) => $page
            ->component('Admin/Assignments')
            ->has('students')
            ->has('questionnaires')
            ->where('students.0.organization_id', $org->id)
            ->where('questionnaires.0.organization_id', $org->id)
        );
    }

    public function test_student_can_take_global_questionnaire_assigned_to_them()
    {
        // Setup roles if not already created
        $studentRole = Role::where('slug', 'student')->first() ?: Role::create(['name' => 'Student', 'slug' => 'student']);
        
        $org = Organization::create(['name' => 'Acme Corp 2', 'slug' => 'acme-corp-2']);

        $student = User::factory()->create([
            'role_id' => $studentRole->id,
            'organization_id' => $org->id,
        ]);

        // Global Questionnaire (organization_id is null)
        $questionnaire = Questionnaire::factory()->create([
            'organization_id' => null,
            'status' => 'published',
        ]);

        // Assign to student
        $questionnaire->assignments()->create([
            'user_id' => $student->id,
            'assigned_by' => User::factory()->create()->id,
            'assigned_at' => now(),
            'organization_id' => $org->id,
        ]);

        // 1. Assert student sees global quiz on dashboard
        $response = $this->actingAs($student)->get('/student/dashboard');
        $response->assertStatus(200);
        $response->assertInertia(fn (\Inertia\Testing\AssertableInertia $page) => $page
            ->component('Student/Dashboard')
            ->has('availableQuestionnaires', 1)
            ->where('availableQuestionnaires.0.id', $questionnaire->id)
        );

        // 2. Assert student can start an attempt on global quiz
        $response = $this->actingAs($student)->post('/student/attempts/start', [
            'questionnaire_id' => $questionnaire->id,
        ]);
        $response->assertRedirect();
        $response->assertSessionHasNoErrors();

        // 3. Assert student can resume attempt
        $attempt = \App\Models\Attempt::where('user_id', $student->id)
            ->where('questionnaire_id', $questionnaire->id)
            ->first();

        $response = $this->actingAs($student)->get("/student/take/{$attempt->id}");
        $response->assertStatus(200);
    }

    public function test_global_student_can_take_organization_questionnaire_assigned_to_them()
    {
        // Setup roles if not already created
        $studentRole = Role::where('slug', 'student')->first() ?: Role::create(['name' => 'Student', 'slug' => 'student']);
        
        $org = Organization::create(['name' => 'Acme Corp 3', 'slug' => 'acme-corp-3']);

        // Global Student (organization_id is null)
        $student = User::factory()->create([
            'role_id' => $studentRole->id,
            'organization_id' => null,
        ]);

        // Organization Questionnaire (organization_id is not null)
        $questionnaire = Questionnaire::factory()->create([
            'organization_id' => $org->id,
            'status' => 'published',
        ]);

        // Assign to student
        $questionnaire->assignments()->create([
            'user_id' => $student->id,
            'assigned_by' => User::factory()->create()->id,
            'assigned_at' => now(),
            'organization_id' => $org->id,
        ]);

        // 1. Assert student sees organization quiz on dashboard
        $response = $this->actingAs($student)->get('/student/dashboard');
        $response->assertStatus(200);
        $response->assertInertia(fn (\Inertia\Testing\AssertableInertia $page) => $page
            ->component('Student/Dashboard')
            ->has('availableQuestionnaires', 1)
            ->where('availableQuestionnaires.0.id', $questionnaire->id)
        );

        // 2. Assert student can start an attempt on organization quiz
        $response = $this->actingAs($student)->post('/student/attempts/start', [
            'questionnaire_id' => $questionnaire->id,
        ]);
        $response->assertRedirect();
        $response->assertSessionHasNoErrors();

        // 3. Assert student can resume attempt
        $attempt = \App\Models\Attempt::where('user_id', $student->id)
            ->where('questionnaire_id', $questionnaire->id)
            ->first();

        $response = $this->actingAs($student)->get("/student/take/{$attempt->id}");
        $response->assertStatus(200);
    }

    public function test_student_can_take_organization_questionnaire_with_string_organization_id_mismatch()
    {
        $studentRole = Role::where('slug', 'student')->first() ?: Role::create(['name' => 'Student', 'slug' => 'student']);
        
        $org = Organization::create(['name' => 'Acme Corp 4', 'slug' => 'acme-corp-4']);

        $student = User::factory()->create([
            'role_id' => $studentRole->id,
            'organization_id' => $org->id,
        ]);

        $questionnaire = Questionnaire::factory()->create([
            'organization_id' => $org->id,
            'status' => 'published',
        ]);

        $questionnaire->assignments()->create([
            'user_id' => $student->id,
            'assigned_by' => User::factory()->create()->id,
            'assigned_at' => now(),
            'organization_id' => $org->id,
        ]);

        // Force string vs integer mismatch on organization_id in-memory to simulate DB driver behavior
        $student->setAttribute('organization_id', (string)$org->id);
        $questionnaire->setAttribute('organization_id', (int)$org->id);

        $response = $this->actingAs($student)->post('/student/attempts/start', [
            'questionnaire_id' => $questionnaire->id,
        ]);

        $response->assertRedirect();
        $response->assertSessionHasNoErrors();
    }
}
