@extends('layouts.admin')

@section('title', 'Dokumentasi Desa')

@section('content')
<div class="wrapper-dokumentasi">
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-2 gap-sm-3 mb-4 px-2">

        <!-- Judul -->
        <h2 class="fs-4 fw-semibold text-success d-flex align-items-center mb-0">
            <i class="fa fa-camera me-2 fs-5"></i> Dokumentasi Desa
        </h2>

        <!-- Tombol Tambah -->
        <button type="button" class="btn btn-outline-success shadow-sm d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#modalTambah">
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
                                <img src="{{ asset('storage/' . $item->foto) }}" 
                                     alt="{{ $item->judul }}" 
                                    class="rounded" style="width:40px; height:40px; object-fit:cover;">
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td class="fw-medium text-primary">
                            <i class="ti ti-file-text me-1"></i> {{ $item->judul }}
                        </td>
						 <td>{{ $item->isi ?? '-' }}</td>
                        <td>
                            <span class="badge bg-light text-secondary border">
                                {{ \Carbon\Carbon::parse($item->tanggal)->format('d M Y') }}
                            </span>
                        </td>
                        <td>
                            <span class="badge bg-light text-secondary border">
                                {{ $item->created_at ? \Carbon\Carbon::parse($item->created_at)->format('d M Y') : '-' }}
                            </span>
                        </td>
                        <td class="text-end">
						
    <div class="d-inline-flex gap-1">
                            <!-- Tombol Detail -->
                            <a href="{{ route('admin.dokumentasi.show', $item->id) }}" 
   class="btn btn-sm btn-outline-primary"
   data-bs-toggle="tooltip"
   title="Lihat Detail">
    <i class="fa fa-eye"></i>
</a>


                            <!-- Tombol Edit -->
                            <button 
                                class="btn btn-sm btn-outline-warning btnEditDokumentasi"
                                data-id="{{ $item->id }}"
                                data-judul="{{ $item->judul }}"
                                data-isi="{{ $item->isi }}"
                                data-tanggal="{{ $item->tanggal }}"
                                data-url="{{ route('admin.dokumentasi.update', $item->id) }}"
                                data-bs-toggle="modal"
                                data-bs-target="#editModalDokumentasi"
                                data-bs-toggle="tooltip"
                                title="Edit Dokumentasi"
                            >
                                <i class="fa fa-pen-to-square"></i>
                            </button>

                            <!-- Form Hapus -->
                            <form action="{{ route('admin.dokumentasi.destroy', $item->id) }}" 
                                  method="POST" 
                                  class="d-inline form-delete">
                                @csrf
                                @method('DELETE')
                                <button 
                                    type="submit" 
                                    class="btn btn-sm btn-outline-danger"
                                    data-bs-toggle="tooltip"
                                    title="Hapus Dokumentasi"
                                >
                                    <i class="fa fa-trash"></i>
                                </button>
                            </form>
							</div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">
                            <i class="ti ti-info-circle fs-5"></i><br>
                            Belum ada dokumentasi yang ditambahkan.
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
            Showing {{ $dokumentasi->firstItem() }} to {{ $dokumentasi->lastItem() }} of {{ $dokumentasi->total() }} results
        </div>

        <!-- KANAN: Tombol Pagination -->
        <div class="mb-2">
            {{ $dokumentasi->onEachSide(1)->links('vendor.pagination.simple-bootstrap-5') }}
        </div>
    </div>
</div>

<!-- Modal Tambah Dokumentasi -->
<div class="modal fade" id="modalTambah" tabindex="-1" aria-labelledby="modalTambahLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('admin.dokumentasi.store') }}" method="POST" class="modal-content border-0 shadow rounded-3" enctype="multipart/form-data">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title d-flex align-items-center" id="modalTambahLabel">
                    <i class="fa fa-plus-circle text-success me-2 fs-5"></i> Tambah Dokumentasi
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <!-- Judul -->
                <div class="mb-3">
                    <label for="judul" class="form-label">Judul Dokumentasi</label>
                    <input type="text" class="form-control" id="judul" name="judul" placeholder="Masukkan judul dokumentasi" required>
                </div>

                <!-- Isi -->
                <div class="mb-3">
                    <label for="isi" class="form-label">Isi Dokumentasi</label>
                    <textarea class="form-control" id="isi" name="isi" placeholder="Masukkan isi dokumentasi" rows="3"></textarea>
                </div>

                <!-- Tanggal -->
                <div class="mb-3">
                    <label for="tanggal" class="form-label">Tanggal Dokumentasi</label>
                    <input type="date" class="form-control" id="tanggal" name="tanggal" value="{{ date('Y-m-d') }}">
                </div>

                <!-- Foto -->
                <div class="mb-3">
                    <label for="foto" class="form-label">Upload Foto</label>
                    <input type="file" class="form-control" id="foto" name="foto" accept="image/*">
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


<!-- Modal Edit Dokumentasi -->
<div class="modal fade" id="editModalDokumentasi" tabindex="-1" aria-labelledby="editModalDokumentasiLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" enctype="multipart/form-data" class="modal-content border-0 shadow rounded-3" id="editDokumentasiForm">
            @csrf
            @method('PUT')
            <div class="modal-header">
                <h5 class="modal-title d-flex align-items-center" id="editModalDokumentasiLabel">
                    <i class="fa fa-edit text-warning me-2 fs-5"></i> Edit Dokumentasi
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label for="edit_judul" class="form-label">Judul Dokumentasi</label>
                    <input type="text" class="form-control" id="edit_judul" name="judul" placeholder="Edit judul dokumentasi" required>
                </div>
                <div class="mb-3">
                    <label for="edit_isi" class="form-label">Isi Dokumentasi</label>
                    <textarea class="form-control" id="edit_isi" name="isi" rows="3" required></textarea>
                </div>
                <div class="mb-3">
                    <label for="edit_tanggal" class="form-label">Tanggal</label>
                    <input type="date" class="form-control" id="edit_tanggal" name="tanggal" required>
                </div>
                <div class="mb-3">
                    <label for="edit_foto" class="form-label">Upload Foto</label>
                    <input type="file" class="form-control" id="edit_foto" name="foto" accept="image/*">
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
        const editButtons = document.querySelectorAll('.btnEditDokumentasi');
        const form = document.getElementById('editDokumentasiForm');
        const judulInput = document.getElementById('edit_judul');
        const isiInput = document.getElementById('edit_isi');
        const tanggalInput = document.getElementById('edit_tanggal');

        editButtons.forEach(button => {
            button.addEventListener('click', function () {
                const judul = this.getAttribute('data-judul');
                const isi = this.getAttribute('data-isi');
                const tanggal = this.getAttribute('data-tanggal');
                const url = this.getAttribute('data-url');

                form.setAttribute('action', url);
                judulInput.value = judul;
                isiInput.value = isi;
                tanggalInput.value = tanggal;
            });
        });
    });
</script>



<!-- Script Konfirmasi Delete -->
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
