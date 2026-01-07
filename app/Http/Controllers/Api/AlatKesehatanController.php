<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AlatKesehatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AlatKesehatanController extends Controller
{
    // GET: semua data
    public function index()
    {
        return response()->json([
            'success' => true,
            'data' => AlatKesehatan::all()
        ], 200);
    }

    // POST: simpan data
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'merk' => 'required',
            'foto' => 'nullable|image|mimes:jpg,png,jpeg|max:2048'
        ]);

        if ($request->hasFile('foto')) {
            $foto = $request->file('foto')->store('alat-kesehatan', 'public');
        }

        $data = AlatKesehatan::create([
            'nama' => $request->nama,
            'merk' => $request->merk,
            'foto' => $foto ?? null
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Data berhasil ditambahkan',
            'data' => $data
        ], 201);
    }

    // GET: detail by id
    public function show($id)
    {
        $data = AlatKesehatan::find($id);

        if (!$data) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $data
        ], 200);
    }

    // PUT: update data
    public function update(Request $request, $id)
    {
        $data = AlatKesehatan::find($id);

        if (!$data) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak ditemukan'
            ], 404);
        }

        if ($request->hasFile('foto')) {
            if ($data->foto) {
                Storage::disk('public')->delete($data->foto);
            }
            $data->foto = $request->file('foto')->store('alat-kesehatan', 'public');
        }

        $data->update([
            'nama' => $request->nama ?? $data->nama,
            'merk' => $request->merk ?? $data->merk,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Data berhasil diupdate',
            'data' => $data
        ], 200);
    }

    // DELETE
    public function destroy($id)
    {
        $data = AlatKesehatan::find($id);

        if (!$data) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak ditemukan'
            ], 404);
        }

        if ($data->foto) {
            Storage::disk('public')->delete($data->foto);
        }

        $data->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data berhasil dihapus'
        ], 200);
    }
}
