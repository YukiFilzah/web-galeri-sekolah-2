<?php

use App\Http\Controllers\Admin\CrudController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\FrontController;
use App\Http\Controllers\LoginController;
use App\Http\Middleware\RoleMiddleware;
use Illuminate\Support\Facades\Route;

// ---------- Frontend ----------
Route::controller(FrontController::class)->group(function () {
    Route::get('/', 'home')->name('home');
    Route::get('/profil', 'profile')->name('profile');
    Route::get('/foto/{photo}', 'photo')->whereNumber('photo')->name('photos.show');
    Route::post('/foto/{photo}/suka', 'like')->middleware('throttle:60,1')->name('photos.like');
    Route::post('/foto/{photo}/komentar', 'comment')->middleware('throttle:6,1')->name('photos.comment');
    Route::get('/foto/{photo}/unduh', 'download')->name('photos.download');
    Route::get('/album', 'albums')->name('albums');
    Route::get('/album/{album:slug}', 'album')->name('albums.show');
    Route::get('/berita', 'news')->name('news');
    Route::get('/berita/{news:slug}', 'newsShow')->name('news.show');
});

// Alamat lama tetap berfungsi (diarahkan ke Album Kegiatan)
Route::redirect('/kontak', '/profil#kontak')->name('contact');
Route::redirect('/galeri-foto', '/album?tab=foto')->name('photos');
Route::redirect('/galeri-video', '/album?tab=video')->name('videos');

// ---------- Auth ----------
Route::get('/login', [LoginController::class, 'show'])->name('login')->middleware('guest');
Route::post('/login', [LoginController::class, 'login'])->middleware('guest');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// ---------- Admin ----------
$res = 'photos|videos|news|albums|categories|banners|comments|users';

Route::prefix('admin')->name('admin.')
    ->middleware(['auth', RoleMiddleware::class . ':super_admin,admin,editor'])
    ->group(function () use ($res) {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::middleware(RoleMiddleware::class . ':super_admin,admin')->group(function () {
            Route::get('settings', [DashboardController::class, 'settings'])->name('settings');
            Route::post('settings', [DashboardController::class, 'saveSettings'])->name('settings.save');
        });

        Route::get('{resource}', [CrudController::class, 'index'])->where('resource', $res)->name('crud.index');
        Route::get('{resource}/create', [CrudController::class, 'create'])->where('resource', $res)->name('crud.create');
        Route::post('{resource}', [CrudController::class, 'store'])->where('resource', $res)->name('crud.store');
        Route::get('{resource}/{id}/edit', [CrudController::class, 'edit'])->where('resource', $res)->whereNumber('id')->name('crud.edit');
        Route::put('{resource}/{id}', [CrudController::class, 'update'])->where('resource', $res)->whereNumber('id')->name('crud.update');
        Route::delete('{resource}/{id}', [CrudController::class, 'destroy'])->where('resource', $res)->whereNumber('id')->name('crud.destroy');
    });
