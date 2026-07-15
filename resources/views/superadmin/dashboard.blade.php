@extends('layouts.app')

@section('page-title', 'Dashboard Super Admin')

@section('content')
<div class="mb-4">
    <h2 class="mb-0" style="font-weight:700;color:var(--neutral-800)">Dashboard Super Admin</h2>
    <p style="color:var(--neutral-500);font-size:0.875rem;margin:0">Ringkasan aktivitas &amp; statistik Lost &amp; Found UMAH Palembang.</p>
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
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-icon" style="background:var(--neutral-100);color:var(--neutral-700)">
                <i class="bi bi-people"></i>
            </div>
            <div class="stat-value">{{ $totalUsers }}</div>
            <div class="stat-label">Total User</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-icon" style="background:var(--primary-light);color:var(--primary)">
                <i class="bi bi-person-gear"></i>
            </div>
            <div class="stat-value">{{ $totalAdmins }}</div>
            <div class="stat-label">Total Admin</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-icon" style="background:var(--accent-light);color:var(--accent)">
                <i class="bi bi-shield-check"></i>
            </div>
            <div class="stat-value">{{ $totalSuperAdmins }}</div>
            <div class="stat-label">Total Super Admin</div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-clock-history me-1"></i> Aktivitas Terbaru</span>
                <a href="{{ route('superadmin.activity-logs') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
            </div>
            <div class="card-body p-0">
                @if($recentActivity->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>User</th>
                                <th>Action</th>
                                <th>Description</th>
                                <th>Time</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentActivity as $log)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="avatar" style="width:32px;height:32px;border-radius:50%;background:var(--primary);color:white;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:0.8rem">
                                            {{ strtoupper(substr($log->user?->name ?? '?', 0, 1)) }}
                                        </div>
                                        <span style="font-weight:600;color:var(--neutral-800)">{{ $log->user?->name ?? 'Sistem' }}</span>
                                    </div>
                                </td>
                                <td><span class="badge badge-verified">{{ ucfirst(str_replace('_', ' ', $log->action)) }}</span></td>
                                <td style="color:var(--neutral-600)">{{ $log->description }}</td>
                                <td><small style="color:var(--neutral-500)">{{ $log->created_at->diffForHumans() }}</small></td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="text-center py-5">
                    <i class="bi bi-clock-history" style="font-size:3rem;color:var(--neutral-300)"></i>
                    <p class="mt-2 mb-0" style="color:var(--neutral-500)">Belum ada aktivitas terbaru.</p>
                </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header"><i class="bi bi-pie-chart me-1"></i> Kategori Laporan</div>
            <div class="card-body">
                @if($categories->count() > 0)
                @php
                    $maxCategory = $categories->max() ?? 1;
                    if (!$maxCategory) { $maxCategory = 1; }
                @endphp
                <div class="d-flex flex-column gap-3">
                    @foreach($categories as $catName => $catCount)
                    @php
                        $percent = $maxCategory > 0 ? round(($catCount / $maxCategory) * 100) : 0;
                    @endphp
                    <div>
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span style="font-weight:600;color:var(--neutral-700);font-size:0.875rem">{{ $catName ?? 'Tanpa Kategori' }}</span>
                            <span style="font-weight:700;color:var(--neutral-800);font-size:0.875rem">{{ $catCount }}</span>
                        </div>
                        <div class="similarity-bar">
                            <div class="similarity-fill" style="width: {{ $percent }}%; background: var(--primary);"></div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="text-center py-4">
                    <i class="bi bi-pie-chart" style="font-size:2.5rem;color:var(--neutral-300)"></i>
                    <p class="mt-2 mb-0" style="color:var(--neutral-500)">Belum ada data kategori.</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
