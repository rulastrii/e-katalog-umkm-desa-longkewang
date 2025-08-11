@extends('layouts.admin')

@section('title', 'Profil Desa')

@section('content')
<div class="wrapper-profil-desa">
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-2 gap-sm-3 mb-4 px-2">
        <!-- Judul -->
        <h2 class="fs-4 fw-semibold text-success d-flex align-items-center mb-0">
            <i class="fa fa-home me-2 fs-5"></i> Profil Desa
        </h2>

        <!-- Tombol Tambah -->
        <button type="button" class="btn btn-outline-success shadow-sm d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#modalTambahProfilDesa">
            <i class="fa fa-plus me-2"></i>
            <span class="d-none d-sm-inline">Tambah Profil</span>
            <span class="d-inline d-sm-none">Tambah</span>
        </button>
    </div>

    <div class="card border-0 shadow-sm rounded-3">
        <div class="table-responsive p-2">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 50px;">#</th>
                        <th>Foto</th>
                        <th>Nama Desa</th>
                        <th>Kepala Desa</th>
                        <th>Deskripsi</th>
                        <th>Diperbarui</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($profilDesa as $index => $item)
                    <tr>
                        <td>{{ $profilDesa->firstItem() + $index }}</td>
                        <td>
                            @if($item->foto_desa)
                                <img src="{{ asset('storage/'.$item->foto_desa) }}" alt="Foto Desa" class="rounded" style="width:40px; height:40px; object-fit:cover;">
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td class="fw-medium text-primary">
                            <i class="fa fa-map-marker-alt me-1"></i> {{ $item->nama_desa }}
                        </td>
                        <td>{{ $item->kepala_desa ?? '-' }}</td>
                        <td class="text-truncate" style="max-width: 250px;">{{ $item->deskripsi ?? '-' }}</td>
                        <td>
                            <span class="badge bg-light text-secondary border">
                                {{ \Carbon\Carbon::parse($item->updated_at)->format('d M Y') }}
                            </span>
                        </td>
                        <td class="text-end">
                            <!-- Edit -->
                            <button 
                                class="btn btn-sm btn-outline-warning btnEditProfilDesa"
                                data-id="{{ $item->id }}"
                                data-nama="{{ $item->nama_desa }}"
                                data-kepala="{{ $item->kepala_desa }}"
                                data-deskripsi="{{ $item->deskripsi }}"
                                data-url="{{ route('admin.profile_desa.update', $item->id) }}"
                                data-bs-toggle="modal"
                                data-bs-target="#editModalProfilDesa"
                                title="Edit Profil Desa"
                            >
                                <i class="fa fa-pen-to-square"></i>
                            </button>

                            <!-- Hapus -->
                            <form action="{{ route('admin.profile_desa.destroy', $item->id) }}" method="POST" class="d-inline form-delete">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus Profil Desa">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            <i class="fa fa-info-circle fs-5"></i><br>
                            Belum ada data profil desa.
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
            Showing {{ $profilDesa->firstItem() }} to {{ $profilDesa->lastItem() }} of {{ $profilDesa->total() }} results
        </div>
        <div class="mb-2">
            {{ $profilDesa->onEachSide(1)->links('vendor.pagination.simple-bootstrap-5') }}
        </div>
    </div>
</div>

<!-- Modal Tambah Profil Desa -->
<div class="modal fade" id="modalTambahProfilDesa" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('admin.profile_desa.store') }}" method="POST" enctype="multipart/form-data" class="modal-content border-0 shadow rounded-3">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title"><i class="fa fa-plus-circle text-success me-2"></i> Tambah Profil Desa</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Nama Desa</label>
                    <input type="text" name="nama_desa" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Kepala Desa</label>
                    <input type="text" name="kepala_desa" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control"></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Foto Desa</label>
                    <input type="file" name="foto_desa" class="form-control">
                </div>
            </div>
            <div class="modal-footer justify-content-between">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-success">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Profil Desa -->
<div class="modal fade" id="editModalProfilDesa" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" enctype="multipart/form-data" class="modal-content border-0 shadow rounded-3" id="editProfilDesaForm">
            @csrf
            @method('PUT')
            <div class="modal-header">
                <h5 class="modal-title"><i class="fa fa-edit text-warning me-2"></i> Edit Profil Desa</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Nama Desa</label>
                    <input type="text" name="nama_desa" id="edit_nama_desa" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Kepala Desa</label>
                    <input type="text" name="kepala_desa" id="edit_kepala_desa" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" id="edit_deskripsi" class="form-control"></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Foto Desa (Opsional)</label>
                    <input type="file" name="foto_desa" class="form-control">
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
        document.querySelectorAll('.btnEditProfilDesa').forEach(button => {
            button.addEventListener('click', function () {
                const form = document.getElementById('editProfilDesaForm');
                form.setAttribute('action', this.getAttribute('data-url'));
                document.getElementById('edit_nama_desa').value = this.getAttribute('data-nama');
                document.getElementById('edit_kepala_desa').value = this.getAttribute('data-kepala');
                document.getElementById('edit_deskripsi').value = this.getAttribute('data-deskripsi');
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
