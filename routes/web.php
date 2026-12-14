<?php

use App\Http\Controllers\LanguageController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/projects/{id}', [PageController::class, 'showProject'])->name('projects.show');
Route::get('lang/{locale}', [LanguageController::class, 'switch'])->name('lang.switch');
Route::get('/sitemap.xml', [PageController::class, 'sitemap'])->name('sitemap');
