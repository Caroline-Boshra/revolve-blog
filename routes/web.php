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

Route::get('/about', function () {
    return view('templete.about');
})->name('about');

Route::get('/category', function () {
    return view('templete.fashion');
})->name('category');

Route::get('/contact', function () {
    return view('templete.contact');
})->name('contact');

Route::get('/blog_single', function () {
    return view('templete.blog-single');
})->name('blog_single');


Route::get('/fullwidth', function () {
    return view('templete.standard-fullwidth');
})->name('fullwidth');

Route::get('/left-sidebar', function () {
    return view('templete.standard-left-sidebar');
})->name('left_sidebar');

Route::get('/right-sidebar', function () {
    return view('templete.standard-right-sidebar');
})->name('right_sidebar');


Route::get('/audio', function () {
    return view('templete.post-audio');
})->name('audio');

Route::get('/gallery', function () {
    return view('templete.post-gallery');
})->name('gallery');

Route::get('/image', function () {
    return view('templete.post-image');
})->name('image');

Route::get('/quote', function () {
    return view('templete.post-link');
})->name('quote');

Route::get('/video', function () {
    return view('templete.post-video');
})->name('video');

require __DIR__.'/settings.php';
