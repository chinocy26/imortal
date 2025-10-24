<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BeritaController;
use App\Models\Berita;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    $beritas = Berita::with(['user', 'category'])
        ->where('status', 'publish')
        ->orderByDesc('published_at')
        ->limit(3)
        ->get();
    return view('home', compact('beritas'));
});

Route::get('/profile', function () {
    return view('profile');
})->name('profile');

// Berita routes
Route::get('/berita', [BeritaController::class, 'index'])->name('berita.index');
Route::get('/berita/{berita:slug}', [BeritaController::class, 'show'])->name('berita.show');
