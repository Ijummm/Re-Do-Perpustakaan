<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\User;
use App\Models\Peminjaman;
use App\Models\KategoriBuku;
use App\Models\KategoriBukuRelasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BukuController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();
        
        $data = [
            'totalBuku' => Buku::count(),
            'totalUser' => User::count(),
            'totalPinjam' => Peminjaman::where('statusPeminjaman', 'dipinjam')->count(),
        ];
        $bukuTersedia = Buku::with('kategoriRelasi.kategori')->latest()->take(8)->get();

    return view('dashboard', compact('user', 'data', 'bukuTersedia'));
    }

    public function index()
    {
        $buku = Buku::all();
        return view('buku.index', compact('buku'));
    }

    public function create()
    {
        if (Auth::user()->role == 'peminjam') {
            return redirect('/dashboard')->with('error', 'Akses ditolak.');
        }

        $kategori = KategoriBuku::all();
        
        return view('buku.create', compact('kategori'));
    }

    public function store(Request $request)
{
    $request->validate([
        'judul'       => 'required',
        'penulis'     => 'required',
        'penerbit'    => 'required',
        'tahunTerbit' => 'required|integer',
        'kategoriID'  => 'required' // Menambah validasi kategori
    ]);

    // 1. Simpan ke tabel buku
    $buku = Buku::create([
        'judul'       => $request->judul,
        'penulis'     => $request->penulis,
        'penerbit'    => $request->penerbit,
        'tahunTerbit' => $request->tahunTerbit,
    ]);

    KategoriBukuRelasi::create([
        'bukuID'     => $buku->bukuID,
        'kategoriID' => $request->kategoriID
    ]);

    return redirect()->route('buku.index')->with('success', 'Buku dan Kategori berhasil disimpan!');
}

    public function edit($id)
    {
        $buku = Buku::findOrFail($id);
        return view('buku.edit', compact('buku'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'judul'       => 'required|string|max:255',
            'penulis'     => 'required|string|max:255',
            'penerbit'    => 'required|string|max:255',
            'tahunTerbit' => 'required|integer|digits:4',
        ]);

        $buku = Buku::findOrFail($id);
        $buku->update($request->all());

        return redirect()->route('buku.index')->with('success', 'Data buku berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $buku = Buku::findOrFail($id);
        $buku->delete();

        return redirect()->route('buku.index')->with('success', 'Buku berhasil dihapus!');
    }
    
}