<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('response_options', function (Blueprint $table) {
            $table->id();

            // Delete child rows when a response is deleted
            $table->foreignId('response_id')
                  ->constrained()
                  ->cascadeOnDelete();

            // Prevent deleting a question option if it is in use
            $table->foreignId('question_option_id')
                  ->constrained()
                  ->noActionOnDelete();

            $table->boolean('selected')->default(false);
            $table->timestamps();

            $table->unique(['response_id', 'question_option_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('response_options');
    }
};