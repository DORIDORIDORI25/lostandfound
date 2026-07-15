@extends('layouts.app')

@section('page-title', 'Detail Barang Ditemukan')

@push('styles')
<style>
    #map { height: 300px; width: 100%; }
    .detail-label { font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em; color: var(--neutral-500); margin-bottom: 0.25rem; }
    .detail-value { font-weight: 600; color: var(--neutral-800); }
</style>
@endpush

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <h2 class="mb-0" style="font-weight:700;color:var(--neutral-800)">Detail Barang Ditemukan</h2>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.found-items.edit', $foundItem) }}" class="btn btn-outline-primary">
            <i class="bi bi-pencil"></i> Edit
        </a>
        <a href="{{ route('admin.found-items.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-5">
        <div class="card mb-3">
            <div class="card-body text-center">
                @if($foundItem->image)
                <img src="{{ Storage::url($foundItem->image) }}" alt="{{ $foundItem->title }}" class="img-fluid rounded" style="max-height:300px;object-fit:cover;width:100%">
                @else
                <div class="d-flex align-items-center justify-content-center" style="height:300px;background:var(--neutral-100);border-radius:8px">
                    <i class="bi bi-image" style="font-size:3rem;color:var(--neutral-300)"></i>
                </div>
                @endif
            </div>
        </div>

        <div class="card">
            <div class="card-header"><i class="bi bi-info-circle me-1"></i> Detail Barang</div>
            <div class="card-body">
                <div class="mb-3">
                    <div class="detail-label">Nama Barang</div>
                    <div class="detail-value">{{ $foundItem->title }}</div>
                </div>
                <div class="mb-3">
                    <div class="detail-label">Kategori</div>
                    <div class="detail-value">{{ $foundItem->category }}</div>
                </div>
                <div class="mb-3">
                    <div class="detail-label">Warna</div>
                    <div class="detail-value">{{ $foundItem->color ?? '-' }}</div>
                </div>
                <div class="mb-3">
                    <div class="detail-label">Tanggal Ditemukan</div>
                    <div class="detail-value">{{ $foundItem->date?->format('d M Y') }}</div>
                </div>
                <div class="mb-3">
                    <div class="detail-label">Lokasi</div>
                    <div class="detail-value">{{ $foundItem->location }}</div>
                </div>
                <div class="mb-3">
                    <div class="detail-label">Status</div>
                    @php
                        $statusLabels = [
                            'available' => 'Tersedia',
                            'claimed' => 'Diklaim',
                            'matched' => 'Cocok',
                        ];
                    @endphp
                    <span class="badge badge-{{ $foundItem->status }}" style="font-size:0.85rem">{{ $statusLabels[$foundItem->status] ?? ucfirst($foundItem->status) }}</span>
                </div>
                <div>
                    <div class="detail-label">Deskripsi</div>
                    <div style="color:var(--neutral-700)">{{ $foundItem->description ?? '-' }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        @if($foundItem->latitude && $foundItem->longitude)
        <div class="card mb-3">
            <div class="card-header"><i class="bi bi-geo-alt me-1"></i> Lokasi di Peta</div>
            <div class="card-body">
                <div id="map"></div>
            </div>
        </div>
        @endif

        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-diagram-3 me-1"></i> Hasil Matching AI</span>
                <span class="badge bg-secondary">{{ $matches->count() }} hasil</span>
            </div>
            <div class="card-body">
                @if($matches->count() > 0)
                <div class="d-flex flex-column gap-3">
                    @foreach($matches as $match)
                    @php
                        $similarity = (float) $match->similarity;
                        $barColor = $similarity >= 85 ? 'var(--success)' : ($similarity >= 50 ? 'var(--accent)' : 'var(--error)');
                        $matchStatusLabels = [
                            'pending' => 'Menunggu',
                            'confirmed' => 'Dikonfirmasi',
                            'rejected' => 'Ditolak',
                        ];
                    @endphp
                    <div class="border rounded p-3" style="border-color:var(--neutral-200)!important">
                        <div class="d-flex justify-content-between align-items-start mb-2 flex-wrap gap-2">
                            <div class="d-flex align-items-center gap-2">
                                @if($match->lostItem && $match->lostItem->image)
                                <img src="{{ Storage::url($match->lostItem->image) }}" alt="lost" width="50" height="50" class="rounded" style="object-fit:cover">
                                @else
                                <img src="https://placehold.co/50x50" alt="lost" width="50" height="50" class="rounded">
                                @endif
                                <div>
                                    <div style="font-weight:600;color:var(--neutral-800)">{{ $match->lostItem?->title ?? 'Barang Hilang' }}</div>
                                    <small style="color:var(--neutral-500)">Pelapor: {{ $match->lostItem?->user?->name ?? '-' }} &middot; {{ $match->lostItem?->location }}</small>
                                </div>
                            </div>
                            <span class="badge badge-{{ $match->status }}">{{ $matchStatusLabels[$match->status] ?? ucfirst($match->status) }}</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <small style="color:var(--neutral-500)">Skor Kemiripan</small>
                            <small style="font-weight:700;color:var(--neutral-800)">{{ number_format($similarity, 2) }}%</small>
                        </div>
                        <div class="similarity-bar">
                            <div class="similarity-fill" style="width: {{ $similarity }}%; background: {{ $barColor }};"></div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="text-center py-4">
                    <i class="bi bi-robot" style="font-size:2.5rem;color:var(--neutral-300)"></i>
                    <p class="mt-2 mb-0" style="color:var(--neutral-500)">Belum ada hasil matching. Jalankan AI matching untuk mencari barang yang cocok.</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
@if($foundItem->latitude && $foundItem->longitude)
<script>
    const map = L.map('map').setView([{{ $foundItem->latitude }}, {{ $foundItem->longitude }}], 15);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);
    L.marker([{{ $foundItem->latitude }}, {{ $foundItem->longitude }}]).addTo(map);
</script>
@endif
@endpush
