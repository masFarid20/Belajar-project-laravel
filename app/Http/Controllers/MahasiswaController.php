<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index()
    {
        $data = Mahasiswa::all();
        return view('data_mahasiswa.index', compact('data'));
    }

    public function create()
    {
        return view('data_mahasiswa.tambah');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'nim' => 'required|unique:mahasiswas',
            'address' => 'required'
        ]);

        Mahasiswa::create([
            'Nama' => $request->nama,
            'nim' => $request->nim,
            'adress' => $request->address
        ]);

        return redirect('/')->with('success', 'Data berhasil ditambah');
    }

    public function edit($id)
    {
        $data = Mahasiswa::findOrFail($id);
        return view('data_mahasiswa.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'Nama' => 'required',
            'nim' => 'required',
            'adress' => 'required'
        ]);

        $data = Mahasiswa::findOrFail($id);

        $data->update([
            'Nama' => $request->Nama,
            'nim' => $request->nim,
            'adress' => $request->adress
        ]);

        return redirect('/')->with('success', 'Data berhasil diupdate');
    }

    public function destroy($id)
    {
        $data = Mahasiswa::findOrFail($id);
        $data->delete();

        return redirect('/')->with('success', 'Data berhasil dihapus');
    }
}