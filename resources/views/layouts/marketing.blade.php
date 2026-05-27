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
            /* Hijau Telur Asin - Primary */
            --primary-color: #059669;
            --primary-light: #10b981;
            --primary-50: #ecfdf5;
            --primary-100: #d1fae5;
            --primary-200: #a7f3d0;
            --primary-300: #6ee7b7;
            --primary-400: #34d399;
            --primary-500: #10b981;
            --primary-600: #059669;
            --primary-700: #047857;
            --primary-800: #065f46;
            --primary-900: #064e3b;
            
            /* Biru Modern - Secondary */
            --secondary-color: #3b82f6;
            --secondary-light: #60a5fa;
            --secondary-50: #eff6ff;
            --secondary-100: #dbeafe;
            --secondary-200: #bfdbfe;
            --secondary-300: #93c5fd;
            --secondary-400: #60a5fa;
            --secondary-500: #3b82f6;
            --secondary-600: #2563eb;
            --secondary-700: #1d4ed8;
            --secondary-800: #1e40af;
            --secondary-900: #1e3a8a;
            
            /* Neutral */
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
            
            /* Modern Shadows */
            --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
            --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -2px rgba(0, 0, 0, 0.1);
            --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -4px rgba(0, 0, 0, 0.1);
            --shadow-xl: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.1);
            --shadow-primary: 0 4px 14px 0 rgba(5, 150, 105, 0.25);
            --shadow-secondary: 0 4px 14px 0 rgba(59, 130, 246, 0.25);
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

        /* Sidebar Modern - Hijau Telur Asin + Biru Modern Gradient */
        .sidebar {
            background: linear-gradient(160deg, #059669 0%, #10b981 40%, #3b82f6 100%);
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
            background: linear-gradient(160deg, #064e3b 0%, #065f46 40%, #1e40af 100%);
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

        /* Top Navbar - Glassmorphism */
        .top-navbar {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-bottom: 1px solid var(--border-color);
            padding: 15px 30px;
            position: sticky;
            top: 0;
            z-index: 1000;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        }

        [data-theme="dark"] .top-navbar {
            background: rgba(30, 41, 59, 0.85);
        }

        /* Navbar User Dropdown */
        .navbar-user-dropdown {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 16px;
            box-shadow: var(--shadow-xl);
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

        /* Cards and Elements - Modern Premium */
        .card {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 20px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-xl);
        }

        /* Modern Stat Card with Gradient Border */
        .stat-card {
            position: relative;
            border-radius: 20px;
            overflow: hidden;
        }
        
        .stat-card::before {
            content: '';
            position: absolute;
            inset: 0;
            border-radius: 20px;
            padding: 2px;
            background: linear-gradient(135deg, var(--primary-400), var(--secondary-400));
            -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
            -webkit-mask-composite: xor;
            mask-composite: exclude;
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        
        .stat-card:hover::before {
            opacity: 1;
        }

        /* Glassmorphism Effect */
        .glass-card {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        [data-theme="dark"] .glass-card {
            background: rgba(6, 78, 59, 0.7);
            border: 1px solid rgba(255, 255, 255, 0.05);
        }

        /* Modern Badge Styles */
        .badge-primary-soft {
            background: var(--primary-100);
            color: var(--primary-700);
        }
        
        .badge-secondary-soft {
            background: var(--secondary-100);
            color: var(--secondary-700);
        }

        /* Modern Button Styles */
        .btn-primary-modern {
            background: linear-gradient(135deg, var(--primary-500), var(--primary-600));
            color: white;
            border: none;
            border-radius: 12px;
            padding: 10px 20px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-primary-modern:hover {
            background: linear-gradient(135deg, var(--primary-600), var(--primary-700));
            transform: translateY(-2px);
            box-shadow: var(--shadow-primary);
        }

        .btn-secondary-modern {
            background: linear-gradient(135deg, var(--secondary-500), var(--secondary-600));
            color: white;
            border: none;
            border-radius: 12px;
            padding: 10px 20px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-secondary-modern:hover {
            background: linear-gradient(135deg, var(--secondary-600), var(--secondary-700));
            transform: translateY(-2px);
            box-shadow: var(--shadow-secondary);
        }

        /* Loading Skeleton */
        .skeleton {
            background: #e2e8f0;
            background: linear-gradient(110deg, #ececec 8%, #f5f5f5 18%, #ececec 33%);
            border-radius: 5px;
            background-size: 200% 100%;
            animation: 1.5s shine linear infinite;
        }

        @keyframes shine { to { background-position-x: -200%; } }

        /* Modern Scrollbar */
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: var(--bg-body); }
        ::-webkit-scrollbar-thumb { background: var(--secondary-color); border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: var(--primary-color); }

        /* Floating WhatsApp Button */
        .whatsapp-float {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 60px;
            height: 60px;
            background-color: #25d366;
            color: #FFF;
            border-radius: 50px;
            text-align: center;
            font-size: 30px;
            box-shadow: 0 10px 25px rgba(37, 211, 102, 0.3);
            z-index: 1100;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .whatsapp-float:hover {
            transform: scale(1.1) translateY(-5px);
            color: #FFF;
            box-shadow: 0 15px 30px rgba(37, 211, 102, 0.4);
        }

        .whatsapp-tooltip {
            position: absolute;
            right: 80px;
            background: #333;
            color: white;
            padding: 8px 15px;
            border-radius: 8px;
            font-size: 13px;
            white-space: nowrap;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }

        .whatsapp-float:hover .whatsapp-tooltip {
            opacity: 1;
            visibility: visible;
        }

        @media (max-width: 768px) {
            .whatsapp-float { width: 50px; height: 50px; bottom: 20px; right: 20px; font-size: 25px; }
        }

        .card-header {
            background: transparent;
            border-bottom: 1px solid var(--border-color);
            border-radius: 20px 20px 0 0 !important;
            font-weight: 600;
            padding: 20px;
        }

        .card-body {
            padding: 20px;
        }

        /* Sidebar Overlay */
        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.5);
            backdrop-filter: blur(4px);
            z-index: 1040;
        }

        .sidebar-overlay.show {
            display: block;
        }

        .menu-toggle {
            display: none;
        }

        @media (max-width: 1199.98px) {
            .menu-toggle {
                display: flex;
            }
        }

        /* Breadcrumb Custom */
        .breadcrumb-item + .breadcrumb-item::before {
            content: "\f105";
            font-family: "Font Awesome 6 Free";
            font-weight: 900;
            font-size: 10px;
            opacity: 0.5;
        }

        /* Modern Dropdown */
        .dropdown-menu {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 16px;
            box-shadow: var(--shadow-xl);
            padding: 8px;
        }

        .dropdown-menu .dropdown-item {
            border-radius: 10px;
            padding: 10px 16px;
            transition: all 0.2s ease;
        }

        .dropdown-menu .dropdown-item:hover {
            background: var(--primary-50);
            color: var(--primary-700);
        }

        /* Alert Modern */
        .alert-modern {
            border-radius: 16px;
            border: none;
            box-shadow: var(--shadow-md);
        }

        /* Table Modern */
        .table-modern {
            border-collapse: separate;
            border-spacing: 0;
        }

        .table-modern thead th {
            background: var(--primary-50);
            border: none;
            padding: 16px;
            font-weight: 600;
            color: var(--primary-700);
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .table-modern tbody tr {
            transition: all 0.2s ease;
            border-bottom: 1px solid var(--border-color);
        }

        .table-modern tbody tr:hover {
            background: var(--primary-50);
        }

        .table-modern tbody td {
            padding: 16px;
            vertical-align: middle;
        }

        /* Animated Counter */
        .counter {
            font-variant-numeric: tabular-nums;
        }

        /* Loading Skeleton */
        .skeleton {
            background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
            background-size: 200% 100%;
            animation: skeleton-loading 1.5s infinite;
            border-radius: 8px;
        }

        @keyframes skeleton-loading {
            0% { background-position: 200% 0; }
            100% { background-position: -200% 0; }
        }

        /* Page Transitions */
        .page-content {
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Card Hover Lift */
        .card-lift {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .card-lift:hover {
            transform: translateY(-8px);
            box-shadow: var(--shadow-xl);
        }

        /* Status Badge Modern */
        .status-badge {
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.03em;
        }

        .status-badge.active {
            background: #dcfce7;
            color: #166534;
        }

        .status-badge.expiring {
            background: #fef3c7;
            color: #92400e;
        }

        .status-badge.urgent {
            background: #fee2e2;
            color: #991b1b;
        }

        .status-badge.expired {
            background: #f1f5f9;
            color: #64748b;
        }
    </style>
</head>
<body>
    <!-- Sidebar Overlay (Mobile) -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <div class="d-flex">
        <!-- Sidebar -->
        <nav class="sidebar" id="sidebar">
            <a href="{{ url('/marketing/dashboard') }}" class="brand">
                <i class="fas fa-building"></i>
                <div>
                    <h4 class="mb-0 fw-bold">MR Realty</h4>
                    <small class="opacity-75">Marketing Panel</small>
                </div>
            </a>
            
            <ul class="nav flex-column mt-4">
                <li class="nav-item">
                    <a href="{{ url('/marketing/dashboard') }}" class="nav-link {{ request()->is('marketing/dashboard') ? 'active' : '' }}">
                        <i class="fas fa-grid-2"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('marketing.properties.index') }}" class="nav-link {{ request()->is('marketing/properties*') ? 'active' : '' }}">
                        <i class="fas fa-building"></i> Daftar Properti
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('marketing.tenants.index') }}" class="nav-link {{ request()->is('marketing/tenants*') ? 'active' : '' }}">
                        <i class="fas fa-users"></i> Tenant Saya
                    </a>
                </li>
            </ul>

            <div class="sidebar-footer mt-auto p-4">
                <div class="card bg-white bg-opacity-10 border-0">
                    <div class="card-body p-3">
                        <small class="d-block text-white-50 mb-2">Logged in as</small>
                        <div class="d-flex align-items-center gap-2 text-white">
                            <div class="avatar-sm bg-success rounded-circle p-1">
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
                            <li class="breadcrumb-item"><a href="#">Marketing</a></li>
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
                            <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=059669&color=fff" class="rounded-circle" width="32" height="32" alt="">
                            <span class="d-none d-sm-inline fw-semibold">{{ auth()->user()->name }}</span>
                            <i class="fas fa-chevron-down small opacity-50"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg rounded-4 mt-2">
                            <li><a class="dropdown-item py-2" href="#"><i class="fas fa-user me-2 opacity-50"></i> Profile</a></li>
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