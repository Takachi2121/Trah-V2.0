@extends('admin.main')

@section('title', 'Edit List Rumah')
@section('subtitle', 'Ubah Data List Rumah dari daftar List Rumah Gue.')

@section('content')
<form action="{{ route('updateListRumah', $data->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div class="row">
        <div class="col-md-6">
            <div class="mb-4">
                <h5 class="fw-bold mb-3">Informasi Galeri</h5>
                <div class="row mb-3">
                    <div class="col-md-12">
                        <label for="nama_rumah" class="form-label">Nama Rumah</label>
                        <input type="text" class="form-control" id="nama_rumah" value="{{ $data->nama_rumah }}" name="nama" placeholder="Contoh: Cluster House" required>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-12">
                        <label for="kategori_rumah" class="form-label">Kategori Rumah</label>
                        <select name="kategori" id="kategori_rumah" class="form-select">
                            <option class="d-none" disabled selected>Pilih Kategori Rumah</option>
                            @foreach($kategori as $category)
                                <option value="{{ $category->id }}" {{ $data->kategori_id == $category->id ? 'selected' : '' }}>{{ $category->nama_kategori }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-12">
                        <label for="detail_rumah" class="form-label">Detail Rumah</label>
                        <textarea class="form-control" style="min-height: 300px" id="detail_rumah" name="detail" placeholder="Contoh: Rumah berjenis cluster adalah hunian yang dibangun dalam satu kawasan tertutup dengan sistem satu gerbang (one gate system). Setiap unit rumah memiliki desain yang seragam atau harmonis, menciptakan lingkungan yang rapi dan modern. Umumnya, perumahan cluster dilengkapi fasilitas bersama seperti taman, area bermain, dan sistem keamanan 24 jam. Konsep ini menawarkan kenyamanan, privasi, serta rasa aman bagi para penghuninya." required>{{ $data->detail_rumah }}</textarea>
                    </div>
                </div>
                <h5 class="fw-bold mb-3">Harga & Pembiayaan</h5>
                <div class="row mb-3">
                    <div class="col-md-12">
                        <label for="harga_rumah" class="form-label">Harga Rumah</label>
                        <div class="input-group mb-3">
                            <div class="input-group-prepend">
                                <span class="input-group-text">Rp.</span>
                            </div>
                            <input type="text" class="form-control" id="harga_rumah" placeholder="Contoh: 500.000.000"oninput="this.nextElementSibling.value=this.value.replace(/\D/g,'');this.value=this.value.replace(/\D/g,'').replace(/\B(?=(\d{3})+(?!\d))/g,'.');"value="{{ number_format($data->harga_rumah, 0, ',', '.') }}" required>
                            <input type="hidden" name="harga" value="{{ $data->harga_rumah }}">

                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="mb-4">
                <h5 class="fw-bold mb-3">Spesifikasi Bangunan</h5>
                <div class="row mb-3">
                    <div class="col-md-5">
                        <label for="luas_bangunan" class="mb-2">Luas Bangunan (m²)</label>
                        <input type="number" class="form-control" value="{{ $data->luas }}" id="luas_bangunan" name="luas_bangunan" placeholder="Contoh: 120" required>
                    </div>
                    <div class="col-md-5">
                        <label for="jml_kamar" class="mb-2 mt-sm-2 mt-md-0">Jumlah Kamar Tidur</label>
                        <input type="number" class="form-control" value="{{ $data->jml_kamar }}" id="jml_kamar" name="jml_kamar" placeholder="Contoh: 3" required>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-5">
                        <label for="jml_park" class="mb-2">Jumlah Carport</label>
                        <input type="number" class="form-control" value="{{ $data->park_area }}" id="jml_park" name="jml_parkir" placeholder="Contoh: 120" required>
                    </div>
                    <div class="col-md-5">
                        <label for="jml_kamarmandi" class="mb-2 mt-sm-2 mt-md-0">Jumlah Kamar Mandi</label>
                        <input type="number" class="form-control" value="{{ $data->jml_km }}" id="jml_kamarmandi" name="jml_kamar_mandi" placeholder="Contoh: 3" required>
                    </div>
                </div>
                <h5 class="fw-bold mb-3">Lokasi</h5>
                <div class="col-md-12">
                    <label for="lokasi" class="mb-2">Link Lokasi (Google Maps)</label>
                    <input type="text" class="form-control" id="lokasi" value="{{ $data->link_maps }}" name="link_lokasi" placeholder="Contoh: https://goo.gl/maps/xxxxxx" required>
                </div>

                <h5 class="fw-bold my-3">Gambar Rumah</h5>
                <div class="col-md-12">
                    <label for="gambar" class="form-label">File Gambar</label>
                    <input type="file" class="form-control" required id="gambar" name="gambar" accept=".png, .jpg">
                    <div class="form-text text-muted mt-2">
                        Note: Minimal ukuran foto 1920 x 792 dan bertipe PNG / JPG
                    </div>

                    <!-- Preview Gambar -->
                    <div class="mt-3">
                        <img id="preview-gambar" src="{{ $data->img ? asset('img/data/ListRumah/' . $data->img) : '#' }}" alt="Preview Gambar Produk" style="max-width: 220px; max-height: 220px; {{ $data->img ? '' : 'display: none;' }} border: 1px solid #ddd; padding: 5px; border-radius: 4px;">
                    </div>
                </div>

            {{-- Tombol Simpan --}}
            <div class="mt-4">
                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-floppy-disk me-2"></i> Update List Rumah
                </button>
                </div>
            </div>
        </div>
    </div>
</form>

{{-- Script preview gambar --}}
<script>
    document.getElementById('gambar').addEventListener('change', function(event) {
        const [file] = event.target.files;
        const preview = document.getElementById('preview-gambar');

        if (file) {
            preview.src = URL.createObjectURL(file);
            preview.style.display = 'block';
        } else {
            preview.src = '#';
            preview.style.display = 'none';
        }
    });
</script>
@endsection
