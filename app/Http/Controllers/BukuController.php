<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    // Menampilkan daftar data buku (/buku)
    public function index()
    {
        $buku = Buku::all();
        return view('buku.index', compact('buku'));
    }

    // Menampilkan form tambah buku (/buku/create)
    public function create()
    {
        $kategoriList = ['Fiksi', 'Non Fiksi', 'Pendidikan', 'Teknologi', 'Sejarah'];
        return view('buku.create', compact('kategoriList'));
    }

    // Soal 3c & 4c: Validasi required, simpan ke database, redirect ke /buku + flash message
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_buku'  => 'required|string|unique:buku,kode_buku',
            'judul_buku' => 'required|string|max:255',
            'kategori'   => 'required|in:Fiksi,Non Fiksi,Pendidikan,Teknologi,Sejarah',
        ]);

        Buku::create($validated);

        return redirect('/buku')->with('success', 'Data berhasil ditambahkan');
    }
}