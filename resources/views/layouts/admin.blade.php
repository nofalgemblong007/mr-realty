<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="description" content="MR Realty - Property Management System">
    <title>@yield('title', 'MR Realty')</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        :root {
            --primary-color: #1e3a8a;
            --primary-light: #3b82f6;
            --secondary-color: #64748b;
            --success-color: #22c55e;
            --warning-color: #f59e0b;
            --danger-color: #ef4444;
            --info-color: #06b6d4;
            --dark-bg: #0f172a;
            --light-bg: #f8fafc;
            --card-dark: #1e293b;
            --card-light: #ffffff;
            --text-dark: #f1f5f9;
            --text-light: #1e293b;
            --sidebar-width: 280px;
        }

        [data-theme="dark"] {
            --bg-body: #0f172a;
            --bg-card: #1e293b;
            --text-primary: #f1f5f9;
            --text-secondary: #94a3b8;
            --border-color: #334155;
        }

        [data-theme="light"] {
            --bg-body: #f8fafc;
            --bg-card: #ffffff;
            --text-primary: #1e293b;
            --text-secondary: #64748b;
            --border-color: #e2e8f0;
        }

        * { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            box-sizing: border-box;
        }

        body {
            background: var(--bg-body);
            color: var(--text-primary);
            transition: background-color 0.3s, color 0.3s;
            overflow-x: hidden;
        }

        /* Sidebar Modern */
        .sidebar {
            background: linear-gradient(180deg, #1e3a8a 0%, #1e40af 100%);
            min-height: 100vh;
            width: var(--sidebar-width);
            position: fixed;
            left: 0;
            top: 0;
            z-index: 1050;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 4px 0 25px rgba(0,0,0,0.1);
        }

        [data-theme="dark"] .sidebar {
            background: linear-gradient(180deg, #0f172a 0%, #1e1b4b 100%);
            border-right: 1px solid var(--border-color);
        }

        .brand {
            padding: 30px 20px;
            color: white;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 12px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .brand i {
            font-size: 24px;
            background: rgba(255,255,255,0.2);
            padding: 10px;
            border-radius: 12px;
            backdrop-filter: blur(4px);
        }

        .nav-link {
            color: rgba(255,255,255,0.7);
            border-radius: 12px;
            margin: 4px 16px;
            padding: 14px 18px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            align-items: center;
            gap: 15px;
            font-weight: 500;
        }

        .nav-link:hover {
            background: rgba(255,255,255,0.1);
            color: white;
            transform: translateX(5px);
        }

        .nav-link.active {
            background: white;
            color: var(--primary-color);
            box-shadow: 0 10px 20px -5px rgba(0,0,0,0.2);
        }

        [data-theme="dark"] .nav-link.active {
            background: var(--primary-light);
            color: white;
        }

        /* Main Content Wrapper */
        .main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
        }

        /* Top Navbar */
        .top-navbar {
            background: rgba(var(--bg-card-rgb), 0.8);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--border-color);
            padding: 15px 30px;
            position: sticky;
            top: 0;
            z-index: 1000;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        /* Responsive Improvements */
        @media (max-width: 1199.98px) {
            .sidebar {
                transform: translateX(-100%);
            }
            .main-content {
                margin-left: 0;
            }
            .sidebar.show {
                transform: translateX(0);
            }
        }

        /* Cards and Elements */
        .card {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 20px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px -5px rgba(0,0,0,0.1);
        }

        .card-header {
            background: transparent;
            border-bottom: 1px solid var(--border-color);
            border-radius: 16px 16px 0 0 !important;
            font-weight: 600;
            padding: 16px 20px;
        }

        .card-body {
            padding: 20px;
        }

        /* Stat Cards */
        .stat-card {
            border-radius: 16px;
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }

        /* Tables */
        .table {
            --bs-table-bg: transparent;
            --bs-table-striped-bg: rgba(0,0,0,0.02);
            --bs-table-hover-bg: rgba(59, 130, 246, 0.08);
        }

        [data-theme="dark"] .table {
            --bs-table-striped-bg: rgba(255,255,255,0.02);
            --bs-table-hover-bg: rgba(59, 130, 246, 0.1);
        }

        .table th {
            background: var(--bg-body);
            font-weight: 600;
            text-transform: uppercase;
            font-size: 11px;
            color: var(--text-secondary);
            white-space: nowrap;
        }

        .table td {
            vertical-align: middle;
            padding: 14px 12px;
        }

        /* Buttons */
        .btn-action {
            padding: 6px 12px;
            border-radius: 8px;
            transition: all 0.2s;
        }

        .btn-action:hover {
            transform: scale(1.05);
        }

        /* Badges */
        .badge-status {
            padding: 6px 14px;
            border-radius: 20px;
            font-weight: 500;
            font-size: 12px;
        }

        /* Theme Toggle */
        .theme-toggle {
            background: none;
            border: 1px solid var(--border-color);
            border-radius: 50%;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s;
            color: var(--text-primary);
        }

        .theme-toggle:hover {
            background: var(--primary-light);
            color: white;
            border-color: var(--primary-light);
        }

        /* Mobile Menu Button */
        .menu-toggle {
            display: none;
            background: none;
            border: none;
            font-size: 24px;
            cursor: pointer;
            color: var(--text-primary);
            padding: 8px;
        }

        /* Responsive */
        @media (max-width: 991.98px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
            }

            .menu-toggle {
                display: block;
            }

            .sidebar-overlay {
                display: none;
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: rgba(0,0,0,0.5);
                z-index: 999;
            }

            .sidebar-overlay.show {
                display: block;
            }
        }

        @media (max-width: 767.98px) {
            .card-header {
                flex-direction: column;
                gap: 12px;
                align-items: stretch !important;
            }

            .table-responsive {
                border-radius: 12px;
            }
        }

        /* Animations */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .fade-in {
            animation: fadeIn 0.4s ease forwards;
        }

        /* Form Controls */
        .form-control, .form-select {
            border-radius: 10px;
            padding: 10px 14px;
            border: 2px solid var(--border-color);
            background: var(--bg-card);
            color: var(--text-primary);
            transition: border-color 0.3s, box-shadow 0.3s;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--primary-light);
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15);
        }

        [data-theme="dark"] .form-control::placeholder {
            color: #64748b;
        }

        /* Alert */
        .alert {
            border-radius: 12px;
            border: none;
        }

        /* Pagination */
        .pagination {
            --bs-pagination-bg: var(--bg-card);
            --bs-pagination-border-color: var(--border-color);
            --bs-pagination-color: var(--text-primary);
            --bs-pagination-hover-bg: var(--primary-light);
            --bs-pagination-hover-color: white;
            --bs-pagination-active-bg: var(--primary-light);
            --bs-pagination-active-color: white;
        }

        [data-theme="dark"] .page-link {
            background: var(--bg-card);
            border-color: var(--border-color);
            color: var(--text-primary);
        }

        [data-theme="dark"] .page-link:hover {
            background: var(--primary-light);
            color: white;
        }
    </style>
</head>
<body>
    <!-- Sidebar Overlay (Mobile) -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <div class="d-flex">
        <!-- Sidebar -->
        <nav class="sidebar" id="sidebar">
            <a href="{{ url('/admin/dashboard') }}" class="brand">
                <i class="fas fa-building"></i>
                <div>
                    <h4 class="mb-0 fw-bold">MR Realty</h4>
                    <small class="opacity-75">Admin Panel</small>
                </div>
            </a>
            
            <ul class="nav flex-column mt-4">
                <li class="nav-item">
                    <a href="{{ url('/admin/dashboard') }}" class="nav-link {{ request()->is('admin/dashboard') ? 'active' : '' }}">
                        <i class="fas fa-grid-2"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.tenants.index') }}" class="nav-link {{ request()->is('admin/tenants*') ? 'active' : '' }}">
                        <i class="fas fa-users-gear"></i> Tenants
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.properties.index') }}" class="nav-link {{ request()->is('admin/properties*') ? 'active' : '' }}">
                        <i class="fas fa-city"></i> Properties
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.contracts.index') }}" class="nav-link {{ request()->is('admin/contracts*') ? 'active' : '' }}">
                        <i class="fas fa-file-signature"></i> Kontrak
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.marketing.index') }}" class="nav-link {{ request()->is('admin/marketing*') ? 'active' : '' }}">
                        <i class="fas fa-user-tie"></i> Marketing
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.reports.index') }}" class="nav-link {{ request()->is('admin/reports*') ? 'active' : '' }}">
                        <i class="fas fa-file-invoice-dollar"></i> Laporan
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.settings.index') }}" class="nav-link {{ request()->is('admin/settings*') ? 'active' : '' }}">
                        <i class="fas fa-cog"></i> Pengaturan
                    </a>
                </li>
            </ul>

            <div class="sidebar-footer mt-auto p-4">
                <div class="card bg-white bg-opacity-10 border-0">
                    <div class="card-body p-3">
                        <small class="d-block text-white-50 mb-2">Logged in as</small>
                        <div class="d-flex align-items-center gap-2 text-white">
                            <div class="avatar-sm bg-primary rounded-circle p-1">
                                <i class="fas fa-user-circle fa-lg"></i>
                            </div>
                            <div class="overflow-hidden">
                                <p class="mb-0 fw-bold text-truncate">{{ auth()->user()->name }}</p>
                                <small class="opacity-75">{{ ucfirst(auth()->user()->role) }}</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </nav>
        
        <!-- Main Content -->
        <div class="main-content flex-grow-1">
            <!-- Navbar -->
            <nav class="top-navbar">
                <div class="d-flex align-items-center gap-3">
                    <button class="menu-toggle btn btn-light rounded-circle" id="menuToggle">
                        <i class="fas fa-bars-staggered"></i>
                    </button>
                    <nav aria-label="breadcrumb" class="d-none d-md-block">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="#">Admin</a></li>
                            <li class="breadcrumb-item active" aria-current="page">@yield('page_title', 'Dashboard')</li>
                        </ol>
                    </nav>
                </div>
                
                <div class="d-flex align-items-center gap-3">
                    <!-- Theme Toggle -->
                    <button class="theme-toggle" id="themeToggle" title="Toggle Theme">
                        <i class="fas fa-moon" id="themeIcon"></i>
                    </button>
                    
                    <div class="dropdown">
                        <button class="btn btn-light rounded-pill px-3 d-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown">
                            <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=1e3a8a&color=fff" class="rounded-circle" width="32" height="32" alt="">
                            <span class="d-none d-sm-inline fw-semibold">{{ auth()->user()->name }}</span>
                            <i class="fas fa-chevron-down small opacity-50"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg rounded-4 mt-2">
                            <li><a class="dropdown-item py-2" href="#"><i class="fas fa-user me-2 opacity-50"></i> Profile</a></li>
                            <li><a class="dropdown-item py-2" href="#"><i class="fas fa-cog me-2 opacity-50"></i> Settings</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item py-2 text-danger">
                                        <i class="fas fa-sign-out-alt me-2 opacity-50"></i> Logout
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </nav>
            
            <!-- Content -->
            <main class="p-3 p-md-4">
                @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-4" role="alert">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-check-circle me-3 fa-lg"></i>
                        <div>{{ session('success') }}</div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif
                
                @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-4" role="alert">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-exclamation-circle me-3 fa-lg"></i>
                        <div>{{ session('error') }}</div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif
                
                <div class="page-content">
                    @yield('content')
                </div>
            </main>
        </div>
    </div>
    
    <script>
        // Theme Toggle
        const themeToggle = document.getElementById('themeToggle');
        const themeIcon = document.getElementById('themeIcon');
        const html = document.documentElement;
        
        const updateThemeIcon = (theme) => {
            themeIcon.className = theme === 'dark' ? 'fas fa-sun' : 'fas fa-moon';
            if (theme === 'dark') {
                html.classList.add('dark');
            } else {
                html.classList.remove('dark');
            }
        };

        const savedTheme = localStorage.getItem('theme') || 'light';
        html.setAttribute('data-theme', savedTheme);
        updateThemeIcon(savedTheme);

        themeToggle.addEventListener('click', () => {
            const currentTheme = html.getAttribute('data-theme');
            const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
            html.setAttribute('data-theme', newTheme);
            localStorage.setItem('theme', newTheme);
            updateThemeIcon(newTheme);
        });

        // Mobile Menu Toggle
        const menuToggle = document.getElementById('menuToggle');
        const sidebar = document.getElementById('sidebar');
        const sidebarOverlay = document.getElementById('sidebarOverlay');

        const toggleSidebar = () => {
            sidebar.classList.toggle('show');
            sidebarOverlay.classList.toggle('show');
        };

        menuToggle.addEventListener('click', toggleSidebar);
        sidebarOverlay.addEventListener('click', toggleSidebar);

        // Close sidebar on link click (mobile)
        if (window.innerWidth < 1200) {
            document.querySelectorAll('.nav-link').forEach(link => {
                link.addEventListener('click', () => {
                    sidebar.classList.remove('show');
                    sidebarOverlay.classList.remove('show');
                });
            });
        }
    </script>
    <!-- Floating WhatsApp Button -->
    @php $waUrl = $customWaUrl ?? \App\Models\Setting::getAdminWhatsappUrl(); @endphp
    @if($waUrl)
    <a href="{{ $waUrl }}" class="whatsapp-float" target="_blank">
        <i class="fab fa-whatsapp"></i>
        <span class="whatsapp-tooltip">{{ $customWaTooltip ?? 'Chat via WhatsApp' }}</span>
    </a>
    @endif

    @yield('scripts')
    </body>
    </html>