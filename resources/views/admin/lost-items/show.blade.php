@extends('layouts.app')

@section('page-title', 'Detail Laporan')

@push('styles')
<style>
    #map { height: 300px; width: 100%; }
    .detail-label { font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em; color: var(--neutral-500); margin-bottom: 0.25rem; }
    .detail-value { font-weight: 600; color: var(--neutral-800); }
</style>
@endpush

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <h2 class="mb-0" style="font-weight:700;color:var(--neutral-800)">Detail Laporan</h2>
    <a href="{{ route('admin.lost-items.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

<div class="row g-3">
    <div class="col-lg-5">
        <div class="card mb-3">
            <div class="card-body text-center">
                @if($lostItem->image)
                <img src="{{ Storage::url($lostItem->image) }}" alt="{{ $lostItem->title }}" class="img-fluid rounded" style="max-height:300px;object-fit:cover;width:100%">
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
                    <div class="detail-value">{{ $lostItem->title }}</div>
                </div>
                <div class="mb-3">
                    <div class="detail-label">Kategori</div>
                    <div class="detail-value">{{ $lostItem->category }}</div>
                </div>
                <div class="mb-3">
                    <div class="detail-label">Warna</div>
                    <div class="detail-value">{{ $lostItem->color ?? '-' }}</div>
                </div>
                <div class="mb-3">
                    <div class="detail-label">Tanggal Hilang</div>
                    <div class="detail-value">{{ $lostItem->date?->format('d M Y') }}</div>
                </div>
                <div class="mb-3">
                    <div class="detail-label">Lokasi</div>
                    <div class="detail-value">{{ $lostItem->location }}</div>
                </div>
                <div class="mb-3">
                    <div class="detail-label">Pelapor</div>
                    <div class="detail-value">{{ $lostItem->user?->name ?? '-' }}</div>
                    <small style="color:var(--neutral-500)">{{ $lostItem->user?->email ?? '' }}</small>
                </div>
                <div class="mb-3">
                    <div class="detail-label">Status</div>
                    @php
                        $statusLabels = [
                            'pending' => 'Menunggu',
                            'verified' => 'Diverifikasi',
                            'rejected' => 'Ditolak',
                            'matched' => 'Cocok',
                            'claimed' => 'Diklaim',
                        ];
                    @endphp
                    <span class="badge badge-{{ $lostItem->status }}" style="font-size:0.85rem">{{ $statusLabels[$lostItem->status] ?? ucfirst($lostItem->status) }}</span>
                </div>
                <div>
                    <div class="detail-label">Deskripsi</div>
                    <div style="color:var(--neutral-700)">{{ $lostItem->description ?? '-' }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        @if($lostItem->latitude && $lostItem->longitude)
        <div class="card mb-3">
            <div class="card-header"><i class="bi bi-geo-alt me-1"></i> Lokasi di Peta</div>
            <div class="card-body">
                <div id="map"></div>
            </div>
        </div>
        @endif

        <div class="card mb-3">
            <div class="card-header"><i class="bi bi-gear me-1"></i> Aksi Admin</div>
            <div class="card-body">
                <div class="d-flex flex-wrap gap-2">
                    @if($lostItem->status === 'pending' || $lostItem->status === 'rejected')
                    <form method="POST" action="{{ route('admin.lost-items.verify', $lostItem) }}">
                        @csrf
                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-check-circle"></i> Verifikasi
                        </button>
                    </form>
                    @endif
                    @if($lostItem->status === 'pending' || $lostItem->status === 'verified')
                    <form method="POST" action="{{ route('admin.lost-items.reject', $lostItem) }}" onsubmit="return confirm('Tolak laporan ini?')">
                        @csrf
                        <button type="submit" class="btn btn-warning">
                            <i class="bi bi-x-circle"></i> Tolak
                        </button>
                    </form>
                    @endif

                    <div class="dropdown d-inline-block">
                        <button class="btn btn-outline-primary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                            <i class="bi bi-arrow-left-right"></i> Ubah Status
                        </button>
                        <form method="POST" action="{{ route('admin.lost-items.status', $lostItem) }}" class="dropdown-menu p-2" style="min-width:220px">
                            @csrf
                            <label class="form-label mb-1" style="font-weight:600;font-size:0.8rem">Pilih Status</label>
                            <select name="status" class="form-select form-select-sm mb-2">
                                <option value="pending" @selected($lostItem->status === 'pending')>Menunggu</option>
                                <option value="verified" @selected($lostItem->status === 'verified')>Diverifikasi</option>
                                <option value="rejected" @selected($lostItem->status === 'rejected')>Ditolak</option>
                                <option value="matched" @selected($lostItem->status === 'matched')>Cocok</option>
                                <option value="claimed" @selected($lostItem->status === 'claimed')>Diklaim</option>
                            </select>
                            <button type="submit" class="btn btn-primary btn-sm w-100">
                                <i class="bi bi-save"></i> Simpan
                            </button>
                        </form>
                    </div>

                    <form method="POST" action="{{ route('admin.lost-items.destroy', $lostItem) }}" onsubmit="return confirm('Hapus laporan ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger">
                            <i class="bi bi-trash"></i> Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>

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
                                @if($match->foundItem && $match->foundItem->image)
                                <img src="{{ Storage::url($match->foundItem->image) }}" alt="found" width="50" height="50" class="rounded" style="object-fit:cover">
                                @else
                                <img src="https://placehold.co/50x50" alt="found" width="50" height="50" class="rounded">
                                @endif
                                <div>
                                    <div style="font-weight:600;color:var(--neutral-800)">{{ $match->foundItem?->title ?? 'Barang Ditemukan' }}</div>
                                    <small style="color:var(--neutral-500)">{{ $match->foundItem?->location }} &middot; {{ $match->foundItem?->date?->format('d M Y') }}</small>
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
@if($lostItem->latitude && $lostItem->longitude)
<script>
    const map = L.map('map').setView([{{ $lostItem->latitude }}, {{ $lostItem->longitude }}], 15);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);
    L.marker([{{ $lostItem->latitude }}, {{ $lostItem->longitude }}]).addTo(map);
</script>
@endif
@endpush
