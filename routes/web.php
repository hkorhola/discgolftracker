<?php

use App\Http\Controllers\Admin\CourseController as AdminCourseController;
use App\Http\Controllers\Auth\EntraController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RoundController;
use App\Models\Course;
use App\Models\Round;
use Illuminate\Foundation\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::get('/dashboard', function (Request $request) {
    $recentRounds = Round::query()
        ->where('user_id', $request->user()->id)
        ->with('course:id,name')
        ->orderByDesc('started_at')
        ->take(5)
        ->get();

    $courseCount = Course::query()->where('is_active', true)->count();

    return Inertia::render('Dashboard', [
        'recentRounds' => $recentRounds,
        'courseCount' => $courseCount,
    ]);
})->middleware(['auth'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');
    Route::get('/courses/{course}', [CourseController::class, 'show'])->name('courses.show');

    Route::get('/rounds', [RoundController::class, 'index'])->name('rounds.index');
    Route::post('/rounds', [RoundController::class, 'store'])->name('rounds.store');
    Route::get('/rounds/{round}/edit', [RoundController::class, 'edit'])->name('rounds.edit');
    Route::put('/rounds/{round}', [RoundController::class, 'update'])->name('rounds.update');
    Route::get('/rounds/{round}', [RoundController::class, 'show'])->name('rounds.show');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::resource('courses', AdminCourseController::class)->except(['show']);
    });

Route::middleware('guest')->group(function () {
    Route::get('/login/entra', [EntraController::class, 'redirect'])->name('entra.redirect');
    Route::get('/login/entra/callback', [EntraController::class, 'callback'])->name('entra.callback');
});

require __DIR__.'/auth.php';
