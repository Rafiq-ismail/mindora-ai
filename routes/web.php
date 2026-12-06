
<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\NoteController;
use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\RevisionSchedulerController;
use App\Services\FreeTTSService;

// Halaman utama
Route::get('/', function () {
    return view('home');
})->name('home');

// Tukar bahasa
Route::post('/language', [LanguageController::class, 'update'])
    ->name('language.update');

// Register dan Login
Route::middleware('guest')->group(function () {

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.submit');

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.submit');

});

// Dashboard dan Logout
Route::middleware('auth')->group(function () {

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // Note Management
    Route::get('/notes', [NoteController::class, 'index'])
        ->name('notes.index');

    Route::post('/notes', [NoteController::class, 'store'])
        ->name('notes.store');

    Route::delete('/notes/{note}', [NoteController::class, 'destroy'])
        ->name('notes.destroy');

    Route::get('/notes/{note}', [NoteController::class, 'show'])
        ->name('notes.show');

    Route::get('/notes/{note}/download', [NoteController::class, 'download'])
        ->name('notes.download');

    // AI Summary
    Route::get('/notes/{note}/summary', [NoteController::class, 'summarize'])
        ->name('notes.summary');

    // AI Mind Map
    Route::get('/notes/{note}/mindmap', [NoteController::class, 'mindmap'])
        ->name('notes.mindmap');

    // AI Quiz
    Route::get('/notes/{note}/quiz', [NoteController::class, 'quiz'])
        ->name('notes.quiz');

    Route::post('/notes/{note}/quiz/submit', [NoteController::class, 'submitQuiz'])
        ->name('notes.quiz.submit');

    // AI Flashcards
    Route::get('/notes/{note}/flashcards', [NoteController::class, 'flashcards'])
        ->name('notes.flashcards');

    // AI Learning Assistant
    Route::get('/notes/{note}/learning-assistant', [NoteController::class, 'learningAssistant'])
        ->name('notes.learning-assistant');

    Route::post('/notes/{note}/learning-assistant/new', [NoteController::class, 'newAssistantChat'])
        ->name('notes.learning-assistant.new');

    Route::delete('/notes/{note}/learning-assistant/{conversation}', [NoteController::class, 'deleteAssistantChat'])
        ->name('notes.learning-assistant.delete');

    Route::post('/notes/{note}/learning-assistant', [NoteController::class, 'askAssistant'])
        ->name('notes.ask-assistant');

    Route::post(
        '/notes/{note}/learning-assistant/{conversation}/regenerate/{message}',
        [NoteController::class, 'regenerateAssistantAnswer']
    )->name('notes.learning-assistant.regenerate');

    // Learning Analytics
    Route::get('/analytics', [AnalyticsController::class, 'index'])
        ->name('analytics.index');

    // Smart Revision Scheduler
    Route::get('/revision-scheduler', [RevisionSchedulerController::class, 'index'])
        ->name('revision-scheduler.index');

    Route::post('/notes/{note}/revision-scheduler/generate', [RevisionSchedulerController::class, 'generate'])
        ->name('revision-scheduler.generate');

    Route::patch('/revision-tasks/{task}/complete', [RevisionSchedulerController::class, 'complete'])
        ->name('revision-tasks.complete');

        // Guided Revision - Start Studying
Route::get('/revision-tasks/{task}/study', [RevisionSchedulerController::class, 'study'])
    ->name('revision-tasks.study');

// Guided Revision - Generate AI Study Guide
Route::post('/revision-tasks/{task}/study-guide', [RevisionSchedulerController::class, 'generateStudyGuide'])
    ->name('revision-tasks.study-guide');

    // Guided Revision - Translate Study Guide
Route::post('/revision-tasks/{task}/translate', [RevisionSchedulerController::class, 'translateStudyGuide'])
    ->name('revision-tasks.translate');

    // AI Note Translation
    Route::post('/notes/{note}/translate', [NoteController::class, 'translateNote'])
        ->name('notes.translate');

    // FreeTTS Test
    Route::post('/test-freetts', function (Request $request, FreeTTSService $tts) {

        $request->validate([
            'text' => 'required|string|max:5000',
            'language' => 'required|in:ms,en,ar,zh,es,fr,ja,ko,id',
        ]);

        $audio = $tts->generate(
            $request->text,
            $request->language
        );

        return response($audio, 200)
            ->header('Content-Type', 'audio/mpeg')
            ->header('Content-Disposition', 'inline; filename="mindora-test.mp3"');

    })->name('test.freetts');

});
