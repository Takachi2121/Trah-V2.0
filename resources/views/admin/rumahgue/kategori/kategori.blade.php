@extends('admin.main')

@section('title', 'Kategori')
@section('subtitle', 'Kelola Kategori Rumah Gue di sini.')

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
        <input type="text" id="search-nama" class="form-control" placeholder="Cari berdasarkan nama kategori...">
    </div>
    <div class="col-auto">
        <button onclick="tambahKategori()" class="btn btn-primary">
            <i class="fa-solid fa-plus"></i>
            <span class="fw-semibold">Tambah Data</span>
        </button>
    </div>
    <script>
        function tambahKategori(){
            Swal.fire({
                title: 'Tambah Kategori Baru',
                input: 'text',
                inputLabel: 'Nama Kategori',
                inputPlaceholder: 'Masukkan nama kategori',
                showCancelButton: true,
                confirmButtonText: 'Simpan',
                preConfirm: (namaKategori) => {
                    if (!namaKategori) {
                        Swal.showValidationMessage('Nama kategori tidak boleh kosong');
                    }
                    return namaKategori;
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    const namaKategori = result.value;

                    // Kirim data ke server menggunakan fetch API
                    fetch("{{ route('storeKategoriRumah') }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({ nama_kategori: namaKategori })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            Swal.fire('Berhasil', data.success, 'success').then(() => {
                                location.reload();
                            });
                        } else {
                            Swal.fire('Gagal', 'Terjadi kesalahan saat menyimpan kategori.', 'error');
                        }
                    })
                    .catch(error => {
                        Swal.fire('Gagal', 'Terjadi kesalahan saat menyimpan kategori.', 'error');
                    });
                }
            });
        }
    </script>
</div>

<div class="row mt-3">
    <div class="col-12">
        <div class="table-responsive">
            <table id="produk-table" class="table table-striped table-bordered nowrap" style="width:100%">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Nama Kategori</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($kategori as $index => $data)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ Str::limit($data->nama_kategori, 30, '...') }}</td>
                        <td>
                            <div class="d-flex gap-2">
                                <button onclick="editKategori({{ $data->id }}, '{{ $data->nama_kategori }}')" class="btn btn-sm btn-primary">
                                    <i class="fa-solid fa-pen"></i>
                                </button>
                                <button type="button" onclick="hapusData({{ $data->id }}, 'kategori')" class="btn btn-sm btn-danger">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </div>
                            <script>
                                function editKategori(id, currentName){
                                    Swal.fire({
                                        title: 'Edit Kategori',
                                        input: 'text',
                                        inputLabel: 'Nama Kategori',
                                        inputValue: currentName,
                                        showCancelButton: true,
                                        confirmButtonText: 'Simpan',
                                        preConfirm: (namaKategori) => {
                                            if (!namaKategori) {
                                                Swal.showValidationMessage('Nama kategori tidak boleh kosong');
                                            }
                                            return namaKategori;
                                        }
                                    }).then((result) => {
                                        if (result.isConfirmed) {
                                            fetch(`/adminTrahPropertindo/kategori/update/${id}`, {
                                                method: 'PUT',
                                                headers: {
                                                    'Content-Type': 'application/json',
                                                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                                },
                                                body: JSON.stringify({ nama_kategori: result.value })
                                            })
                                            .then(r => r.json())
                                            .then(data => {
                                                if (data.success) {
                                                    Swal.fire('Berhasil', data.success, 'success')
                                                        .then(() => location.reload());
                                                } else {
                                                    Swal.fire('Gagal', 'Terjadi kesalahan.', 'error');
                                                }
                                            })
                                            .catch(() => Swal.fire('Gagal', 'Terjadi kesalahan.', 'error'));
                                        }
                                    });
                                }
                            </script>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

