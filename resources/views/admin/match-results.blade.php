@extends('layouts.app')

@section('page-title', 'Hasil Matching AI')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h2 class="mb-0" style="font-weight:700;color:var(--neutral-800)">Hasil Matching AI</h2>
        <p style="color:var(--neutral-500);font-size:0.875rem;margin:0">Kelola semua hasil kecocokan dari AI matching.</p>
    </div>
    <a href="{{ route('admin.ai.matching') }}" class="btn btn-outline-primary">
        <i class="bi bi-robot"></i> Jalankan AI Matching
    </a>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.match-results') }}">
            <div class="row g-2 align-items-end">
                <div class="col-md-8">
                    <label class="form-label" style="font-weight:600;font-size:0.85rem">Filter Status</label>
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="pending" @selected(request('status') === 'pending')>Menunggu</option>
                        <option value="confirmed" @selected(request('status') === 'confirmed')>Dikonfirmasi</option>
                        <option value="rejected" @selected(request('status') === 'rejected')>Ditolak</option>
                    </select>
                </div>
                <div class="col-md-4 d-grid">
                    <button type="submit" class="btn btn-primary" title="Filter">
                        <i class="bi bi-funnel"></i> Filter
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        @if($matches->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Barang Hilang</th>
                        <th>Barang Ditemukan</th>
                        <th style="width:200px">Similarity</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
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
                    <tr>
                        <td>
                            <div style="font-weight:600;color:var(--neutral-800)">{{ $match->lostItem?->title ?? '-' }}</div>
                            <small style="color:var(--neutral-500)">{{ $match->lostItem?->user?->name ?? '-' }}</small>
                        </td>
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
                        <td class="text-end">
                            @if($match->status === 'pending')
                            <div class="d-flex gap-1 justify-content-end">
                                <form method="POST" action="{{ route('admin.match.confirm', $match) }}" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-success" title="Konfirmasi">
                                        <i class="bi bi-check-circle"></i> Confirm
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('admin.match.reject', $match) }}" class="d-inline" onsubmit="return confirm('Tolak kecocokan ini?')">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Tolak">
                                        <i class="bi bi-x-circle"></i> Reject
                                    </button>
                                </form>
                            </div>
                            @elseif($match->status === 'confirmed')
                            <form method="POST" action="{{ route('admin.match.reject', $match) }}" class="d-inline" onsubmit="return confirm('Batalkan konfirmasi ini?')">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Tolak">
                                    <i class="bi bi-x-circle"></i> Reject
                                </button>
                            </form>
                            @else
                            <span class="text-muted" style="font-size:0.8rem">-</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="p-3">
            {{ $matches->links() }}
        </div>
        @else
        <div class="text-center py-5">
            <i class="bi bi-robot" style="font-size:3rem;color:var(--neutral-300)"></i>
            <p class="mt-2 mb-3" style="color:var(--neutral-500)">Belum ada hasil matching.</p>
            <a href="{{ route('admin.ai.matching') }}" class="btn btn-accent">
                <i class="bi bi-robot"></i> Jalankan AI Matching
            </a>
        </div>
        @endif
    </div>
</div>
@endsection
