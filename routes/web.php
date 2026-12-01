<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\EventParticipationController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
*/

// Home Routes
Route::get('/', [HomeController::class, 'index'])->name('home');

// Event Routes
Route::get('/event', [EventController::class, 'index'])->name('events');
Route::get('/register/{event_id}', [EventController::class, 'register'])->name('event.register');

// Hanya untuk yang belum login
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/daftar', [UserController::class, 'create'])->name('register');
    Route::post('/daftar', [UserController::class, 'store'])->name('register.store');
});

// Harus login
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/aktivitas', [HomeController::class, 'activities'])->name('activities');

    // Kelola event
    Route::get('/event/buat', [EventController::class, 'create'])->name('events.create');
    Route::post('/event', [EventController::class, 'store'])->name('events.store');
    Route::get('/event/{event}/edit', [EventController::class, 'edit'])->name('events.edit');
    Route::put('/event/{event}', [EventController::class, 'update'])->name('events.update');
    Route::delete('/event/{event}', [EventController::class, 'destroy'])->name('events.destroy');

    // Ikut dan suka event
    Route::post('/register/{event}', [EventParticipationController::class, 'join'])->name('event.join');
    Route::delete('/register/{event}', [EventParticipationController::class, 'cancel'])->name('event.cancel');
    Route::post('/event/{event}/suka', [EventParticipationController::class, 'like'])->name('event.like');
});

// Static Pages
Route::view('/tentang', 'pages.about')->name('about');
Route::view('/program', 'pages.programs')->name('programs');
Route::view('/kontak', 'pages.contact')->name('contact');
