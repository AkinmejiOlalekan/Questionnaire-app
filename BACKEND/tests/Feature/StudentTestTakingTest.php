<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Role;
use App\Models\Questionnaire;
use App\Models\Question;
use App\Models\Attempt;
use Illuminate\Foundation\Testing\RefreshDatabase;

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
}