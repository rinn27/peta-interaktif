<?php

use Illuminate\Support\Facades\Route;

//Auth
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;

//Frontend
use App\Http\Controllers\Frontend\MapController;
use App\Http\Controllers\Frontend\DestinationController as FrontendDestinationController;
use App\Http\Controllers\Frontend\TentangController as FrontendTentangController;
use App\Http\Controllers\Frontend\NewsController as FrontendNewsController;
use App\Http\Controllers\Frontend\GaleriController as FrontendGaleriController;

//Admin
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\DestinationController as AdminDestinationController;
use App\Http\Controllers\Admin\KelurahanController;
use App\Http\Controllers\Admin\TentangController as AdminTentangController;
use App\Http\Controllers\Admin\NewsController as AdminNewsController;
use App\Http\Controllers\Admin\GaleriController as AdminGaleriController;
use App\Http\Controllers\Admin\PengaturanController as AdminPengaturanController;

//Pemilik
use App\Http\Controllers\Pemilik\DestinationController as PemilikDestinationController;
use App\Http\Controllers\Pemilik\NewsController as PemilikNewsController;
use App\Http\Controllers\Pemilik\GaleriController as PemilikGaleriController;
use App\Http\Controllers\Pemilik\PengaturanController as PemilikPengaturanController;

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/

//login
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);

//register
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

// Logout
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| FRONTEND / USER
|--------------------------------------------------------------------------
*/

//Map
Route::get('/', [MapController::class, 'index'])->name('frontend.map.index');
Route::get('/detail/{id}', [MapController::class, 'detail'])->name('frontend.map.detail');
Route::get('/rute/{id}', [MapController::class, 'ruts'])->name('frontend.map.rute');

//Landing Destinations
Route::get('/destinations', [FrontendDestinationController::class, 'index'])->name('frontend.destinations.index');
Route::get('/destinations/{id}', [FrontendDestinationController::class, 'detail'])->name('frontend.destinations.detail');

//Tentang
Route::get('/tentang', [FrontendTentangController::class, 'index'])->name('frontend.tentang');

//Tentang
Route::get('/berita', [FrontendNewsController::class, 'index'])->name('frontend.news.index');

//Galeri
Route::get('/galeri', [FrontendGaleriController::class, 'index'])->name('frontend.galeri');
/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {
    Route::resource('destination', AdminDestinationController::class);

    Route::resource('user', UserController::class);

    Route::resource('kelurahan', KelurahanController::class);

    Route::put('/galeri/{id}/update-status', [AdminGaleriController::class, 'updateStatus'])
        ->name('galeri.updateStatus');

    Route::resource('galeri', AdminGaleriController::class);

    Route::resource('news', AdminNewsController::class);

    Route::get('/tentang', [AdminTentangController::class, 'index'])
        ->name('tentang');

    Route::put('/tentang/update', [AdminTentangController::class, 'update'])
        ->name('tentang.update');

    Route::get('/settings', [AdminPengaturanController::class, 'index'])
        ->name('pengaturan');

    Route::put('/settings/update', [AdminPengaturanController::class, 'update'])
        ->name('pengaturan.update');
});

/*
|--------------------------------------------------------------------------
| PEMILIK
|--------------------------------------------------------------------------
*/

Route::prefix('pemilik')->name('pemilik.')->middleware(['auth'])->group(function () {

        Route::resource('destination', PemilikDestinationController::class);
        
        Route::resource('news', PemilikNewsController::class);

        Route::resource('galeri', PemilikGaleriController::class);

        Route::get('/settings', [PemilikPengaturanController::class, 'index'])
            ->name('pengaturan');

        Route::put('/settings/update', [PemilikPengaturanController::class, 'update'])
            ->name('pengaturan.update');
    });