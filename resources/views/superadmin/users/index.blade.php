@extends('layouts.app')

@section('page-title', 'Kelola User')

@section('content')
<div class="mb-4">
    <h2 class="mb-0" style="font-weight:700;color:var(--neutral-800)">Kelola User</h2>
    <p style="color:var(--neutral-500);font-size:0.875rem;margin:0">Kelola daftar pengguna terdaftar pada sistem.</p>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('superadmin.users.index') }}">
            <div class="row g-2 align-items-end">
                <div class="col-md-9">
                    <label class="form-label" style="font-weight:600;font-size:0.85rem">Cari</label>
                    <input type="text" name="search" class="form-control" value="{{ request('search') }}" placeholder="Nama atau email user...">
                </div>
                <div class="col-md-3 d-grid">
                    <button type="submit" class="btn btn-primary" title="Cari">
                        <i class="bi bi-search"></i> Cari
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        @if($users->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Status</th>
                        <th>Dibuat</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                    @php
                        $isSuspended = !empty($user->suspended_at) || (isset($user->is_suspended) && $user->is_suspended);
                    @endphp
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="avatar" style="width:36px;height:36px;border-radius:50%;background:var(--primary);color:white;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:0.85rem">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                                <span style="font-weight:600;color:var(--neutral-800)">{{ $user->name }}</span>
                            </div>
                        </td>
                        <td style="color:var(--neutral-600)">{{ $user->email }}</td>
                        <td>
                            @if($isSuspended)
                                <span class="badge bg-danger">Suspended</span>
                            @else
                                <span class="badge bg-success">Active</span>
                            @endif
                        </td>
                        <td><small style="color:var(--neutral-500)">{{ $user->created_at->format('d M Y') }}</small></td>
                        <td class="text-end">
                            <div class="d-flex gap-1 justify-content-end">
                                <form method="POST" action="{{ route('superadmin.users.suspend', $user) }}" class="d-inline" onsubmit="return confirm('{{ $isSuspended ? 'Aktifkan kembali user ini?' : 'Suspend user ini?' }}')">
                                    @csrf
                                    <button type="submit" class="btn btn-sm {{ $isSuspended ? 'btn-outline-success' : 'btn-outline-warning' }}" title="{{ $isSuspended ? 'Unsuspend' : 'Suspend' }}">
                                        <i class="bi {{ $isSuspended ? 'bi-person-check' : 'bi-person-x' }}"></i>
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('superadmin.users.destroy', $user) }}" class="d-inline" onsubmit="return confirm('Hapus user ini? Tindakan ini tidak dapat dibatalkan.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="p-3">
            {{ $users->links() }}
        </div>
        @else
        <div class="text-center py-5">
            <i class="bi bi-people" style="font-size:3rem;color:var(--neutral-300)"></i>
            <p class="mt-2 mb-0" style="color:var(--neutral-500)">Belum ada user terdaftar.</p>
        </div>
        @endif
    </div>
</div>
@endsection
