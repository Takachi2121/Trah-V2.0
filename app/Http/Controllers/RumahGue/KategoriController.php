<?php

namespace App\Http\Controllers\RumahGue;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function index()
    {
        $active = 'kategori';
        $kategori = Kategori::all();

        return view('admin.rumahgue.kategori.kategori', compact('active', 'kategori'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:255',
        ]);

        Kategori::create([
            'nama_kategori' => $request->nama_kategori,
        ]);
        return response()->json(['success' => 'Kategori berhasil ditambahkan.']);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:255',
        ]);

        $kategori = Kategori::findOrFail($id);
        $kategori->update([
            'nama_kategori' => $request->nama_kategori,
        ]);

        return response()->json(['success' => 'Kategori berhasil diperbarui.']);
    }

    public function destroy($id)
    {
        $kategori = Kategori::findOrFail($id);
        $kategori->delete();

        return response()->json(['success' => 'Kategori berhasil dihapus.']);
    }
}
