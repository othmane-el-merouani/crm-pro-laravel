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

    <link id="fonts-css" href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet"
        onerror="this.onerror=null">
    <style>
        :root {
            --sidebar-w: 260px;
            --bg-dark: #0a0a0f;
            --bg-card: #13131a;
            --bg-hover: #1a1a24;
            --accent: #43e97b;
            --accent2: #38f9d7;
            --accent3: #6c63ff;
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
        .nav-link.active { background: rgba(67,233,123,0.12); color: var(--accent); }
        .nav-link .nav-icon { width: 32px; height: 32px; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 13px; background: var(--bg-hover); flex-shrink: 0; }
        .nav-link.active .nav-icon { background: rgba(67,233,123,0.15); color: var(--accent); }
        .sidebar-footer { padding: 16px 12px; border-top: 1px solid var(--border); }
        .btn-logout { display: flex; align-items: center; gap: 12px; padding: 10px 12px; border-radius: 10px; color: #ff6584; background: none; border: none; width: 100%; font-size: 14px; font-weight: 500; cursor: pointer; transition: all 0.2s; }
        .btn-logout:hover { background: rgba(255,101,132,0.1); }
        .main-content { margin-left: var(--sidebar-w); min-height: 100vh; display: flex; flex-direction: column; }
        .topbar { padding: 20px 32px; border-bottom: 1px solid var(--border); display: flex; align-items: center; justify-content: space-between; background: var(--bg-card); position: sticky; top: 0; z-index: 50; }
        .page-title { font-family: 'Syne', sans-serif; font-size: 22px; font-weight: 700; }
        .page-subtitle { font-size: 13px; color: var(--text-muted); margin-top: 2px; }
        .content-area { padding: 32px; flex: 1; }

        /* Cards */
        .crm-card { background: var(--bg-card); border: 1px solid var(--border); border-radius: 16px; padding: 24px; }
        .stat-card { background: var(--bg-card); border: 1px solid var(--border); border-radius: 16px; padding: 24px; position: relative; overflow: hidden; transition: transform 0.2s; }
        .stat-card:hover { transform: translateY(-2px); }
        .stat-icon { width: 44px; height: 44px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 18px; margin-bottom: 16px; }
        .stat-icon.green  { background: rgba(67,233,123,0.15); color: var(--accent); }
        .stat-icon.teal   { background: rgba(56,249,215,0.15); color: var(--accent2); }
        .stat-icon.purple { background: rgba(108,99,255,0.15); color: var(--accent3); }
        .stat-value { font-family: 'Syne', sans-serif; font-size: 32px; font-weight: 800; line-height: 1; margin-bottom: 6px; }
        .stat-label { font-size: 13px; color: var(--text-muted); }

        /* Table */
        .crm-table { width: 100%; border-collapse: collapse; }
        .crm-table th { font-size: 11px; letter-spacing: 1.5px; text-transform: uppercase; color: var(--text-muted); padding: 12px 16px; border-bottom: 1px solid var(--border); font-weight: 500; text-align: left; }
        .crm-table td { padding: 14px 16px; border-bottom: 1px solid var(--border); font-size: 14px; }
        .crm-table tr:last-child td { border-bottom: none; }
        .crm-table tbody tr:hover { background: var(--bg-hover); }

        /* Badges */
        .badge-active    { background: rgba(67,233,123,0.15);  color: #43e97b; padding: 4px 10px; border-radius: 20px; font-size: 12px; }
        .badge-inactive  { background: rgba(255,101,132,0.15); color: #ff6584; padding: 4px 10px; border-radius: 20px; font-size: 12px; }
        .badge-pending   { background: rgba(255,193,7,0.15);   color: #ffc107; padding: 4px 10px; border-radius: 20px; font-size: 12px; }
        .badge-completed { background: rgba(67,233,123,0.15);  color: #43e97b; padding: 4px 10px; border-radius: 20px; font-size: 12px; }
        .badge-cancelled { background: rgba(255,101,132,0.15); color: #ff6584; padding: 4px 10px; border-radius: 20px; font-size: 12px; }
        .badge-paid      { background: rgba(67,233,123,0.15);  color: #43e97b; padding: 4px 10px; border-radius: 20px; font-size: 12px; }
        .badge-unpaid    { background: rgba(255,193,7,0.15);   color: #ffc107; padding: 4px 10px; border-radius: 20px; font-size: 12px; }

        /* Buttons */
        .btn-crm-primary { background: var(--accent); color: #0a0a0f; border: none; border-radius: 10px; padding: 9px 18px; font-size: 13px; font-weight: 600; cursor: pointer; transition: opacity 0.2s; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; }
        .btn-crm-primary:hover { opacity: 0.85; color: #0a0a0f; }
        .btn-crm-edit { background: rgba(108,99,255,0.15); color: var(--accent3); border: none; border-radius: 8px; padding: 6px 12px; font-size: 12px; cursor: pointer; transition: background 0.2s; text-decoration: none; display:inline-flex; align-items:center; gap:4px; }
        .btn-crm-edit:hover { background: rgba(108,99,255,0.25); color: var(--accent3); }
        .btn-crm-danger { background: rgba(255,101,132,0.15); color: #ff6584; border: none; border-radius: 8px; padding: 6px 12px; font-size: 12px; cursor: pointer; transition: background 0.2s; text-decoration: none; display:inline-flex; align-items:center; gap:4px; }
        .btn-crm-danger:hover { background: rgba(255,101,132,0.25); color: #ff6584; }

        /* Forms */
        .crm-form-control { background: var(--bg-hover); border: 1px solid var(--border); border-radius: 10px; color: var(--text-primary); padding: 10px 14px; font-size: 14px; width: 100%; transition: border-color 0.2s; }
        .crm-form-control:focus { outline: none; border-color: var(--accent); color: var(--text-primary); }
        .crm-form-control::placeholder { color: var(--text-muted); }
        .crm-label { font-size: 12px; letter-spacing: 0.5px; color: var(--text-muted); margin-bottom: 6px; display: block; }

        /* Alerts */
        .alert-crm-success { background: rgba(67,233,123,0.1); border: 1px solid rgba(67,233,123,0.2); color: #43e97b; border-radius: 10px; padding: 12px 16px; margin-bottom: 20px; font-size: 14px; }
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
        <a href="{{ route('employee.dashboard') }}" class="brand-logo">
            <div class="logo-icon">💼</div>
            <div>
                CRM Pro
                <div class="brand-badge">Employee Panel</div>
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
        <a href="{{ route('employee.dashboard') }}" class="nav-link {{ request()->routeIs('employee.dashboard') ? 'active' : '' }}">
            <div class="nav-icon"><i class="fas fa-chart-pie"></i></div>
            Dashboard
        </a>

        <div class="nav-section-label">Work</div>
        <a href="{{ route('employee.clients.index') }}" class="nav-link {{ request()->routeIs('employee.clients.*') ? 'active' : '' }}">
            <div class="nav-icon"><i class="fas fa-user-tie"></i></div>
            Clients
        </a>
        <a href="{{ route('employee.products.index') }}" class="nav-link {{ request()->routeIs('employee.products.*') ? 'active' : '' }}">
            <div class="nav-icon"><i class="fas fa-box"></i></div>
            Products
        </a>
        <a href="{{ route('employee.sales.index') }}" class="nav-link {{ request()->routeIs('employee.sales.*') ? 'active' : '' }}">
            <div class="nav-icon"><i class="fas fa-shopping-cart"></i></div>
            My Sales
        </a>

        <a href="{{ route('employee.prospects.index') }}" class="nav-link {{ request()->routeIs('employee.prospects.*') ? 'active' : '' }}">
            <div class="nav-icon"><i class="fas fa-user-clock"></i></div>
            Prospects
        </a>
        <a href="{{ route('employee.opportunites.index') }}" class="nav-link {{ request()->routeIs('employee.opportunites.*') ? 'active' : '' }}">
            <div class="nav-icon"><i class="fas fa-bullseye"></i></div>
            Opportunities
        </a>
        <a href="{{ route('employee.taches.index') }}" class="nav-link {{ request()->routeIs('employee.taches.*') ? 'active' : '' }}">
            <div class="nav-icon"><i class="fas fa-tasks"></i></div>
            My Tasks
        </a>

        <div class="nav-section-label">System</div>
        <a href="{{ route('employee.notifications.index') }}" class="nav-link {{ request()->routeIs('employee.notifications.*') ? 'active' : '' }}">
            <div class="nav-icon"><i class="fas fa-bell"></i></div>
            Notifications
            @php $empNotifCount = \App\Models\Notification::where('utilisateur_id', session('user_id'))->whereNull('lu_at')->count(); @endphp
            @if($empNotifCount > 0)
            <span style="background:#ff6584;color:white;font-size:10px;padding:2px 7px;border-radius:20px;margin-left:auto">
                {{ $empNotifCount }}
            </span>
            @endif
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
            <div class="page-subtitle">@yield('subtitle', 'Welcome back, ' . session('user_name'))</div>
        </div>
        <div style="display:flex;align-items:center;gap:8px">
            @php
                $unreadCount = \App\Models\Notification::where('utilisateur_id', session('user_id'))
                                                        ->whereNull('lu_at')->count();
            @endphp
            <a href="{{ route('employee.notifications.index') }}" style="position:relative;display:flex;align-items:center;justify-content:center;width:38px;height:38px;border-radius:50%;background:var(--bg-hover);color:var(--text-muted);text-decoration:none">
                <i class="fas fa-bell"></i>
                @if($unreadCount > 0)
                <span style="position:absolute;top:4px;right:4px;width:16px;height:16px;background:#ff6584;border-radius:50%;font-size:9px;font-weight:700;color:#fff;display:flex;align-items:center;justify-content:center">
                    {{ $unreadCount > 9 ? '9+' : $unreadCount }}
                </span>
                @endif
            </a>
            @yield('topbar-actions')
        </div>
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
    const savedScroll = sessionStorage.getItem('sidebar_scroll_employee');
    if (savedScroll) sidebar.scrollTop = parseInt(savedScroll);
    window.addEventListener('beforeunload', function() {
        sessionStorage.setItem('sidebar_scroll_employee', sidebar.scrollTop);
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
            iconColor: '#43e97b'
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