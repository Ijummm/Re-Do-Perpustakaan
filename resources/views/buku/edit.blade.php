@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h4 class="fw-bold mb-4">Edit Data Buku</h4>
                    
                    <form action="{{ route('buku.update', $buku->bukuID) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label small fw-bold">Judul Buku</label>
                            <input type="text" name="judul" class="form-control" value="{{ $buku->judul }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold">Penulis</label>
                            <input type="text" name="penulis" class="form-control" value="{{ $buku->penulis }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold">Penerbit</label>
                            <input type="text" name="penerbit" class="form-control" value="{{ $buku->penerbit }}" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label small fw-bold">Tahun Terbit</label>
                            <input type="number" name="tahunTerbit" class="form-control" value="{{ $buku->tahunTerbit }}" required>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary px-4">Update Buku</button>
                            <a href="{{ route('buku.index') }}" class="btn btn-light px-4">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection