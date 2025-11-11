<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

Route::get('/', fn() => view('index'))->name('home');
Route::get('/about', fn() => view('about'))->name('about');
Route::get('/education', fn() => view('education'))->name('education');
Route::get('/experience', fn() => view('experience'))->name('experience');
Route::get('/licenses', fn() => view('licenses'))->name('licenses');
Route::get('/contact', fn() => view('contact'))->name('contact');

Route::post('/contact', function (Request $request) {
    $request->validate([
        'name' => 'required',
        'email' => 'required|email',
        'subject' => 'required',
        'message' => 'required',
    ]);
    return back()->with('success', 'Message sent successfully!');
})->name('contact.send');
