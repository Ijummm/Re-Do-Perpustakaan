@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body p-4">
            <h5 class="fw-bold mb-3">Filter Laporan Peminjaman</h5>
            <form action="{{ route('laporan.index') }}" method="GET">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label small fw-bold">Tanggal Mulai</label>
                        <input type="date" name="tgl_mulai" class="form-control" value="{{ request('tgl_mulai') }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold">Tanggal Selesai</label>
                        <input type="date" name="tgl_selesai" class="form-control" value="{{ request('tgl_selesai') }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold">Status</label>
                        <select name="status" class="form-select">
                            <option value="semua">Semua Status</option>
                            <option value="dipinjam" {{ request('status') == 'dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                            <option value="menunggu_kembali" {{ request('status') == 'menunggu_kembali' ? 'selected' : '' }}>Menunggu Kembali</option>
                            <option value="dikembalikan" {{ request('status') == 'dikembalikan' ? 'selected' : '' }}>Selesai</option>
                        </select>
                    </div>
                    <div class="col-md-3 d-flex align-items-end gap-2">
                        <button type="submit" class="btn btn-primary px-3">Filter</button>
                        <a href="{{ route('laporan.index') }}" class="btn btn-secondary px-3">Reset</a>
                        <button type="button" onclick="window.print()" class="btn btn-success px-3">Cetak</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-dark">
                    <tr>
                        <th class="px-4">No</th>
                        <th>Peminjam</th>
                        <th>Buku</th>
                        <th>Tgl Pinjam</th>
                        <th>Tgl Kembali</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($laporan as $l)
                    <tr>
                        <td class="px-4">{{ $loop->iteration }}</td>
                        <td>{{ $l->user->namaLengkap }}</td>
                        <td>{{ $l->buku->judul }}</td>
                        <td>{{ $l->tanggalPeminjaman }}</td>
                        <td>{{ $l->tanggalPengembalian }}</td>
                        <td>
                            @if($l->statusPeminjaman == 'menunggu')
                                <span class="badge bg-warning text-dark">Menunggu ACC</span>
                            @elseif($l->statusPeminjaman == 'dipinjam')
                                <span class="badge bg-primary">Dipinjam</span>
                            @elseif($l->statusPeminjaman == 'menunggu_kembali')
                                <span class="badge bg-info text-dark">Menunggu Kembali</span>
                            @else
                                <span class="badge bg-success">Selesai</span>
                            @endif
                        </td>
                        <td class="text-center">
                            @if($l->statusPeminjaman == 'menunggu')
                                <div class="btn-group">
                                    <form action="#" method="POST" class="d-inline">
                                        @csrf
                                        <button class="btn btn-success btn-sm">ACC</button>
                                    </form>
                                    <button class="btn btn-danger btn-sm">Tolak</button>
                                </div>
                            @elseif($l->statusPeminjaman == 'menunggu_kembali')
                                <form action="{{ route('pinjam.setujui', $l->peminjamanID) }}" method="POST">
                                    @csrf
                                    <button class="btn btn-primary btn-sm">Setujui Kembali</button>
                                </form>
                            @else
                                <span class="text-muted small">-</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5">Data tidak ditemukan sesuai filter.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
    @media print {
        .card:first-child, .btn, .navbar, .text-center { display: none !important; }
        .card { border: none !important; }
        table { width: 100% !important; border: 1px solid #000 !important; }
    }
</style>
@endsection