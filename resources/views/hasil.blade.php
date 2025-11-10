@extends('layout.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>🛒 Hasil Catatan Belanja</h2>
        {{-- Tombol Hapus hanya muncul jika ada data --}}
        @if (!empty($belanjaan))
            {{-- PERUBAHAN: Link diubah ke /hapus-semua --}}
            <a href="/hapus-semua" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus SEMUA catatan?')">
                Hapus Semua Catatan
            </a>
        @endif
    </div>

    {{-- Menampilkan pesan status (jika ada) --}}
    @if (session('status'))
        <div class="alert alert-success">
            {{ session('status') }}
        </div>
    @endif

    {{-- BARU: Menampilkan pesan error (jika ada) --}}
    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    {{-- Cek apakah data belanjaan kosong atau tidak --}}
    @if (empty($belanjaan))
        <div class="alert alert-info text-center">
            Belum ada data belanjaan. Silakan <a href="/tambah">tambah barang</a> terlebih dahulu.
        </div>
    @else
        <div class="card shadow-sm">
            <div class="card-body">
                <table class="table table-striped table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th scope="col">No.</th>
                            <th scope="col">Nama Barang</th>
                            <th scope="col" class="text-end">Harga</th>
                            <th scope="col" class="text-center">Aksi</th> {{-- BARU: Kolom Aksi --}}
                        </tr>
                    </thead>
                    <tbody>
                        @php $totalBelanja = 0; @endphp

                        @foreach ($belanjaan as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $item['nama'] }}</td>
                                <td class="text-end">
                                    {{-- Format harga ke Rupiah --}}
                                    Rp {{ number_format($item['harga'], 0, ',', '.') }}
                                </td>
                                
                                {{-- BARU: Tombol Hapus per Item --}}
                                <td class="text-center">
                                    {{-- 
                                        Form ini akan mengirim request DELETE ke /hapus-item/index 
                                        Contoh: /hapus-item/0, /hapus-item/1, dst.
                                    --}}
                                    <form action="/hapus-item/{{ $index }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus item ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @php $totalBelanja += $item['harga']; @endphp
                        @endforeach
                    </tbody>
                    <tfoot class="fw-bold">
                        <tr>
                            {{-- PERUBAHAN: Colspan diubah dari 2 menjadi 3 --}}
                            <td colspan="3" class="text-end">Total Belanja</td>
                            <td class="text-end">
                                Rp {{ number_format($totalBelanja, 0, ',', '.') }}
                            </td>
                            <td></td> {{-- Kolom kosong untuk Aksi --}}
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    @endif
@endsection