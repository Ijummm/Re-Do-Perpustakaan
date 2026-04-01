@extends('layouts.app')

@section('content')
<div class="row justify-content-center py-4">
    <div class="col-md-5">
        <div class="card shadow border-0" style="border-radius: 15px;">
            <div class="card-header bg-primary text-white text-center py-3" style="border-radius: 15px 15px 0 0;">
                <h5 class="fw-bold mb-0">Form Peminjaman Buku</h5>
            </div>
            <div class="card-body p-5">
                <div class="text-center mb-4">
                    <p class="text-muted mb-1">Buku yang akan dipinjam:</p>
                    <h4 class="fw-bold">{{ $buku->judul }}</h4>
                </div>

                <form action="{{ route('pinjam.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="bukuID" value="{{ $buku->bukuID }}">

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Tanggal Peminjaman</label>
                        {{-- Set min ke hari ini agar tidak bisa pinjam tanggal lampau --}}
                        <input type="date" id="tgl_pinjam" name="tanggalPeminjaman" 
                               class="form-control" value="{{ $tgl_pinjam }}" 
                               min="{{ date('Y-m-d') }}" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-bold">Tanggal Pengembalian (Maksimal 1 Minggu)</label>
                        {{-- Input ini akan dikontrol oleh JavaScript --}}
                        <input type="date" id="tgl_kembali" name="tanggalPengembalian" 
                               class="form-control" value="{{ $tgl_kembali }}" required>
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg w-100 shadow-sm mb-3">
                        Pinjam Buku Ini
                    </button>
                    <a href="{{ route('dashboard') }}" class="btn btn-light w-100">Batal</a>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    const inputPinjam = document.getElementById('tgl_pinjam');
    const inputKembali = document.getElementById('tgl_kembali');

    function updateLimit() {
        const selectedDate = new Date(inputPinjam.value);
        
        // Hitung min (H+1 dari tanggal pinjam)
        const minDate = new Date(selectedDate);
        minDate.setDate(minDate.getDate() + 1);
        
        // Hitung max (H+7 dari tanggal pinjam)
        const maxDate = new Date(selectedDate);
        maxDate.setDate(maxDate.getDate() + 7);

        // Format ke YYYY-MM-DD
        const minStr = minDate.toISOString().split('T')[0];
        const maxStr = maxDate.toISOString().split('T')[0];

        inputKembali.min = minStr;
        inputKembali.max = maxStr;
        
        // Jika value saat ini diluar jangkauan, reset ke max
        if (inputKembali.value > maxStr || inputKembali.value < minStr) {
            inputKembali.value = maxStr;
        }
    }

    // Jalankan saat halaman load dan saat tanggal pinjam diubah
    inputPinjam.addEventListener('change', updateLimit);
    window.onload = updateLimit;
</script>
@endsection