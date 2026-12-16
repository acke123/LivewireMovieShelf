<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Actions\Logout;
use Illuminate\Support\Facades\Cookie;


Route::get('/', function () {
   if (request()->has('reset')) {
       Cookie::queue(Cookie::forget('query'));
       return redirect()->route('home');
   }
    return view('welcome');
})->name('home');

Route::view('about-us', 'about-us')->name('aboutUs');

Route::post('/logout', function (Logout $logout) {
    $logout();
    return redirect('/');
})->middleware('auth')->name('logout');

Route::view('/detailMovie/{id}', 'detail-movie')->name('detailMovie');

Route::view('/watchLater', 'watch-later')->middleware('auth')->name('watchLater');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

require __DIR__.'/auth.php';
