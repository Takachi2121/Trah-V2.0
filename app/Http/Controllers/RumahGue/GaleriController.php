<?php

namespace App\Http\Controllers\RumahGue;

use App\Models\Galeri;
use Cache;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class GaleriController extends Controller
{
    public function index(){
        $active = 'galeriRumah';
        $gallery = Cache::remember('galeri_rumah_all', 60, function () {
            return Galeri::where('type', 'rumahgue')->get();
        });
        return view('admin.rumahgue.galeri.galeri', compact('active', 'gallery'));
    }


    public function tambah(){
        $active = 'galeriRumah';
        return view('admin.rumahgue.galeri.tambah', compact('active'));
    }

    public function store(Request $request){
        $data = new Galeri();

        $data->judul = $request->judul;
        $data->deskripsi = $request->caption_galeri;
        $data->type = 'rumahgue';

        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            // Buat nama unik
            $nama_gambar = time() . '_' . $file->getClientOriginalName();
            // Simpan ke folder public/data/Galeri/RumahGue/
            $file->move(public_path('img/data/Galeri/RumahGue/'), $nama_gambar);
            // Simpan nama file ke database
            $data->gambar = $nama_gambar;
        }

        $data->save();

        Cache::forget('galeri_rumah_all');

        return redirect()->route('galeriRumah')->with('success', 'Galeri berhasil ditambahkan');
    }

    public function edit($id){
        $active = 'galeriRumah';
        $data = Galeri::findOrFail($id);

        return view('admin.rumahgue.galeri.edit', compact('active', 'data'));
    }

    public function update(Request $request, $id){
        $data = Galeri::findOrFail($id);

        $data->judul = $request->judul;
        $data->deskripsi = $request->caption_galeri;

        if ($request->hasFile('gambar')) {
            if($filePath = public_path('img/data/Galeri/RumahGue/' . $data->gambar)){
                if (file_exists($filePath)) {
                    unlink($filePath);
                }
            }
            $file = $request->file('gambar');
            // Buat nama unik
            $nama_gambar = time() . '_' . $file->getClientOriginalName();
            // Simpan ke folder public/data/Galeri/RumahGue/
            $file->move(public_path('img/data/Galeri/RumahGue/'), $nama_gambar);
            // Simpan nama file ke database
            $data->gambar = $nama_gambar;
        }

        $data->save();

        Cache::forget('galeri_rumah_all');

        return redirect()->route('galeriRumah')->with('success', 'Galeri berhasil diupdate');
    }

    public function delete($id){
        $data = Galeri::findOrFail($id);

        // Path ke file gambar
        $pathGambar = public_path('img/data/Galeri/RumahGue/' . $data->gambar);

        // Hapus file gambar jika ada dan file-nya masih ada di server
        if (file_exists($pathGambar)) {
            unlink($pathGambar);
        }

        $data->delete();

        Cache::forget('galeri_rumah_all');

        return response()->json(['success' => true, 'message' => 'Galeri berhasil dihapus']);;
    }
}
