<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ContactController;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::view('/who-we-are', 'pages.who-we-are')->name('who-we-are');
Route::view('/what-we-do', 'pages.what-we-do')->name('what-we-do');
Route::view('/expertise', 'pages.expertise')->name('expertise');
Route::view('/at-aakar', 'pages.at-aakar')->name('at-aakar');
Route::view('/clients-projects', 'pages.clients-projects')->name('clients-projects');

Route::get('/contact', [ContactController::class, 'show'])->name('contact');
Route::post('/contact', [ContactController::class, 'submit'])->name('contact.submit');
