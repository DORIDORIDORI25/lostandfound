<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Lost and Found UMAH Palembang')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <style>
        :root {
            --primary: #1a56db;
            --primary-dark: #14389c;
            --primary-light: #e0ecff;
            --accent: #f97316;
            --accent-dark: #c2570c;
            --accent-light: #fff3e6;
            --success: #16a34a;
            --warning: #facc15;
            --error: #dc2626;
            --neutral-50: #f8fafc;
            --neutral-100: #f1f5f9;
            --neutral-200: #e2e8f0;
            --neutral-300: #cbd5e1;
            --neutral-400: #94a3b8;
            --neutral-500: #64748b;
            --neutral-600: #475569;
            --neutral-700: #334155;
            --neutral-800: #1e293b;
            --neutral-900: #0f172a;
            --sidebar-width: 260px;
        }

        * { font-family: 'Plus Jakarta Sans', sans-serif; }

        body {
            background: var(--neutral-100);
            margin: 0;
            padding: 0;
        }

        .sidebar {
            position: fixed;
            top: 0; left: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background: linear-gradient(180deg, var(--primary-dark) 0%, var(--primary) 100%);
            color: white;
            padding: 0;
            z-index: 1000;
            overflow-y: auto;
            transition: transform 0.3s ease;
        }

        .sidebar-header {
            padding: 1.5rem 1.25rem;
            border-bottom: 1px solid rgba(255,255,255,0.15);
        }

        .sidebar-header h4 {
            margin: 0;
            font-size: 1.1rem;
            font-weight: 700;
            color: white;
        }

        .sidebar-header p {
            margin: 0.25rem 0 0;
            font-size: 0.75rem;
            color: rgba(255,255,255,0.7);
        }

        .sidebar-menu {
            padding: 1rem 0;
            list-style: none;
            margin: 0;
        }

        .sidebar-menu .menu-label {
            padding: 0.75rem 1.25rem 0.25rem;
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: rgba(255,255,255,0.5);
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.7rem 1.25rem;
            color: rgba(255,255,255,0.85);
            text-decoration: none;
            font-size: 0.875rem;
            font-weight: 500;
            transition: all 0.2s;
            border-left: 3px solid transparent;
        }

        .sidebar-menu a:hover {
            background: rgba(255,255,255,0.1);
            color: white;
        }

        .sidebar-menu a.active {
            background: rgba(255,255,255,0.15);
            border-left-color: var(--accent);
            color: white;
            font-weight: 600;
        }

        .sidebar-menu a i { font-size: 1.1rem; }

        .main-content {
            margin-left: var(--sidebar-width);
            padding: 1.5rem;
            min-height: 100vh;
        }

        .topbar {
            background: white;
            border-radius: 12px;
            padding: 1rem 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            box-shadow: 0 1px 3px rgba(0,0,0,0.08);
        }

        .topbar h1 {
            margin: 0;
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--neutral-800);
        }

        .topbar-user {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .topbar-user .avatar {
            width: 40px; height: 40px;
            border-radius: 50%;
            background: var(--primary);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 1rem;
        }

        .stat-card {
            background: white;
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: 0 1px 3px rgba(0,0,0,0.08);
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.12);
        }

        .stat-card .stat-icon {
            width: 48px; height: 48px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            margin-bottom: 0.75rem;
        }

        .stat-card .stat-value {
            font-size: 1.75rem;
            font-weight: 700;
            color: var(--neutral-800);
            line-height: 1;
        }

        .stat-card .stat-label {
            font-size: 0.8rem;
            color: var(--neutral-500);
            margin-top: 0.25rem;
        }

        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.08);
        }

        .card-header {
            background: white;
            border-bottom: 1px solid var(--neutral-200);
            padding: 1rem 1.25rem;
            font-weight: 600;
            color: var(--neutral-800);
        }

        .btn-primary {
            background: var(--primary);
            border-color: var(--primary);
            font-weight: 600;
        }

        .btn-primary:hover {
            background: var(--primary-dark);
            border-color: var(--primary-dark);
        }

        .btn-accent {
            background: var(--accent);
            border-color: var(--accent);
            color: white;
            font-weight: 600;
        }

        .btn-accent:hover {
            background: var(--accent-dark);
            border-color: var(--accent-dark);
            color: white;
        }

        .badge-pending { background: var(--warning); color: var(--neutral-800); }
        .badge-verified { background: var(--primary); color: white; }
        .badge-rejected { background: var(--error); color: white; }
        .badge-matched { background: var(--success); color: white; }
        .badge-claimed { background: var(--accent); color: white; }
        .badge-available { background: var(--success); color: white; }
        .badge-confirmed { background: var(--success); color: white; }

        .img-thumbnail {
            border-radius: 8px;
            object-fit: cover;
        }

        .auth-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary) 50%, var(--accent) 100%);
            padding: 1rem;
        }

        .auth-card {
            background: white;
            border-radius: 16px;
            padding: 2.5rem;
            max-width: 440px;
            width: 100%;
            box-shadow: 0 20px 60px rgba(0,0,0,0.2);
        }

        .auth-logo {
            width: 64px; height: 64px;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            font-size: 1.75rem;
            color: white;
        }

        .google-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            width: 100%;
            padding: 0.7rem;
            border: 2px solid var(--neutral-200);
            border-radius: 8px;
            background: white;
            font-weight: 600;
            color: var(--neutral-700);
            transition: all 0.2s;
            text-decoration: none;
        }

        .google-btn:hover {
            border-color: var(--primary);
            background: var(--neutral-50);
        }

        .similarity-bar {
            height: 8px;
            border-radius: 4px;
            background: var(--neutral-200);
            overflow: hidden;
        }

        .similarity-fill {
            height: 100%;
            border-radius: 4px;
            transition: width 0.5s ease;
        }

        .nav-toggle {
            display: none;
            background: white;
            border: 1px solid var(--neutral-200);
            border-radius: 8px;
            padding: 0.4rem 0.6rem;
            cursor: pointer;
        }

        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.open { transform: translateX(0); }
            .main-content { margin-left: 0; }
            .nav-toggle { display: block; }
        }

        .table { margin-bottom: 0; }
        .table th { font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em; color: var(--neutral-500); }
        .table td { vertical-align: middle; }

        .alert { border-radius: 10px; border: none; }

        .form-control, .form-select {
            border-radius: 8px;
            border-color: var(--neutral-200);
            padding: 0.6rem 0.85rem;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(26, 86, 219, 0.1);
        }

        .image-preview {
            max-width: 200px;
            max-height: 200px;
            border-radius: 8px;
            margin-top: 0.5rem;
        }

        #map { border-radius: 12px; }
    </style>
    @stack('styles')
</head>
<body>
    @if(auth()->check())
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <h4><i class="bi bi-search"></i> Lost & Found</h4>
            <p>UMAH Palembang</p>
        </div>
        <ul class="sidebar-menu">
            @if(auth()->user()->role === 'user')
                <li class="menu-label">Menu User</li>
                <li><a href="{{ route('user.dashboard') }}" class="{{ request()->routeIs('user.dashboard') ? 'active' : '' }}"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
                <li><a href="{{ route('user.lost-items.index') }}" class="{{ request()->routeIs('user.lost-items.*') ? 'active' : '' }}"><i class="bi bi-box-seam"></i> Lapor Barang Hilang</a></li>
                <li><a href="{{ route('user.profile') }}" class="{{ request()->routeIs('user.profile') ? 'active' : '' }}"><i class="bi bi-person"></i> Profil</a></li>
            @elseif(auth()->user()->role === 'admin')
                <li class="menu-label">Menu Admin</li>
                <li><a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
                <li><a href="{{ route('admin.lost-items.index') }}" class="{{ request()->routeIs('admin.lost-items.*') ? 'active' : '' }}"><i class="bi bi-box-seam"></i> Barang Hilang</a></li>
                <li><a href="{{ route('admin.found-items.index') }}" class="{{ request()->routeIs('admin.found-items.*') ? 'active' : '' }}"><i class="bi bi-handbag"></i> Barang Ditemukan</a></li>
                <li><a href="{{ route('admin.ai.matching') }}" class="{{ request()->routeIs('admin.ai.*') ? 'active' : '' }}"><i class="bi bi-robot"></i> AI Matching</a></li>
                <li><a href="{{ route('admin.match-results') }}" class="{{ request()->routeIs('admin.match-results') ? 'active' : '' }}"><i class="bi bi-bar-chart-line"></i> Hasil Matching</a></li>
                <li><a href="{{ route('admin.claims.index') }}" class="{{ request()->routeIs('admin.claims.*') ? 'active' : '' }}"><i class="bi bi-clipboard-check"></i> Klaim</a></li>
                <li><a href="{{ route('user.profile') }}"><i class="bi bi-person"></i> Profil</a></li>
            @elseif(auth()->user()->role === 'super_admin')
                <li class="menu-label">Menu Super Admin</li>
                <li><a href="{{ route('superadmin.dashboard') }}" class="{{ request()->routeIs('superadmin.dashboard') ? 'active' : '' }}"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
                <li><a href="{{ route('superadmin.users.index') }}" class="{{ request()->routeIs('superadmin.users.*') ? 'active' : '' }}"><i class="bi bi-people"></i> Kelola User</a></li>
                <li><a href="{{ route('superadmin.admins.index') }}" class="{{ request()->routeIs('superadmin.admins.*') ? 'active' : '' }}"><i class="bi bi-person-gear"></i> Kelola Admin</a></li>
                <li><a href="{{ route('superadmin.lost-items.index') }}" class="{{ request()->routeIs('superadmin.lost-items.*') ? 'active' : '' }}"><i class="bi bi-box-seam"></i> Barang Hilang</a></li>
                <li><a href="{{ route('superadmin.found-items.index') }}" class="{{ request()->routeIs('superadmin.found-items.*') ? 'active' : '' }}"><i class="bi bi-handbag"></i> Barang Ditemukan</a></li>
                <li><a href="{{ route('superadmin.ai.matching') }}" class="{{ request()->routeIs('superadmin.ai.*') ? 'active' : '' }}"><i class="bi bi-robot"></i> AI Matching</a></li>
                <li><a href="{{ route('superadmin.match-results') }}" class="{{ request()->routeIs('superadmin.match-results') ? 'active' : '' }}"><i class="bi bi-bar-chart-line"></i> Hasil Matching</a></li>
                <li><a href="{{ route('superadmin.activity-logs') }}" class="{{ request()->routeIs('superadmin.activity-logs') ? 'active' : '' }}"><i class="bi bi-clock-history"></i> Log Aktivitas</a></li>
                <li><a href="{{ route('superadmin.settings') }}" class="{{ request()->routeIs('superadmin.settings') ? 'active' : '' }}"><i class="bi bi-gear"></i> Pengaturan</a></li>
            @endif

            <li class="menu-label" style="margin-top:1rem">Umum</li>
            <li>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" style="background:none;border:none;width:100%;text-align:left;display:flex;align-items:center;gap:0.75rem;padding:0.7rem 1.25rem;color:rgba(255,255,255,0.85);font-size:0.875rem;font-weight:500;transition:all 0.2s;border-left:3px solid transparent;" onmouseover="this.style.background='rgba(255,255,255,0.1)';this.style.color='white'" onmouseout="this.style.background='none';this.style.color='rgba(255,255,255,0.85)'">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </button>
                </form>
            </li>
        </ul>
    </div>
    @endif

    <div class="main-content">
        @if(auth()->check())
        <div class="topbar">
            <div class="d-flex align-items-center gap-2">
                <button class="nav-toggle" onclick="document.getElementById('sidebar').classList.toggle('open')"><i class="bi bi-list"></i></button>
                <h1>@yield('page-title', 'Dashboard')</h1>
            </div>
            <div class="topbar-user">
                <div class="text-end d-none d-sm-block">
                    <div style="font-weight:600;font-size:0.875rem;color:var(--neutral-800)">{{ auth()->user()->name }}</div>
                    <div style="font-size:0.75rem;color:var(--neutral-500)">{{ ucfirst(str_replace('_', ' ', auth()->user()->role)) }}</div>
                </div>
                <div class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
            </div>
        </div>
        @endif

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-circle"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <ul style="margin:0;padding-left:1rem">
                    @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    @stack('scripts')
</body>
</html>
