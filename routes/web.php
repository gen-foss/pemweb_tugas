<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request; // <-- Pastikan ini ada

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Semua logika aplikasi (tanpa controller) ada di file ini.
|
*/

// Halaman Awal (Home)
Route::get('/', function () {
    return view('home');
});

// Halaman untuk menampilkan form tambah barang
Route::get('/tambah', function () {
    return view('tambah');
});

// Proses menyimpan data barang ke session
Route::post('/simpan', function (Request $request) {
    // 1. Validasi data
    $request->validate([
        'nama_barang' => 'required|string|max:255',
        'harga' => 'required|numeric|min:0',
    ]);

    // 2. Buat data item baru
    $newItem = [
        'nama' => $request->input('nama_barang'),
        'harga' => (int) $request->input('harga'),
    ];

    // 3. Ambil data lama, tambahkan data baru, simpan kembali
    $belanjaan = $request->session()->get('belanjaan', []);
    $belanjaan[] = $newItem;
    $request->session()->put('belanjaan', $belanjaan);

    // 4. **PERUBAHAN SESUAI PERMINTAAN ANDA**
    //    Kembali ke halaman sebelumnya (halaman form /tambah)
    //    sambil membawa pesan 'status'
    return redirect()->back()->with('status', 'Barang berhasil ditambahkan!');
});

// Halaman untuk melihat hasil belanja dari session
Route::get('/hasil', function (Request $request) {
    // Ambil data 'belanjaan' dari session
    $dataBelanjaan = $request->session()->get('belanjaan', []);
    
    // Kirim data ke view 'hasil'
    return view('hasil', ['belanjaan' => $dataBelanjaan]);
});

// Rute untuk menghapus SEMUA data belanja dari session
Route::get('/hapus-semua', function (Request $request) {
    $request->session()->forget('belanjaan');
    return redirect('/hasil')->with('status', 'Semua catatan belanja telah dihapus.');
});

// Rute untuk menghapus SATU item berdasarkan ID (index)
Route::delete('/hapus-item/{id}', function (Request $request, $id) {
    // 1. Ambil data dari session
    $belanjaan = $request->session()->get('belanjaan', []);

    // 2. Cek apakah item dengan index ($id) itu ada
    if (isset($belanjaan[$id])) {
        
        // 3. Hapus item dari array
        unset($belanjaan[$id]);

        // 4. Re-index array
        $belanjaan = array_values($belanjaan);

        // 5. Simpan kembali ke session
        $request->session()->put('belanjaan', $belanjaan);
        
        return redirect('/hasil')->with('status', 'Barang berhasil dihapus.');
    }

    return redirect('/hasil')->with('error', 'Gagal menghapus barang, data tidak ditemukan.');
});