<?php

use App\Http\Controllers\AdminArtikelController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminGaleriController;
use App\Http\Controllers\AdminProdukController;
use App\Http\Controllers\AdminProfilController;
use App\Http\Controllers\AdminProjectController;
use App\Http\Controllers\ArtikelController;
use App\Http\Controllers\GaleriController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\ProjectController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Authentication (manual, session Laravel)
|--------------------------------------------------------------------------
*/
Route::get('/login', [LoginController::class, 'index'])->name('login');
Route::post('/actionlogin', [LoginController::class, 'actionLogin'])->name('login.action');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Website publik (Company Profile Toko Bunga)
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/profile', [MahasiswaController::class, 'index']);

Route::get('/produk', [ProdukController::class, 'index'])->name('produk.index');
Route::get('/produk/{id}', [ProdukController::class, 'show'])->name('produk.show');

Route::get('/artikel', [ArtikelController::class, 'index'])->name('artikel.index');
Route::get('/artikel/{slug}', [ArtikelController::class, 'show'])->name('artikel.show');

Route::get('/galeri', [GaleriController::class, 'index'])->name('galeri.index');

Route::get('/project', [ProjectController::class, 'index'])->name('project.index');
Route::get('/project/{id}', [ProjectController::class, 'show'])->name('project.show');

Route::get('/about', function () {
    return view('page.about');
})->name('about');

/*
|--------------------------------------------------------------------------
| Halaman Admin (dilindungi middleware auth)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('home');

    // Report PDF
    Route::get('/produk/pdf', [AdminProdukController::class, 'exportPdf'])->name('produk.pdf');
    Route::get('/project/pdf', [AdminProjectController::class, 'exportPdf'])->name('project.pdf');

    // CRUD
    Route::resource('profil', AdminProfilController::class)->except('show')->parameters(['profil' => 'profil']);
    Route::resource('produk', AdminProdukController::class)->except('show')->parameters(['produk' => 'produk']);
    Route::resource('artikel', AdminArtikelController::class)->except('show')->parameters(['artikel' => 'artikel']);
    Route::resource('galeri', AdminGaleriController::class)->except('show')->parameters(['galeri' => 'galeri']);
    Route::resource('projects', AdminProjectController::class);
});
