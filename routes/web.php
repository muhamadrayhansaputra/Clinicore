<?php

use App\Http\Controllers\AnatomyModuleController;
use App\Http\Controllers\GameController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Home');
});

Route::get('/modul', AnatomyModuleController::class)->name('modules.index');

Route::get('/games', [GameController::class, 'index'])->name('games.index');
Route::middleware('auth:web')->group(function () {
    Route::post('/games/attempts', [GameController::class, 'storeAttempt'])->name('games.attempts.store');
    Route::get('/games/attempts/{attempt}', [GameController::class, 'showAttempt'])->name('games.attempts.show');
    Route::post('/games/attempts/{attempt}/answer', [GameController::class, 'checkAnswer'])->name('games.attempts.answer');
    Route::post('/games/attempts/{attempt}/finish', [GameController::class, 'finishAttempt'])->name('games.attempts.finish');
    Route::get('/games/attempts/{attempt}/result', [GameController::class, 'showResult'])->name('games.attempts.result');
});
Route::get('/peringkat', [GameController::class, 'leaderboard'])->name('games.leaderboard');

Route::get('/dashboard', function () {
    return redirect()->route('profile.edit');
})->middleware('auth:web')->name('dashboard');

Route::middleware('auth:web')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
