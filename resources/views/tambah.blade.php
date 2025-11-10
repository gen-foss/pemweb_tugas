@extends('layout.app')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-6">
            <h2>📝 Tambah Barang Belanjaan</h2>
            <p>Masukkan nama barang dan harganya di bawah ini.</p>

            {{-- 
              BAGIAN INI PENTING:
              Ini akan menangkap pesan 'status' yang dikirim 
              dari rute '/simpan'
            --}}
            @if (session('status'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('status') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            {{-- ------------------------------ --}}


            {{-- Menampilkan error validasi (jika ada) --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="card shadow-sm">
                <div class="card-body">
                    <form action="/simpan" method="POST">
                        @csrf 
                        
                        <div class="mb-3">
                            <label for="nama_barang" class="form-label">Nama Barang</label>
                            <input type="text" class="form-control" id="nama_barang" name="nama_barang" placeholder="Contoh: Apel" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="harga" class="form-label">Harga (Rp)</label>
                            <input type="number" class="form-control" id="harga" name="harga" placeholder="Contoh: 5000" required>
                        </div>
                        
                        <button type="submit" class="btn btn-primary w-100">
                            Simpan Barang
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection