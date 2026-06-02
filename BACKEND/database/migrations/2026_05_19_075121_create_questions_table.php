<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('created_by')->constrained('users');
            $table->enum('type', ['single_choice', 'multiple_choice', 'free_text']);
            $table->text('text');
            $table->text('explanation')->nullable();
            $table->decimal('points', 5, 2)->default(1.00);
            $table->boolean('is_active')->default(true);
            
            // For multiple choice scoring configuration
            $table->enum('multiple_choice_scoring', ['all_or_nothing', 'per_option', 'negative_marking'])->nullable();
            $table->decimal('correct_option_points', 5, 2)->nullable();
            $table->decimal('incorrect_option_penalty', 5, 2)->nullable();
            
            // For free text
            $table->text('reference_answer')->nullable();
            $table->text('grading_rubric')->nullable();
            $table->integer('max_words')->nullable();
            $table->integer('min_words')->nullable();
            
            $table->json('metadata')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('questions');
    }
};
