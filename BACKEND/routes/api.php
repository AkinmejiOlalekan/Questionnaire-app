<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\AdminController;
use App\Http\Controllers\Api\ExaminerController;
use App\Http\Controllers\Api\StudentController;
use App\Http\Controllers\Api\GradingController;
use App\Http\Controllers\Api\ReportController;
use App\Http\Controllers\Api\QuestionController;
use App\Http\Controllers\Api\OptionController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| All routes in this file are automatically prefixed with /api.
|
| Because we also add Route::prefix('v1'), the final URLs become:
|   /api/v1/login
|   /api/v1/register
|   /api/v1/user
|   etc.
|
*/

// ======================================================================
// PUBLIC ROUTES (No authentication required)
// ======================================================================

Route::prefix('v1')->group(function () {
    // Authentication
    Route::post('/login', [AuthController::class, 'login'])->name('api.login');
    Route::post('/register', [AuthController::class, 'register'])->name('api.register');

    // ==================================================================
    // PROTECTED ROUTES (Require authentication)
    // ==================================================================
    Route::middleware('auth:sanctum')->group(function () {
        // Current authenticated user
        Route::get('/user', [AuthController::class, 'user'])->name('api.user');

        // Logout
        Route::post('/logout', [AuthController::class, 'logout'])->name('api.logout');

        // ==============================================================
        // ADMINISTRATOR ROUTES
        // URL Prefix: /api/v1/admin/*
        // ==============================================================
        Route::middleware('role:administrator')
            ->prefix('admin')
            ->name('api.admin.')
            ->group(function () {

                // CRUD for users
                Route::apiResource('users', AdminController::class);

                // Additional admin actions
                Route::post(
                    '/users/{user}/assign-questionnaires',
                    [AdminController::class, 'assignQuestionnaires']
                )->name('users.assign-questionnaires');

                Route::post(
                    '/users/{user}/retake-policy',
                    [AdminController::class, 'setRetakePolicy']
                )->name('users.retake-policy');

                Route::get(
                    '/audit-logs',
                    [AdminController::class, 'auditLogs']
                )->name('audit-logs');
            });

        // ==============================================================
        // EXAMINER ROUTES
        // URL Prefix: /api/v1/examiner/*
        // ==============================================================
        Route::middleware('role:examiner')
            ->prefix('examiner')
            ->name('api.examiner.')
            ->group(function () {

                // Questionnaires
                Route::apiResource('questionnaires', ExaminerController::class);

                Route::post(
                    '/questionnaires/{questionnaire}/publish',
                    [ExaminerController::class, 'publish']
                )->name('questionnaires.publish');

                Route::post(
                    '/questionnaires/{questionnaire}/archive',
                    [ExaminerController::class, 'archive']
                )->name('questionnaires.archive');

                // Questions
                Route::apiResource('questions', QuestionController::class);

                Route::post(
                    '/questions/import',
                    [QuestionController::class, 'import']
                )->name('questions.import');

                Route::post(
                    '/questions/{question}/duplicate',
                    [QuestionController::class, 'duplicate']
                )->name('questions.duplicate');

                // Options
                Route::get(
                    '/questions/{question}/options',
                    [OptionController::class, 'index']
                )->name('questions.options.index');

                Route::post(
                    '/questions/{question}/options',
                    [OptionController::class, 'store']
                )->name('questions.options.store');

                Route::put(
                    '/options/{option}',
                    [OptionController::class, 'update']
                )->name('options.update');

                Route::delete(
                    '/options/{option}',
                    [OptionController::class, 'destroy']
                )->name('options.destroy');

                // Grading
                Route::get(
                    '/pending-grades',
                    [GradingController::class, 'pendingGrades']
                )->name('pending-grades');

                Route::post(
                    '/responses/{response}/grade',
                    [GradingController::class, 'gradeResponse']
                )->name('responses.grade');

                Route::post(
                    '/attempts/{attempt}/publish-results',
                    [GradingController::class, 'publishResults']
                )->name('attempts.publish-results');

                // Reports
                Route::get(
                    '/reports/questionnaire/{questionnaire}',
                    [ReportController::class, 'questionnaireReport']
                )->name('reports.questionnaire');

                Route::get(
                    '/reports/question/{question}',
                    [ReportController::class, 'questionReport']
                )->name('reports.question');
            });

        // ==============================================================
        // STUDENT ROUTES
        // URL Prefix: /api/v1/student/*
        // ==============================================================
        Route::middleware('role:student')
            ->prefix('student')
            ->name('api.student.')
            ->group(function () {

                // View assigned questionnaires
                Route::get(
                    '/questionnaires',
                    [StudentController::class, 'questionnaires']
                )->name('questionnaires');

                // View questionnaire details
                Route::get(
                    '/questionnaires/{questionnaire}',
                    [StudentController::class, 'showQuestionnaire']
                )->name('questionnaires.show');

                // Start an attempt
                Route::post(
                    '/attempts/start',
                    [StudentController::class, 'startAttempt']
                )->name('attempts.start');

                // Submit one response
                Route::post(
                    '/attempts/{attempt}/submit-response',
                    [StudentController::class, 'submitResponse']
                )->name('attempts.submit-response');

                // Save progress
                Route::post(
                    '/attempts/{attempt}/save-progress',
                    [StudentController::class, 'saveProgress']
                )->name('attempts.save-progress');

                // Complete questionnaire
                Route::post(
                    '/attempts/{attempt}/complete',
                    [StudentController::class, 'completeAttempt']
                )->name('attempts.complete');

                // View results
                Route::get(
                    '/attempts/{attempt}/results',
                    [StudentController::class, 'viewResults']
                )->name('attempts.results');

                // Student reports
                Route::get(
                    '/reports/my-results',
                    [ReportController::class, 'studentResults']
                )->name('reports.my-results');
            });
    });
});