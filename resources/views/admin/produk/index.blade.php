@extends('layouts.admin')

@section('title', 'Data Produk')

@section('content')
<div class="wrapper-produk">
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-2 gap-sm-3 mb-4 px-2">

    <!-- Judul -->
    <h2 class="fs-4 fw-semibold text-success d-flex align-items-center mb-0">
        <i class="fa fa-box-open me-2 fs-5"></i> Data Produk
    </h2>

    <!-- Tombol Aksi -->
    <div class="d-flex flex-wrap gap-2">
        <!-- Tombol Tambah Produk -->
        <button type="button" class="btn btn-outline-success shadow-sm d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#modalTambahProduk">
            <i class="fa fa-plus me-2"></i>
            <span class="d-none d-sm-inline">Tambah Produk</span>
            <span class="d-inline d-sm-none">Tambah</span>
        </button>

        <!-- Link Lihat Kategori -->
        <a href="{{ route('admin.kategori.index') }}" class="btn btn-outline-primary shadow-sm d-flex align-items-center">
            <i class="fa fa-tags me-2"></i>
            <span class="d-none d-sm-inline">Lihat Kategori</span>
            <span class="d-inline d-sm-none">Kategori</span>
        </a>
    </div>
</div>


    <div class="card border-0 shadow-sm rounded-3">
        <div class="table-responsive p-2">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 50px;">#</th>
                        <th>Foto</th>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Dibuat</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($produk as $index => $item)
                    <tr>
                        <td>{{ $produk->firstItem() + $index }}</td>
                        <td>
                            @if($item->foto_produk)
                                <img src="{{ asset('storage/'.$item->foto_produk) }}" alt="Foto Produk" class="rounded" style="width:40px; height:40px; object-fit:cover;">
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td class="fw-medium text-primary">
                            <i class="fa fa-box me-1"></i> {{ $item->nama_produk }}
                        </td>
                        <td>{{ $item->kategori?->nama_kategori ?? '-' }}</td>
                        <td>Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                        <td>{{ $item->stok }}</td>
                        <td>
                            <span class="badge bg-light text-secondary border">
                                {{ \Carbon\Carbon::parse($item->created_at)->format('d M Y') }}
                            </span>
                        </td>
                        <td class="text-end">
                            <!-- Edit -->
                            <button 
                                class="btn btn-sm btn-outline-warning btnEditProduk"
                                data-id="{{ $item->id }}"
                                data-nama="{{ $item->nama_produk }}"
                                data-deskripsi="{{ $item->deskripsi }}"
                                data-harga="{{ $item->harga }}"
                                data-stok="{{ $item->stok }}"
                                data-kategori="{{ $item->kategori_id }}"
                                data-url="{{ route('admin.produk.update', $item->id) }}"
                                data-bs-toggle="modal"
                                data-bs-target="#editModalProduk"
                                title="Edit Produk"
                            >
                                <i class="fa fa-pen-to-square"></i>
                            </button>

                            <!-- Hapus -->
                            <form action="{{ route('admin.produk.destroy', $item->id) }}" method="POST" class="d-inline form-delete">
                                @csrf
                                @method('DELETE')
                                <button 
                                    type="submit" 
                                    class="btn btn-sm btn-outline-danger"
                                    title="Hapus Produk"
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
                            Belum ada data produk.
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
            Showing {{ $produk->firstItem() }} to {{ $produk->lastItem() }} of {{ $produk->total() }} results
        </div>
        <div class="mb-2">
            {{ $produk->onEachSide(1)->links('vendor.pagination.simple-bootstrap-5') }}
        </div>
    </div>
</div>

<!-- Modal Tambah Produk -->
<div class="modal fade" id="modalTambahProduk" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('admin.produk.store') }}" method="POST" enctype="multipart/form-data" class="modal-content border-0 shadow rounded-3">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fa fa-plus-circle text-success me-2"></i> Tambah Produk
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Nama Produk</label>
                    <input type="text" name="nama_produk" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Kategori</label>
                    <select name="kategori_id" class="form-select">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($kategori as $item)
                            <option value="{{ $item->id }}">{{ $item->nama_kategori }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Harga</label>
                    <input type="number" name="harga" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Stok</label>
                    <input type="number" name="stok" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control"></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Foto Produk</label>
                    <input type="file" name="foto_produk" class="form-control">
                </div>
            </div>
			<div class="mb-3">
    <label class="form-label">UMKM</label>
    <select name="umkm_id" id="umkm_id" class="form-select" required>
        <option value="">-- Pilih UMKM --</option>
        @foreach($umkm as $item)
            <option value="{{ $item->id }}" data-wa="{{ $item->no_wa }}">
                {{ $item->nama_umkm }}
            </option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label class="form-label">No. WA</label>
    <input type="text" id="no_wa" class="form-control" readonly>
</div>

            <div class="modal-footer justify-content-between">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-success">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Produk -->
<div class="modal fade" id="editModalProduk" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" enctype="multipart/form-data" class="modal-content border-0 shadow rounded-3" id="editProdukForm">
            @csrf
            @method('PUT')
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fa fa-edit text-warning me-2"></i> Edit Produk
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Nama Produk</label>
                    <input type="text" name="nama_produk" id="edit_nama_produk" class="form-control" required>
                </div>
                
                <!-- Tambahin UMKM -->
                <div class="mb-3">
                    <label class="form-label">UMKM</label>
                    <select name="umkm_id" id="edit_umkm_id" class="form-select" required>
                        <option value="">-- Pilih UMKM --</option>
                        @foreach($umkm as $u)
                            <option value="{{ $u->id }}" data-wa="{{ $u->no_wa }}">{{ $u->nama_umkm }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Nomor WhatsApp</label>
                    <input type="text" id="edit_no_wa" class="form-control" readonly>
                </div>

                <div class="mb-3">
                    <label class="form-label">Kategori</label>
                    <select name="kategori_id" id="edit_kategori_id" class="form-select">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($kategori as $item)
                            <option value="{{ $item->id }}">{{ $item->nama_kategori }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Harga</label>
                    <input type="number" name="harga" id="edit_harga" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Stok</label>
                    <input type="number" name="stok" id="edit_stok" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" id="edit_deskripsi" class="form-control"></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Foto Produk (Opsional)</label>
                    <input type="file" name="foto_produk" class="form-control">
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
        // Saat klik tombol edit
        document.querySelectorAll('.btnEditProduk').forEach(button => {
            button.addEventListener('click', function () {
                const form = document.getElementById('editProdukForm');
                form.setAttribute('action', this.getAttribute('data-url'));
                document.getElementById('edit_nama_produk').value = this.getAttribute('data-nama');
                document.getElementById('edit_deskripsi').value = this.getAttribute('data-deskripsi');
                document.getElementById('edit_harga').value = this.getAttribute('data-harga');
                document.getElementById('edit_stok').value = this.getAttribute('data-stok');
                document.getElementById('edit_kategori_id').value = this.getAttribute('data-kategori');
                
                // Set UMKM
                let umkmId = this.getAttribute('data-umkm');
                let umkmSelect = document.getElementById('edit_umkm_id');
                umkmSelect.value = umkmId;
                let selectedOption = umkmSelect.options[umkmSelect.selectedIndex];
                document.getElementById('edit_no_wa').value = selectedOption.getAttribute('data-wa') || '';
            });
        });

        // Saat pilih UMKM -> update otomatis no.wa
        document.getElementById('edit_umkm_id').addEventListener('change', function () {
            let wa = this.options[this.selectedIndex].getAttribute('data-wa');
            document.getElementById('edit_no_wa').value = wa || '';
        });

        // Konfirmasi hapus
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

<script>
document.addEventListener("DOMContentLoaded", function() {
    const umkmSelect = document.getElementById("umkm_id");
    const noWaInput  = document.getElementById("no_wa");

    umkmSelect.addEventListener("change", function() {
        const selectedOption = this.options[this.selectedIndex];
        const noWa = selectedOption.getAttribute("data-wa") || "";
        noWaInput.value = noWa;
    });
});
</script>

@endsection
