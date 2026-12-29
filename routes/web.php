<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ExamController as AdminExamController;
use App\Http\Controllers\Admin\LessonController as AdminLessonController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\User\AiQuizController;
use App\Http\Controllers\User\ExamController as UserExamController;
use App\Http\Controllers\User\HomeController;
use App\Http\Controllers\User\LessonController;
use App\Http\Controllers\User\ProfileController as UserProfileController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware(['auth', 'active'])->group(function () {
    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::get('/alphabet', [HomeController::class, 'alphabet'])->name('alphabet');

    Route::get('/lessons/{lesson}', [LessonController::class, 'show'])->name('lessons.show');
    Route::post('/lessons/{lesson}/ai-quiz', [AiQuizController::class, 'generate'])->name('lessons.ai-quiz');
    Route::post('/vocabularies/{vocabulary}/toggle-star', [LessonController::class, 'toggleStar'])
        ->name('vocabularies.toggle-star');
    Route::get('/starred-vocabularies', [LessonController::class, 'starred'])->name('vocabularies.starred');

    Route::get('/exams', [UserExamController::class, 'index'])->name('exams.index');
    Route::get('/exams/{exam}/take', [UserExamController::class, 'take'])->name('exams.take');
    Route::post('/exams/{exam}/submit', [UserExamController::class, 'submit'])->name('exams.submit');
    Route::get('/exam-results/{result}', [UserExamController::class, 'result'])->name('exams.result');

    Route::get('/profile', [UserProfileController::class, 'show'])->name('profile.show');
    Route::patch('/profile', [UserProfileController::class, 'updateInfo'])->name('profile.update');
    Route::put('/profile/password', [UserProfileController::class, 'updatePassword'])->name('profile.password');
});

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'active', 'admin'])
    ->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
        Route::patch('/users/{user}/toggle-status', [AdminUserController::class, 'toggleStatus'])
            ->name('users.toggle-status');

        Route::get('/lessons', [AdminLessonController::class, 'index'])->name('lessons.index');
        Route::post('/lessons', [AdminLessonController::class, 'store'])->name('lessons.store');
        Route::get('/lessons/{lesson}', [AdminLessonController::class, 'show'])->name('lessons.show');
        Route::put('/lessons/{lesson}', [AdminLessonController::class, 'update'])->name('lessons.update');
        Route::delete('/lessons/{lesson}', [AdminLessonController::class, 'destroy'])->name('lessons.destroy');

        Route::post('/lessons/{lesson}/vocabularies', [AdminLessonController::class, 'storeVocabulary'])
            ->name('lessons.vocabularies.store');
        Route::put('/vocabularies/{vocabulary}', [AdminLessonController::class, 'updateVocabulary'])
            ->name('vocabularies.update');
        Route::delete('/vocabularies/{vocabulary}', [AdminLessonController::class, 'destroyVocabulary'])
            ->name('vocabularies.destroy');

        Route::post('/lessons/{lesson}/grammars', [AdminLessonController::class, 'storeGrammar'])
            ->name('lessons.grammars.store');
        Route::put('/grammars/{grammar}', [AdminLessonController::class, 'updateGrammar'])
            ->name('grammars.update');
        Route::delete('/grammars/{grammar}', [AdminLessonController::class, 'destroyGrammar'])
            ->name('grammars.destroy');

        Route::get('/exams', [AdminExamController::class, 'index'])->name('exams.index');
        Route::get('/exams/create', [AdminExamController::class, 'create'])->name('exams.create');
        Route::post('/exams/generate-ai', [AdminExamController::class, 'generateAi'])->name('exams.generate-ai');
        Route::post('/exams', [AdminExamController::class, 'store'])->name('exams.store');
        Route::get('/exams/{exam}', [AdminExamController::class, 'show'])->name('exams.show');
        Route::get('/exams/{exam}/edit', [AdminExamController::class, 'edit'])->name('exams.edit');
        Route::put('/exams/{exam}', [AdminExamController::class, 'update'])->name('exams.update');
        Route::delete('/exams/{exam}', [AdminExamController::class, 'destroy'])->name('exams.destroy');
    });
