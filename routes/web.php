<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\EventController;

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


Route::get('/login', function () {
    return view('auth.login');
})->name('login');

// Tambahkan ini untuk menangani POST login (dummy, tanpa autentikasi)
Route::post('/login', function (\Illuminate\Http\Request $request) {
    session([
        'user_name' => $request->input('identifier'),
        'user_email' => $request->input('identifier') // atau ambil dari database jika ada
    ]);
    return redirect()->route('home');
});

Route::get('/logout', function () {
    session()->forget(['user_name', 'user_email']);
    return redirect()->route('home');
})->name('logout');

Route::get('/daftar', function () {
    return view('auth.register');
})->name('register');

// Static Pages
Route::get('/tentang', function () {
    return view('pages.about');
})->name('about');

Route::get('/program', function () {
    return view('pages.programs');
})->name('programs');

Route::get('/kontak', function () {
    return view('pages.contact');
})->name('contact');