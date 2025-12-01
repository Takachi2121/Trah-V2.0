@extends('admin.main')

@section('title', 'List Rumah')
@section('subtitle', 'Kelola List Rumah Gue di sini.')

@section('content')
@if (session('success'))
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        const Toast = Swal.mixin({
        toast: true,
        position: "bottom-end",
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.onmouseenter = Swal.stopTimer;
            toast.onmouseleave = Swal.resumeTimer;
        }
        });
        Toast.fire({
            icon: "success",
            title: "{{ session('success') }}"
        });
    </script>
@endif
<div class="row d-flex justify-content-between align-items-center">
    <div class="col-6">
        <input type="text" id="search-nama" class="form-control" placeholder="Cari berdasarkan nama rumah...">
    </div>
    <div class="col-auto">
        <a href="{{ route('tambahListRumah') }}" class="btn btn-primary">
            <i class="fa-solid fa-plus"></i>
            <span class="fw-semibold">Tambah Data</span>
        </a>
    </div>
</div>

<div class="row mt-3">
    <div class="col-12">
        <div class="table-responsive">
            <table id="produk-table" class="table table-striped table-bordered nowrap" style="width:100%">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Nama Rumah</th>
                        <th>Kategori</th>
                        <th>Detail Rumah</th>
                        <th>Harga Rumah</th>
                        <th>Link Maps</th>
                        <th>Gambar</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($list as $index => $data)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ Str::limit($data->nama_rumah, 30, '...') }}</td>
                        <td>{{ Str::limit($data->kategori->nama_kategori, 30, '...') }}</td>
                        <td>{{ Str::limit($data->detail_rumah, 30, '...') }}</td>
                        <td>Rp. {{ number_format($data->harga_rumah, 0, ',', '.') }}</td>
                        <td>
                            <a href="{{ $data->link_maps }}" class="text-decoration-none" target="_blank">
                                <i class="fa-solid fa-link"></i>
                                <span class="fw-semibold">Lihat Lokasi</span>
                            </a>
                        </td>
                        <td>
                            <img src="{{ asset('img/data/ListRumah/' . $data->img) }}" class="img-fluid" loading="lazy" alt="Gambar Produk" width="80"/>
                        </td>
                        <td>
                            <div class="d-flex gap-2">
                                <a href="{{ route('editListRumah', $data->id) }}" class="btn btn-sm btn-primary">
                                    <i class="fa-solid fa-pen"></i>
                                </a>
                                <button type="button" onclick="hapusData({{ $data->id }}, 'list-rumah')" class="btn btn-sm btn-danger">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

