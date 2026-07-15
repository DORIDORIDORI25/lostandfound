@extends('layouts.app')

@section('page-title', 'Dashboard')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h2 class="mb-0" style="font-weight:700;color:var(--neutral-800)">Halo, {{ auth()->user()->name }} 👋</h2>
        <p style="color:var(--neutral-500);font-size:0.875rem;margin:0">Berikut ringkasan laporan barang hilang Anda.</p>
    </div>
    <a href="{{ route('user.lost-items.create') }}" class="btn btn-accent">
        <i class="bi bi-plus-lg"></i> Lapor Barang Hilang
    </a>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:var(--primary-light);color:var(--primary)">
                <i class="bi bi-file-earmark-text"></i>
            </div>
            <div class="stat-value">{{ $totalReports }}</div>
            <div class="stat-label">Total Laporan</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:var(--accent-light);color:var(--accent)">
                <i class="bi bi-patch-check"></i>
            </div>
            <div class="stat-value">{{ $totalMatched }}</div>
            <div class="stat-label">Barang Cocok</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:#fef9c3;color:#a16207">
                <i class="bi bi-hourglass-split"></i>
            </div>
            <div class="stat-value">{{ $totalPending }}</div>
            <div class="stat-label">Menunggu</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:var(--primary-light);color:var(--primary)">
                <i class="bi bi-shield-check"></i>
            </div>
            <div class="stat-value">{{ $totalVerified }}</div>
            <div class="stat-label">Diverifikasi</div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-clock-history me-1"></i> Laporan Terbaru</span>
        <a href="{{ route('user.lost-items.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
    </div>
    <div class="card-body p-0">
        @if($lostItems->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Barang</th>
                        <th>Kategori</th>
                        <th>Lokasi</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($lostItems as $item)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <img src="{{ $item->image ? Storage::url($item->image) : 'https://placehold.co/50x50' }}" alt="foto" width="40" height="40" class="rounded" style="object-fit:cover">
                                <span style="font-weight:600;color:var(--neutral-800)">{{ $item->title }}</span>
                            </div>
                        </td>
                        <td>{{ $item->category }}</td>
                        <td>{{ $item->location }}</td>
                        <td>{{ $item->date?->format('d M Y') }}</td>
                        <td>
                            @php
                                $statusLabels = [
                                    'pending' => 'Menunggu',
                                    'verified' => 'Diverifikasi',
                                    'rejected' => 'Ditolak',
                                    'matched' => 'Cocok',
                                    'claimed' => 'Diklaim',
                                ];
                            @endphp
                            <span class="badge badge-{{ $item->status }}">{{ $statusLabels[$item->status] ?? ucfirst($item->status) }}</span>
                        </td>
                        <td class="text-end">
                            <a href="{{ route('user.lost-items.show', $item) }}" class="btn btn-sm btn-outline-primary" title="Lihat">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('user.lost-items.edit', $item) }}" class="btn btn-sm btn-outline-secondary" title="Edit">
                                <i class="bi bi-pencil"></i>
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
            <p class="mt-2 mb-3" style="color:var(--neutral-500)">Belum ada laporan barang hilang.</p>
            <a href="{{ route('user.lost-items.create') }}" class="btn btn-accent">
                <i class="bi bi-plus-lg"></i> Lapor Barang Hilang
            </a>
        </div>
        @endif
    </div>
</div>
@endsection
