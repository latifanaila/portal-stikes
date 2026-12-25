<?php

use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicController::class, 'home'])->name('home');

Route::get('/berita', [PublicController::class, 'postsIndex'])->name('posts.index');
Route::get('/berita/{slug}', [PublicController::class, 'postsShow'])->name('posts.show');

Route::get('/pengumuman', [PublicController::class, 'announcementsIndex'])->name('announcements.index');
Route::get('/pengumuman/{slug}', [PublicController::class, 'announcementsShow'])->name('announcements.show');

Route::get('/program-studi', [PublicController::class, 'studyProgramsIndex'])->name('study-programs.index');
Route::get('/program-studi/{slug}', [PublicController::class, 'studyProgramsShow'])->name('study-programs.show');

Route::get('/lahan-praktik', [PublicController::class, 'practiceSitesIndex'])->name('practice-sites.index');
Route::get('/lahan-praktik/{slug}', [PublicController::class, 'practiceSitesShow'])->name('practice-sites.show');
