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
    <div class="d-flex gap-2">
        <a href="{{ route('user.lost-items.edit', $lostItem) }}" class="btn btn-outline-primary">
            <i class="bi bi-pencil"></i> Edit
        </a>
        <a href="{{ route('user.lost-items.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>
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
                        $barColor = $similarity >= 80 ? 'var(--success)' : ($similarity >= 50 ? 'var(--accent)' : 'var(--error)');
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
                        @if($match->status === 'confirmed')
                        <div class="mt-3">
                            <button type="button" class="btn btn-accent btn-sm" data-bs-toggle="modal" data-bs-target="#claimModal"
                                data-found-item-id="{{ $match->found_item_id }}"
                                data-found-item-title="{{ $match->foundItem?->title }}">
                                <i class="bi bi-clipboard-check"></i> Ajukan Klaim
                            </button>
                        </div>
                        @endif
                    </div>
                    @endforeach
                </div>
                @else
                <div class="text-center py-4">
                    <i class="bi bi-robot" style="font-size:2.5rem;color:var(--neutral-300)"></i>
                    <p class="mt-2 mb-0" style="color:var(--neutral-500)">Belum ada hasil matching. Admin akan menjalankan AI matching untuk mencari barang yang cocok.</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Claim Modal -->
<div class="modal fade" id="claimModal" tabindex="-1" aria-labelledby="claimModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="{{ route('claims.store') }}">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="claimModalLabel"><i class="bi bi-clipboard-check me-1"></i> Ajukan Klaim</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p style="color:var(--neutral-500);font-size:0.875rem">Anda akan mengajukan klaim untuk barang: <strong id="claimFoundItemTitle" style="color:var(--neutral-800)">-</strong></p>
                    <input type="hidden" name="lost_item_id" value="{{ $lostItem->id }}">
                    <input type="hidden" name="found_item_id" id="claimFoundItemId" value="">
                    <div class="mb-3">
                        <label class="form-label" style="font-weight:600;font-size:0.85rem">Deskripsi Bukti <span class="text-danger">*</span></label>
                        <textarea name="proof_description" class="form-control" rows="4" placeholder="Jelaskan ciri-ciri khusus yang membuktikan barang ini milik Anda..." required></textarea>
                    </div>
                    <small class="text-muted">Klaim akan ditinjau oleh admin sebelum disetujui.</small>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-accent">
                        <i class="bi bi-send"></i> Ajukan Klaim
                    </button>
                </div>
            </form>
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

<script>
    // Claim modal - set found_item_id dynamically
    const claimModal = document.getElementById('claimModal');
    claimModal.addEventListener('show.bs.modal', function(e) {
        const button = e.relatedTarget;
        const foundItemId = button.getAttribute('data-found-item-id');
        const foundItemTitle = button.getAttribute('data-found-item-title');
        document.getElementById('claimFoundItemId').value = foundItemId;
        document.getElementById('claimFoundItemTitle').textContent = foundItemTitle ?? '-';
    });
</script>
@endpush
