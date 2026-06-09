<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Role;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Inertia\Testing\AssertableInertia as Assert;

class QuestionImportTest extends TestCase
{
    use RefreshDatabase;

    protected $examiner;

    public function setUp(): void
    {
        parent::setUp();

        $examinerRole = Role::create(['name' => 'Examiner', 'slug' => 'examiner']);

        $user = new User([
            'username' => 'examiner_test',
            'email' => 'examiner_test@example.com',
            'password' => bcrypt('password123'),
            'first_name' => 'Jane',
            'last_name' => 'Examiner',
            'role_id' => $examinerRole->id,
            'is_active' => true,
        ]);
        $user->name = 'Jane Examiner';
        $user->save();
        $this->examiner = $user;
    }

    public function test_examiner_can_import_csv_with_pipe_separated_options()
    {
        $csvContent = "type,text,options,correct_options,points\n" .
            "single_choice,\"What is PHP?\",\"A database|A programming language|A server\",\"A programming language\",1\n" .
            "multiple_choice,\"Primary colors?\",\"Red|Blue|Green|Yellow\",\"Red,Blue\",2\n";

        $file = UploadedFile::fake()->createWithContent('questions.csv', $csvContent);

        $response = $this->actingAs($this->examiner)
            ->post('/examiner/questions/import', [
                'question_file' => $file,
            ]);

        $response->assertStatus(200);

        $response->assertInertia(fn (Assert $page) => $page
            ->component('Examiner/CreateQuestionnaire')
            ->has('importedQuestions', 2)
            ->where('importedQuestions.0.text', 'What is PHP?')
            ->where('importedQuestions.0.options.0', 'A database')
            ->where('importedQuestions.0.options.1', 'A programming language')
            ->where('importedQuestions.0.correct_options.0', 'A programming language')
            ->where('importedQuestions.1.text', 'Primary colors?')
            ->where('importedQuestions.1.options.0', 'Red')
            ->where('importedQuestions.1.options.1', 'Blue')
            ->where('importedQuestions.1.correct_options.0', 'Red')
            ->where('importedQuestions.1.correct_options.1', 'Blue')
        );
    }

    public function test_examiner_can_import_csv_with_individual_option_columns()
    {
        $csvContent = "type,text,option 1,option 2,option 3,correct_options,points\n" .
            "single_choice,\"What is 2+2?\",\"3\",\"4\",\"5\",2,1\n";

        $file = UploadedFile::fake()->createWithContent('questions.csv', $csvContent);

        $response = $this->actingAs($this->examiner)
            ->post('/examiner/questions/import', [
                'question_file' => $file,
            ]);

        $response->assertStatus(200);

        $response->assertInertia(fn (Assert $page) => $page
            ->component('Examiner/CreateQuestionnaire')
            ->has('importedQuestions', 1)
            ->where('importedQuestions.0.text', 'What is 2+2?')
            ->has('importedQuestions.0.options', 3)
            ->where('importedQuestions.0.options.0', '3')
            ->where('importedQuestions.0.options.1', '4')
            ->where('importedQuestions.0.correct_options.0', '2')
        );
    }

    public function test_examiner_can_store_questionnaire()
    {
        $response = $this->actingAs($this->examiner)
            ->post('/examiner/questionnaires', [
                'title' => 'Test Questionnaire',
                'description' => 'Test Description',
                'instructions' => 'Test Instructions',
                'time_limit_minutes' => 30,
                'status' => 'draft',
                'passing_score' => 50,
                'questions' => [
                    [
                        'type' => 'single_choice',
                        'text' => 'Test Question 1',
                        'points' => 2,
                        'options' => [
                            ['text' => 'Option A', 'is_correct' => true],
                            ['text' => 'Option B', 'is_correct' => false],
                        ]
                    ]
                ]
            ]);

        $response->assertRedirect('/examiner/questionnaires');
    }

    public function test_examiner_can_access_edit_page()
    {
        $questionnaire = \App\Models\Questionnaire::create([
            'title' => 'Test Questionnaire',
            'description' => 'Test Description',
            'instructions' => 'Test Instructions',
            'time_limit_minutes' => 30,
            'status' => 'draft',
            'passing_score' => 50,
            'created_by' => $this->examiner->id,
        ]);

        $response = $this->actingAs($this->examiner)
            ->get("/examiner/questionnaires/{$questionnaire->id}/edit");

        $response->assertStatus(200);
        $response->assertInertia(fn (Assert $page) => $page
            ->component('Examiner/EditQuestionnaire')
            ->where('questionnaire.id', $questionnaire->id)
        );
    }

    public function test_examiner_can_update_questionnaire()
    {
        $questionnaire = \App\Models\Questionnaire::create([
            'title' => 'Test Questionnaire',
            'description' => 'Test Description',
            'instructions' => 'Test Instructions',
            'time_limit_minutes' => 30,
            'status' => 'draft',
            'passing_score' => 50,
            'created_by' => $this->examiner->id,
        ]);

        $response = $this->actingAs($this->examiner)
            ->put("/examiner/questionnaires/{$questionnaire->id}", [
                'title' => 'Updated Title',
                'description' => 'Updated Description',
                'instructions' => 'Updated Instructions',
                'time_limit_minutes' => 45,
                'status' => 'published',
                'passing_score' => 60,
                'available_from' => '2026-06-05 12:00:00',
                'available_until' => '2026-06-06 12:00:00',
            ]);

        $response->assertRedirect('/examiner/questionnaires');

        $this->assertDatabaseHas('questionnaires', [
            'id' => $questionnaire->id,
            'title' => 'Updated Title',
            'status' => 'published',
        ]);
    }

    public function test_examiner_questions_route_groups_imported_questions()
    {
        // 1. Create an imported questionnaire
        $importedQuestionnaire = \App\Models\Questionnaire::create([
            'title' => 'Imported Questionnaire Quiz',
            'description' => 'Description',
            'instructions' => 'Instructions',
            'time_limit_minutes' => 30,
            'status' => 'draft',
            'passing_score' => 50,
            'created_by' => $this->examiner->id,
            'is_imported' => true,
        ]);

        // Create questions and attach to the imported questionnaire
        $q1 = \App\Models\Question::create([
            'created_by' => $this->examiner->id,
            'type' => 'single_choice',
            'text' => 'Imported Question 1',
            'points' => 2,
        ]);
        $q2 = \App\Models\Question::create([
            'created_by' => $this->examiner->id,
            'type' => 'free_text',
            'text' => 'Imported Question 2',
            'points' => 3,
        ]);
        $importedQuestionnaire->questions()->attach($q1->id, ['order' => 1]);
        $importedQuestionnaire->questions()->attach($q2->id, ['order' => 2]);

        // 2. Create a manual (non-imported) question
        $manualQuestion = \App\Models\Question::create([
            'created_by' => $this->examiner->id,
            'type' => 'single_choice',
            'text' => 'Manual Question 1',
            'points' => 1,
        ]);

        // Get questions list
        $response = $this->actingAs($this->examiner)
            ->get('/examiner/questions');

        $response->assertStatus(200);
        $response->assertInertia(fn (Assert $page) => $page
            ->component('Examiner/Questions')
            ->has('questions', 2) // One grouped question for the imported questionnaire, and one manual question
            ->where('questions.0.id', 'imported-' . $importedQuestionnaire->id)
            ->where('questions.0.text', 'Imported Questionnaire Quiz')
            ->where('questions.0.type', 'imported_pool')
            ->where('questions.0.points', 5)
            ->where('questions.0.is_imported_group', true)
            ->where('questions.0.question_count', 2)
            
            ->where('questions.1.id', $manualQuestion->id)
            ->where('questions.1.text', 'Manual Question 1')
            ->where('questions.1.is_imported_group', false)
        );
    }

    public function test_examiner_can_import_csv_with_new_template_columns_preserving_blank_options()
    {
        $csvContent = "Question,OptionA,OptionB,OptionC,OptionD,Answer,Type,Points,Explanation\n" .
            "\"What is 2+2?\",\"3\",\"\",\"5\",\"4\",OptionD,single_choice,1,\"Basic math\"\n";

        $file = UploadedFile::fake()->createWithContent('questions.csv', $csvContent);

        $response = $this->actingAs($this->examiner)
            ->post('/examiner/questions/import', [
                'question_file' => $file,
            ]);

        $response->assertStatus(200);

        $response->assertInertia(fn (Assert $page) => $page
            ->component('Examiner/CreateQuestionnaire')
            ->has('importedQuestions', 1)
            ->where('importedQuestions.0.text', 'What is 2+2?')
            ->where('importedQuestions.0.type', 'single_choice')
            ->where('importedQuestions.0.points', 1)
            ->where('importedQuestions.0.explanation', 'Basic math')
            ->where('importedQuestions.0.options.0', '3')
            ->where('importedQuestions.0.options.1', '') // Preserved blank option
            ->where('importedQuestions.0.options.2', '5')
            ->where('importedQuestions.0.options.3', '4')
            ->where('importedQuestions.0.correct_options.0', 'OptionD')
        );
    }

    public function test_examiner_can_import_free_text_question_mapping_answer_to_reference_answer()
    {
        $csvContent = "Question,Answer,Type,Points\n" .
            "\"Describe Laravel.\",\"Laravel is a PHP framework.\",free_text,5\n";

        $file = UploadedFile::fake()->createWithContent('questions.csv', $csvContent);

        $response = $this->actingAs($this->examiner)
            ->post('/examiner/questions/import', [
                'question_file' => $file,
            ]);

        $response->assertStatus(200);

        $response->assertInertia(fn (Assert $page) => $page
            ->component('Examiner/CreateQuestionnaire')
            ->has('importedQuestions', 1)
            ->where('importedQuestions.0.text', 'Describe Laravel.')
            ->where('importedQuestions.0.type', 'free_text')
            ->where('importedQuestions.0.points', 5)
            ->where('importedQuestions.0.reference_answer', 'Laravel is a PHP framework.')
        );
    }

    public function test_examiner_can_import_csv_with_quetion_spelling_typo()
    {
        $csvContent = "Quetion,OptionA,OptionB,OptionC,OptionD,Answer,Type,Points,Explanation\n" .
            "\"What is 2+2?\",\"3\",\"\",\"5\",\"4\",OptionD,single_choice,1,\"Basic math\"\n";

        $file = UploadedFile::fake()->createWithContent('questions.csv', $csvContent);

        $response = $this->actingAs($this->examiner)
            ->post('/examiner/questions/import', [
                'question_file' => $file,
            ]);

        $response->assertStatus(200);

        $response->assertInertia(fn (Assert $page) => $page
            ->component('Examiner/CreateQuestionnaire')
            ->has('importedQuestions', 1)
            ->where('importedQuestions.0.text', 'What is 2+2?')
        );
    }

    public function test_examiner_can_import_csv_with_utf8_bom()
    {
        // Prepend UTF-8 BOM (EF BB BF)
        $csvContent = "\xEF\xBB\xBFQuestion,OptionA,OptionB,OptionC,OptionD,Answer,Type,Points,Explanation\n" .
            "\"What is 2+2?\",\"3\",\"\",\"5\",\"4\",OptionD,single_choice,1,\"Basic math\"\n";

        $file = UploadedFile::fake()->createWithContent('questions.csv', $csvContent);

        $response = $this->actingAs($this->examiner)
            ->post('/examiner/questions/import', [
                'question_file' => $file,
            ]);

        $response->assertStatus(200);

        $response->assertInertia(fn (Assert $page) => $page
            ->component('Examiner/CreateQuestionnaire')
            ->has('importedQuestions', 1)
            ->where('importedQuestions.0.text', 'What is 2+2?')
        );
    }
}


