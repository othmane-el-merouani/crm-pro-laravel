<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRM Admin — @yield('title', 'Dashboard')</title>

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
            --accent: #6c63ff;
            --accent2: #ff6584;
            --accent3: #43e97b;
            --text-primary: #f0f0f5;
            --text-muted: #6b6b80;
            --border: rgba(255,255,255,0.06);
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--bg-dark);
            color: var(--text-primary);
            min-height: 100vh;
        }

        /* ── Sidebar ── */
        .sidebar {
            position: fixed;
            top: 0; left: 0;
            width: var(--sidebar-w);
            height: 100vh;
            background: var(--bg-card);
            border-right: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            z-index: 100;
            overflow-y: auto;
        }

        .sidebar-brand {
            padding: 28px 24px 20px;
            border-bottom: 1px solid var(--border);
        }

        .brand-logo {
            font-family: 'Syne', sans-serif;
            font-weight: 800;
            font-size: 22px;
            color: var(--text-primary);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .brand-logo .logo-icon {
            width: 36px; height: 36px;
            background: linear-gradient(135deg, var(--accent), var(--accent2));
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 16px;
        }

        .brand-badge {
            font-size: 10px;
            font-family: 'DM Sans', sans-serif;
            font-weight: 400;
            color: var(--text-muted);
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-top: 2px;
        }

        /* User info in sidebar */
        .sidebar-user {
            padding: 16px 24px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .user-avatar {
            width: 38px; height: 38px;
            background: linear-gradient(135deg, var(--accent), var(--accent2));
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-weight: 700;
            font-size: 14px;
            flex-shrink: 0;
        }

        .user-name {
            font-size: 13px;
            font-weight: 500;
            color: var(--text-primary);
        }

        .user-role {
            font-size: 11px;
            color: var(--accent);
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* Nav */
        .sidebar-nav {
            padding: 16px 12px;
            flex: 1;
        }

        .nav-section-label {
            font-size: 10px;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: var(--text-muted);
            padding: 8px 12px 6px;
            margin-top: 8px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 12px;
            border-radius: 10px;
            color: var(--text-muted);
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.2s;
            margin-bottom: 2px;
        }

        .nav-link:hover {
            background: var(--bg-hover);
            color: var(--text-primary);
        }

        .nav-link.active {
            background: rgba(108, 99, 255, 0.15);
            color: var(--accent);
        }

        .nav-link .nav-icon {
            width: 32px; height: 32px;
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            font-size: 13px;
            background: var(--bg-hover);
            flex-shrink: 0;
        }

        .nav-link.active .nav-icon {
            background: rgba(108, 99, 255, 0.2);
            color: var(--accent);
        }

        /* Logout */
        .sidebar-footer {
            padding: 16px 12px;
            border-top: 1px solid var(--border);
        }

        .btn-logout {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 12px;
            border-radius: 10px;
            color: var(--accent2);
            background: none;
            border: none;
            width: 100%;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-logout:hover {
            background: rgba(255, 101, 132, 0.1);
        }

        /* ── Main Content ── */
        .main-content {
            margin-left: var(--sidebar-w);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Topbar */
        .topbar {
            padding: 20px 32px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: var(--bg-card);
            position: sticky;
            top: 0;
            z-index: 50;
        }

        .page-title {
            font-family: 'Syne', sans-serif;
            font-size: 22px;
            font-weight: 700;
        }

        .page-subtitle {
            font-size: 13px;
            color: var(--text-muted);
            margin-top: 2px;
        }

        /* Content area */
        .content-area {
            padding: 32px;
            flex: 1;
        }

        /* ── Cards ── */
        .crm-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 24px;
        }

        /* Stat cards */
        .stat-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 24px;
            position: relative;
            overflow: hidden;
            transition: transform 0.2s, border-color 0.2s;
        }

        .stat-card:hover {
            transform: translateY(-2px);
            border-color: rgba(255,255,255,0.12);
        }

        .stat-card::before {
            content: none;
        }

        .stat-icon {
            width: 44px; height: 44px;
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 18px;
            margin-bottom: 16px;
        }

        .stat-icon.purple { background: rgba(108,99,255,0.15);  color: #6c63ff; }
        .stat-icon.pink   { background: rgba(255,101,132,0.15); color: #ff6584; }
        .stat-icon.green  { background: rgba(67,233,123,0.15);  color: #43e97b; }
        .stat-icon.blue   { background: rgba(33,150,243,0.15);  color: #2196f3; }

        .stat-value {
            font-family: 'Syne', sans-serif;
            font-size: 32px;
            font-weight: 800;
            line-height: 1;
            margin-bottom: 6px;
        }

        .stat-label {
            font-size: 13px;
            color: var(--text-muted);
        }

        /* Tables */
        .crm-table {
            width: 100%;
            border-collapse: collapse;
        }

        .crm-table th {
            font-size: 11px;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: var(--text-muted);
            padding: 12px 16px;
            border-bottom: 1px solid var(--border);
            font-weight: 500;
            text-align: left;
        }

        .crm-table td {
            padding: 14px 16px;
            border-bottom: 1px solid var(--border);
            font-size: 14px;
            color: var(--text-primary);
        }

        .crm-table tr:last-child td { border-bottom: none; }

        .crm-table tbody tr:hover { background: var(--bg-hover); }

        /* Badges */
        .badge-active, .badge-completed, .badge-paid, .badge-converti {
            background: rgba(67,233,123,0.15); color: #43e97b;
            padding: 4px 10px; border-radius: 20px; font-size: 12px;
        }
        .badge-inactive, .badge-cancelled, .badge-perdu, .badge-annule {
            background: rgba(255,101,132,0.15); color: #ff6584;
            padding: 4px 10px; border-radius: 20px; font-size: 12px;
        }
        .badge-pending, .badge-nouveau, .badge-en_cours, .badge-en_attente {
            background: rgba(255,193,7,0.15); color: #ffc107;
            padding: 4px 10px; border-radius: 20px; font-size: 12px;
        }
        .badge-overdue {
            background: rgba(255,87,51,0.15); color: #ff5733;
            padding: 4px 10px; border-radius: 20px; font-size: 12px;
        }

        /* Buttons */
        .btn-crm-primary {
            background: var(--accent);
            color: white;
            border: none;
            border-radius: 10px;
            padding: 9px 18px;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            transition: opacity 0.2s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .btn-crm-primary:hover { opacity: 0.85; color: white; }

        .btn-crm-danger {
            background: rgba(255,101,132,0.15);
            color: var(--accent2);
            border: none;
            border-radius: 8px;
            padding: 6px 12px;
            font-size: 12px;
            cursor: pointer;
            transition: background 0.2s;
            text-decoration: none;
        }

        .btn-crm-danger:hover { background: rgba(255,101,132,0.25); color: var(--accent2); }

        .btn-crm-edit {
            background: rgba(108,99,255,0.15);
            color: var(--accent);
            border: none;
            border-radius: 8px;
            padding: 6px 12px;
            font-size: 12px;
            cursor: pointer;
            transition: background 0.2s;
            text-decoration: none;
        }

        .btn-crm-edit:hover { background: rgba(108,99,255,0.25); color: var(--accent); }

        /* Forms */
        .crm-form-control {
            background: var(--bg-hover);
            border: 1px solid var(--border);
            border-radius: 10px;
            color: var(--text-primary);
            padding: 10px 14px;
            font-size: 14px;
            width: 100%;
            transition: border-color 0.2s;
        }

        .crm-form-control:focus {
            outline: none;
            border-color: var(--accent);
            background: var(--bg-hover);
            color: var(--text-primary);
        }

        .crm-form-control::placeholder { color: var(--text-muted); }

        .crm-label {
            font-size: 12px;
            letter-spacing: 0.5px;
            color: var(--text-muted);
            margin-bottom: 6px;
            display: block;
        }

        /* Alerts */
        .alert-crm-success {
            background: rgba(67,233,123,0.1);
            border: 1px solid rgba(67,233,123,0.2);
            color: var(--accent3);
            border-radius: 10px;
            padding: 12px 16px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .alert-crm-error {
            background: rgba(255,101,132,0.1);
            border: 1px solid rgba(255,101,132,0.2);
            color: var(--accent2);
            border-radius: 10px;
            padding: 12px 16px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        /* Scrollbar */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: var(--border); border-radius: 3px; }
    </style>
    @stack('styles')
</head>
<body>

{{-- ── SIDEBAR ── --}}
<aside class="sidebar">
    <div class="sidebar-brand">
        <a href="{{ route('admin.dashboard') }}" class="brand-logo">
            <div class="logo-icon">📊</div>
            <div>
                CRM Pro
                <div class="brand-badge">Admin Panel</div>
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
        <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <div class="nav-icon"><i class="fas fa-chart-pie"></i></div>
            Dashboard
        </a>

        <div class="nav-section-label">Management</div>
        <a href="{{ route('admin.users.index') }}" class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
            <div class="nav-icon"><i class="fas fa-users"></i></div>
            Employees
        </a>
        <a href="{{ route('admin.clients.index') }}" class="nav-link {{ request()->routeIs('admin.clients.*') ? 'active' : '' }}">
            <div class="nav-icon"><i class="fas fa-user-tie"></i></div>
            Clients
        </a>
        <a href="{{ route('admin.categories.index') }}" class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
            <div class="nav-icon"><i class="fas fa-tags"></i></div>
            Categories
        </a>
        <a href="{{ route('admin.products.index') }}" class="nav-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
            <div class="nav-icon"><i class="fas fa-box"></i></div>
            Products
        </a>

        <a href="{{ route('admin.prospects.index') }}" class="nav-link {{ request()->routeIs('admin.prospects.*') ? 'active' : '' }}">
            <div class="nav-icon"><i class="fas fa-user-clock"></i></div>
            Prospects
        </a>

        <a href="{{ route('admin.equipes.index') }}" class="nav-link {{ request()->routeIs('admin.equipes.*') ? 'active' : '' }}">
            <div class="nav-icon"><i class="fas fa-users-cog"></i></div>
            Sales Teams
        </a>

        <div class="nav-section-label">Sales</div>
        <a href="{{ route('admin.sales.index') }}" class="nav-link {{ request()->routeIs('admin.sales.*') ? 'active' : '' }}">
            <div class="nav-icon"><i class="fas fa-shopping-cart"></i></div>
            Sales
        </a>

        <a href="{{ route('admin.invoices.index') }}" class="nav-link {{ request()->routeIs('admin.invoices.*') ? 'active' : '' }}">
            <div class="nav-icon"><i class="fas fa-file-invoice"></i></div>
            Invoices
        </a>

        <a href="{{ route('admin.pipelines.index') }}" class="nav-link {{ request()->routeIs('admin.pipelines.*') ? 'active' : '' }}">
            <div class="nav-icon"><i class="fas fa-project-diagram"></i></div>
            Pipelines
        </a>

        <a href="{{ route('admin.devis.index') }}" class="nav-link {{ request()->routeIs('admin.devis.*') ? 'active' : '' }}">
            <div class="nav-icon"><i class="fas fa-file-invoice"></i></div>
            Quotes (Devis)
        </a>

        <a href="{{ route('admin.opportunites.index') }}" class="nav-link {{ request()->routeIs('admin.opportunites.*') ? 'active' : '' }}">
            <div class="nav-icon"><i class="fas fa-bullseye"></i></div>
            Opportunities
        </a>

        <a href="{{ route('admin.taches.index') }}" class="nav-link {{ request()->routeIs('admin.taches.*') ? 'active' : '' }}">
            <div class="nav-icon"><i class="fas fa-tasks"></i></div>
            Tasks
        </a>

        <a href="{{ route('admin.interactions.index') }}" class="nav-link {{ request()->routeIs('admin.interactions.*') ? 'active' : '' }}">
            <div class="nav-icon"><i class="fas fa-comments"></i></div>
            Interactions
        </a>

        <a href="{{ route('admin.commentaires.index') }}" class="nav-link {{ request()->routeIs('admin.commentaires.*') ? 'active' : '' }}">
            <div class="nav-icon"><i class="fas fa-comment-dots"></i></div>
            Comments
        </a>

        <div class="nav-section-label">System</div>

        <a href="{{ route('admin.profile.edit') }}" class="nav-link {{ request()->routeIs('admin.profile.*') ? 'active' : '' }}">
            <div class="nav-icon"><i class="fas fa-user-circle"></i></div>
            My Profile
        </a>
        
        <a href="{{ route('admin.parametres.index') }}" class="nav-link {{ request()->routeIs('admin.parametres.*') ? 'active' : '' }}">
            <div class="nav-icon"><i class="fas fa-cog"></i></div>
            Settings
        </a>

        <a href="{{ route('admin.notifications.index') }}" class="nav-link {{ request()->routeIs('admin.notifications.*') ? 'active' : '' }}">
            <div class="nav-icon"><i class="fas fa-bell"></i></div>
            Notifications
        </a>

        <a href="{{ route('admin.pieces.index') }}" class="nav-link {{ request()->routeIs('admin.pieces.*') ? 'active' : '' }}">
            <div class="nav-icon"><i class="fas fa-paperclip"></i></div>
            Attachments
        </a>

        <a href="{{ route('admin.journal.index') }}" class="nav-link {{ request()->routeIs('admin.journal.*') ? 'active' : '' }}">
            <div class="nav-icon"><i class="fas fa-history"></i></div>
            Activity Log
        </a>

        <a href="{{ route('admin.tickets.index') }}" class="nav-link {{ request()->routeIs('admin.tickets.*') ? 'active' : '' }}">
            <div class="nav-icon"><i class="fas fa-ticket-alt"></i></div>
            Support Tickets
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

{{-- ── MAIN CONTENT ── --}}
<div class="main-content">
    <div class="topbar">
        <div>
            <div class="page-title">@yield('title', 'Dashboard')</div>
            <div class="page-subtitle">@yield('subtitle', 'Welcome back, ' . session('user_name'))</div>
            @hasSection('breadcrumb')
            <div style="display:flex;align-items:center;gap:6px;margin-top:6px;font-size:12px;color:var(--text-muted)">
                <a href="{{ route('admin.dashboard') }}" style="color:var(--text-muted);text-decoration:none">
                    <i class="fas fa-home"></i>
                </a>
                @yield('breadcrumb')
            </div>
            @endif
        </div>
        <div style="display:flex;align-items:center;gap:8px">
            {{-- Notification Bell --}}
            @php
                $unreadCount = \App\Models\Notification::where('utilisateur_id', session('user_id'))
                                                        ->whereNull('lu_at')->count();
            @endphp
            <a href="{{ route('admin.notifications.index') }}"
            style="position:relative;display:flex;align-items:center;justify-content:center;width:38px;height:38px;border-radius:50%;background:var(--bg-hover);color:var(--text-muted);text-decoration:none;margin-right:8px">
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
    // Sidebar scroll memory
    const sidebar = document.querySelector('.sidebar');
    const savedScroll = sessionStorage.getItem('sidebar_scroll');
    if (savedScroll) sidebar.scrollTop = parseInt(savedScroll);
    window.addEventListener('beforeunload', function() {
        sessionStorage.setItem('sidebar_scroll', sidebar.scrollTop);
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