<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\CheckInController;
use App\Http\Controllers\MemberController;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;

Route::post('/check-in', [CheckInController::class, 'checkIn'])
    ->withoutMiddleware(VerifyCsrfToken::class);

Route::post('/members/create', [MemberController::class, 'store']);

Route::get('/members', [MemberController::class, 'index']) 
    ->name('members.list')
    ->middleware(['auth', 'verified']);

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::get('/check-in', function () {
    return Inertia::render('CheckIn');
});

Route::get('/members/create', function () {
    return Inertia::render('AddMember');
})->middleware(['auth', 'verified'])->name('members.create');

Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
