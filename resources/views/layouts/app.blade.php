@props(['username' => 'Guest'])
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'TokoKu') | Sistem Manajemen Toko</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --primary:     #0f4c75;
            --accent:      #1b9aaa;
            --accent-soft: #06d6a0;
            --danger:      #e63946;
            --warn:        #f4a261;
            --bg:          #f0f4f8;
            --card-bg:     #ffffff;
            --text:        #1a1a2e;
            --text-muted:  #6b7280;
            --border:      #e2e8f0;
            --sidebar-w:   260px;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
        }

        /* ── Sidebar Layout ── */
        .app-wrapper {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: var(--sidebar-w);
            background: var(--primary);
            color: #fff;
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0; left: 0;
            height: 100vh;
            z-index: 100;
            transition: transform .3s ease;
        }

        .sidebar-brand {
            padding: 28px 24px 20px;
            border-bottom: 1px solid rgba(255,255,255,.1);
        }

        .sidebar-brand .brand-name {
            font-size: 1.4rem;
            font-weight: 800;
            letter-spacing: -.5px;
            color: #fff;
        }

        .sidebar-brand .brand-name span { color: var(--accent-soft); }

        .sidebar-brand small {
            display: block;
            font-size: .7rem;
            opacity: .6;
            font-family: 'Space Mono', monospace;
            margin-top: 2px;
        }

        .sidebar-nav {
            padding: 16px 0;
            flex: 1;
        }

        .nav-label {
            font-size: .65rem;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: rgba(255,255,255,.4);
            padding: 12px 24px 6px;
        }

        .sidebar-nav a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 24px;
            color: rgba(255,255,255,.75);
            text-decoration: none;
            font-size: .88rem;
            font-weight: 500;
            transition: all .2s;
            border-left: 3px solid transparent;
        }

        .sidebar-nav a:hover,
        .sidebar-nav a.active {
            background: rgba(255,255,255,.08);
            color: #fff;
            border-left-color: var(--accent-soft);
        }

        .sidebar-nav a i { font-size: 1.1rem; width: 20px; text-align: center; }

        .sidebar-footer {
            padding: 16px 24px;
            border-top: 1px solid rgba(255,255,255,.1);
        }

        .sidebar-footer a {
            display: flex;
            align-items: center;
            gap: 10px;
            color: rgba(255,255,255,.6);
            font-size: .85rem;
            text-decoration: none;
            transition: color .2s;
        }

        .sidebar-footer a:hover { color: var(--danger); }

        /* ── Main Content ── */
        .main-content {
            margin-left: var(--sidebar-w);
            flex: 1;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .topbar {
            background: var(--card-bg);
            border-bottom: 1px solid var(--border);
            padding: 14px 32px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 50;
        }

        .topbar .page-title {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--primary);
        }

        .topbar .user-badge {
            display: flex;
            align-items: center;
            gap: 8px;
            background: var(--bg);
            padding: 6px 14px;
            border-radius: 99px;
            font-size: .85rem;
            font-weight: 600;
            color: var(--primary);
        }

        .topbar .user-badge .avatar {
            width: 28px; height: 28px;
            border-radius: 50%;
            background: var(--accent);
            color: #fff;
            display: grid;
            place-items: center;
            font-size: .75rem;
            font-weight: 700;
        }

        .content-area {
            padding: 32px;
            flex: 1;
        }

        /* ── Cards ── */
        .card-custom {
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 24px;
            box-shadow: 0 1px 4px rgba(0,0,0,.04);
        }

        /* ── Responsive ── */
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.open { transform: translateX(0); }
            .main-content { margin-left: 0; }
            .content-area { padding: 20px 16px; }
            .topbar { padding: 12px 16px; }
        }

        @yield('extra-style')

    </style>

    @yield('head-extra')
</head>
<body>

@hasSection('no-layout')
    @yield('content')
@else
<div class="app-wrapper">
    <!-- Sidebar -->
    <x-navbar :username="$username ?? 'Guest'" />

    <!-- Main -->
    <div class="main-content">
        <!-- Topbar -->
        <div class="topbar">
            <div class="page-title">
                <i class=""></i>@yield('title', 'Dashboard')
            </div>
            <div class="d-flex align-items-center gap-3">
                <div class="user-badge">
                    <div class="avatar">{{ strtoupper(substr($username ?? 'G', 0, 1)) }}</div>
                    {{ $username ?? 'Guest' }}
                </div>
            </div>
        </div>

        <!-- Content -->
        <div class="content-area">
            @yield('content')
        </div>

        <!-- Footer -->
        <x-footer />
    </div>
</div>
@endif

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@yield('scripts')
</body>
</html>
