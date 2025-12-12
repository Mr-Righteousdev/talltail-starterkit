<?php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        if (Auth::user()->hasRole('super-admin')) {
            return redirect()->route('super.dashboard');
        }
        // return view('dashboard', ['title' => 'Dashboard']);
        return redirect()->route('user.dashboard');
    })->name('dashboard');

    Route::get('/', App\Livewire\Dashboard::class)->name('user.dashboard');
    // Route::resource('users', UserController::class);
});

Route::middleware(['auth','role:super-admin'])->prefix('super')->group(function () {

    Route::get('/', App\Livewire\Super\Dashboard::class)->name('super.dashboard');


});


require __DIR__.'/auth.php';
