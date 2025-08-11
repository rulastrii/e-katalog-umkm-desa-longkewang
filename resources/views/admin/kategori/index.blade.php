@extends('layouts.admin')

@section('title', 'Kategori Produk')

@section('content')
<div class="wrapper-kategori">
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-2 gap-sm-3 mb-4 px-2">

    <!-- Judul -->
    <h2 class="fs-4 fw-semibold text-success d-flex align-items-center mb-0">
        <i class="fa fa-leaf me-2 fs-5"></i> Kategori Produk Desa
    </h2>

    <!-- Tombol Tambah -->
    <button type="button" class="btn btn-outline-success shadow-sm d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#modalTambah">
        <i class="fa fa-plus me-2"></i>
        <span class="d-none d-sm-inline">Tambah Kategori</span>
        <span class="d-inline d-sm-none">Tambah</span>
    </button>

</div>


    <div class="card border-0 shadow-sm rounded-3">
        <div class="table-responsive p-2">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 50px;">#</th>
                        <th>Nama Kategori</th>
                        <th>Dibuat</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kategori as $index => $item)
                    <tr>
                        <td>{{ $kategori->firstItem() + $index }}</td>
                        <td>
                            <span class="fw-medium text-primary">
                                <i class="ti ti-tag me-1"></i> {{ $item->nama_kategori }}
                            </span>
                        </td>
                        <td>
                            <span class="badge bg-light text-secondary border">
                                {{ $item->created_at->format('d M Y') }}
                            </span>
                        </td>
                        <td class="text-end">
                            <!-- Tombol Edit -->
                            <button 
                                class="btn btn-sm btn-outline-warning btnEditKategori"
                                data-id="{{ $item->id }}"
                                data-nama="{{ $item->nama_kategori }}"
                                data-url="{{ route('admin.kategori.update', $item->id) }}"
                                data-bs-toggle="modal"
                                data-bs-target="#editModalKategori"
                                data-bs-toggle="tooltip"
                                title="Edit Kategori"
                            >
                                <i class="fa fa-pen-to-square"></i>
                            </button>

                            <!-- Form Hapus -->
                            <form action="{{ route('admin.kategori.destroy', $item->id) }}" method="POST" class="d-inline form-delete">
                                @csrf
                                @method('DELETE')
                                <button 
                                    type="submit" 
                                    class="btn btn-sm btn-outline-danger"
                                    data-bs-toggle="tooltip"
                                    title="Hapus Kategori"
                                >
                                    <i class="fa fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted py-4">
                            <i class="ti ti-info-circle fs-5"></i><br>
                            Belum ada kategori yang ditambahkan.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

        </div>
    </div>
	
	<!-- Pagination Area -->
<div class="d-flex justify-content-between align-items-center mt-3 px-2 flex-wrap">

    <!-- KIRI: Teks Showing -->
    <div class="text-muted small mb-2">
        Showing {{ $kategori->firstItem() }} to {{ $kategori->lastItem() }} of {{ $kategori->total() }} results
    </div>

    <!-- KANAN: Tombol Pagination -->
    <div class="mb-2">
        {{ $kategori->onEachSide(1)->links('vendor.pagination.simple-bootstrap-5') }}
    </div>

</div>


</div>

<!-- Modal Tambah Kategori -->
<div class="modal fade" id="modalTambah" tabindex="-1" aria-labelledby="modalTambahLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('admin.kategori.store') }}" method="POST" class="modal-content border-0 shadow rounded-3">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title d-flex align-items-center" id="modalTambahLabel">
                    <i class="fa fa-plus-circle text-success me-2 fs-5"></i> Tambah Kategori Produk
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label for="nama_kategori" class="form-label">Nama Kategori</label>
                    <input type="text" class="form-control" id="nama_kategori" name="nama_kategori" placeholder="Masukkan nama kategori" required>
                </div>
            </div>
            <div class="modal-footer justify-content-between">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                    <i class="fa fa-times me-1"></i> Batal
                </button>
                <button type="submit" class="btn btn-success">
                    <i class="fa fa-check me-1"></i> Simpan
                </button>
            </div>
        </form>
    </div>
</div>



<!-- Modal Edit -->
<div class="modal fade" id="editModalKategori" tabindex="-1" aria-labelledby="editModalKategoriLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" class="modal-content border-0 shadow rounded-3" id="editKategoriForm">
            @csrf
            @method('PUT')
            <div class="modal-header">
                <h5 class="modal-title d-flex align-items-center" id="editModalKategoriLabel">
                    <i class="fa fa-edit text-warning me-2 fs-5"></i> Edit Kategori Produk
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label for="edit_nama_kategori" class="form-label">Nama Kategori</label>
                    <input type="text" class="form-control" id="edit_nama_kategori" name="nama_kategori" placeholder="Edit nama kategori" required>
                </div>
            </div>
            <div class="modal-footer justify-content-between">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                    <i class="fa fa-times me-1"></i> Batal
                </button>
                <button type="submit" class="btn btn-warning text-white">
                    <i class="fa fa-save me-1"></i> Update
                </button>
            </div>
        </form>
    </div>
</div>



<!-- Script untuk Isi Data Edit -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const editButtons = document.querySelectorAll('.btnEditKategori');
        const form = document.getElementById('editKategoriForm');
        const namaInput = document.getElementById('edit_nama_kategori');

        editButtons.forEach(button => {
            button.addEventListener('click', function () {
                const id = this.getAttribute('data-id');
                const nama = this.getAttribute('data-nama');
                const url = this.getAttribute('data-url');

                form.setAttribute('action', url);
                namaInput.value = nama;
            });
        });
    });
</script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.form-delete').forEach(form => {
            form.addEventListener('submit', function (e) {
                e.preventDefault();

                Swal.fire({
                    title: 'Apakah Anda yakin?',
                    text: "Data yang dihapus tidak dapat dikembalikan!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Ya, hapus!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });
    });
</script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    });
</script>


@endsection
