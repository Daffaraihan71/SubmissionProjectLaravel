<?php

namespace App\Http\Controllers;
use App\Models\Jurusan;
use Illuminate\Http\Request;


class JurusanController extends Controller
{
    public function index()
    
    {
        $jurusans = Jurusan::all();
        return view('jurusan.index', compact('jurusans'));
    }

    public function create()
    {
        return view('jurusan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|string|max:20|unique:jurusans,code',
            'nama' => 'required|string|max:100',
        ]);

        Jurusan::create([
            'code' => $request->code,
            'nama' => $request->nama,
        ]);

        return redirect()->route('jurusan.index')
            ->with('success', 'Data jurusan berhasill ditambahkan.');
    }

    public function edit($id)
    {
        $jurusan = Jurusan::findOrFail($id);

        return view('jurusan.edit',
            compact('jurusan'));
    }

   public function update(Request $request, $id)
{
    $jurusan = Jurusan::findOrFail($id);

    $request->validate([
        'code' => 'required|string|max:20|unique:jurusans,code,' . $id,
        'nama' => 'required|string|max:100',
        'jenjang' => 'required|in:S1,S2,S3',
        'akreditasi' => 'required|in:Unggul,Terakreditasi',
        'keterangan' => 'nullable|string',
    ]);

    $jurusan->update([
        'code' => $request->code,
        'nama' => $request->nama,
        'jenjang' => $request->jenjang,
        'akreditasi' => $request->akreditasi,
        'keterangan' => $request->keterangan,
    ]);

    return redirect()->route('jurusan.index')
        ->with('success', 'Data jurusan berhasil diubah.');
}
}
