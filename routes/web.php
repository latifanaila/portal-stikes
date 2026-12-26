<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\FacilityController as AdminFacilityController;
use App\Http\Controllers\Admin\PostController as AdminPostController;
use App\Http\Controllers\Admin\PracticeSiteController as AdminPracticeSiteController;
use App\Http\Controllers\Admin\SettingController as AdminSettingController;
use App\Http\Controllers\Admin\StudyProgramController as AdminStudyProgramController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Auth\LoginController;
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

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');
});

Route::post('/logout', [LoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', AdminDashboardController::class)->name('dashboard');

        Route::resource('posts', AdminPostController::class)->except(['show']);

        Route::middleware('role:admin')->group(function () {
            Route::resource('study-programs', AdminStudyProgramController::class)->except(['show']);
            Route::resource('facilities', AdminFacilityController::class)->except(['show']);
            Route::resource('practice-sites', AdminPracticeSiteController::class)->except(['show']);
            Route::resource('users', AdminUserController::class)->except(['show']);

            Route::get('settings', [AdminSettingController::class, 'edit'])->name('settings.edit');
            Route::put('settings', [AdminSettingController::class, 'update'])->name('settings.update');
        });
    });
