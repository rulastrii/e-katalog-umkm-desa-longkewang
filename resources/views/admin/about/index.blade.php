@extends('layouts.admin')

@section('title', 'Halaman About')

@section('content')
<div class="wrapper-about">
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-2 gap-sm-3 mb-4 px-2">

        <!-- Judul -->
        <h2 class="fs-4 fw-semibold text-success d-flex align-items-center mb-0">
            <i class="fa fa-info-circle me-2 fs-5"></i> Data About
        </h2>

       <!-- Tombol Tambah -->
<button type="button" class="btn btn-outline-success shadow-sm d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#modalTambahAbout">
    <i class="fa fa-plus me-2"></i>
    <span class="d-none d-sm-inline">Tambah About</span>
    <span class="d-inline d-sm-none">Tambah</span>
</button>


    </div>

    <div class="card border-0 shadow-sm rounded-3">
        <div class="table-responsive p-2">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 50px;">#</th>
                        <th>Judul</th>
                        <th>Deskripsi</th>
                        <th>Gambar</th>
                        <th>Email</th>
                        <th>Telepon</th>
                        <th>Alamat</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($abouts as $index => $item)
                    <tr>
                        <td>{{ $abouts->firstItem() + $index }}</td>
                        <td>{{ $item->title }}</td>
                        <td>
                            {{ \Illuminate\Support\Str::limit(strip_tags($item->description), 50) }}
                        </td>
                        <td>
                            @if($item->image)
                                <img src="{{ asset('storage/' . $item->image) }}" alt="Gambar About" style="width: 80px; height: auto; object-fit: cover; border-radius: 5px;">
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>{{ $item->email ?? '-' }}</td>
                        <td>{{ $item->phone ?? '-' }}</td>
                        <td>{{ $item->address ?? '-' }}</td>
                        <td class="text-end">
						
    <div class="d-inline-flex gap-1">
                            <button 
    class="btn btn-sm btn-outline-warning btnEditAbout"
    data-url="{{ route('admin.about.update', $item->id) }}"
    data-title="{{ $item->title }}"
    data-description="{{ $item->description }}"
    data-email="{{ $item->email }}"
    data-phone="{{ $item->phone }}"
    data-address="{{ $item->address }}"
    data-image="{{ $item->image }}"
    data-bs-toggle="modal"
    data-bs-target="#editModalAbout"
	title="Edit About">
    <i class="fa fa-edit"></i>
</button>


                            <form action="{{ route('admin.about.destroy', $item->id) }}" method="POST" class="d-inline form-delete">
                                @csrf
                                @method('DELETE')
                                <button 
                                    type="submit" 
                                    class="btn btn-sm btn-outline-danger" 
                                    data-bs-toggle="tooltip" 
                                    title="Hapus About"
                                >
                                    <i class="fa fa-trash"></i>
                                </button>
                            </form>
							</div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">
                            <i class="fa fa-info-circle fs-5"></i><br>
                            Belum ada data About yang ditambahkan.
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
            Showing {{ $abouts->firstItem() }} to {{ $abouts->lastItem() }} of {{ $abouts->total() }} results
        </div>
        <div class="mb-2">
            {{ $abouts->onEachSide(1)->links('vendor.pagination.simple-bootstrap-5') }}
        </div>
    </div>
</div>

<div class="modal fade" id="modalTambahAbout" tabindex="-1" aria-labelledby="modalTambahAboutLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <form action="{{ route('admin.about.store') }}" method="POST" enctype="multipart/form-data" class="modal-content border-0 shadow rounded-3">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title" id="modalTambahAboutLabel">
                    <i class="fa fa-plus-circle text-success me-2"></i> Tambah About
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label for="title" class="form-label">Judul</label>
                    <input type="text" class="form-control" id="title" name="title" placeholder="Masukkan judul" required>
                </div>
                <div class="mb-3">
                    <label for="description" class="form-label">Deskripsi</label>
                    <textarea class="form-control" id="description" name="description" rows="4" placeholder="Masukkan deskripsi" required></textarea>
                </div>
                <div class="mb-3">
                    <label for="image" class="form-label">Gambar (opsional)</label>
                    <input type="file" class="form-control" id="image" name="image" accept="image/*">
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Email (opsional)</label>
                    <input type="email" class="form-control" id="email" name="email" placeholder="Masukkan email">
                </div>
                <div class="mb-3">
                    <label for="phone" class="form-label">Telepon (opsional)</label>
                    <input type="text" class="form-control" id="phone" name="phone" placeholder="Masukkan nomor telepon">
                </div>
                <div class="mb-3">
                    <label for="address" class="form-label">Alamat (opsional)</label>
                    <textarea class="form-control" id="address" name="address" rows="2" placeholder="Masukkan alamat"></textarea>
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

<!-- Modal Edit About -->
<div class="modal fade" id="editModalAbout" tabindex="-1" aria-labelledby="editModalAboutLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <form method="POST" enctype="multipart/form-data" class="modal-content border-0 shadow rounded-3" id="editAboutForm">
            @csrf
            @method('PUT')
            <div class="modal-header">
                <h5 class="modal-title d-flex align-items-center" id="editModalAboutLabel">
                    <i class="fa fa-edit text-warning me-2 fs-5"></i> Edit About
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label for="edit_title" class="form-label">Title</label>
                    <input type="text" class="form-control" id="edit_title" name="title" placeholder="Edit title" required>
                </div>
                <div class="mb-3">
                    <label for="edit_description" class="form-label">Description</label>
                    <textarea class="form-control" id="edit_description" name="description" placeholder="Edit description" rows="4" required></textarea>
                </div>
                <div class="mb-3">
                    <label for="edit_image" class="form-label">Image</label>
                    <input type="file" class="form-control" id="edit_image" name="image" accept="image/*">
                </div>
                <div class="mb-3">
                    <label for="edit_email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="edit_email" name="email" placeholder="Edit email">
                </div>
                <div class="mb-3">
                    <label for="edit_phone" class="form-label">Phone</label>
                    <input type="text" class="form-control" id="edit_phone" name="phone" placeholder="Edit phone">
                </div>
                <div class="mb-3">
                    <label for="edit_address" class="form-label">Address</label>
                    <input type="text" class="form-control" id="edit_address" name="address" placeholder="Edit address">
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

<!-- Script untuk Isi Data Edit About -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const editButtons = document.querySelectorAll('.btnEditAbout');
        const form = document.getElementById('editAboutForm');

        const titleInput = document.getElementById('edit_title');
        const descriptionInput = document.getElementById('edit_description');
        const emailInput = document.getElementById('edit_email');
        const phoneInput = document.getElementById('edit_phone');
        const addressInput = document.getElementById('edit_address');

        editButtons.forEach(button => {
            button.addEventListener('click', function () {
                const url = this.getAttribute('data-url');
                const title = this.getAttribute('data-title');
                const description = this.getAttribute('data-description');
                const email = this.getAttribute('data-email');
                const phone = this.getAttribute('data-phone');
                const address = this.getAttribute('data-address');
                const image = this.getAttribute('data-image'); // path gambar

                form.setAttribute('action', url);
                titleInput.value = title;
                descriptionInput.value = description;
                emailInput.value = email;
                phoneInput.value = phone;
                addressInput.value = address;
            });
        });
    });
</script>



<!-- Script konfirmasi hapus -->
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
