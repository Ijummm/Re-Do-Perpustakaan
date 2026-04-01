@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-md-8">
            <h2 class="fw-bold text-dark">Halo, {{ Auth::user()->namaLengkap }} 👋</h2>
            <p class="text-muted">Temukan pengetahuan baru di koleksi perpustakaan kami.</p>
        </div>
        <div class="col-md-4 text-md-end">
            <div class="badge bg-primary px-3 py-2 rounded-pill">
                Status: {{ ucfirst(Auth::user()->role) }}
            </div>
        </div>
    </div>

    @if(Auth::user()->role == 'admin' || Auth::user()->role == 'petugas')
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm bg-primary text-white p-3 h-100">
                    <div class="card-body">
                        <small>Total Buku</small>
                        <h2 class="fw-bold mb-0">{{ $data['totalBuku'] }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm bg-success text-white p-3 h-100">
                    <div class="card-body">
                        <small>Total Pengguna</small>
                        <h2 class="fw-bold mb-0">{{ $data['totalUser'] }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm bg-warning text-dark p-3 h-100">
                    <div class="card-body">
                        <small>Sedang Dipinjam</small>
                        <h2 class="fw-bold mb-0">{{ $data['totalPinjam'] }}</h2>
                    </div>
                </div>
            </div>
        </div>
    

    @else
        <div class="row mb-4">
            <div class="col-12 d-flex justify-content-between align-items-center mb-3">
                <h4 class="fw-bold mb-0">Buku Terbaru</h4>
            </div>
        </div>

        <div class="row g-4">
            @forelse($bukuTersedia as $b)
            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100 card-buku">
                    <div class="bg-secondary text-white d-flex align-items-center justify-content-center" style="height: 180px; border-radius: 10px 10px 0 0;">
                        <i class="bi bi-book fs-1">📖</i>
                    </div>
                    <div class="card-body">
                        <h6 class="fw-bold mb-1 text-truncate">{{ $b->judul }}</h6>
                        <p class="text-muted small mb-2">Oleh: {{ $b->penulis }}</p>
                        
                        @php
                            $relasi = $b->kategoriRelasi->first();
                            $namaKat = $relasi ? $relasi->kategori->namaKategori : 'Tanpa Kategori';
                        @endphp
                        <span class="badge bg-light text-dark mb-3 border">{{ $namaKat }}</span>
                        
                        <div class="d-grid">
                            <a href="{{ route('pinjam.create', $b->bukuID) }}" class="btn btn-outline-primary btn-sm rounded-pill">
                                Pinjam Sekarang
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center py-5">
                <p class="text-muted">Belum ada koleksi buku yang tersedia.</p>
            </div>
            @endforelse
        </div>
    @endif
</div>

<style>
    .card-buku {
        transition: transform 0.2s;
        border-radius: 12px;
    }
    .card-buku:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
    }
    .form-control:focus {
        box-shadow: none;
        background-color: #f1f1f1 !important;
    }
</style>
@endsection