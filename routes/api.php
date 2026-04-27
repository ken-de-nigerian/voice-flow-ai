<?php

use App\Http\Controllers\SessionController;
use App\Http\Middleware\InternalSecretMiddleware;
use Illuminate\Support\Facades\Route;

Route::middleware(InternalSecretMiddleware::class)
    ->post('/internal/sessions/{id}/complete', [SessionController::class, 'complete']);

