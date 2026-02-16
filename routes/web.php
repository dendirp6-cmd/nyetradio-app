<?php

use Illuminate\Support\Facades\Route;
use App\Models\News; // WAJIB ADA: baris ini untuk memanggil Model News

Route::get('/', function () {
    // Kita ambil semua data dari tabel news melalui Model News
    $berita = News::all(); 

    // Kita kirimkan variabel $berita tersebut ke dalam view 'home'
    return view('home', compact('berita'));
});