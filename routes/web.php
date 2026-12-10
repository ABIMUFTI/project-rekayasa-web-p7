<?php

use App\Models\Galeri;
use App\Http\Controllers\GaleriAdminController;
use App\Models\ProfilPerusahaan;
use App\Http\Controllers\ProfilAdminController;
use  App\Models\Artikel;  
use App\Http\Controllers\ArtikelAdminController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\AuthController;   
use App\Models\Menu;
use App\Http\Controllers\MenuAdminController;
use App\Http\Controllers\LaporanController;


Route::get('/menu-pdf', [LaporanController::class, 'menu'])->name('admin.menu.pdf');
Route::get('/menu', [MenuController::class, 'index'])->name('menu.index');
Route::get('/menu/{id}', [MenuController::class, 'show'])->name('menu.show');

    Route::get('/', function () {
    return view('page.home');
});
    Route::get('/about', function () {
    return view('page.about');
});

    Route::get('/contact', function () {
    return view('page.contact');
});


Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('admin')->prefix('admin')->group(function () {
    Route::get('/dashboard', fn () => view('admin.dashboard', [
        'total'    => Menu::count(),
        'makanan'  => Menu::where('kategori', 'Makanan')->count(),
        'minuman'  => Menu::where('kategori', 'Minuman')->count(),
        'tersedia' => Menu::where('status', 'Tersedia')->count(),
        'artikel'  => Artikel::count(),
        'profil'   => ProfilPerusahaan::count(),
        'galeri'   => Galeri::count(),
    ]))->name('admin.dashboard');

    Route::resource('menu', MenuAdminController::class)->except('show')->names('admin.menu');
    Route::resource('artikel', ArtikelAdminController::class)->except('show')->names('admin.artikel');
    Route::resource('profil', ProfilAdminController::class)->except('show')->names('admin.profil');
    Route::resource('galeri', GaleriAdminController::class)->except('show')->names('admin.galeri');
});