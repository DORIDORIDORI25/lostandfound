@extends('layouts.app')

@section('page-title', 'Dashboard Admin')

@section('content')
<div class="mb-4">
    <h2 class="mb-0" style="font-weight:700;color:var(--neutral-800)">Dashboard Admin</h2>
    <p style="color:var(--neutral-500);font-size:0.875rem;margin:0">Ringkasan aktivitas Lost &amp; Found UMAH Palembang.</p>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:var(--primary-light);color:var(--primary)">
                <i class="bi bi-file-earmark-text"></i>
            </div>
            <div class="stat-value">{{ $totalReports }}</div>
            <div class="stat-label">Total Laporan</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:var(--accent-light);color:var(--accent)">
                <i class="bi bi-handbag"></i>
            </div>
            <div class="stat-value">{{ $totalFound }}</div>
            <div class="stat-label">Barang Ditemukan</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:var(--primary-light);color:var(--primary)">
                <i class="bi bi-box-seam"></i>
            </div>
            <div class="stat-value">{{ $totalLost }}</div>
            <div class="stat-label">Barang Hilang</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:#dcfce7;color:var(--success)">
                <i class="bi bi-robot"></i>
            </div>
            <div class="stat-value">{{ $totalMatches }}</div>
            <div class="stat-label">Kecocokan AI</div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header"><i class="bi bi-pie-chart me-1"></i> Status Laporan</div>
            <div class="card-body">
                <div class="d-flex flex-column gap-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge badge-pending" style="width:10px;height:10px;padding:0;border-radius:50%">&nbsp;</span>
                            <span style="font-weight:600;color:var(--neutral-700)">Pending</span>
                        </div>
                        <span style="font-weight:700;color:var(--neutral-800)">{{ $pendingReports }}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge badge-verified" style="width:10px;height:10px;padding:0;border-radius:50%">&nbsp;</span>
                            <span style="font-weight:600;color:var(--neutral-700)">Verified</span>
                        </div>
                        <span style="font-weight:700;color:var(--neutral-800)">{{ $verifiedReports }}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge badge-matched" style="width:10px;height:10px;padding:0;border-radius:50%">&nbsp;</span>
                            <span style="font-weight:600;color:var(--neutral-700)">Matched</span>
                        </div>
                        <span style="font-weight:700;color:var(--neutral-800)">{{ $matchedReports }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-clock-history me-1"></i> Laporan Terbaru</span>
                <a href="{{ route('admin.lost-items.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
            </div>
            <div class="card-body p-0">
                @if($recentReports->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Barang</th>
                                <th>Pelapor</th>
                                <th>Kategori</th>
                                <th>Status</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentReports as $item)
                            @php
                                $statusLabels = [
                                    'pending' => 'Menunggu',
                                    'verified' => 'Diverifikasi',
                                    'rejected' => 'Ditolak',
                                    'matched' => 'Cocok',
                                    'claimed' => 'Diklaim',
                                ];
                            @endphp
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <img src="{{ $item->image ? Storage::url($item->image) : 'https://placehold.co/50x50' }}" alt="foto" width="40" height="40" class="rounded" style="object-fit:cover">
                                        <span style="font-weight:600;color:var(--neutral-800)">{{ $item->title }}</span>
                                    </div>
                                </td>
                                <td>{{ $item->user?->name ?? '-' }}</td>
                                <td>{{ $item->category }}</td>
                                <td>
                                    <span class="badge badge-{{ $item->status }}">{{ $statusLabels[$item->status] ?? ucfirst($item->status) }}</span>
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('admin.lost-items.show', $item) }}" class="btn btn-sm btn-outline-primary" title="Lihat">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="text-center py-5">
                    <i class="bi bi-inbox" style="font-size:3rem;color:var(--neutral-300)"></i>
                    <p class="mt-2 mb-0" style="color:var(--neutral-500)">Belum ada laporan terbaru.</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-robot me-1"></i> Kecocokan AI Terbaru</span>
        <a href="{{ route('admin.match-results') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
    </div>
    <div class="card-body p-0">
        @if($recentMatches->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Barang Hilang</th>
                        <th>Barang Ditemukan</th>
                        <th style="width:180px">Similarity</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentMatches as $match)
                    @php
                        $similarity = (float) $match->similarity;
                        $barColor = $similarity >= 85 ? 'var(--success)' : ($similarity >= 50 ? 'var(--accent)' : 'var(--error)');
                        $matchStatusLabels = [
                            'pending' => 'Menunggu',
                            'confirmed' => 'Dikonfirmasi',
                            'rejected' => 'Ditolak',
                        ];
                    @endphp
                    <tr>
                        <td style="font-weight:600;color:var(--neutral-800)">{{ $match->lostItem?->title ?? '-' }}</td>
                        <td style="font-weight:600;color:var(--neutral-800)">{{ $match->foundItem?->title ?? '-' }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="similarity-bar flex-grow-1">
                                    <div class="similarity-fill" style="width: {{ $similarity }}%; background: {{ $barColor }};"></div>
                                </div>
                                <small style="font-weight:700;color:var(--neutral-800);min-width:45px">{{ number_format($similarity, 2) }}%</small>
                            </div>
                        </td>
                        <td>
                            <span class="badge badge-{{ $match->status }}">{{ $matchStatusLabels[$match->status] ?? ucfirst($match->status) }}</span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="text-center py-5">
            <i class="bi bi-robot" style="font-size:3rem;color:var(--neutral-300)"></i>
            <p class="mt-2 mb-0" style="color:var(--neutral-500)">Belum ada kecocokan AI. Jalankan matching dari menu AI Matching.</p>
        </div>
        @endif
    </div>
</div>
@endsection
