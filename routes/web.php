<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/projects/{id}', [PageController::class, 'showProject'])->name('projects.show');
Route::post('/contact', [ContactController::class, 'send'])
    ->middleware('throttle:5,1')
    ->name('contact.send');
Route::get('lang/{locale}', [LanguageController::class, 'switch'])->name('lang.switch');
Route::get('/sitemap.xml', [PageController::class, 'sitemap'])->name('sitemap');
