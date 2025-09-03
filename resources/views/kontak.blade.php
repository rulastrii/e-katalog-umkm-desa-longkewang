@extends('layouts.admin')

@section('title', 'Data Kontak')

@section('content')
<div class="wrapper-kontak">
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-2 gap-sm-3 mb-4 px-2">
        
        <!-- Judul -->
        <h2 class="fs-4 fw-semibold text-success d-flex align-items-center mb-0">
            <i class="fa fa-envelope me-2 fs-5"></i> Data Kontak
        </h2>
    </div>

    <div class="card border-0 shadow-sm rounded-3">
        <div class="table-responsive p-2">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 50px;">#</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Pesan</th>
                        <th>Dibuat</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kontak as $index => $item)
                    <tr>
                        <td>{{ $kontak->firstItem() + $index }}</td>
                        <td class="fw-medium text-primary">
                            <i class="fa fa-user me-1"></i> {{ $item->nama }}
                        </td>
                        <td>{{ $item->email ?? '-' }}</td>
                        <td>{{ Str::limit($item->pesan, 50) }}</td>
                        <td>
                            <span class="badge bg-light text-secondary border">
                                {{ \Carbon\Carbon::parse($item->created_at)->format('d M Y') }}
                            </span>
                        </td>
                        <td class="text-end">
                            <!-- Detail Pesan -->
                            <button 
                                class="btn btn-sm btn-outline-info btnDetailKontak"
                                data-nama="{{ $item->nama }}"
                                data-email="{{ $item->email }}"
                                data-pesan="{{ $item->pesan }}"
                                data-bs-toggle="modal"
                                data-bs-target="#detailModalKontak"
                                title="Lihat Detail"
                            >
                                <i class="fa fa-eye"></i>
                            </button>

                            <!-- Hapus -->
                            <form action="{{ route('admin.kontak.destroy', $item->id) }}" method="POST" class="d-inline form-delete">
                                @csrf
                                @method('DELETE')
                                <button 
                                    type="submit" 
                                    class="btn btn-sm btn-outline-danger"
                                    title="Hapus Kontak"
                                >
                                    <i class="fa fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">
                            <i class="fa fa-info-circle fs-5"></i><br>
                            Belum ada data kontak.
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
            Showing {{ $kontak->firstItem() }} to {{ $kontak->lastItem() }} of {{ $kontak->total() }} results
        </div>
        <div class="mb-2">
            {{ $kontak->onEachSide(1)->links('vendor.pagination.simple-bootstrap-5') }}
        </div>
    </div>
</div>

<!-- Modal Detail Kontak -->
<div class="modal fade" id="detailModalKontak" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-3">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fa fa-envelope-open text-info me-2"></i> Detail Pesan
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p><strong>Nama:</strong> <span id="detail_nama"></span></p>
                <p><strong>Email:</strong> <span id="detail_email"></span></p>
                <p><strong>Pesan:</strong></p>
                <p id="detail_pesan" class="border rounded p-2 bg-light"></p>
            </div>
            <div class="modal-footer justify-content-end">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<!-- Script -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.btnDetailKontak').forEach(button => {
            button.addEventListener('click', function () {
                document.getElementById('detail_nama').textContent = this.getAttribute('data-nama');
                document.getElementById('detail_email').textContent = this.getAttribute('data-email') || '-';
                document.getElementById('detail_pesan').textContent = this.getAttribute('data-pesan');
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
