@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold mb-0">Buku Yang Sedang Saya Pinjam</h3>
        <a href="{{ route('dashboard') }}" class="btn btn-outline-primary btn-sm">Cari Buku Lagi</a>
    </div>

    <div class="card shadow-sm border-0" style="border-radius: 12px;">
        <div class="card-body p-4">
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead class="text-muted small">
                        <tr>
                            <th>Judul Buku</th>
                            <th>Tanggal Pinjam</th>
                            <th>Tenggat Kembali</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($koleksi as $k)
                        <tr>
                            <td class="fw-bold text-dark">{{ $k->buku->judul }}</td>
                            <td>{{ \Carbon\Carbon::parse($k->tanggalPeminjaman)->format('Y-m-d') }}</td>
                            <td>{{ \Carbon\Carbon::parse($k->tanggalPengembalian)->format('Y-m-d') }}</td>
                            <td>
                                @if($k->statusPeminjaman == 'menunggu_kembali')
                                    <span class="badge bg-info text-dark px-3 py-2">Menunggu di ACC</span>
                                @else
                                    <span class="badge bg-warning text-dark px-3 py-2">Dipinjam</span>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($k->statusPeminjaman == 'menunggu_kembali')
                                    <button class="btn btn-secondary btn-sm disabled">Menunggu ACC Kembali</button>
                                @elseif($k->statusPeminjaman == 'dipinjam')
                                    <form action="{{ route('pinjam.kembali', $k->peminjamanID) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-success btn-sm">Konfirmasi Pengembalian</button>
                                    </form>
                                @else
                                    <span class="badge bg-success">Sudah Dikembalikan</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                <div class="mb-2">📖</div>
                                Belum ada buku yang dipinjam.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection