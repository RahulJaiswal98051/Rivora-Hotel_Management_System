<!DOCTYPE html>
<html lang="en">
<head>
    <title>Staff Dashboard - Rivora Restaurant</title>
    <link rel="icon" href="{{ url('templete/images/icon.webp') }}" type="image/gif" sizes="16x16">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="description">
    <meta content="" name="keywords">
    <meta content="" name="author">
    
    <!-- CSS Files -->
    <link href="{{ url('templete/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css" id="bootstrap">
    <link href="{{ url('templete/css/plugins.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ url('templete/css/swiper.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ url('templete/css/swiper-custom-1.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ url('templete/css/daterangepicker.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ url('templete/css/style.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ url('templete/css/coloring.css') }}" rel="stylesheet" type="text/css">
    <link id="colors" href="{{ url('templete/css/colors/scheme-01.css') }}" rel="stylesheet" type="text/css">
    
    <!-- Font Awesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary-color: #c39e5c;
            --dark-bg: #1a1a2e;
            --sidebar-bg: #16213e;
            --sidebar-hover: #0f3460;
            --text-light: #eaeaea;
            --text-muted: #a0a0a0;
            --card-bg: #ffffff;
            --danger-color: #e74c3c;
            --success-color: #27ae60;
            --warning-color: #f39c12;
            --info-color: #3498db;
        }

        * {
            font-family: 'Poppins', sans-serif;
        }

        body {
            margin: 0;
            padding: 0;
            background-color: #f5f6fa;
        }

        /* Sidebar Styles */
        .admin-sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 260px;
            height: 100vh;
            background: linear-gradient(180deg, var(--sidebar-bg) 0%, var(--dark-bg) 100%);
            z-index: 1000;
            transition: all 0.3s ease;
            overflow-y: auto;
            box-shadow: 4px 0 15px rgba(0, 0, 0, 0.1);
        }

        .admin-sidebar.collapsed {
            width: 70px;
        }

        .sidebar-logo {
            padding: 20px;
            text-align: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .sidebar-logo img {
            max-width: 150px;
            height: auto;
        }

        .sidebar-logo h4 {
            color: var(--primary-color);
            margin: 10px 0 0;
            font-size: 18px;
            font-weight: 600;
        }

        .sidebar-logo span {
            color: var(--text-muted);
            font-size: 12px;
        }

        .sidebar-menu {
            padding: 15px 0;
        }

        .menu-section {
            padding: 10px 20px;
            color: var(--text-muted);
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 600;
        }

        .menu-item {
            display: flex;
            align-items: center;
            padding: 14px 20px;
            color: var(--text-light);
            text-decoration: none;
            transition: all 0.3s ease;
            border-left: 3px solid transparent;
            font-size: 14px;
        }

        .menu-item:hover {
            background: var(--sidebar-hover);
            border-left-color: var(--primary-color);
            color: var(--primary-color);
        }

        .menu-item.active {
            background: var(--sidebar-hover);
            border-left-color: var(--primary-color);
            color: var(--primary-color);
        }

        .menu-item i {
            width: 24px;
            font-size: 18px;
            text-align: center;
            margin-right: 12px;
        }

        .menu-item span {
            white-space: nowrap;
        }

        .collapsed .menu-item span,
        .collapsed .menu-section,
        .collapsed .sidebar-logo h4,
        .collapsed .sidebar-logo span {
            display: none;
        }

        .collapsed .menu-item {
            justify-content: center;
            padding: 14px;
        }

        .collapsed .menu-item i {
            margin-right: 0;
        }

        .collapsed .sidebar-logo {
            padding: 20px 10px;
        }

        /* Main Content */
        .admin-main {
            margin-left: 260px;
            min-height: 100vh;
            transition: all 0.3s ease;
        }

        .admin-main.expanded {
            margin-left: 70px;
        }

        /* Top Header */
        .admin-header {
            background: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .header-left {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .toggle-btn {
            background: none;
            border: none;
            font-size: 20px;
            color: var(--dark-bg);
            cursor: pointer;
            padding: 8px;
            border-radius: 5px;
            transition: all 0.3s ease;
        }

        .toggle-btn:hover {
            background: #f0f0f0;
        }

        .header-title {
            font-size: 20px;
            font-weight: 600;
            color: var(--dark-bg);
            margin: 0;
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--primary-color);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
        }

        .user-details {
            display: flex;
            flex-direction: column;
        }

        .user-name {
            font-size: 14px;
            font-weight: 600;
            color: var(--dark-bg);
        }

        .user-role {
            font-size: 12px;
            color: var(--text-muted);
        }

        .logout-btn {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            background: var(--danger-color);
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-size: 14px;
            transition: all 0.3s ease;
        }

        .logout-btn:hover {
            background: #c0392b;
            color: white;
        }

        /* Content Area */
        .admin-content {
            padding: 30px;
        }

        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            display: flex;
            align-items: center;
            gap: 20px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }

        .stat-icon.primary {
            background: rgba(195, 158, 92, 0.15);
            color: var(--primary-color);
        }

        .stat-icon.success {
            background: rgba(39, 174, 96, 0.15);
            color: var(--success-color);
        }

        .stat-icon.warning {
            background: rgba(243, 156, 18, 0.15);
            color: var(--warning-color);
        }

        .stat-icon.info {
            background: rgba(52, 152, 219, 0.15);
            color: var(--info-color);
        }

        .stat-icon.danger {
            background: rgba(231, 76, 60, 0.15);
            color: var(--danger-color);
        }

        .stat-info h3 {
            margin: 0;
            font-size: 28px;
            font-weight: 700;
            color: var(--dark-bg);
        }

        .stat-info p {
            margin: 5px 0 0;
            font-size: 14px;
            color: var(--text-muted);
        }

        /* Table Styles */
        .data-table {
            background: white;
            border-radius: 12px;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        }

        .table-header {
            padding: 20px 25px;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .table-header h3 {
            margin: 0;
            font-size: 18px;
            font-weight: 600;
            color: var(--dark-bg);
        }

        .table {
            margin: 0;
        }

        .table thead th {
            background: #f8f9fa;
            padding: 15px 20px;
            font-weight: 600;
            color: var(--dark-bg);
            border-bottom: 2px solid #eee;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .table tbody td {
            padding: 15px 20px;
            vertical-align: middle;
            color: #555;
        }

        .table tbody tr:hover {
            background: #f8f9fa;
        }

        /* Buttons */
        .btn-admin {
            padding: 10px 20px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            border: none;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-admin-primary {
            background: var(--primary-color);
            color: white;
        }

        .btn-admin-primary:hover {
            background: #b08d4c;
            color: white;
        }

        .btn-admin-secondary {
            background: #6c757d;
            color: white;
        }

        .btn-admin-secondary:hover {
            background: #5a6268;
            color: white;
        }

        .btn-admin-danger {
            background: var(--danger-color);
            color: white;
        }

        .btn-admin-danger:hover {
            background: #c0392b;
            color: white;
        }

        .btn-admin-success {
            background: var(--success-color);
            color: white;
        }

        .btn-admin-success:hover {
            background: #219a52;
            color: white;
        }

        /* Badges */
        .badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
        }

        .badge-pending {
            background: rgba(243, 156, 18, 0.15);
            color: var(--warning-color);
        }

        .badge-preparing {
            background: rgba(52, 152, 219, 0.15);
            color: var(--info-color);
        }

        .badge-served {
            background: rgba(39, 174, 96, 0.15);
            color: var(--success-color);
        }

        .badge-cancelled {
            background: rgba(231, 76, 60, 0.15);
            color: var(--danger-color);
        }

        /* Alert Messages */
        .alert {
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .alert-success {
            background: rgba(39, 174, 96, 0.15);
            color: var(--success-color);
            border: 1px solid rgba(39, 174, 96, 0.3);
        }

        .alert-danger {
            background: rgba(231, 76, 60, 0.15);
            color: var(--danger-color);
            border: 1px solid rgba(231, 76, 60, 0.3);
        }

        /* Quick Actions */
        .quick-actions {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 30px;
        }

        .quick-action-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            text-align: center;
            text-decoration: none;
            color: var(--dark-bg);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
        }

        .quick-action-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
            color: var(--dark-bg);
        }

        .quick-action-card i {
            font-size: 32px;
            color: var(--primary-color);
            margin-bottom: 10px;
        }

        .quick-action-card h4 {
            margin: 0;
            font-size: 16px;
            font-weight: 600;
        }

        .quick-action-card p {
            margin: 5px 0 0;
            font-size: 13px;
            color: var(--text-muted);
        }

        /* Status Dropdown */
        .status-select {
            padding: 8px 12px;
            border-radius: 6px;
            border: 1px solid #ddd;
            background: white;
            font-size: 13px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .status-select:focus {
            outline: none;
            border-color: var(--primary-color);
        }

        .status-select.pending {
            border-color: var(--warning-color);
            color: var(--warning-color);
        }

        .status-select.preparing {
            border-color: var(--info-color);
            color: var(--info-color);
        }

        .status-select.served {
            border-color: var(--success-color);
            color: var(--success-color);
        }

        .status-select.cancelled {
            border-color: var(--danger-color);
            color: var(--danger-color);
        }

        /* Order Action Buttons */
        .order-actions {
            display: flex;
            gap: 8px;
        }

        .btn-action {
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 12px;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-view {
            background: rgba(52, 152, 219, 0.15);
            color: var(--info-color);
        }

        .btn-view:hover {
            background: var(--info-color);
            color: white;
        }

        .btn-update {
            background: rgba(39, 174, 96, 0.15);
            color: var(--success-color);
        }

        .btn-update:hover {
            background: var(--success-color);
            color: white;
        }

        /* Live Order Badge */
        .live-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 10px;
            background: rgba(231, 76, 60, 0.15);
            color: var(--danger-color);
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% { opacity: 1; }
            50% { opacity: 0.7; }
            100% { opacity: 1; }
        }

        /* Table Status Indicators */
        .table-status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .status-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
        }

        .status-dot.available {
            background: var(--success-color);
        }

        .status-dot.occupied {
            background: var(--warning-color);
        }

        .status-dot.reserved {
            background: var(--info-color);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .admin-sidebar {
                width: 70px;
            }

            .admin-sidebar .menu-item span,
            .admin-sidebar .menu-section,
            .admin-sidebar .sidebar-logo h4,
            .admin-sidebar .sidebar-logo span {
                display: none;
            }

            .admin-sidebar .menu-item {
                justify-content: center;
                padding: 14px;
            }

            .admin-sidebar .menu-item i {
                margin-right: 0;
            }

            .admin-main {
                margin-left: 70px;
            }

            .admin-header {
                padding: 15px 20px;
            }

            .admin-content {
                padding: 20px;
            }

            .user-details {
                display: none;
            }
        }
    </style>
    @vite('resources/css/app.css')
</head>
<body>
    <!-- Sidebar -->
    <aside class="admin-sidebar" id="sidebar">
        <div class="sidebar-logo">
            <a href="{{ url('/') }}">
                <img src="{{ url('templete/images/logo-black.webp') }}" alt="Rivora">
            </a>
            <h4>Staff Panel</h4>
            <span>Restaurant Operations</span>
        </div>
        
        <nav class="sidebar-menu">
            <div class="menu-section">Main</div>
            <a href="{{ route('staff.dashboard') }}" class="menu-item {{ request()->routeIs('staff.dashboard') ? 'active' : '' }}">
                <i class="fas fa-home"></i>
                <span>Dashboard</span>
            </a>
            
            <div class="menu-section">Operations</div>
            <a href="{{ route('staff.orders') }}" class="menu-item {{ request()->routeIs('staff.orders') ? 'active' : '' }}">
                <i class="fas fa-shopping-cart"></i>
                <span>Orders</span>
            </a>
            <a href="{{ route('staff.tables') }}" class="menu-item {{ request()->routeIs('staff.tables') ? 'active' : '' }}">
                <i class="fas fa-chair"></i>
                <span>Tables</span>
            </a>
            
            <div class="menu-section">System</div>
            <a href="{{ url('/') }}" class="menu-item">
                <i class="fas fa-globe"></i>
                <span>View Website</span>
            </a>
            <a href="{{ route('logout') }}" class="menu-item">
                <i class="fas fa-sign-out-alt"></i>
                <span>Logout</span>
            </a>
        </nav>
    </aside>

    <!-- Main Content -->
    <main class="admin-main" id="main">
        <!-- Header -->
        <header class="admin-header">
            <div class="header-left">
                <button class="toggle-btn" id="toggleSidebar">
                    <i class="fas fa-bars"></i>
                </button>
                <h1 class="header-title">@yield('title', 'Staff Dashboard')</h1>
                @yield('header-actions')
            </div>
            <div class="header-right">
                <div class="user-info">
                    <div class="user-avatar user-avatar-sm">
                       @if(Auth::user()->profile)
                    <img src="{{ asset('storage/profile/' . Auth::user()->profile) }}" alt="User Avatar">
                    @else
                     <i class="fas fa-user"></i>
                    @endif
                    </div>
                    <div class="user-details">
                        <span class="user-name">{{ Auth::user()->name ?? 'Staff' }}</span>
                        {{-- <span class="user-role">Staff Member</span> --}}
                    </div>
                </div>
                <a href="{{ route('logout') }}" class="logout-btn">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
                </a>
            </div>
        </header>

        <!-- Content -->
        <div class="admin-content">
            @yield('content')
        </div>
    </main>

    <!-- JavaScript -->
    <script src="{{ url('templete/js/vendors.js') }}"></script>
    <script src="{{ url('templete/js/designesia.js') }}"></script>
    
    <script>
        // Sidebar Toggle
        const toggleBtn = document.getElementById('toggleSidebar');
        const sidebar = document.getElementById('sidebar');
        const main = document.getElementById('main');

        toggleBtn.addEventListener('click', function() {
            sidebar.classList.toggle('collapsed');
            main.classList.toggle('expanded');
        });
    </script>
    
    @yield('scripts')
</body>
</html>

