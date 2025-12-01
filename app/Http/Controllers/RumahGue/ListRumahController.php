<?php

namespace App\Http\Controllers\RumahGue;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\ListRumah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class ListRumahController extends Controller
{
    public function index()
    {
        $active = 'listRumah';
        $list = Cache::remember('list_rumah_all', 60, function () {
            return ListRumah::all();
        });
        return view('admin.rumahgue.list.listRumah', compact('active', 'list'));
    }

    public function tambah(){
        $active = 'listRumah';
        $kategori = Kategori::all();
        return view('admin.rumahgue.list.tambah', compact('active', 'kategori'));
    }

    public function store(Request $request){
        $data = new ListRumah();

        $data->nama_rumah = $request->nama;
        $data->kategori_id = $request->kategori;
        $data->detail_rumah = $request->detail;
        $data->harga_rumah = $request->harga;
        $data->link_maps = $request->link_lokasi;
        $data->jml_kamar = $request->jml_kamar;
        $data->jml_km = $request->jml_kamar_mandi;
        $data->luas = $request->luas_bangunan;
        $data->park_area = $request->jml_parkir;

        if($request->hasFile('gambar')){
            $file = $request->file('gambar');
            $filename = time().'_'.$file->getClientOriginalName();
            $file->move(public_path('img/data/ListRumah/'), $filename);
            $data->img = $filename;
        }

        $data->save();

        Cache::forget('list_rumah_all');

        return redirect()->route('listRumah')->with('success', 'Data List Rumah berhasil ditambahkan.');
    }

    public function edit($id){
        $active = 'listRumah';
        $kategori = Kategori::all();
        $data = ListRumah::findOrFail($id);
        return view('admin.rumahgue.list.edit', compact('active', 'kategori', 'data'));
    }

    public function update(Request $request, $id){
        $data = ListRumah::findOrFail($id);

        $data->nama_rumah = $request->nama;
        $data->kategori_id = $request->kategori;
        $data->detail_rumah = $request->detail;
        $data->harga_rumah = $request->harga;
        $data->link_maps = $request->link_lokasi;
        $data->jml_kamar = $request->jml_kamar;
        $data->jml_km = $request->jml_kamar_mandi;
        $data->luas = $request->luas_bangunan;
        $data->park_area = $request->jml_parkir;

        if($request->hasFile('gambar')){
            if ($data->img) {
                $oldImagePath = public_path('img/data/ListRumah/' . $data->img);
                if (file_exists($oldImagePath)) {
                    unlink($oldImagePath);
                }
            }
            $file = $request->file('gambar');
            $filename = time().'_'.$file->getClientOriginalName();
            $file->move(public_path('img/data/ListRumah/'), $filename);
            $data->img = $filename;
        }

        $data->update();

        Cache::forget('list_rumah_all');

        return redirect()->route('listRumah')->with('success', 'Data List Rumah berhasil diupdate.');
    }

    public function destroy($id){
        $data = ListRumah::findOrFail($id);

        if ($data->img) {
            $oldImagePath = public_path('img/data/ListRumah/' . $data->img);
            if (file_exists($oldImagePath)) {
                unlink($oldImagePath);
            }
        }

        $data->delete();

        Cache::forget('list_rumah_all');

        return response()->json(['success' => true, 'message' => 'Data List Rumah berhasil dihapus.']);
    }
}
