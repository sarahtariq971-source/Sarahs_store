<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel - Sarah\'s Store')</title>
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary: #7B9E8F;
            --primary-dark: #5D7D70;
            --secondary: #D4A5A5;
            --background: #FDF8F3;
            --sidebar-width: 250px;
            --shadow: 0 2px 15px rgba(0, 0, 0, 0.05);
            --radius: 12px;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background: var(--background);
            color: #3D2C1E;
            overflow-x: hidden;
        }
        
        /* ===== SIDEBAR ===== */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background: #3D2C1E;
            color: rgba(255, 255, 255, 0.85);
            padding: 1.5rem 0;
            overflow-y: auto;
            z-index: 1050;
            transition: transform 0.3s ease;
        }
        
        .sidebar::-webkit-scrollbar {
            width: 4px;
        }
        .sidebar::-webkit-scrollbar-thumb {
            background: var(--secondary);
            border-radius: 10px;
        }
        
        .sidebar-brand {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            font-size: 1.3rem;
            padding: 0 1.5rem;
            margin-bottom: 2rem;
            color: var(--secondary);
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }
        .sidebar-brand:hover {
            color: var(--secondary);
        }
        .sidebar-brand i {
            font-size: 1.5rem;
        }
        
        .sidebar-link {
            color: rgba(255, 255, 255, 0.7);
            padding: 0.7rem 1.5rem;
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            transition: all 0.3s ease;
            border-left: 3px solid transparent;
            font-weight: 500;
            font-size: 0.95rem;
        }
        .sidebar-link:hover {
            background: rgba(255, 255, 255, 0.06);
            color: #fff;
        }
        .sidebar-link.active {
            background: rgba(255, 255, 255, 0.08);
            color: #fff;
            border-left-color: var(--secondary);
        }
        .sidebar-link i {
            width: 22px;
            font-size: 1.1rem;
            text-align: center;
        }
        
        .sidebar-link .badge {
            margin-left: auto;
            font-size: 0.7rem;
            padding: 0.25rem 0.6rem;
            border-radius: 50px;
        }
        
        .sidebar-footer {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            padding: 1rem 1.5rem;
            border-top: 1px solid rgba(255, 255, 255, 0.06);
        }
        .sidebar-footer .btn-logout {
            background: rgba(255, 255, 255, 0.08);
            color: rgba(255, 255, 255, 0.8);
            border: none;
            padding: 0.6rem;
            border-radius: 50px;
            width: 100%;
            font-weight: 500;
            transition: all 0.3s;
            cursor: pointer;
        }
        .sidebar-footer .btn-logout:hover {
            background: #ef4444;
            color: #fff;
        }
        .sidebar-footer .btn-logout i {
            margin-right: 8px;
        }
        
        /* ===== MAIN CONTENT ===== */
        .main-content {
            margin-left: var(--sidebar-width);
            padding: 1.5rem 2rem;
            min-height: 100vh;
        }
        
        .admin-header {
            background: #fff;
            padding: 1rem 2rem;
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            margin-bottom: 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 0.5rem;
        }
        .admin-header h4 {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            color: #3D2C1E;
            margin: 0;
        }
        .admin-header small {
            color: #8A7A6A;
        }
        .admin-header .header-actions {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .btn-toggle-sidebar {
            background: none;
            border: none;
            font-size: 1.3rem;
            color: #3D2C1E;
            cursor: pointer;
            padding: 0.3rem 0.6rem;
            border-radius: 8px;
            transition: background 0.2s;
        }
        .btn-toggle-sidebar:hover {
            background: #f0ebe4;
        }
        
        /* ===== STAT CARDS ===== */
        .stat-card {
            background: #fff;
            border-radius: var(--radius);
            padding: 1.5rem;
            box-shadow: var(--shadow);
            transition: transform 0.25s ease, box-shadow 0.25s ease;
            height: 100%;
        }
        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.07);
        }
        .stat-card .stat-label {
            font-size: 0.85rem;
            color: #8A7A6A;
            font-weight: 500;
        }
        .stat-card .stat-value {
            font-size: 1.8rem;
            font-weight: 700;
            color: #3D2C1E;
            margin: 0.2rem 0 0;
        }
        .stat-card .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
            color: #fff;
            flex-shrink: 0;
        }
        
        /* ===== TABLES ===== */
        .table-wrapper {
            background: #fff;
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            overflow: hidden;
        }
        .table-wrapper .table {
            margin: 0;
        }
        .table-wrapper .table thead {
            background: #f8f4ef;
        }
        .table-wrapper .table th {
            font-weight: 600;
            color: #3D2C1E;
            border-bottom: none;
            padding: 0.9rem 1.2rem;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }
        .table-wrapper .table td {
            padding: 0.9rem 1.2rem;
            vertical-align: middle;
            border-bottom: 1px solid #f0ebe4;
        }
        .table-wrapper .table tbody tr:hover {
            background: #faf8f5;
        }
        
        /* ===== BUTTONS ===== */
        .btn-primary-custom {
            background: var(--primary);
            color: #fff;
            border: none;
            padding: 0.5rem 1.5rem;
            border-radius: 50px;
            font-weight: 500;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
        }
        .btn-primary-custom:hover {
            background: var(--primary-dark);
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(123, 158, 143, 0.3);
        }
        
        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }
            .sidebar.open {
                transform: translateX(0);
            }
            .main-content {
                margin-left: 0;
                padding: 1rem;
            }
            .admin-header {
                flex-direction: column;
                align-items: stretch;
                text-align: center;
            }
            .admin-header .header-actions {
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    
    <!-- ============================================================ -->
    <!-- SIDEBAR -->
    <!-- ============================================================ -->
    <div class="sidebar" id="sidebar">
        <a href="{{ route('admin.dashboard') }}" class="sidebar-brand">
            <i class="fas fa-store-alt"></i> Sarah's Store
        </a>
        
        <nav>
            <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="fas fa-chart-pie"></i> Dashboard
            </a>
            
            <a href="{{ route('admin.products.index') }}" class="sidebar-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
                <i class="fas fa-box"></i> Products
            </a>
            
            <a href="{{ route('admin.orders.index') }}" class="sidebar-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                <i class="fas fa-shopping-cart"></i> Orders
            </a>
            
            {{-- 🔥 CONTACT MESSAGES --}}
            <a href="{{ route('admin.contacts.index') }}" class="sidebar-link {{ request()->routeIs('admin.contacts.*') ? 'active' : '' }}">
                <i class="fas fa-envelope"></i> Messages
                @php
                    $unreadCount = \App\Models\ContactMessage::where('is_read', false)->count();
                @endphp
                @if($unreadCount > 0)
                    <span class="badge bg-danger">{{ $unreadCount }}</span>
                @endif
            </a>
        </nav>
        
        <div class="sidebar-footer">
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" class="btn-logout">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </button>
            </form>
        </div>
    </div>
    
    <!-- ============================================================ -->
    <!-- MAIN CONTENT -->
    <!-- ============================================================ -->
    <div class="main-content">
        
        <!-- Header -->
        <div class="admin-header">
            <div>
                <h4>@yield('page-title', 'Dashboard')</h4>
                <small>Welcome back, {{ Auth::guard('admin')->user()->name ?? 'Admin' }}</small>
            </div>
            <div class="header-actions">
                <button class="btn-toggle-sidebar d-md-none" id="sidebarToggle" aria-label="Toggle sidebar">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
        </div>
        
        <!-- Flash Messages -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        
        <!-- Page Content -->
        @yield('admin-content')
        
    </div>
    
    <!-- ============================================================ -->
    <!-- SCRIPTS -->
    <!-- ============================================================ -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Toggle sidebar on mobile
        document.addEventListener('DOMContentLoaded', function() {
            const toggleBtn = document.getElementById('sidebarToggle');
            const sidebar = document.getElementById('sidebar');
            
            if (toggleBtn && sidebar) {
                toggleBtn.addEventListener('click', function() {
                    sidebar.classList.toggle('open');
                });
                
                // Close sidebar when clicking outside on mobile
                document.addEventListener('click', function(e) {
                    if (window.innerWidth <= 768) {
                        const isClickInside = sidebar.contains(e.target) || toggleBtn.contains(e.target);
                        if (!isClickInside) {
                            sidebar.classList.remove('open');
                        }
                    }
                });
            }
        });
    </script>
    
    @stack('admin-scripts')
    
</body>
</html>