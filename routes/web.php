<?php

use Illuminate\Support\Facades\Route;

Route::inertia('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'dashboard')->name('dashboard');
});

Route::get('/home1',function () {
    return view('templete.index');
})->name('home1');

Route::get('/home2',function () {
    return view('templete.index-2');
})->name('home2');

Route::get('/home3',function () {
    return view('templete.index-3');
})->name('home3');

Route::get('/home4',function () {
    return view('templete.index-4');
})->name('home4');

Route::get('/home5',function () {
    return view('templete.index-5');
})->name('home5');

Route::get('/home6',function () {
    return view('templete.index-6');
})->name('home6');

Route::get('/about',function () {
    return view('templete.about');
})->name('about');

Route::get('/category',function () {
    return view('templete.category');
})->name('category');

require __DIR__.'/settings.php';
