<?php

namespace App\Http\Controllers;

use App\Models\Galeri;
use Cache;
use Illuminate\Http\Request;
use Str;

class TrahController extends Controller
{
    public function index(){
        $active = 'galeriTrah';
        $gallery = Cache::remember('galeri_list', now()->addMinutes(5), function(){
            return Galeri::where('type', 'trah')->get();
        });

        return view('admin.trah.galeri.galeri', compact('active', 'gallery'));
    }

    public function tambah(){
        $active = 'galeriTrah';

        return view('admin.trah.galeri.tambah', compact('active'));
    }

    public function store(Request $request){
        $data = new Galeri();

        $data->judul = $request->judul;
        $data->deskripsi = $request->caption_galeri;
        $data->type = 'trah';

        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            // Buat nama unik
            $nama_gambar = time() . '_' . $file->getClientOriginalName();
            // Simpan ke folder public/data/Galeri/Trah/
            $file->move(public_path('img/data/Galeri/Trah/'), $nama_gambar);
            // Simpan nama file ke database
            $data->gambar = $nama_gambar;
        }

        $data->save();

        Cache::forget('galeri_list');

        return redirect()->route('galeriTrah')->with('success', 'Galeri berhasil ditambahkan');
    }

    public function edit($id){
        $active = 'galeriTrah';
        $data = Galeri::findOrFail($id);

        return view('admin.trah.galeri.edit', compact('active', 'data'));
    }

    public function update(Request $request, $id){
        $data = Galeri::findOrFail($id);

        $data->judul = $request->judul;
        $data->deskripsi = $request->caption_galeri;

        if ($request->hasFile('gambar')) {
            // Path ke file lama
            $pathLama = public_path('img/data/Galeri/Trah/' . $data->gambar);

            // Hapus file lama jika ada dan file-nya masih ada di server
            if (file_exists($pathLama)) {
                unlink($pathLama);
            }

            $file = $request->file('gambar');
            // Buat nama unik
            $nama_gambar = time() . '_' . $file->getClientOriginalName();
            // Simpan ke folder public/data/Galeri/Trah/
            $file->move(public_path('img/data/Galeri/Trah/'), $nama_gambar);
            // Simpan nama file ke database
            $data->gambar = $nama_gambar;
        }

        $data->update();

        Cache::forget('galeri_list');

        return redirect()->route('galeriTrah')->with('success', 'Galeri berhasil diperbarui');
    }

    public function delete($id){
        $data = Galeri::findOrFail($id);

        // Path ke file gambar
        $pathGambar = public_path('img/data/Galeri/Trah/' . $data->gambar);

        // Hapus file gambar jika ada dan file-nya masih ada di server
        if (file_exists($pathGambar)) {
            unlink($pathGambar);
        }

        $data->delete();

        Cache::forget('galeri_list');

        return redirect()->route('galeriTrah')->with('success', 'Galeri berhasil dihapus');
    }
}
