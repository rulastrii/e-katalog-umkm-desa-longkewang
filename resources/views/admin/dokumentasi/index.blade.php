@extends('layouts.admin')

@section('title', 'Data Dokumentasi')

@section('content')
<div class="wrapper-dokumentasi">
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-2 gap-sm-3 mb-4 px-2">

        <!-- Judul -->
        <h2 class="fs-4 fw-semibold text-success d-flex align-items-center mb-0">
            <i class="fa fa-images me-2 fs-5"></i> Data Dokumentasi
        </h2>

        <!-- Tombol Tambah -->
        <button type="button" class="btn btn-outline-success shadow-sm d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#modalTambahDokumentasi">
            <i class="fa fa-plus me-2"></i>
            <span class="d-none d-sm-inline">Tambah Dokumentasi</span>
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
                        <th>Judul</th>
                        <th>Isi</th>
                        <th>Tanggal</th>
                        <th>Dibuat</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($dokumentasi as $index => $item)
                    <tr>
                        <td>{{ $dokumentasi->firstItem() + $index }}</td>
                        <td>
                            @if($item->foto)
                                <img src="{{ asset('storage/'.$item->foto) }}" alt="Foto" class="rounded" style="width:60px; height:60px; object-fit:cover;">
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td class="fw-medium text-primary">
                            <i class="fa fa-file-alt me-1"></i> {{ $item->judul }}
                        </td>
                        <td>{{ Str::limit($item->isi, 50) ?? '-' }}</td>
                        <td>
                            <span class="badge bg-light text-secondary border">
                                {{ $item->tanggal ? \Carbon\Carbon::parse($item->tanggal)->format('d M Y') : '-' }}
                            </span>
                        </td>
                        <td>
                            <span class="badge bg-light text-secondary border">
                                {{ \Carbon\Carbon::parse($item->created_at)->format('d M Y') }}
                            </span>
                        </td>
                        <td class="text-end">
                            <!-- Edit -->
                            <button 
                                class="btn btn-sm btn-outline-warning btnEditDokumentasi"
                                data-id="{{ $item->id }}"
                                data-judul="{{ $item->judul }}"
                                data-isi="{{ $item->isi }}"
                                data-tanggal="{{ $item->tanggal }}"
                                data-url="{{ route('admin.dokumentasi.update', $item->id) }}"
                                data-bs-toggle="modal"
                                data-bs-target="#editModalDokumentasi"
                                title="Edit Dokumentasi"
                            >
                                <i class="fa fa-pen-to-square"></i>
                            </button>

                            <!-- Hapus -->
                            <form action="{{ route('admin.dokumentasi.destroy', $item->id) }}" method="POST" class="d-inline form-delete">
                                @csrf
                                @method('DELETE')
                                <button 
                                    type="submit" 
                                    class="btn btn-sm btn-outline-danger"
                                    title="Hapus Dokumentasi"
                                >
                                    <i class="fa fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            <i class="fa fa-info-circle fs-5"></i><br>
                            Belum ada data dokumentasi.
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
            Showing {{ $dokumentasi->firstItem() }} to {{ $dokumentasi->lastItem() }} of {{ $dokumentasi->total() }} results
        </div>
        <div class="mb-2">
            {{ $dokumentasi->onEachSide(1)->links('vendor.pagination.simple-bootstrap-5') }}
        </div>
    </div>
</div>

<!-- Modal Tambah Dokumentasi -->
<div class="modal fade" id="modalTambahDokumentasi" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('admin.dokumentasi.store') }}" method="POST" enctype="multipart/form-data" class="modal-content border-0 shadow rounded-3">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fa fa-plus-circle text-success me-2"></i> Tambah Dokumentasi
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Judul</label>
                    <input type="text" name="judul" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Isi</label>
                    <textarea name="isi" class="form-control"></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Tanggal</label>
                    <input type="date" name="tanggal" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label">Foto</label>
                    <input type="file" name="foto" class="form-control">
                </div>
            </div>
            <div class="modal-footer justify-content-between">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-success">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Dokumentasi -->
<div class="modal fade" id="editModalDokumentasi" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" enctype="multipart/form-data" class="modal-content border-0 shadow rounded-3" id="editDokumentasiForm">
            @csrf
            @method('PUT')
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fa fa-edit text-warning me-2"></i> Edit Dokumentasi
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Judul</label>
                    <input type="text" name="judul" id="edit_judul" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Isi</label>
                    <textarea name="isi" id="edit_isi" class="form-control"></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Tanggal</label>
                    <input type="date" name="tanggal" id="edit_tanggal" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label">Foto (Opsional)</label>
                    <input type="file" name="foto" class="form-control">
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
        document.querySelectorAll('.btnEditDokumentasi').forEach(button => {
            button.addEventListener('click', function () {
                const form = document.getElementById('editDokumentasiForm');
                form.setAttribute('action', this.getAttribute('data-url'));
                document.getElementById('edit_judul').value = this.getAttribute('data-judul');
                document.getElementById('edit_isi').value = this.getAttribute('data-isi');
                document.getElementById('edit_tanggal').value = this.getAttribute('data-tanggal');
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


