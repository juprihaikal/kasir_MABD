@extends('layouts.app')

@section('title', 'Profil Saya - Kasir Take One')
@section('page-title', 'Profil Saya')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="card">
            <div class="card-header bg-white py-3">
                <h6 class="m-0 font-weight-bold text-success"><i class="bi bi-person-gear me-2"></i>Pengaturan Profil</h6>
            </div>
            <form action="{{ route('profil.update') }}" method="POST">
                @csrf
                @method('PUT')
                <div class="card-body">
                    
                    <div class="text-center mb-4">
                        <div class="d-inline-flex justify-content-center align-items-center bg-success text-white rounded-circle shadow-sm" style="width: 80px; height: 80px; font-size: 2.5rem; font-weight: bold;">
                            {{ strtoupper(substr(auth()->user()->nama, 0, 1)) }}
                        </div>
                        <h5 class="mt-3 mb-0 fw-bold">{{ auth()->user()->nama }}</h5>
                        <span class="badge bg-light text-dark mt-1 border">{{ strtoupper(auth()->user()->peran) }}</span>
                    </div>

                    <h6 class="border-bottom pb-2 mb-3">Informasi Akun</h6>
                    
                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('nama') is-invalid @enderror" name="nama" value="{{ old('nama', auth()->user()->nama) }}" required>
                        @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label">Email <span class="text-danger">*</span></label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email', auth()->user()->email) }}" required>
                        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <h6 class="border-bottom pb-2 mb-3">Ubah Password <small class="text-muted fw-normal">(Opsional)</small></h6>
                    
                    <div class="mb-3">
                        <label class="form-label">Password Lama</label>
                        <input type="password" class="form-control @error('password_lama') is-invalid @enderror" name="password_lama">
                        @error('password_lama') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Password Baru</label>
                        <input type="password" class="form-control @error('password_baru') is-invalid @enderror" name="password_baru" minlength="6">
                        <div class="form-text">Minimal 6 karakter. Biarkan kosong jika tidak ingin mengubah password.</div>
                        @error('password_baru') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                </div>
                <div class="card-footer bg-light text-end">
                    <button type="submit" class="btn btn-primary px-4"><i class="bi bi-save me-2"></i>Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
