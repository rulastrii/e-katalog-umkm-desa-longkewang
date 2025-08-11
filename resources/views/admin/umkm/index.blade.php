@extends('layouts.admin')

@section('title', 'Data UMKM')

@section('content')
<div class="wrapper-umkm">
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-2 gap-sm-3 mb-4 px-2">

        <!-- Judul -->
        <h2 class="fs-4 fw-semibold text-success d-flex align-items-center mb-0">
            <i class="fa fa-store me-2 fs-5"></i> Data UMKM
        </h2>

        <!-- Tombol Tambah -->
        <button type="button" class="btn btn-outline-success shadow-sm d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#modalTambahUMKM">
            <i class="fa fa-plus me-2"></i>
            <span class="d-none d-sm-inline">Tambah UMKM</span>
            <span class="d-inline d-sm-none">Tambah</span>
        </button>
    </div>

    <div class="card border-0 shadow-sm rounded-3">
        <div class="table-responsive p-2">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 50px;">#</th>
                        <th>Logo</th>
                        <th>Nama UMKM</th>
                        <th>Pemilik</th>
                        <th>No. WA</th>
                        <th>Email</th>
                        <th>Dibuat</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($umkm as $index => $item)
                    <tr>
                        <td>{{ $umkm->firstItem() + $index }}</td>
                        <td>
                            @if($item->foto_logo)
                                <img src="{{ asset('storage/'.$item->foto_logo) }}" alt="Logo" class="rounded" style="width:40px; height:40px; object-fit:cover;">
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td class="fw-medium text-primary">
                            <i class="fa fa-store-alt me-1"></i> {{ $item->nama_umkm }}
                        </td>
                        <td>{{ $item->pemilik }}</td>
                        <td>{{ $item->no_wa ?? '-' }}</td>
                        <td>{{ $item->email ?? '-' }}</td>
                        <td>
                            <span class="badge bg-light text-secondary border">
                                {{ \Carbon\Carbon::parse($item->created_at)->format('d M Y') }}
                            </span>
                        </td>
                        <td class="text-end">
                            <!-- Edit -->
                            <button 
                                class="btn btn-sm btn-outline-warning btnEditUMKM"
                                data-id="{{ $item->id }}"
                                data-nama="{{ $item->nama_umkm }}"
                                data-pemilik="{{ $item->pemilik }}"
                                data-deskripsi="{{ $item->deskripsi }}"
                                data-alamat="{{ $item->alamat }}"
                                data-no_wa="{{ $item->no_wa }}"
                                data-email="{{ $item->email }}"
                                data-url="{{ route('admin.umkm.update', $item->id) }}"
                                data-bs-toggle="modal"
                                data-bs-target="#editModalUMKM"
                                title="Edit UMKM"
                            >
                                <i class="fa fa-pen-to-square"></i>
                            </button>

                            <!-- Hapus -->
                            <form action="{{ route('admin.umkm.destroy', $item->id) }}" method="POST" class="d-inline form-delete">
                                @csrf
                                @method('DELETE')
                                <button 
                                    type="submit" 
                                    class="btn btn-sm btn-outline-danger"
                                    title="Hapus UMKM"
                                >
                                    <i class="fa fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">
                            <i class="fa fa-info-circle fs-5"></i><br>
                            Belum ada data UMKM.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    <div class="d-flex justify-content-between align-items-center mt-3 px-2 flex-wrap">
        <div class="text-muted small mb-2">
            Showing {{ $umkm->firstItem() }} to {{ $umkm->lastItem() }} of {{ $umkm->total() }} results
        </div>
        <div class="mb-2">
            {{ $umkm->onEachSide(1)->links('vendor.pagination.simple-bootstrap-5') }}
        </div>
    </div>
</div>

<!-- Modal Tambah UMKM -->
<div class="modal fade" id="modalTambahUMKM" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('admin.umkm.store') }}" method="POST" enctype="multipart/form-data" class="modal-content border-0 shadow rounded-3">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fa fa-plus-circle text-success me-2"></i> Tambah UMKM
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Nama UMKM</label>
                    <input type="text" name="nama_umkm" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Pemilik</label>
                    <input type="text" name="pemilik" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control"></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Alamat</label>
                    <textarea name="alamat" class="form-control"></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">No. WA</label>
                    <input type="text" name="no_wa" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label">Foto Logo</label>
                    <input type="file" name="foto_logo" class="form-control">
                </div>
            </div>
            <div class="modal-footer justify-content-between">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-success">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit UMKM -->
<div class="modal fade" id="editModalUMKM" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" enctype="multipart/form-data" class="modal-content border-0 shadow rounded-3" id="editUMKMForm">
            @csrf
            @method('PUT')
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fa fa-edit text-warning me-2"></i> Edit UMKM
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Nama UMKM</label>
                    <input type="text" name="nama_umkm" id="edit_nama_umkm" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Pemilik</label>
                    <input type="text" name="pemilik" id="edit_pemilik" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" id="edit_deskripsi" class="form-control"></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Alamat</label>
                    <textarea name="alamat" id="edit_alamat" class="form-control"></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">No. WA</label>
                    <input type="text" name="no_wa" id="edit_no_wa" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" id="edit_email" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label">Foto Logo (Opsional)</label>
                    <input type="file" name="foto_logo" class="form-control">
                </div>
            </div>
            <div class="modal-footer justify-content-between">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-warning text-white">Update</button>
            </div>
        </form>
    </div>
</div>

<!-- Script -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.btnEditUMKM').forEach(button => {
            button.addEventListener('click', function () {
                const form = document.getElementById('editUMKMForm');
                form.setAttribute('action', this.getAttribute('data-url'));
                document.getElementById('edit_nama_umkm').value = this.getAttribute('data-nama');
                document.getElementById('edit_pemilik').value = this.getAttribute('data-pemilik');
                document.getElementById('edit_deskripsi').value = this.getAttribute('data-deskripsi');
                document.getElementById('edit_alamat').value = this.getAttribute('data-alamat');
                document.getElementById('edit_no_wa').value = this.getAttribute('data-no_wa');
                document.getElementById('edit_email').value = this.getAttribute('data-email');
            });
        });

        document.querySelectorAll('.form-delete').forEach(form => {
            form.addEventListener('submit', function (e) {
                e.preventDefault();
                Swal.fire({
                    title: 'Yakin hapus?',
                    text: "Data yang dihapus tidak dapat dikembalikan.",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Ya, hapus!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) form.submit();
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
