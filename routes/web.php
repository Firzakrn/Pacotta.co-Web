<?php
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('tampilan.home');
})->name('home');

Route::get('/product/the-og', function () {
    return view('tampilan.detail-product');
})->name('product.detail-product');

Route::get('/product/detail', function () {
    return view('tampilan.detail-product'); 
})->name('product.detail');

Route::get('/keranjang', function(){
    return view('tampilan.keranjang');
})->name('keranjang');

Route::get('/checkout', function(){
    return view('tampilan.checkout');
})->name('checkout');

Route::get('/katalog', function(){
    return view('tampilan.katalog');
})->name('katalog');

Route::get('/riwayat', function(){
    return view('tampilan.riwayat');
})->name('riwayat');

Route::get('/detail-pesanan', function(){
    return view('tampilan.detail-pesanan');
})->name('detail-pesanan');

Route::get('/setelan', function(){
    return view('tampilan.setelan');
})->name('setelan');