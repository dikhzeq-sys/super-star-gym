<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProgramController;

Route::controller(PageController::class)->group(function () {
    Route::get('/', 'home')->name('home');
    Route::get('/about', 'about')->name('about');
    Route::get('/contact', 'contact')->name('contact');
});

Route::view('/membership', 'membership')->name('membership');

Route::resource('programs', ProgramController::class)
    ->only(['index', 'show']);

Route::fallback(function () {
    return response()->view('errors.404', [], 404);
});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [ProgramController::class, 'dashboard'])
        ->name('dashboard');
});