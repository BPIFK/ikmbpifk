<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BusinessController;
use App\Models\Business;
use App\Models\User;    


Route::get('/', function () {
    return view('welcome');
});

Route::get('/home', function () {
    $users = User::select('nama', 'alamat', 'no_hp', 'kota', 'provinsi', 'tahun_program')->get();
    $businesses = Business::select('nama_usaha', 'kategori_usaha', 'jenis_produk')->get();
    return view('home', compact('users', 'businesses') );
});

Route::resource('business', BusinessController::class);
Route::get('/business/create', [BusinessController::class,'create']); 