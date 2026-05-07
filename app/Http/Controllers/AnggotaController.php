<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use Illuminate\Http\Request;

class AnggotaController extends Controller
{
    // Tampilkan semua data
    public function index()
    {
        $anggota = Anggota::all();

        return view('anggota.index', compact('anggota'));
    }

    // Form tambah data
    public function create()
    {
        return view('anggota.create');
    }

    // Simpan data
    public function store(Request $request)
    {
        $request->validate([
            'id_anggota'     => 'required',
            'nama_anggota'   => 'required',
            'jurusan'        => 'required',
            'tanggal_lahir'  => 'required',
        ]);

        Anggota::create([
            'id_anggota'     => $request->id_anggota,
            'nama_anggota'   => $request->nama_anggota,
            'jurusan'        => $request->jurusan,
            'tanggal_lahir'  => $request->tanggal_lahir,
        ]);

        return redirect()->route('anggota.index');
    }

    // Form edit
    public function edit($id)
    {
        $anggota = Anggota::findOrFail($id);

        return view('anggota.edit', compact('anggota'));
    }

    // Update data
    public function update(Request $request, $id)
    {
        $request->validate([
            'id_anggota'     => 'required',
            'nama_anggota'   => 'required',
            'jurusan'        => 'required',
            'tanggal_lahir'  => 'required',
        ]);

        $anggota = Anggota::findOrFail($id);

        $anggota->update([
            'id_anggota'     => $request->id_anggota,
            'nama_anggota'   => $request->nama_anggota,
            'jurusan'        => $request->jurusan,
            'tanggal_lahir'  => $request->tanggal_lahir,
        ]);

        return redirect()->route('anggota.index');
    }

    // Hapus data
    public function destroy($id)
    {
        $anggota = Anggota::findOrFail($id);

        $anggota->delete();

        return redirect()->route('anggota.index');
    }
}