<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Actions\Logout;

Route::view('/', 'welcome')->name('home');

Route::post('/logout', function (Logout $logout) {
    $logout();
    return redirect('/');
})->middleware('auth')->name('logout');

Route::view('/detailMovie/{id}', 'detail-movie')->name('detailMovie');

Route::view('/watchLater', 'watch-later')->name('watchLater');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

require __DIR__.'/auth.php';
