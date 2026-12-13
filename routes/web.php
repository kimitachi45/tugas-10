<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;

Route::get('/', function () {
    return view('pages.beranda');
});

Route::get('/about', function () {
    return view('pages.about', [
        'nama' => 'Alfis Oktarian Praja',
        'kelas' => 'D4SM-4802',
        'nim' => '707082400122',
    ]);
});

Route::view('/contact', 'pages.contact');

// menampilkan data dari database
Route::get('/product', [ProductController::class, 'index']);

// menampilkan halaman form insert data
Route::get('/product/addProduct', [ProductController::class, 'addProduct']);

// memasukkan data dari form ke dalam database
Route::post('/product', [ProductController::class, 'store']);

Route::resource('/category', CategoryController::class);

Route::delete('/product/{id}', [ProductController::class, 'destroy']);

Route::put('/product/{id}', [ProductController::class, 'update']);

Route::get('/product/{id}', [ProductController::class, 'show']);