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
        Schema::create('questionnaires', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->text('instructions')->nullable();
            $table->foreignId('created_by')->constrained('users');
            $table->enum('status', ['draft', 'published', 'archived'])->default('draft');
            $table->integer('time_limit_minutes');
            $table->timestamp('available_from')->nullable();
            $table->timestamp('available_until')->nullable();
            $table->enum('question_display_mode', ['all_at_once', 'paginated', 'randomized'])->default('paginated');
            $table->integer('questions_per_page')->nullable()->default(1);
            $table->boolean('shuffle_questions')->default(false);
            $table->boolean('shuffle_options')->default(false);
            $table->boolean('show_mcq_score_immediately')->default(true);
            $table->boolean('allow_back_navigation')->default(false);
            $table->decimal('passing_score', 5, 2)->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('questionnaires');
    }
};
