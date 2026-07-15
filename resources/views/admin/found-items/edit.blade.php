@extends('layouts.app')

@section('page-title', 'Edit Barang Ditemukan')

@push('styles')
<style>
    #map { height: 350px; width: 100%; }
</style>
@endpush

@section('content')
<div class="mb-4">
    <h2 class="mb-0" style="font-weight:700;color:var(--neutral-800)">Edit Barang Ditemukan</h2>
    <p style="color:var(--neutral-500);font-size:0.875rem;margin:0">Perbarui detail barang ditemukan di bawah ini.</p>
</div>

<form method="POST" action="{{ route('admin.found-items.update', $foundItem) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div class="row g-3">
        <div class="col-lg-8">
            <div class="card mb-3">
                <div class="card-header"><i class="bi bi-info-circle me-1"></i> Informasi Barang</div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label" style="font-weight:600;font-size:0.85rem">Nama Barang <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $foundItem->title) }}" placeholder="Contoh: Dompet kulit coklat" required>
                        @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" style="font-weight:600;font-size:0.85rem">Kategori <span class="text-danger">*</span></label>
                            <select name="category" class="form-select @error('category') is-invalid @enderror" required>
                                <option value="">Pilih Kategori</option>
                                @php $cats = ['Elektronik', 'Dompet/Tas', 'Kunci', 'Dokumen', 'Pakaian', 'Lainnya']; @endphp
                                @foreach($cats as $cat)
                                <option value="{{ $cat }}" @selected(old('category', $foundItem->category) === $cat)>{{ $cat }}</option>
                                @endforeach
                            </select>
                            @error('category') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" style="font-weight:600;font-size:0.85rem">Warna</label>
                            <input type="text" name="color" class="form-control @error('color') is-invalid @enderror" value="{{ old('color', $foundItem->color) }}" placeholder="Contoh: Coklat, Hitam">
                            @error('color') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                    <div class="mt-3">
                        <label class="form-label" style="font-weight:600;font-size:0.85rem">Deskripsi</label>
                        <textarea name="description" class="form-control @error('description') is-invalid @enderror" rows="4" placeholder="Ciri-ciri khusus, isi dompet, dll.">{{ old('description', $foundItem->description) }}</textarea>
                        @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-header"><i class="bi bi-geo-alt me-1"></i> Lokasi &amp; Tanggal</div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label" style="font-weight:600;font-size:0.85rem">Lokasi <span class="text-danger">*</span></label>
                        <input type="text" name="location" class="form-control @error('location') is-invalid @enderror" value="{{ old('location', $foundItem->location) }}" placeholder="Contoh: Jl. Sudirman, Palembang" required>
                        @error('location') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label" style="font-weight:600;font-size:0.85rem">Tanggal Ditemukan <span class="text-danger">*</span></label>
                        <input type="date" name="date" class="form-control @error('date') is-invalid @enderror" value="{{ old('date', $foundItem->date?->format('Y-m-d')) }}" required>
                        @error('date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div>
                        <label class="form-label" style="font-weight:600;font-size:0.85rem">Pilih Lokasi di Peta</label>
                        <div id="map"></div>
                        <small class="text-muted">Klik pada peta untuk menandai lokasi barang ditemukan.</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card mb-3">
                <div class="card-header"><i class="bi bi-image me-1"></i> Foto Barang</div>
                <div class="card-body">
                    @if($foundItem->image)
                    <div class="mb-3">
                        <label class="form-label" style="font-weight:600;font-size:0.85rem">Foto Saat Ini</label>
                        <img src="{{ Storage::url($foundItem->image) }}" alt="current" class="image-preview d-block" style="width:100%;height:auto;">
                    </div>
                    @endif
                    <label class="form-label" style="font-weight:600;font-size:0.85rem">Ganti Foto</label>
                    <input type="file" name="image" id="imageInput" class="form-control @error('image') is-invalid @enderror" accept="image/*">
                    @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    <img id="imagePreview" class="image-preview d-none" alt="preview">
                    <small class="text-muted d-block mt-1">Maks 5MB. Format: jpg, png, dll.</small>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <input type="hidden" name="latitude" id="latitude" value="{{ old('latitude', $foundItem->latitude) }}">
                    <input type="hidden" name="longitude" id="longitude" value="{{ old('longitude', $foundItem->longitude) }}">
                    <button type="submit" class="btn btn-primary w-100 mb-2">
                        <i class="bi bi-save"></i> Perbarui Barang
                    </button>
                    <a href="{{ route('admin.found-items.show', $foundItem) }}" class="btn btn-outline-secondary w-100">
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
    // Image preview
    document.getElementById('imageInput').addEventListener('change', function(e) {
        const file = e.target.files[0];
        const preview = document.getElementById('imagePreview');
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

    // Leaflet map - default center: Palembang
    const defaultLat = -2.9909;
    const defaultLng = 104.7566;
    const map = L.map('map').setView([defaultLat, defaultLng], 13);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    let marker;
    const latInput = document.getElementById('latitude');
    const lngInput = document.getElementById('longitude');

    function setMarker(lat, lng) {
        if (marker) map.removeLayer(marker);
        marker = L.marker([lat, lng]).addTo(map);
        latInput.value = lat;
        lngInput.value = lng;
    }

    // Restore existing values if present
    if (latInput.value && lngInput.value) {
        setMarker(parseFloat(latInput.value), parseFloat(lngInput.value));
        map.setView([parseFloat(latInput.value), parseFloat(lngInput.value)], 15);
    }

    map.on('click', function(e) {
        setMarker(e.latlng.lat, e.latlng.lng);
    });
</script>
@endpush
