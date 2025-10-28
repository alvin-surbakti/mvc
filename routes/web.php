<?php 
use Illuminate\Support\Facades\Route; 
Route::get('/', function () { 
return "Hello World"; 
}); 
Route::get('/user', function () { 
return "Hello User"; 
}); 

// routes/web.php 
Route::get('/form-produk', function () { 
    return view('form-produk'); 
});

// routes/web.php 
use Illuminate\Http\Request; 
 
Route::post('/kirim-produk', function (Request $request) { 
    $nama = $request->input('nama'); 
    $harga = $request->input('harga'); 
    $kategori = $request->input('kategori'); 
 
    return "Produk bernama <b>$nama</b> dengan harga <b>Rp$harga</b> 
termasuk kategori <b>$kategori</b> berhasil dikirim!"; 
});

// routes/web.php 
Route::get('/produk/edit', function () { 
    return view('edit-produk'); 
});

// routes/web.php 
Route::put('/produk/update', function (Request $request) { 
    $namaBaru = $request->input('nama'); 
    $hargaBaru = $request->input('harga'); 
    $kategoriBaru = $request->input('kategori'); 
 
    return "Data produk berhasil diperbarui menjadi:<br> 
            <b>Nama:</b> $namaBaru <br> 
            <b>Harga:</b> Rp$hargaBaru <br> 
            <b>Kategori:</b> $kategoriBaru"; 
});

// routes/web.php 
Route::get('/produk/edit-harga', function () { 
    return view('edit-harga'); 
}); 

// routes/web.php 
Route::patch('/produk/update-harga', function (Request $request) { 
    $hargaBaru = $request->input('harga'); 
 
    return "Harga produk berhasil diperbarui menjadi <b>Rp$hargaBaru</b> 
(tanpa mengubah data lain)."; 
}); 

// Route Parameter
Route::get('/profil/{pahlevi}', function ($pahlevi) { 
return "Halo, ini adalah profil milik: <b>$pahlevi</b>"; 
}); 

Route::get('/produk/{kategori}/{id}', function ($kategori, $id) { 
return "Kategori: <b>$kategori</b> <br> ID Produk: <b>$id</b>"; 
});

// Route Tiket Wisata
Route::get('/tiket/{tempat}/{harga}', function ($tempat, $harga) {
    return view('tiket', [
        'tempat' => $tempat,
        'harga' => $harga
    ]);
});

// Halaman utama sistem tiket wisata
Route::get('/', function () {
    return view('home');
});

// Route untuk menampilkan tiket berdasarkan parameter
Route::get('/tiket/{tempat}/{harga}', function ($tempat, $harga) {
    return view('tiket', [
        'tempat' => $tempat,
        'harga' => $harga
    ]);
});
