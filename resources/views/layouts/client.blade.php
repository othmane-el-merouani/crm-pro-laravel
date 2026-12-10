<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRM — @yield('title', 'Dashboard')</title>
    
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

    <link id="bootstrap-css" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"
          onerror="this.href='{{ asset('css/bootstrap.min.css') }}'">
    <link id="fontawesome-css" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet"
          onerror="this.href='{{ asset('css/all.min.css') }}'">
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet"
          onerror="this.onerror=null">
    <style>
        :root {
            --sidebar-w: 260px;
            --bg-dark: #0a0a0f;
            --bg-card: #13131a;
            --bg-hover: #1a1a24;
            --accent: #38f9d7;
            --accent2: #6c63ff;
            --accent3: #ff6584;
            --text-primary: #f0f0f5;
            --text-muted: #6b6b80;
            --border: rgba(255,255,255,0.06);
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'DM Sans', sans-serif; background: var(--bg-dark); color: var(--text-primary); min-height: 100vh; }

        .sidebar { position: fixed; top: 0; left: 0; width: var(--sidebar-w); height: 100vh; background: var(--bg-card); border-right: 1px solid var(--border); display: flex; flex-direction: column; z-index: 100; overflow-y: auto; }
        .sidebar-brand { padding: 28px 24px 20px; border-bottom: 1px solid var(--border); }
        .brand-logo { font-family: 'Syne', sans-serif; font-weight: 800; font-size: 22px; color: var(--text-primary); text-decoration: none; display: flex; align-items: center; gap: 10px; }
        .brand-logo .logo-icon { width: 36px; height: 36px; background: linear-gradient(135deg, var(--accent), var(--accent2)); border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 16px; }
        .brand-badge { font-size: 10px; font-family: 'DM Sans', sans-serif; font-weight: 400; color: var(--text-muted); letter-spacing: 2px; text-transform: uppercase; margin-top: 2px; }
        .sidebar-user { padding: 16px 24px; border-bottom: 1px solid var(--border); display: flex; align-items: center; gap: 12px; }
        .user-avatar { width: 38px; height: 38px; background: linear-gradient(135deg, var(--accent), var(--accent2)); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 14px; color: #0a0a0f; flex-shrink: 0; }
        .user-name { font-size: 13px; font-weight: 500; }
        .user-role { font-size: 11px; color: var(--accent); text-transform: uppercase; letter-spacing: 1px; }
        .sidebar-nav { padding: 16px 12px; flex: 1; }
        .nav-section-label { font-size: 10px; letter-spacing: 2px; text-transform: uppercase; color: var(--text-muted); padding: 8px 12px 6px; margin-top: 8px; }
        .nav-link { display: flex; align-items: center; gap: 12px; padding: 10px 12px; border-radius: 10px; color: var(--text-muted); text-decoration: none; font-size: 14px; font-weight: 500; transition: all 0.2s; margin-bottom: 2px; }
        .nav-link:hover { background: var(--bg-hover); color: var(--text-primary); }
        .nav-link.active { background: rgba(56,249,215,0.12); color: var(--accent); }
        .nav-link .nav-icon { width: 32px; height: 32px; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 13px; background: var(--bg-hover); flex-shrink: 0; }
        .nav-link.active .nav-icon { background: rgba(56,249,215,0.15); color: var(--accent); }
        .sidebar-footer { padding: 16px 12px; border-top: 1px solid var(--border); }
        .btn-logout { display: flex; align-items: center; gap: 12px; padding: 10px 12px; border-radius: 10px; color: #ff6584; background: none; border: none; width: 100%; font-size: 14px; font-weight: 500; cursor: pointer; transition: all 0.2s; }
        .btn-logout:hover { background: rgba(255,101,132,0.1); }
        .main-content { margin-left: var(--sidebar-w); min-height: 100vh; display: flex; flex-direction: column; }
        .topbar { padding: 20px 32px; border-bottom: 1px solid var(--border); display: flex; align-items: center; justify-content: space-between; background: var(--bg-card); position: sticky; top: 0; z-index: 50; }
        .page-title { font-family: 'Syne', sans-serif; font-size: 22px; font-weight: 700; }
        .page-subtitle { font-size: 13px; color: var(--text-muted); margin-top: 2px; }
        .content-area { padding: 32px; flex: 1; }

        .crm-card { background: var(--bg-card); border: 1px solid var(--border); border-radius: 16px; padding: 24px; }
        .stat-card { background: var(--bg-card); border: 1px solid var(--border); border-radius: 16px; padding: 24px; transition: transform 0.2s; }
        .stat-card:hover { transform: translateY(-2px); }
        .stat-icon { width: 44px; height: 44px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 18px; margin-bottom: 16px; }
        .stat-icon.teal   { background: rgba(56,249,215,0.15);  color: var(--accent); }
        .stat-icon.purple { background: rgba(108,99,255,0.15);  color: var(--accent2); }
        .stat-icon.pink   { background: rgba(255,101,132,0.15); color: var(--accent3); }
        .stat-value { font-family: 'Syne', sans-serif; font-size: 32px; font-weight: 800; line-height: 1; margin-bottom: 6px; }
        .stat-label { font-size: 13px; color: var(--text-muted); }

        .crm-table { width: 100%; border-collapse: collapse; }
        .crm-table th { font-size: 11px; letter-spacing: 1.5px; text-transform: uppercase; color: var(--text-muted); padding: 12px 16px; border-bottom: 1px solid var(--border); font-weight: 500; text-align: left; }
        .crm-table td { padding: 14px 16px; border-bottom: 1px solid var(--border); font-size: 14px; }
        .crm-table tr:last-child td { border-bottom: none; }
        .crm-table tbody tr:hover { background: var(--bg-hover); }

        .badge-pending   { background: rgba(255,193,7,0.15);   color: #ffc107; padding: 4px 10px; border-radius: 20px; font-size: 12px; }
        .badge-completed { background: rgba(56,249,215,0.15);  color: #38f9d7; padding: 4px 10px; border-radius: 20px; font-size: 12px; }
        .badge-cancelled { background: rgba(255,101,132,0.15); color: #ff6584; padding: 4px 10px; border-radius: 20px; font-size: 12px; }
        .badge-paid      { background: rgba(56,249,215,0.15);  color: #38f9d7; padding: 4px 10px; border-radius: 20px; font-size: 12px; }
        .badge-unpaid    { background: rgba(255,193,7,0.15);   color: #ffc107; padding: 4px 10px; border-radius: 20px; font-size: 12px; }
        .badge-cancelled { background: rgba(255,101,132,0.15); color: #ff6584; padding: 4px 10px; border-radius: 20px; font-size: 12px; }

        .crm-label { font-size: 12px; letter-spacing: 0.5px; color: var(--text-muted); margin-bottom: 6px; display: block; }
        .alert-crm-success { background: rgba(56,249,215,0.1); border: 1px solid rgba(56,249,215,0.2); color: #38f9d7; border-radius: 10px; padding: 12px 16px; margin-bottom: 20px; font-size: 14px; }
        .alert-crm-error   { background: rgba(255,101,132,0.1); border: 1px solid rgba(255,101,132,0.2); color: #ff6584; border-radius: 10px; padding: 12px 16px; margin-bottom: 20px; font-size: 14px; }

        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: var(--border); border-radius: 3px; }
    </style>
    @stack('styles')
</head>
<body>

<aside class="sidebar">
    <div class="sidebar-brand">
        <a href="{{ route('client.dashboard') }}" class="brand-logo">
            <div class="logo-icon">🛍️</div>
            <div>
                CRM Pro
                <div class="brand-badge">Client Portal</div>
            </div>
        </a>
    </div>

    <div class="sidebar-user">
        <div class="user-avatar">{{ strtoupper(substr(session('user_name'), 0, 1)) }}</div>
        <div>
            <div class="user-name">{{ session('user_name') }}</div>
            <div class="user-role">{{ session('user_role') }}</div>
        </div>
    </div>

    <nav class="sidebar-nav">
        <div class="nav-section-label">Overview</div>
        <a href="{{ route('client.dashboard') }}" class="nav-link {{ request()->routeIs('client.dashboard') ? 'active' : '' }}">
            <div class="nav-icon"><i class="fas fa-chart-pie"></i></div>
            Dashboard
        </a>

        <div class="nav-section-label">My Account</div>
        <a href="{{ route('client.purchases') }}" class="nav-link {{ request()->routeIs('client.purchases') ? 'active' : '' }}">
            <div class="nav-icon"><i class="fas fa-shopping-bag"></i></div>
            My Purchases
        </a>
        <a href="{{ route('client.invoices') }}" class="nav-link {{ request()->routeIs('client.invoices') ? 'active' : '' }}">
            <div class="nav-icon"><i class="fas fa-file-invoice"></i></div>
            My Invoices
        </a>
        <a href="{{ route('client.profile') }}" class="nav-link {{ request()->routeIs('client.profile') ? 'active' : '' }}">
            <div class="nav-icon"><i class="fas fa-user"></i></div>
            My Profile
        </a>
    </nav>

    <div class="sidebar-footer">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn-logout">
                <div class="nav-icon" style="background:rgba(255,101,132,0.1)">
                    <i class="fas fa-sign-out-alt"></i>
                </div>
                Logout
            </button>
        </form>
    </div>
</aside>

<div class="main-content">
    <div class="topbar">
        <div>
            <div class="page-title">@yield('title', 'Dashboard')</div>
            <div class="page-subtitle">@yield('subtitle', 'Welcome, ' . session('user_name'))</div>
        </div>
        <div>@yield('topbar-actions')</div>
    </div>

    <div class="content-area">
        @yield('content')
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"
        onerror="this.src='{{ asset('js/bootstrap.bundle.min.js') }}'"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const sidebar = document.querySelector('.sidebar');
    const savedScroll = sessionStorage.getItem('sidebar_scroll_client');
    if (savedScroll) sidebar.scrollTop = parseInt(savedScroll);
    window.addEventListener('beforeunload', function() {
        sessionStorage.setItem('sidebar_scroll_client', sidebar.scrollTop);
    });

    // Flash Messages Toasts
    @if(session('success'))
        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: 'success',
            title: "{{ session('success') }}",
            showConfirmButton: false,
            timer: 3000,
            background: '#13131a',
            color: '#f0f0f5',
            iconColor: '#38f9d7'
        });
    @endif

    @if(session('error'))
        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: 'error',
            title: "{{ session('error') }}",
            showConfirmButton: false,
            timer: 3000,
            background: '#13131a',
            color: '#f0f0f5',
            iconColor: '#ff6584'
        });
    @endif

    // Intercept all delete forms
    document.querySelectorAll('form[onsubmit]').forEach(function(form) {
        const onsubmit = form.getAttribute('onsubmit') || '';
        const match = onsubmit.match(/confirm\(['"](.+?)['"]\)/);
        const msg = match ? match[1] : 'Are you sure you want to delete this item?';
        
        form.removeAttribute('onsubmit');
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            Swal.fire({
                title: 'Confirm Deletion',
                text: msg,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ff6584',
                cancelButtonColor: '#2b2b36',
                background: '#13131a',
                color: '#f0f0f5',
                confirmButtonText: '<i class="fas fa-trash"></i> Delete',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
});
</script>
@stack('scripts')
</body>
</html>