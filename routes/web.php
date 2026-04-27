<?php

use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\SessionController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', fn () => Inertia::render('Landing'))->name('home');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [SessionController::class, 'index'])->name('dashboard');
    Route::post('/sessions', [SessionController::class, 'start'])->name('sessions.start');
    Route::get('/sessions/{session}', [SessionController::class, 'show'])->name('sessions.show');
    Route::delete('/sessions/{session}', [SessionController::class, 'end'])->name('sessions.end');
    Route::get('/feedback/{session}', [FeedbackController::class, 'show'])->name('feedback.show');
});

require __DIR__.'/settings.php';
