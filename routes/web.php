<?php

use App\Http\Controllers\PreviewController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'previewUrl' => URL::temporarySignedRoute(
            'preview.stream',
            now()->addMinutes(60),
        ),
    ]);
})->name('home');

Route::get('/listen/preview', [PreviewController::class, 'stream'])
    ->middleware('throttle:30,1')
    ->name('preview.stream');
