<?php

use Illuminate\Support\Facades\Route;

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

// Home Route
Route::get('/', function () {
    return view('home');
})->name('home');

// Tentang Kami Route
Route::get('/tentang-kami', function () {
    return view('tentang');
})->name('tentang');

// Layanan Kami Route
Route::get('/layanan', function () {
    return view('layanan');
})->name('layanan');

// Artikel Route
Route::get('/artikel', function () {
    return view('artikel');
})->name('artikel');

// Hubungi Kami Route
Route::get('/hubungi-kami', function () {
    return view('hubungi');
})->name('hubungi');

// 
use App\Http\Controllers\HubungiController;
Route::get('/hubungi', [HubungiController::class, 'index'])->name('hubungi');
Route::post('/hubungi/kirim', [HubungiController::class, 'kirimPesan'])->name('hubungi.kirim');