@extends('layouts.app')

@section('page-title', 'Log Aktivitas')

@section('content')
<div class="mb-4">
    <h2 class="mb-0" style="font-weight:700;color:var(--neutral-800)">Log Aktivitas</h2>
    <p style="color:var(--neutral-500);font-size:0.875rem;margin:0">Riwayat aktivitas seluruh pengguna pada sistem.</p>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('superadmin.activity-logs') }}">
            <div class="row g-2 align-items-end">
                <div class="col-md-5">
                    <label class="form-label" style="font-weight:600;font-size:0.85rem">Aksi</label>
                    <select name="action" class="form-select">
                        <option value="">Semua Aksi</option>
                        @foreach($actions as $action)
                        <option value="{{ $action }}" @selected(request('action') === $action)>{{ ucfirst(str_replace('_', ' ', $action)) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-5">
                    <label class="form-label" style="font-weight:600;font-size:0.85rem">Cari</label>
                    <input type="text" name="search" class="form-control" value="{{ request('search') }}" placeholder="Nama user, deskripsi...">
                </div>
                <div class="col-md-2 d-grid">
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
        @if($logs->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Action</th>
                        <th>Description</th>
                        <th>IP Address</th>
                        <th>Waktu</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($logs as $log)
                    @php
                        $actionIcons = [
                            'login' => 'bi-box-arrow-in-right',
                            'upload' => 'bi-cloud-upload',
                            'delete' => 'bi-trash',
                            'matching_ai' => 'bi-robot',
                            'verify' => 'bi-check-circle',
                            'reject' => 'bi-x-circle',
                            'logout' => 'bi-box-arrow-right',
                            'suspend' => 'bi-person-x',
                            'settings_update' => 'bi-gear',
                            'claim' => 'bi-clipboard-check',
                            'edit' => 'bi-pencil',
                        ];
                        $icon = $actionIcons[$log->action] ?? 'bi-activity';
                    @endphp
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="avatar" style="width:32px;height:32px;border-radius:50%;background:var(--primary);color:white;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:0.8rem">
                                    {{ strtoupper(substr($log->user?->name ?? '?', 0, 1)) }}
                                </div>
                                <span style="font-weight:600;color:var(--neutral-800)">{{ $log->user?->name ?? 'Sistem' }}</span>
                            </div>
                        </td>
                        <td>
                            <span class="badge badge-verified">
                                <i class="bi {{ $icon }} me-1"></i>{{ ucfirst(str_replace('_', ' ', $log->action)) }}
                            </span>
                        </td>
                        <td style="color:var(--neutral-600)">{{ $log->description }}</td>
                        <td><small style="color:var(--neutral-500)">{{ $log->ip_address ?? '-' }}</small></td>
                        <td><small style="color:var(--neutral-500)">{{ $log->created_at->format('d M Y, H:i') }}</small></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="p-3">
            {{ $logs->links() }}
        </div>
        @else
        <div class="text-center py-5">
            <i class="bi bi-clock-history" style="font-size:3rem;color:var(--neutral-300)"></i>
            <p class="mt-2 mb-0" style="color:var(--neutral-500)">Belum ada log aktivitas.</p>
        </div>
        @endif
    </div>
</div>
@endsection
