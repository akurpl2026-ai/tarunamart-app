<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

// -------------------------------------------------------------------------
// ROUTE: HALAMAN UTAMA
// -------------------------------------------------------------------------
// Route ini berfungsi untuk mengarahkan (redirect) pengguna secara otomatis
// dari halaman utama web ('/') langsung menuju halaman daftar produk ('/products').
Route::redirect('/', '/products');

// -------------------------------------------------------------------------
// ROUTE: CRUD PRODUCTS
// -------------------------------------------------------------------------
// Route::resource secara otomatis mendaftarkan 7 rute standar RESTful (CRUD)
// untuk ProductController, yaitu:
// 1. GET /products          -> index()   (Menampilkan daftar barang)
// 2. GET /products/create   -> create()  (Menampilkan form tambah barang)
// 3. POST /products         -> store()   (Menyimpan barang baru ke database)
// 4. GET /products/{id}     -> show()    (Menampilkan detail 1 barang)
// 5. GET /products/{id}/edit-> edit()    (Menampilkan form edit barang)
// 6. PUT/PATCH /products/{id}-> update() (Menyimpan perubahan edit)
// 7. DELETE /products/{id}  -> destroy() (Menghapus barang dari database)
Route::resource('products', ProductController::class);
