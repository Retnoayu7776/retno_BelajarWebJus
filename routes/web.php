<?php
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

// beranda
Route::get('/', function () {
 return view('beranda');
})->name('beranda');

// Halaman Login
Route::get('/login', function () {
 return view('login');
})->name('login');

// Proses Login
Route::post('/login', function (Request $request) {
    $username = $request->input('username');
    $password = $request->input('password');

    if ($username === 'admin' && $password === '12345') {
        return redirect()->route('produk');
    } else {
        return back()->with('error', 'Username atau Password salah!');
    }
})->name('login.process');

// Halaman Produk Jus
Route::get('/produk', function () {
    $produk = [
        ['id' => 1, 'nama' => 'Jus Mangga Tropis', 'harga' => 'Rp 14.000', 'foto' => 'images/jus_mangga.jpg'],
        ['id' => 2, 'nama' => 'Jus Alpukat Cokelat', 'harga' => 'Rp 18.000', 'foto' => 'images/jus_alpukat.jpg'],
        ['id' => 3, 'nama' => 'Jus Semangka Fresh', 'harga' => 'Rp 12.000', 'foto' => 'images/jus_semangka.jpg'],
        ['id' => 4, 'nama' => 'Jus Stroberi Ceria', 'harga' => 'Rp 16.000', 'foto' => 'images/jus_stroberi.jpg'],
        ['id' => 5, 'nama' => 'Jus Jeruk Vitamin C', 'harga' => 'Rp 13.000', 'foto' => 'images/jus_jeruk.jpg'],
        ['id' => 6, 'nama' => 'Jus Wortel Sehat', 'harga' => 'Rp 13.000', 'foto' => 'images/jus_wortel.jpg'],
        ['id' => 7, 'nama' => 'Jus Naga Merah', 'harga' => 'Rp 15.000', 'foto' => 'images/jus_naga.jpg'],
        ['id' => 8, 'nama' => 'Jus Melon Dingin', 'harga' => 'Rp 13.000', 'foto' => 'images/jus_melon.jpg'],
        ['id' => 9, 'nama' => 'Jus Pisang Susu', 'harga' => 'Rp 14.000', 'foto' => 'images/jus_pisang.jpg'],
        ['id' => 10, 'nama' => 'Jus Blueberry Ungu', 'harga' => 'Rp 17.000', 'foto' => 'images/jus_blueberry.jpg'],
    ];
    return view('produk', compact('produk'));
})->name('produk');

// Halaman Detail Pembelian Jus
Route::get('/produk/{id}', function ($id) {
    $produk = [
        1 => ['nama' => 'Jus Mangga Tropis', 'harga' => 'Rp 14.000', 'foto' => 'images/jus_mangga.jpg', 'deskripsi' => 'Jus mangga segar dengan rasa tropis yang manis dan menyegarkan.'],
        2 => ['nama' => 'Jus Alpukat Cokelat', 'harga' => 'Rp 18.000', 'foto' => 'images/jus_alpukat.jpg', 'deskripsi' => 'Alpukat premium dipadukan dengan saus cokelat lembut, creamy dan nikmat!'],
        3 => ['nama' => 'Jus Semangka Fresh', 'harga' => 'Rp 12.000', 'foto' => 'images/jus_semangka.jpg', 'deskripsi' => 'Segar, ringan, cocok diminum saat cuaca panas.'],
        4 => ['nama' => 'Jus Stroberi Ceria', 'harga' => 'Rp 16.000', 'foto' => 'images/jus_stroberi.jpg', 'deskripsi' => 'Stroberi pilihan dengan rasa manis-asam menyegarkan.'],
        5 => ['nama' => 'Jus Jeruk Vitamin C', 'harga' => 'Rp 13.000', 'foto' => 'images/jus_jeruk.jpg', 'deskripsi' => 'Diperas langsung dari jeruk segar tinggi vitamin C.'],
        6 => ['nama' => 'Jus Wortel Sehat', 'harga' => 'Rp 13.000', 'foto' => 'images/jus_wortel.jpg', 'deskripsi' => 'Jus sehat kaya vitamin A, baik untuk mata dan kulit.'],
        7 => ['nama' => 'Jus Naga Merah', 'harga' => 'Rp 15.000', 'foto' => 'images/jus_naga.jpg', 'deskripsi' => 'Buah naga segar dengan warna merah alami penuh antioksidan.'],
        8 => ['nama' => 'Jus Melon Dingin', 'harga' => 'Rp 13.000', 'foto' => 'images/jus_melon.jpg', 'deskripsi' => 'Manis, segar, dengan aroma khas melon yang menenangkan.'],
        9 => ['nama' => 'Jus Pisang Susu', 'harga' => 'Rp 14.000', 'foto' => 'images/jus_pisang.jpg', 'deskripsi' => 'Smoothie pisang susu creamy dan bikin kenyang.'],
        10 => ['nama' => 'Jus Blueberry Ungu', 'harga' => 'Rp 17.000', 'foto' => 'images/jus_blueberry.jpg', 'deskripsi' => 'Rasa manis khas blueberry dengan warna ungu cantik.'],
    ];

    // validasi ID
    if (!array_key_exists($id, $produk)) {
        abort(404, 'Produk jus tidak ditemukan');
    }

    $detail = $produk[$id];
    return view('detail', compact('detail'));
})->name('produk.detail');


// Logout
Route::get('/logout', function () {
    return redirect()->route('login');
})->name('logout');
