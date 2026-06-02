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
        Schema::create('manual_grades', function (Blueprint $table) {
            $table->id();
            $table->foreignId('response_id')->constrained()->onDelete('cascade');
            $table->foreignId('graded_by')->constrained('users');
            $table->decimal('score', 8, 2);
            $table->text('feedback')->nullable();
            $table->text('grading_notes')->nullable(); // Private notes for examiner
            $table->boolean('is_blind_graded')->default(true);
            $table->timestamp('graded_at');
            $table->timestamps();
            
            $table->unique('response_id'); // One grade per response
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('manual_grades');
    }
};
