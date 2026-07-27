@extends('layouts.app')

@section('title', 'Produk - Kasir Take One')
@section('page-title', 'Manajemen Produk')

@section('content')
<div class="card">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-success"><i class="bi bi-box-seam-fill me-2"></i>Daftar Produk</h6>
        <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#tambahModal">
            <i class="bi bi-plus-lg me-1"></i>Tambah Produk
        </button>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th width="8%">Foto</th>
                        <th>Kategori</th>
                        <th>Nama Produk</th>
                        <th>Harga Dasar</th>
                        <th>Ukuran</th>
                        <th width="10%">Status</th>
                        <th width="12%" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($produk as $p)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            @if($p->foto)
                                <img src="{{ asset('storage/' . $p->foto) }}" alt="{{ $p->nama_produk }}" class="img-thumbnail" style="width: 50px; height: 50px; object-fit: cover; border-radius: 8px;">
                            @else
                                <div class="bg-light text-secondary d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; border-radius: 8px; border: 1px solid #dee2e6;">
                                    <i class="bi bi-image"></i>
                                </div>
                            @endif
                        </td>
                        <td><span class="badge bg-light text-dark border">{{ $p->kategori->nama_kategori }}</span></td>
                        <td class="fw-medium">{{ $p->nama_produk }}</td>
                        <td>Rp {{ number_format($p->harga_dasar, 0, ',', '.') }}</td>
                        <td>
                            @foreach($p->ukuran as $u)
                                <span class="badge bg-info text-white mb-1">
                                    {{ $u->nama_ukuran }} (+Rp {{ number_format($u->tambahan_harga, 0, ',', '.') }})
                                </span><br>
                            @endforeach
                        </td>
                        <td>
                            @if($p->status == 'aktif')
                                <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill">Aktif</span>
                            @else
                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill">Nonaktif</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <a href="{{ route('admin.produk.edit', $p->id) }}" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-pencil-square"></i>
                            </a>
                            <form action="{{ route('admin.produk.destroy', $p->id) }}" method="POST" class="d-inline form-delete">
                                @csrf
                                @method('DELETE')
                                <button type="button" class="btn btn-sm btn-outline-danger btn-delete">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-4 text-muted">Belum ada data produk.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Tambah Modal -->
<div class="modal fade" id="tambahModal" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Produk Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.produk.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Kategori <span class="text-danger">*</span></label>
                            <select class="form-select" name="kategori_id" required>
                                <option value="">-- Pilih Kategori --</option>
                                @foreach($kategori as $k)
                                    <option value="{{ $k->id }}" {{ old('kategori_id') == $k->id ? 'selected' : '' }}>{{ $k->nama_kategori }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nama Produk <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="nama_produk" value="{{ old('nama_produk') }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Harga Dasar <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" class="form-control" name="harga_dasar" value="{{ old('harga_dasar', 0) }}" min="0" required>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Status <span class="text-danger">*</span></label>
                            <select class="form-select" name="status" required>
                                <option value="aktif" selected>Aktif</option>
                                <option value="nonaktif">Nonaktif</option>
                            </select>
                        </div>
                        <div class="col-12 mb-3">
                            <label class="form-label">Foto Produk <small class="text-muted">(Opsional, max 2MB)</small></label>
                            <input type="file" class="form-control" name="foto" accept="image/*">
                        </div>
                    </div>

                    <hr>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h6 class="m-0 fw-bold">Varian Ukuran</h6>
                        <button type="button" class="btn btn-sm btn-outline-success" id="btnTambahUkuran">
                            <i class="bi bi-plus"></i> Tambah Ukuran
                        </button>
                    </div>
                    
                    <div id="containerUkuran">
                        <!-- Default Ukuran -->
                        <div class="row g-2 mb-2 ukuran-item">
                            <div class="col-5">
                                <input type="text" class="form-control form-control-sm" name="ukuran[0][nama_ukuran]" placeholder="Nama Ukuran (Misal: Reguler)" required>
                            </div>
                            <div class="col-5">
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number" class="form-control" name="ukuran[0][tambahan_harga]" placeholder="Tambahan Harga" value="0" min="0" required>
                                </div>
                            </div>
                            <div class="col-2">
                                <button type="button" class="btn btn-sm btn-outline-danger w-100 btn-hapus-ukuran" disabled>
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    let ukuranIndex = 1;

    document.getElementById('btnTambahUkuran').addEventListener('click', function() {
        const container = document.getElementById('containerUkuran');
        const html = `
            <div class="row g-2 mb-2 ukuran-item">
                <div class="col-5">
                    <input type="text" class="form-control form-control-sm" name="ukuran[${ukuranIndex}][nama_ukuran]" placeholder="Nama Ukuran" required>
                </div>
                <div class="col-5">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text">Rp</span>
                        <input type="number" class="form-control" name="ukuran[${ukuranIndex}][tambahan_harga]" placeholder="Tambahan Harga" value="0" min="0" required>
                    </div>
                </div>
                <div class="col-2">
                    <button type="button" class="btn btn-sm btn-outline-danger w-100 btn-hapus-ukuran">
                        <i class="bi bi-trash"></i>
                    </button>
                </div>
            </div>
        `;
        container.insertAdjacentHTML('beforeend', html);
        ukuranIndex++;
        updateHapusUkuranButtons();
    });

    document.getElementById('containerUkuran').addEventListener('click', function(e) {
        if(e.target.closest('.btn-hapus-ukuran')) {
            e.target.closest('.ukuran-item').remove();
            updateHapusUkuranButtons();
        }
    });

    function updateHapusUkuranButtons() {
        const buttons = document.querySelectorAll('.btn-hapus-ukuran');
        if(buttons.length <= 1) {
            buttons.forEach(btn => btn.disabled = true);
        } else {
            buttons.forEach(btn => btn.disabled = false);
        }
    }

    document.querySelectorAll('.btn-delete').forEach(button => {
        button.addEventListener('click', function() {
            const form = this.closest('.form-delete');
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Data yang dihapus tidak dapat dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });

    @if($errors->any())
        Swal.fire({
            icon: 'error',
            title: 'Validasi Gagal!',
            html: '<ul>@foreach($errors->all() as $error) <li>{{ $error }}</li> @endforeach</ul>',
            confirmButtonColor: '#198754'
        });
        var myModal = new bootstrap.Modal(document.getElementById('tambahModal'));
        myModal.show();
    @endif
</script>
@endpush
