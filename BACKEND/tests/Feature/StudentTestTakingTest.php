<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Role;
use App\Models\Questionnaire;
use App\Models\Question;
use App\Models\Attempt;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;

class StudentTestTakingTest extends TestCase
{
    use RefreshDatabase;

    protected $student;
    protected $questionnaire;

    public function setUp(): void
    {
        parent::setUp();
        
        // Create roles
        $studentRole = Role::create(['name' => 'Student', 'slug' => 'student']);
        
        // Create student
        $this->student = User::factory()->create(['role_id' => $studentRole->id]);
        
        // Create questionnaire with questions
        $this->questionnaire = Questionnaire::factory()->create([
            'status' => 'published',
            'available_from' => now()->subHour(),
            'available_until' => now()->addHour(),
            'time_limit_minutes' => 60,
        ]);
        
        // Add questions
        $question = Question::factory()->create(['type' => 'single_choice', 'points' => 10]);
        $this->questionnaire->questions()->attach($question->id, ['order' => 1]);
        
        // Add options
        $correctOption = $question->options()->create(['text' => 'Correct', 'is_correct' => true, 'order' => 1]);
        $wrongOption = $question->options()->create(['text' => 'Wrong', 'is_correct' => false, 'order' => 2]);
        
        // Assign questionnaire
        $this->questionnaire->assignments()->create([
            'user_id' => $this->student->id,
            'assigned_by' => User::factory()->create()->id,
            'assigned_at' => now(),
        ]);
    }

    public function test_student_can_start_attempt()
    {
        $response = $this->actingAs($this->student, 'sanctum')
            ->postJson('/api/v1/student/attempts/start', [
                'questionnaire_id' => $this->questionnaire->id,
            ]);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'attempt',
                'questions',
                'time_limit_seconds'
            ]);
        
        $this->assertDatabaseHas('attempts', [
            'user_id' => $this->student->id,
            'questionnaire_id' => $this->questionnaire->id,
            'status' => 'in_progress',
        ]);
    }

    public function test_student_can_start_attempt_via_web()
    {
        $response = $this->actingAs($this->student)
            ->post('/student/attempts/start', [
                'questionnaire_id' => $this->questionnaire->id,
            ]);

        $response->assertRedirect();
        
        $this->assertDatabaseHas('attempts', [
            'user_id' => $this->student->id,
            'questionnaire_id' => $this->questionnaire->id,
            'status' => 'in_progress',
        ]);
    }

    public function test_student_can_submit_response()
    {
        $attempt = Attempt::create([
            'questionnaire_id' => $this->questionnaire->id,
            'user_id' => $this->student->id,
            'attempt_number' => 1,
            'status' => 'in_progress',
            'started_at' => now(),
        ]);
        
        $question = $this->questionnaire->questions->first();
        $correctOption = $question->options->where('is_correct', true)->first();
        
        $response = $this->actingAs($this->student, 'sanctum')
            ->postJson("/api/v1/student/attempts/{$attempt->id}/submit-response", [
                'question_id' => $question->id,
                'question_type' => 'single_choice',
                'selected_option_ids' => [$correctOption->id],
                'time_spent_seconds' => 30,
            ]);
        
        $response->assertStatus(200);
        
        $this->assertDatabaseHas('responses', [
            'attempt_id' => $attempt->id,
            'question_id' => $question->id,
            'is_graded' => true,
            'is_correct' => true,
        ]);
    }

    public function test_student_dashboard_visibility_and_restrictions()
    {
        // 1. Create a draft assigned questionnaire
        $draftQuestionnaire = Questionnaire::create([
            'title' => 'Draft Assigned Questionnaire',
            'status' => 'draft',
            'created_by' => $this->student->id,
            'time_limit_minutes' => 30,
        ]);
        $draftQuestionnaire->assignments()->create([
            'user_id' => $this->student->id,
            'assigned_by' => $this->student->id,
            'assigned_at' => now(),
        ]);

        // 2. Create an upcoming assigned questionnaire
        $upcomingQuestionnaire = Questionnaire::create([
            'title' => 'Upcoming Assigned Questionnaire',
            'status' => 'published',
            'available_from' => now()->addHour(),
            'available_until' => now()->addHours(2),
            'created_by' => $this->student->id,
            'time_limit_minutes' => 30,
        ]);
        $upcomingQuestionnaire->assignments()->create([
            'user_id' => $this->student->id,
            'assigned_by' => $this->student->id,
            'assigned_at' => now(),
        ]);

        // 3. Create a closed assigned questionnaire
        $closedQuestionnaire = Questionnaire::create([
            'title' => 'Closed Assigned Questionnaire',
            'status' => 'published',
            'available_from' => now()->subHours(2),
            'available_until' => now()->subHour(),
            'created_by' => $this->student->id,
            'time_limit_minutes' => 30,
        ]);
        $closedQuestionnaire->assignments()->create([
            'user_id' => $this->student->id,
            'assigned_by' => $this->student->id,
            'assigned_at' => now(),
        ]);

        // Access the student dashboard route
        $response = $this->actingAs($this->student)
            ->get('/student/dashboard');

        $response->assertStatus(200);
        $response->assertInertia(fn (Assert $page) => $page
            ->component('Student/Dashboard')
            ->has('availableQuestionnaires', 4) // 1 from setUp, 3 new ones
        );
        
        $questionnaires = $response->viewData('page')['props']['availableQuestionnaires'];
        
        $this->assertEquals('available', collect($questionnaires)->firstWhere('id', $this->questionnaire->id)['availability_status']);
        $this->assertTrue(collect($questionnaires)->firstWhere('id', $this->questionnaire->id)['can_attempt']);

        $this->assertEquals('draft', collect($questionnaires)->firstWhere('id', $draftQuestionnaire->id)['availability_status']);
        $this->assertFalse(collect($questionnaires)->firstWhere('id', $draftQuestionnaire->id)['can_attempt']);

        $this->assertEquals('upcoming', collect($questionnaires)->firstWhere('id', $upcomingQuestionnaire->id)['availability_status']);
        $this->assertFalse(collect($questionnaires)->firstWhere('id', $upcomingQuestionnaire->id)['can_attempt']);

        $this->assertEquals('closed', collect($questionnaires)->firstWhere('id', $closedQuestionnaire->id)['availability_status']);
        $this->assertFalse(collect($questionnaires)->firstWhere('id', $closedQuestionnaire->id)['can_attempt']);
    }

    public function test_student_dashboard_handles_in_progress_attempts_correctly()
    {
        // Create an in-progress attempt for the questionnaire
        Attempt::create([
            'questionnaire_id' => $this->questionnaire->id,
            'user_id' => $this->student->id,
            'attempt_number' => 1,
            'status' => 'in_progress',
            'started_at' => now(),
        ]);

        $response = $this->actingAs($this->student)
            ->get('/student/dashboard');

        $response->assertStatus(200);
        $questionnaires = $response->viewData('page')['props']['availableQuestionnaires'];
        $mapped = collect($questionnaires)->firstWhere('id', $this->questionnaire->id);

        $this->assertTrue($mapped['can_attempt']);
        $this->assertTrue($mapped['has_in_progress']);
        $this->assertFalse($mapped['has_attempts']);
    }

    public function test_student_take_test_and_save_progress_sync_correctly()
    {
        $attempt = Attempt::create([
            'questionnaire_id' => $this->questionnaire->id,
            'user_id' => $this->student->id,
            'attempt_number' => 1,
            'status' => 'in_progress',
            'started_at' => now()->subMinutes(10),
        ]);

        $response = $this->actingAs($this->student)
            ->get("/student/take/{$attempt->id}");

        $response->assertStatus(200);
        $response->assertInertia(fn (Assert $page) => $page
            ->component('Student/TakeTest')
            ->has('time_remaining_seconds')
        );

        $remainingTime = $response->viewData('page')['props']['time_remaining_seconds'];
        $this->assertGreaterThanOrEqual(2990, $remainingTime);
        $this->assertLessThanOrEqual(3000, $remainingTime);

        $response = $this->actingAs($this->student)
            ->postJson("/student/attempts/{$attempt->id}/save-progress", [
                'responses' => ['some_response_data'],
                'current_question_index' => 1,
            ]);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'message',
                'title',
                'time_remaining_seconds',
                'questions',
            ]);
        
        $this->assertEquals($this->questionnaire->title, $response->json('title'));
        $this->assertCount(1, $response->json('questions'));
    }

    public function test_student_web_submission_grades_correctly()
    {
        $attempt = Attempt::create([
            'questionnaire_id' => $this->questionnaire->id,
            'user_id' => $this->student->id,
            'attempt_number' => 1,
            'status' => 'in_progress',
            'started_at' => now(),
        ]);

        $question = $this->questionnaire->questions->first();
        $correctOption = $question->options->where('is_correct', true)->first();

        // 1. Save progress
        $response = $this->actingAs($this->student)
            ->postJson("/student/attempts/{$attempt->id}/save-progress", [
                'responses' => [
                    $question->id => [
                        'selected_options' => [$correctOption->id],
                        'question_type' => 'single_choice'
                    ]
                ],
                'current_question_index' => 0,
            ]);

        $response->assertStatus(200);

        // 2. Complete attempt
        $response = $this->actingAs($this->student)
            ->post("/student/attempts/{$attempt->id}/complete");

        $response->assertRedirect('/student/results');

        $attempt->refresh();
        $this->assertEquals('completed', $attempt->status);
        $this->assertEquals(100.00, $attempt->total_score);
        $this->assertTrue((bool)$attempt->passed);
    }

    public function test_student_attempt_with_essay_retains_pending_status_until_graded()
    {
        $examinerRole = Role::create(['name' => 'Examiner', 'slug' => 'examiner']);
        $examiner = User::factory()->create(['role_id' => $examinerRole->id]);

        $essayQuestionnaire = Questionnaire::create([
            'title' => 'Essay Questionnaire',
            'description' => 'Test',
            'time_limit_minutes' => 30,
            'status' => 'published',
            'passing_score' => 50,
            'allowed_attempts' => 1,
            'created_by' => $examiner->id,
        ]);

        $q1 = Question::create([
            'created_by' => $examiner->id,
            'type' => 'single_choice',
            'text' => 'What is 2+2?',
            'points' => 2,
        ]);
        $correctOption = $q1->options()->create(['text' => '4', 'is_correct' => true, 'order' => 1]);
        $q1->options()->create(['text' => '5', 'is_correct' => false, 'order' => 2]);

        $q2 = Question::create([
            'created_by' => $examiner->id,
            'type' => 'free_text',
            'text' => 'Describe photosynthesis.',
            'points' => 5,
        ]);

        $essayQuestionnaire->questions()->attach($q1->id, ['order' => 1]);
        $essayQuestionnaire->questions()->attach($q2->id, ['order' => 2]);

        $attempt = Attempt::create([
            'questionnaire_id' => $essayQuestionnaire->id,
            'user_id' => $this->student->id,
            'attempt_number' => 1,
            'status' => 'in_progress',
            'started_at' => now(),
        ]);

        // 1. Student saves progress
        $this->actingAs($this->student)
            ->postJson("/student/attempts/{$attempt->id}/save-progress", [
                'responses' => [
                    $q1->id => [
                        'selected_options' => [$correctOption->id],
                        'question_type' => 'single_choice'
                    ],
                    $q2->id => [
                        'text_response' => 'Photosynthesis is a process used by plants.',
                        'question_type' => 'free_text'
                    ]
                ],
                'current_question_index' => 1,
            ])
            ->assertStatus(200);

        // 2. Student completes attempt
        $this->actingAs($this->student)
            ->post("/student/attempts/{$attempt->id}/complete")
            ->assertRedirect('/student/results');

        // 3. Verify state in DB is pending
        $attempt->refresh();
        $this->assertEquals('completed', $attempt->status);
        $this->assertNull($attempt->total_score); // null total_score because of free_text
        $this->assertFalse((bool)$attempt->results_published); // false results_published because of free_text
        $this->assertEquals(28.57, round($attempt->auto_score, 2)); // 2/7 * 100

        // 4. Student dashboard/results page returns pending status
        $response = $this->actingAs($this->student)->get('/student/results');
        $response->assertStatus(200);
        $response->assertInertia(fn (Assert $page) => $page
            ->component('Student/Results')
            ->has('attempts', 1)
            ->where('attempts.0.results_published', false)
            ->where('attempts.0.score', null)
            ->where('attempts.0.passed', null)
        );

        // 5. Examiner grades the essay question
        $this->actingAs($examiner)
            ->post("/examiner/grading/{$attempt->id}/score", [
                'manual_score' => 4,
                'results_published' => true,
            ])
            ->assertRedirect('/examiner/grading');

        // 6. Verify state in DB is finalized
        $attempt->refresh();
        $this->assertEquals(4.00, $attempt->manual_score);
        $this->assertEquals(85.71, round($attempt->total_score, 2)); // (2 + 4)/7 * 100
        $this->assertTrue((bool)$attempt->passed);
        $this->assertTrue((bool)$attempt->results_published);

        // 7. Student results view returns graded outcome
        $response = $this->actingAs($this->student)->get('/student/results');
        $response->assertInertia(fn (Assert $page) => $page
            ->component('Student/Results')
            ->has('attempts', 1)
            ->where('attempts.0.results_published', true)
            ->where('attempts.0.score', 85.71)
            ->where('attempts.0.passed', true)
        );
    }

    public function test_student_results_with_deleted_questionnaire()
    {
        $attempt = Attempt::create([
            'questionnaire_id' => $this->questionnaire->id,
            'user_id' => $this->student->id,
            'attempt_number' => 1,
            'status' => 'completed',
            'started_at' => now()->subMinutes(10),
            'completed_at' => now(),
            'results_published' => true,
            'auto_score' => 10,
            'total_score' => 10,
            'max_possible_score' => 10,
            'passed' => true,
        ]);

        // Soft delete the questionnaire
        $this->questionnaire->delete();

        // Get student results
        $response = $this->actingAs($this->student)->get('/student/results');
        $response->assertStatus(200);

        // Force delete the questionnaire
        $this->questionnaire->forceDelete();

        $response = $this->actingAs($this->student)->get('/student/results');
        $response->assertStatus(200);
    }

    public function test_student_retake_restrictions()
    {
        // 1. Set allowed attempts to 3
        $this->questionnaire->update(['allowed_attempts' => 3]);

        // 2. Create a passed attempt
        $passedAttempt = Attempt::create([
            'questionnaire_id' => $this->questionnaire->id,
            'user_id' => $this->student->id,
            'attempt_number' => 1,
            'status' => 'completed',
            'started_at' => now()->subMinutes(10),
            'completed_at' => now(),
            'results_published' => true,
            'passed' => true,
        ]);

        // Assert student cannot start another attempt because they passed
        $response = $this->actingAs($this->student)->postJson('/student/attempts/start', [
            'questionnaire_id' => $this->questionnaire->id,
        ]);
        $response->assertStatus(422);
        $response->assertJsonFragment(['message' => 'You have already passed this questionnaire and cannot retake it.']);

        // Assert dashboard has can_attempt => false
        $response = $this->actingAs($this->student)->get('/student/dashboard');
        $response->assertStatus(200);
        $response->assertInertia(fn (Assert $page) => $page
            ->where('availableQuestionnaires.0.can_attempt', false)
        );

        // Delete passed attempt and create a failed attempt instead
        $passedAttempt->forceDelete();

        $failedAttempt = Attempt::create([
            'questionnaire_id' => $this->questionnaire->id,
            'user_id' => $this->student->id,
            'attempt_number' => 1,
            'status' => 'completed',
            'started_at' => now()->subMinutes(10),
            'completed_at' => now(),
            'results_published' => true,
            'passed' => false,
        ]);

        // Assert student can start another attempt because they failed and have attempts remaining
        $response = $this->actingAs($this->student)->postJson('/student/attempts/start', [
            'questionnaire_id' => $this->questionnaire->id,
        ]);
        $response->assertStatus(302); // Redirects to take-test route on success

        // Assert dashboard has can_attempt => true (before taking the second attempt)
        // Wait, they just started a second attempt, which is in progress, so can_attempt should still be true
        $response = $this->actingAs($this->student)->get('/student/dashboard');
        $response->assertStatus(200);
        $response->assertInertia(fn (Assert $page) => $page
            ->where('availableQuestionnaires.0.can_attempt', true)
        );
    }

    public function test_rescheduled_questionnaire_resets_attempts_for_student()
    {
        // 1. Set allowed attempts to 1 and complete a passed attempt
        $this->questionnaire->update([
            'allowed_attempts' => 1,
            'available_from' => now()->subDays(2),
            'available_until' => now()->addDays(2),
        ]);

        $attempt = new Attempt([
            'questionnaire_id' => $this->questionnaire->id,
            'user_id' => $this->student->id,
            'attempt_number' => 1,
            'status' => 'completed',
            'started_at' => now()->subDays(1),
            'completed_at' => now()->subDays(1)->addMinutes(15),
            'results_published' => true,
            'passed' => true,
        ]);
        $attempt->timestamps = false;
        $attempt->created_at = now()->subDays(1);
        $attempt->save();

        // Assert student cannot take the test again (can_attempt = false)
        $response = $this->actingAs($this->student)->get('/student/dashboard');
        $response->assertStatus(200);
        $response->assertInertia(fn (Assert $page) => $page
            ->where('availableQuestionnaires.0.can_attempt', false)
        );

        $response = $this->actingAs($this->student)->postJson('/student/attempts/start', [
            'questionnaire_id' => $this->questionnaire->id,
        ]);
        $response->assertStatus(422);

        // 2. Examiner reschedules/reassigns the questionnaire by changing title and start/end dates
        // New start date is 5 minutes ago, so the previous attempt (1 day ago) is now in the past
        $this->questionnaire->update([
            'title' => 'Rescheduled Math Quiz',
            'available_from' => now()->subMinutes(5),
            'available_until' => now()->addDays(2),
        ]);

        // Sync assignment due_date
        $this->questionnaire->assignments()->update([
            'due_date' => now()->addDays(2),
        ]);

        // Assert student can now take the test again (can_attempt = true, attempts_used = 0)
        $response = $this->actingAs($this->student)->get('/student/dashboard');
        $response->assertStatus(200);
        $response->assertInertia(fn (Assert $page) => $page
            ->where('availableQuestionnaires.0.can_attempt', true)
            ->where('availableQuestionnaires.0.attempts_used', 0)
            ->where('availableQuestionnaires.0.title', 'Rescheduled Math Quiz')
        );

        // Student starts a new attempt successfully (returns 302 to take-test route)
        $response = $this->actingAs($this->student, 'sanctum')->postJson('/student/attempts/start', [
            'questionnaire_id' => $this->questionnaire->id,
        ]);
        $response->assertStatus(302);
    }

    public function test_cannot_take_rescheduled_questionnaire_via_old_attempt_or_outside_timeframe()
    {
        // 1. Create attempt
        $attempt = Attempt::create([
            'questionnaire_id' => $this->questionnaire->id,
            'user_id' => $this->student->id,
            'attempt_number' => 1,
            'status' => 'in_progress',
            'started_at' => now(),
        ]);
        
        // 2. Change available_from to the future (rescheduling it)
        $this->questionnaire->update([
            'available_from' => now()->addDay(),
            'available_until' => now()->addDays(2),
        ]);
        
        // 3. Attempting to take/resume the old attempt should redirect with error
        $response = $this->actingAs($this->student)
            ->get("/student/take/{$attempt->id}");
        $response->assertRedirect('/student/dashboard');
        $response->assertSessionHasErrors(['error']);
        
        // 4. Change available_from back but expired, so it is in the past
        $this->questionnaire->update([
            'available_from' => now()->subDays(3),
            'available_until' => now()->subDays(2),
        ]);
        
        // Attempting to resume should redirect with error
        $response = $this->actingAs($this->student)
            ->get("/student/take/{$attempt->id}");
        $response->assertRedirect('/student/dashboard');
        $response->assertSessionHasErrors(['error']);
    }
}