@extends('layouts.app')

@section('page-title', 'Profil Saya')

@section('content')
<div class="mb-4">
    <h2 class="mb-0" style="font-weight:700;color:var(--neutral-800)">Profil Saya</h2>
    <p style="color:var(--neutral-500);font-size:0.875rem;margin:0">Kelola informasi akun Anda.</p>
</div>

<div class="row g-3">
    <div class="col-lg-4">
        <div class="card text-center">
            <div class="card-body py-4">
                @if(auth()->user()->avatar)
                <img src="{{ auth()->user()->avatar }}" alt="avatar" class="rounded-circle mb-3" style="width:120px;height:120px;object-fit:cover;border:3px solid var(--primary)">
                @else
                <div class="rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center"
                    style="width:120px;height:120px;background:linear-gradient(135deg,var(--primary),var(--accent));color:white;font-size:3rem;font-weight:700">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
                @endif
                <h4 class="mb-1" style="font-weight:700;color:var(--neutral-800)">{{ auth()->user()->name }}</h4>
                <p class="mb-2" style="color:var(--neutral-500);font-size:0.875rem">{{ auth()->user()->email }}</p>
                <span class="badge bg-secondary" style="font-size:0.75rem">{{ ucfirst(str_replace('_', ' ', auth()->user()->role)) }}</span>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card">
            <div class="card-header"><i class="bi bi-pencil-square me-1"></i> Edit Profil</div>
            <div class="card-body">
                <form method="POST" action="{{ route('user.profile.update') }}">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label class="form-label" style="font-weight:600;font-size:0.85rem">Nama <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', auth()->user()->name) }}" required>
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label" style="font-weight:600;font-size:0.85rem">Email</label>
                        <input type="email" class="form-control" value="{{ auth()->user()->email }}" disabled>
                        <small class="text-muted">Email tidak dapat diubah.</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" style="font-weight:600;font-size:0.85rem">Password Baru</label>
                        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Kosongkan jika tidak ingin mengubah">
                        @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label" style="font-weight:600;font-size:0.85rem">Konfirmasi Password</label>
                        <input type="password" name="password_confirmation" class="form-control @error('password_confirmation') is-invalid @enderror" placeholder="Ulangi password baru">
                        @error('password_confirmation') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Simpan Perubahan
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
