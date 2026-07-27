@extends('layouts.app')

@section('title', 'Edit Produk - Kasir Take One')
@section('page-title', 'Edit Produk')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-success"><i class="bi bi-pencil-square me-2"></i>Form Edit Produk</h6>
                <a href="{{ route('admin.produk.index') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i>Kembali
                </a>
            </div>
            <form action="{{ route('admin.produk.update', $produk->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Kategori <span class="text-danger">*</span></label>
                            <select class="form-select" name="kategori_id" required>
                                @foreach($kategori as $k)
                                    <option value="{{ $k->id }}" {{ (old('kategori_id', $produk->kategori_id) == $k->id) ? 'selected' : '' }}>{{ $k->nama_kategori }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nama Produk <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="nama_produk" value="{{ old('nama_produk', $produk->nama_produk) }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Harga Dasar <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" class="form-control" name="harga_dasar" value="{{ old('harga_dasar', floor($produk->harga_dasar)) }}" min="0" required>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Status <span class="text-danger">*</span></label>
                            <select class="form-select" name="status" required>
                                <option value="aktif" {{ $produk->status == 'aktif' ? 'selected' : '' }}>Aktif</option>
                                <option value="nonaktif" {{ $produk->status == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                            </select>
                        </div>
                        <div class="col-12 mb-3">
                            <label class="form-label">Foto Produk <small class="text-muted">(Biarkan kosong jika tidak ingin mengubah)</small></label>
                            @if($produk->foto)
                                <div class="mb-2">
                                    <img src="{{ asset('storage/' . $produk->foto) }}" alt="Foto" class="img-thumbnail" style="max-height: 100px; border-radius: 8px;">
                                </div>
                            @endif
                            <input type="file" class="form-control" name="foto" accept="image/*">
                        </div>
                    </div>

                    <hr>
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="m-0 fw-bold">Varian Ukuran</h6>
                        <button type="button" class="btn btn-sm btn-outline-success" id="btnTambahUkuran">
                            <i class="bi bi-plus"></i> Tambah Ukuran
                        </button>
                    </div>
                    
                    <div id="containerUkuran">
                        @foreach($produk->ukuran as $index => $u)
                        <div class="row g-2 mb-2 ukuran-item">
                            <div class="col-5">
                                <input type="text" class="form-control form-control-sm" name="ukuran[{{ $index }}][nama_ukuran]" value="{{ $u->nama_ukuran }}" placeholder="Nama Ukuran" required>
                            </div>
                            <div class="col-5">
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number" class="form-control" name="ukuran[{{ $index }}][tambahan_harga]" value="{{ floor($u->tambahan_harga) }}" placeholder="Tambahan Harga" min="0" required>
                                </div>
                            </div>
                            <div class="col-2">
                                <button type="button" class="btn btn-sm btn-outline-danger w-100 btn-hapus-ukuran" {{ count($produk->ukuran) == 1 ? 'disabled' : '' }}>
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </div>
                        @endforeach
                    </div>

                </div>
                <div class="card-footer bg-light text-end">
                    <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    let ukuranIndex = {{ count($produk->ukuran) }};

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

    @if($errors->any())
        Swal.fire({
            icon: 'error',
            title: 'Validasi Gagal!',
            html: '<ul>@foreach($errors->all() as $error) <li>{{ $error }}</li> @endforeach</ul>',
            confirmButtonColor: '#198754'
        });
    @endif
</script>
@endpush
