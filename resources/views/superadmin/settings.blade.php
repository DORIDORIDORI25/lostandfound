@extends('layouts.app')

@section('page-title', 'Pengaturan Website')

@section('content')
<div class="mb-4">
    <h2 class="mb-0" style="font-weight:700;color:var(--neutral-800)">Pengaturan Website</h2>
    <p style="color:var(--neutral-500);font-size:0.875rem;margin:0">Kelola konfigurasi umum website Lost &amp; Found UMAH Palembang.</p>
</div>

<form method="POST" action="{{ route('superadmin.settings.update') }}" enctype="multipart/form-data">
    @csrf
    <div class="row g-3">
        <div class="col-lg-8">
            <div class="card mb-3">
                <div class="card-header"><i class="bi bi-gear me-1"></i> Konfigurasi Umum</div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label" style="font-weight:600;font-size:0.85rem">Nama Website <span class="text-danger">*</span></label>
                        <input type="text" name="website_name" class="form-control @error('website_name') is-invalid @enderror" value="{{ old('website_name', $settings->get('website_name', 'Lost and Found UMAH Palembang')) }}" required>
                        @error('website_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label" style="font-weight:600;font-size:0.85rem">Logo Website</label>
                        <input type="file" name="logo" id="logoInput" class="form-control @error('logo') is-invalid @enderror" accept="image/*">
                        @error('logo') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        <small class="text-muted d-block mt-1">Format: jpg, png, svg. Maks 2MB.</small>

                        @php
                            $currentLogo = $settings->get('logo');
                        @endphp
                        @if($currentLogo)
                        <div class="mt-3 d-flex align-items-center gap-3">
                            <img src="{{ Storage::url($currentLogo) }}" alt="Logo saat ini" class="img-thumbnail" style="width:80px;height:80px;object-fit:contain;background:white">
                            <div>
                                <div style="font-weight:600;font-size:0.85rem;color:var(--neutral-700)">Logo Saat Ini</div>
                                <small class="text-muted">Upload logo baru untuk mengganti.</small>
                            </div>
                        </div>
                        @endif

                        <img id="logoPreview" class="image-preview d-none" alt="preview" style="width:80px;height:80px;object-fit:contain">
                    </div>

                    <div class="mb-3">
                        <label class="form-label" style="font-weight:600;font-size:0.85rem">AI Threshold (Similarity Minimum) <span class="text-danger">*</span></label>
                        <div class="input-group" style="max-width:200px">
                            <input type="number" name="ai_threshold" min="0" max="100" class="form-control @error('ai_threshold') is-invalid @enderror" value="{{ old('ai_threshold', $settings->get('ai_threshold', '85')) }}" required>
                            <span class="input-group-text">%</span>
                        </div>
                        @error('ai_threshold') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        <small class="text-muted">Rentang 0-100. Semakin tinggi, semakin ketat kecocokan AI.</small>
                    </div>
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-header"><i class="bi bi-telephone me-1"></i> Kontak</div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label" style="font-weight:600;font-size:0.85rem">Email Kontak</label>
                        <input type="email" name="contact_email" class="form-control @error('contact_email') is-invalid @enderror" value="{{ old('contact_email', $settings->get('contact_email')) }}" placeholder="info@umah-palembang.org">
                        @error('contact_email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label" style="font-weight:600;font-size:0.85rem">Nomor Telepon</label>
                        <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone', $settings->get('phone')) }}" placeholder="Contoh: +62 812 3456 7890">
                        @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label" style="font-weight:600;font-size:0.85rem">Alamat</label>
                        <textarea name="address" class="form-control @error('address') is-invalid @enderror" rows="3" placeholder="Alamat lengkap kantor/loket">{{ old('address', $settings->get('address')) }}</textarea>
                        @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card mb-3">
                <div class="card-header"><i class="bi bi-database me-1"></i> Backup Database</div>
                <div class="card-body">
                    <p style="font-size:0.85rem;color:var(--neutral-600)">Unduh cadangan database untuk keamanan data.</p>
                    <a href="#" class="btn btn-outline-secondary w-100" title="Backup Database">
                        <i class="bi bi-download"></i> Backup Database
                    </a>
                    <small class="text-muted d-block mt-2">Fitur backup akan segera tersedia.</small>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <button type="submit" class="btn btn-primary w-100 mb-2">
                        <i class="bi bi-save"></i> Simpan Pengaturan
                    </button>
                    <a href="{{ route('superadmin.dashboard') }}" class="btn btn-outline-secondary w-100">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
    document.getElementById('logoInput').addEventListener('change', function(e) {
        const file = e.target.files[0];
        const preview = document.getElementById('logoPreview');
        if (file) {
            const reader = new FileReader();
            reader.onload = function(ev) {
                preview.src = ev.target.result;
                preview.classList.remove('d-none');
            };
            reader.readAsDataURL(file);
        } else {
            preview.classList.add('d-none');
        }
    });
</script>
@endpush
