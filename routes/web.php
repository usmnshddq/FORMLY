<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FormController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\ResponseController;
use App\Http\Controllers\ResponseViewController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Halaman autentikasi
Route::view('/login', 'auth.login')
    ->middleware('guest')
    ->name('login');

Route::view('/register', 'auth.register')
    ->middleware('guest')
    ->name('register');

// Proses autentikasi Firebase
Route::post('/firebase/login', [AuthController::class, 'firebaseLogin'])
    ->middleware(['guest', 'throttle:10,1'])
    ->name('firebase.login');

// Dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard');

// Semua fitur yang membutuhkan autentikasi
Route::middleware('auth')->group(function () {

    // My Forms
    Route::get('/my-forms', [FormController::class, 'index'])
        ->name('forms.index');

    // Responses Overview
    Route::get('/responses', [ResponseViewController::class, 'overview'])
        ->name('responses.overview');

    // Response Management
    Route::get('/forms/{formId}/responses', [ResponseViewController::class, 'index'])
        ->name('responses.index');

    Route::get('/forms/{formId}/responses/{responseId}', [ResponseViewController::class, 'show'])
        ->name('responses.show');

    // Pengiriman jawaban peserta
    Route::post('/f/{slug}/responses', [ResponseController::class, 'store'])
        ->name('responses.store');

    // Form Management
    Route::get('/forms/create', [FormController::class, 'create'])
        ->name('forms.create');

    Route::post('/forms', [FormController::class, 'store'])
        ->name('forms.store');

    // Form Builder
    Route::get('/forms/{formId}/builder', [QuestionController::class, 'builder'])
        ->name('forms.builder');

    Route::post('/forms/{formId}/questions', [QuestionController::class, 'store'])
        ->name('forms.questions.store');

    Route::put('/forms/{formId}/questions/{questionId}', [QuestionController::class, 'update'])
        ->name('forms.questions.update');

    Route::delete('/forms/{formId}/questions/{questionId}', [QuestionController::class, 'destroy'])
        ->name('forms.questions.destroy');

    // Preview Form
    Route::get('/forms/{formId}/preview', [FormController::class, 'preview'])
        ->name('forms.preview');

    // Publish Form
    Route::post('/forms/{formId}/publish', [FormController::class, 'publish'])
        ->name('forms.publish');

    // Close Form
    Route::post('/forms/{formId}/close', [FormController::class, 'close'])
        ->name('forms.close');

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

});

// Public Form (tidak membutuhkan login)
Route::get('/f/{slug}', [FormController::class, 'publicShow'])
    ->name('forms.public');
