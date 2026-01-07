<?php

namespace App\Http\Controllers;

use App\Models\AlatKesehatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AlatKesehatanController extends Controller
{
    public function index()
    {
        $data = AlatKesehatan::all();
        return view('alat-kesehatan.index', compact('data'));
    }

    public function create()
    {
        return view('alat-kesehatan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'merk' => 'required',
            'foto' => 'nullable|image|max:2048'
        ]);

        if ($request->hasFile('foto')) {
            $foto = $request->file('foto')->store('alat-kesehatan', 'public');
        }

        AlatKesehatan::create([
            'nama' => $request->nama,
            'merk' => $request->merk,
            'foto' => $foto ?? null
        ]);

        return redirect()->route('alat-kesehatan.index')
                         ->with('success', 'Data berhasil ditambahkan');
    }

    public function edit($id)
    {
        $alatKesehatan = AlatKesehatan::findOrFail($id);
        return view('alat-kesehatan.edit', compact('alatKesehatan'));
    }

    public function update(Request $request, $id)
    {
        $alatKesehatan = AlatKesehatan::findOrFail($id);

        if ($request->hasFile('foto')) {
            if ($alatKesehatan->foto) {
                Storage::disk('public')->delete($alatKesehatan->foto);
            }
            $alatKesehatan->foto = $request->file('foto')->store('alat-kesehatan', 'public');
        }

        $alatKesehatan->update([
            'nama' => $request->nama,
            'merk' => $request->merk
        ]);

        return redirect()->route('alat-kesehatan.index')
                         ->with('success', 'Data berhasil diupdate');
    }

    public function destroy($id)
    {
        $alatKesehatan = AlatKesehatan::findOrFail($id);

        if ($alatKesehatan->foto) {
            Storage::disk('public')->delete($alatKesehatan->foto);
        }

        $alatKesehatan->delete();

        return redirect()->route('alat-kesehatan.index')
                         ->with('success', 'Data berhasil dihapus');
    }
}
