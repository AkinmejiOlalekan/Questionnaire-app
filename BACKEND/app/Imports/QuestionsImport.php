<?php

namespace App\Imports;

use App\Models\Question;
use App\Models\QuestionOption;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class QuestionsImport implements ToCollection, WithHeadingRow, WithValidation
{
    protected $categoryId;
    protected $userId;

    public function __construct($categoryId, $userId)
    {
        $this->categoryId = $categoryId;
        $this->userId = $userId;
    }

    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {
            $question = Question::create([
                'category_id' => $this->categoryId,
                'type' => $row['type'],
                'text' => $row['question_text'],
                'points' => $row['points'] ?? 1,
                'explanation' => $row['explanation'] ?? null,
                'created_by' => $this->userId,
            ]);
            
            // Import options for choice-based questions
            if (in_array($row['type'], ['single_choice', 'multiple_choice'])) {
                $options = explode('|', $row['options']);
                $correctOptions = explode(',', $row['correct_options']);
                
                foreach ($options as $index => $optionText) {
                    QuestionOption::create([
                        'question_id' => $question->id,
                        'text' => trim($optionText),
                        'is_correct' => in_array($index + 1, $correctOptions),
                        'order' => $index + 1,
                    ]);
                }
            }
        }
    }

    public function rules(): array
    {
        return [
            'type' => 'required|in:single_choice,multiple_choice,free_text',
            'question_text' => 'required|string',
            'points' => 'numeric|min:0',
            'options' => 'required_if:type,single_choice,multiple_choice',
            'correct_options' => 'required_if:type,single_choice,multiple_choice',
        ];
    }
}