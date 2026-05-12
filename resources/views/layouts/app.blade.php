<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Student Management System')</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Fira+Code:wght@400;500&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary:     #124170;
            --primary-dark:#215B63;
            --accent:      #67C090;
            --mint:        #AAFFC7;
            --teal:        #215B63;
            --success:     #16a34a;
            --danger:      #dc2626;
            --sidebar-bg:  #0d2d4a;
            --sidebar-w:   240px;
            --body-bg:     #edf7f2;
            --card-radius: 14px;
        }

        * { box-sizing: border-box; }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--body-bg);
            color: #1e293b;
            min-height: 100vh;
        }

        /* ── Sidebar ── */
        .sidebar {
            position: fixed;
            top: 0; left: 0;
            width: var(--sidebar-w);
            height: 100vh;
            background: var(--sidebar-bg);
            display: flex;
            flex-direction: column;
            z-index: 100;
            box-shadow: 4px 0 24px rgba(0,0,0,.15);
        }

        .sidebar-brand {
            padding: 28px 24px 20px;
            border-bottom: 1px solid rgba(255,255,255,.07);
        }

        .sidebar-brand .brand-icon {
            width: 40px; height: 40px;
            background: #67C090;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            color: #fff;
            margin-bottom: 10px;
        }

        .sidebar-brand h5 {
            color: #fff;
            font-size: .95rem;
            font-weight: 700;
            margin: 0;
            line-height: 1.3;
        }

        .sidebar-brand p {
            color: #AAFFC7;
            opacity: .6;
            font-size: .72rem;
            margin: 2px 0 0;
        }

        .sidebar-nav { padding: 16px 12px; flex: 1; }

        .nav-label {
            color: #67C090;
            opacity: .7;
            font-size: .68rem;
            font-weight: 700;
            letter-spacing: .08em;
            text-transform: uppercase;
            padding: 4px 12px 8px;
        }

        .sidebar-nav .nav-link {
            color: #94a3b8;
            border-radius: 8px;
            padding: 9px 14px;
            font-size: .875rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: all .15s;
            margin-bottom: 2px;
        }

        .sidebar-nav .nav-link:hover,
        .sidebar-nav .nav-link.active {
            background: rgba(255,255,255,.07);
            color: #fff;
        }

        .sidebar-nav .nav-link.active { background: rgba(170,255,199,.12); color: #AAFFC7; }

        /* ── Main ── */
        .main-wrapper { margin-left: var(--sidebar-w); min-height: 100vh; }

        /* ── Topbar ── */
        .topbar {
            background: #fff;
            border-bottom: 1px solid #e2e8f0;
            padding: 14px 32px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 50;
        }

        .topbar h4 {
            font-size: 1.05rem;
            font-weight: 700;
            margin: 0;
            color: #0f172a;
        }

        .topbar .breadcrumb { margin: 0; font-size: .8rem; }

        /* ── Content ── */
        .content-area { padding: 32px; }

        /* ── Cards ── */
        .card {
            border: 1px solid #e2e8f0;
            border-radius: var(--card-radius);
            box-shadow: 0 1px 4px rgba(0,0,0,.05);
        }

        .card-header {
            background: #fff;
            border-bottom: 1px solid #e2e8f0;
            border-radius: var(--card-radius) var(--card-radius) 0 0 !important;
            padding: 18px 24px;
        }

        /* ── Stat cards ── */
        .stat-card {
            border-radius: var(--card-radius);
            padding: 20px 24px;
            color: #fff;
            position: relative;
            overflow: hidden;
        }

        .stat-card::after {
            content: '';
            position: absolute;
            right: -20px; top: -20px;
            width: 90px; height: 90px;
            border-radius: 50%;
            background: rgba(255,255,255,.12);
        }

        .stat-card .stat-value { font-size: 2rem; font-weight: 700; line-height: 1; }
        .stat-card .stat-label { font-size: .8rem; opacity: .85; margin-top: 4px; }
        .stat-card .stat-icon  { font-size: 1.6rem; opacity: .75; }

        /* ── Table ── */
        .table thead th {
            background: #f8fafc;
            color: #475569;
            font-size: .75rem;
            font-weight: 700;
            letter-spacing: .05em;
            text-transform: uppercase;
            border-bottom: 2px solid #e2e8f0;
            padding: 12px 16px;
        }

        .table tbody td { padding: 13px 16px; vertical-align: middle; font-size: .875rem; }

        .table-hover tbody tr:hover { background: #f8fafc; }

        /* ── Badges ── */
        .year-badge {
            font-family: 'Fira Code', monospace;
            font-size: .72rem;
            padding: 4px 10px;
            border-radius: 20px;
            font-weight: 600;
            background: #AAFFC7;
            color: #215B63;
        }

        .id-badge {
            font-family: 'Fira Code', monospace;
            font-size: .78rem;
            color: #124170;
            background: #d6ebf7;
            padding: 3px 8px;
            border-radius: 6px;
        }

        /* ── Buttons ── */
        .btn-primary {
            background: var(--primary);
            border-color: var(--primary);
            font-weight: 600;
        }

        .btn-primary:hover { background: var(--primary-dark); border-color: var(--primary-dark); }

        /* ── Forms ── */
        .form-label { font-weight: 600; font-size: .85rem; color: #374151; }
        .form-control, .form-select {
            border-radius: 8px;
            border: 1.5px solid #d1d5db;
            font-size: .9rem;
            padding: 9px 13px;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(18,65,112,.15);
        }

        .form-text { font-size: .78rem; }

        /* ── Alert ── */
        .alert { border-radius: 10px; border: none; font-size: .88rem; font-weight: 500; }

        /* ── Avatar initials ── */
        .avatar {
            width: 34px; height: 34px;
            border-radius: 50%;
            background: linear-gradient(135deg, #215B63, #124170);
            color: #AAFFC7;
            font-size: .75rem;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        /* ── Action buttons ── */
        .btn-action {
            width: 32px; height: 32px;
            border-radius: 8px;
            padding: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: .9rem;
            border: 1.5px solid;
            transition: all .15s;
        }

        .btn-action.edit   { color: #215B63; border-color: #67C090; background: #edfaf4; }
        .btn-action.view   { color: #124170; border-color: #AAFFC7; background: #f0fbf6; }
        .btn-action.delete { color: #b91c1c; border-color: #fecaca; background: #fef2f2; }

        .btn-action:hover.edit   { background: #215B63; color: #AAFFC7; }
        .btn-action:hover.view   { background: #124170; color: #AAFFC7; }
        .btn-action:hover.delete { background: #b91c1c; color: #fff; }

        /* ── Detail page ── */
        .detail-field { padding: 14px 0; border-bottom: 1px solid #f1f5f9; }
        .detail-field:last-child { border-bottom: none; }
        .detail-label { font-size: .75rem; font-weight: 700; text-transform: uppercase;
                        letter-spacing: .06em; color: #94a3b8; margin-bottom: 4px; }
        .detail-value { font-size: .95rem; color: #0f172a; font-weight: 500; }

        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            .main-wrapper { margin-left: 0; }
            .content-area { padding: 16px; }
        }
    </style>
</head>
<body>

<!-- ══════════ SIDEBAR ══════════ -->
<aside class="sidebar">
    <div class="sidebar-brand">
        <div class="brand-icon"><i class="bi bi-mortarboard-fill"></i></div>
        <h5>Student Management<br>System</h5>
        <p>Academic Records Portal</p>
    </div>

    <nav class="sidebar-nav">
        <p class="nav-label">Navigation</p>

        <a href="{{ route('students.index') }}"
           class="nav-link {{ request()->routeIs('students.index') ? 'active' : '' }}">
            <i class="bi bi-grid-fill"></i> Dashboard
        </a>

        <a href="{{ route('students.index') }}"
           class="nav-link {{ request()->routeIs('students.index') ? '' : '' }}">
            <i class="bi bi-people-fill"></i> All Students
        </a>

        <a href="{{ route('students.create') }}"
           class="nav-link {{ request()->routeIs('students.create') ? 'active' : '' }}">
            <i class="bi bi-person-plus-fill"></i> Add Student
        </a>

        <p class="nav-label mt-3">System</p>
        <a href="#" class="nav-link">
            <i class="bi bi-database-fill"></i> Database
        </a>
        <a href="#" class="nav-link">
            <i class="bi bi-gear-fill"></i> Settings
        </a>
    </nav>

    <div class="p-3" style="border-top:1px solid rgba(255,255,255,.07)">
        <div class="d-flex align-items-center gap-2">
            <div class="avatar" style="background:linear-gradient(135deg,#215B63,#67C090);">
                <i class="bi bi-person-fill" style="font-size:.85rem;color:#AAFFC7;"></i>
            </div>
            <div>
                <div style="color:#fff;font-size:.8rem;font-weight:600;">Admin User</div>
                <div style="color:#64748b;font-size:.7rem;">Administrator</div>
            </div>
        </div>
    </div>
</aside>

<!-- ══════════ MAIN CONTENT ══════════ -->
<div class="main-wrapper">
    <!-- Topbar -->
    <header class="topbar">
        <div>
            <h4>@yield('page-title', 'Dashboard')</h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('students.index') }}" class="text-decoration-none text-muted">Home</a></li>
                    @yield('breadcrumb')
                </ol>
            </nav>
        </div>
        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('students.create') }}" class="btn btn-primary btn-sm d-flex align-items-center gap-1">
                <i class="bi bi-plus-lg"></i> New Student
            </a>
        </div>
    </header>

    <!-- Flash messages -->
    <div class="px-4 pt-3">
        @if(session('success'))
            <div class="alert alert-success d-flex align-items-center gap-2 alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle-fill text-success"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger d-flex align-items-center gap-2 alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-circle-fill text-danger"></i>
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
    </div>

    <!-- Page content -->
    <main class="content-area">
        @yield('content')
    </main>
</div>

<!-- Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
