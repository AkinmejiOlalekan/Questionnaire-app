<?php

namespace Database\Factories;

use App\Models\Questionnaire;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Questionnaire>
 */
class QuestionnaireFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(),
            'description' => fake()->paragraph(),
            'instructions' => fake()->paragraph(),
            'created_by' => \App\Models\User::factory(),
            'status' => 'draft',
            'time_limit_minutes' => 60,
            'available_from' => now()->subDay(),
            'available_until' => now()->addDay(),
            'question_display_mode' => 'paginated',
        ];
    }
}
