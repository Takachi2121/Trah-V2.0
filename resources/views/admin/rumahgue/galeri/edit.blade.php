@extends('admin.main')

@section('title', 'Tambah Galeri')
@section('subtitle', 'Tambahkan Galeri baru ke dalam daftar Galeri Andalanku.')

@section('content')
<form action="{{ route('updateGaleriRumah', $data->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div class="row">
        <div class="col-md-6">
            <div class="mb-4">
                <h5 class="fw-bold mb-3">Informasi Galeri</h5>
                <div class="row mb-3">
                    <div class="col-md-12">
                        <label for="judul" class="form-label">Judul Gambar</label>
                        <input type="text" class="form-control" id="judul" name="judul" value="{{ $data->judul }}" placeholder="Contoh: Cluster House">
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-12">
                        <label for="caption_galeri" class="form-label">Caption Gambar</label>
                        <textarea class="form-control" style="min-height: 300px" id="caption_galeri" name="caption_galeri" placeholder="Contoh: Rumah berjenis cluster adalah hunian yang dibangun dalam satu kawasan tertutup dengan sistem satu gerbang (one gate system). Setiap unit rumah memiliki desain yang seragam atau harmonis, menciptakan lingkungan yang rapi dan modern. Umumnya, perumahan cluster dilengkapi fasilitas bersama seperti taman, area bermain, dan sistem keamanan 24 jam. Konsep ini menawarkan kenyamanan, privasi, serta rasa aman bagi para penghuninya.">{{ $data->deskripsi }}</textarea>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-9">
                        <label for="gambar" class="form-label">File Gambar </label>
                        <input type="file" class="form-control" required id="gambar" name="gambar" accept=".png, .jpg">
                        <div class="form-text text-muted mt-2">
                            Note: Minimal ukuran foto 1920 x 792 dan bertipe PNG / JPG
                        </div>

                        <!-- Preview Gambar -->
                        <div class="mt-3">
                            <img
                                id="preview-gambar"
                                src="{{ $data->gambar ? asset('img/data/Galeri/RumahGue/' . $data->gambar) : '#' }}"
                                alt="Preview Gambar Produk"
                                style="max-width: 220px; max-height: 220px; {{ $data->gambar ? '' : 'display: none;' }} border: 1px solid #ddd; padding: 5px; border-radius: 4px;">
                        </div>
                    </div>
                </div>

                {{-- Tombol Simpan --}}
                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="fa-solid fa-floppy-disk me-2"></i> Simpan Galeri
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
