<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class PeminjamanController extends Controller
{
    // 1. Menampilkan Form Peminjaman
    public function create($id)
    {
        $buku = Buku::findOrFail($id);
        $tgl_pinjam = Carbon::now()->toDateString(); // Tanggal hari ini
        $tgl_kembali = Carbon::now()->addDays(7)->toDateString(); // Default 7 hari

        return view('peminjaman.create', compact('buku', 'tgl_pinjam', 'tgl_kembali'));
    }

    // 2. Memproses Simpan Data
    public function store(Request $request)
    {
        $tglPinjam = \Carbon\Carbon::parse($request->tanggalPeminjaman);
        $tglKembali = \Carbon\Carbon::parse($request->tanggalPengembalian);
        
        // Hitung selisih hari
        $durasi = $tglPinjam->diffInDays($tglKembali);

        if ($durasi > 7) {
            return back()->with('error', 'Maksimal peminjaman adalah 7 hari!')->withInput();
        }

        // Proses simpan data seperti biasa...
        Peminjaman::create([
            'userID' => Auth::user()->userID,
            'bukuID' => $request->bukuID,
            'tanggalPeminjaman' => $request->tanggalPeminjaman,
            'tanggalPengembalian' => $request->tanggalPengembalian,
            'statusPeminjaman' => 'dipinjam'
        ]);

        return redirect()->route('dashboard')->with('success', 'Buku berhasil dipinjam!');
    }

    public function koleksi()
    {
        $userID = Auth::user()->userID;
        
        $koleksi = Peminjaman::with('buku')
                    ->where('userID', $userID)
                    ->whereIn('statusPeminjaman', ['dipinjam', 'menunggu_kembali'])
                    ->latest()
                    ->get();

        return view('peminjaman.index', compact('koleksi'));
    }

    public function kembali($id)
    {
        $pinjam = Peminjaman::findOrFail($id);
        $pinjam->update([
            'statusPeminjaman' => 'menunggu_kembali' // Status baru
        ]);

        return back()->with('success', 'Permintaan pengembalian telah dikirim. Menunggu verifikasi petugas.');
    }

    // Fungsi untuk Admin/Petugas (Menyetujui Pengembalian)
    public function setujuiPengembalian($id)
    {
        $pinjam = Peminjaman::findOrFail($id);
        $pinjam->update([
            'statusPeminjaman' => 'dikembalikan',
            'tanggalPengembalian' => date('Y-m-d') 
        ]);

        return back()->with('success', 'Pengembalian buku telah disetujui!');
    }

    public function laporan(Request $request)
    {
        $query = Peminjaman::with(['user', 'buku']);

        if ($request->tgl_mulai) {
            $query->where('tanggalPeminjaman', '>=', $request->tgl_mulai);
        }
        if ($request->tgl_selesai) {
            $query->where('tanggalPeminjaman', '<=', $request->tgl_selesai);
        }
        if ($request->status && $request->status != 'semua') {
            $query->where('statusPeminjaman', $request->status);
        }

        $laporan = $query->latest()->get();
        
        return view('peminjaman.laporan', compact('laporan'));
    }
}