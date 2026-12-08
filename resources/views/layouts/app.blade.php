<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - ATK POS</title>

    <!-- Favicon / Logo (Base64 Inline + Multi-size PNG + ICO) -->
    <link rel="icon" type="image/png" href="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAACAAAAAgCAYAAABzenr0AAAACXBIWXMAAA7EAAAOxAGVKw4bAAAB/UlEQVRYhc2X30tUQRTHP3O5f0Avm4tkESq4aWwZvfqyD6ZIIj4sSJjRX2GE0Uv/RfSD6CkJJZL+ACNaf22pPWQEKbHrvuQ/cKcHuTd359x7Z9250hcG5s4c5nPm3HOGGUWC+u83dNK8rb4/zam4OWOi717dCTROe8+6mphNH31ztUzhkRPP8xE36vTO/j4TeKgfL7tV5EDvnYPM4NX9BwAUe56YTry6oDwArYNMWggPHWmdB/AACLTz9rVUMHb85eBhsx2gLpd/Og//9uhQ1NcvpqP+1fxjw9ZDB7hsJ+EA6u7iMbzrkWjv68BdAHbGi+L4UG4hCnmrfILADXziujg++G4TiGf42oEDu7dviONXltcT4QA+ujMHdidvyvClSioccJsDoQpvPwN263aUA0drZZhqgS9+wmbnobzTnnJHa2UAuucvRYsNvPnY9jqq59aWGKtfK3JJAZzLDxpjf2o7qbu9OFY1xtqugtPCASSWr1OqQAK2axM6KLGcHURWEiNgWYaF1xupNt9mhhPnJVbHB1Fbkn6BbRKm7c6O/1/mgE7OAdsSs5HE8mqrI4ogwGhZqIVRWx1RPsj/JgvJOQCxtxXnEjgeQL1SUtKV2bVOrl+vlP49TEKdH/5wJqE43Bg1n2ahctdWMnWisTUW/zg1nCm+d+JMozoey/kLfXLT+o9Xsv4AAAAASUVORK5CYII=">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}?v={{ time() }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}?v={{ time() }}">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}?v={{ time() }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v={{ time() }}">

    <!-- Google Fonts (Inter) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <!-- Flatpickr (Indonesian Datepicker) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.2/dist/chart.umd.min.js"></script>

    <!-- Custom Navy Dashboard Theme -->
    <style>
        :root {
            --atk-sidebar-bg: #0f172a;
            --atk-sidebar-hover: #1e293b;
            --atk-primary: #2563eb;
            --atk-primary-hover: #1d4ed8;
            --atk-body-bg: #f8fafc;
            --atk-card-bg: #ffffff;
            --atk-text-main: #1e293b;
            --atk-text-muted: #64748b;
            --atk-border: #e2e8f0;
        }

        *, *::before, *::after {
            box-sizing: border-box;
        }

        html, body {
            max-width: 100%;
            overflow-x: hidden;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--atk-body-bg);
            color: var(--atk-text-main);
            min-height: 100vh;
            width: 100%;
            margin: 0;
            padding: 0;
        }

        /* Sidebar Styling */
        #sidebar-wrapper {
            min-height: 100vh;
            width: 260px;
            background-color: var(--atk-sidebar-bg);
            color: #f1f5f9;
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            z-index: 1040;
            display: flex;
            flex-direction: column;
            box-shadow: 4px 0 15px rgba(0,0,0,0.05);
        }

        .sidebar-brand {
            padding: 20px 24px;
            font-size: 1.25rem;
            font-weight: 700;
            letter-spacing: 0.5px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            display: flex;
            align-items: center;
            gap: 12px;
            color: #fff;
            text-decoration: none;
        }

        .sidebar-brand .brand-icon {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: linear-gradient(135deg, #3b82f6, #1d4ed8);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.1rem;
            box-shadow: 0 4px 10px rgba(37, 99, 235, 0.35);
        }

        .sidebar-menu {
            padding: 16px 12px;
            overflow-y: auto;
            flex-grow: 1;
        }

        .menu-header {
            font-size: 0.72rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #94a3b8;
            padding: 12px 14px 6px;
            font-weight: 600;
        }

        .sidebar-nav-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 14px;
            color: #cbd5e1;
            text-decoration: none;
            border-radius: 8px;
            font-size: 0.9rem;
            font-weight: 500;
            margin-bottom: 4px;
            transition: all 0.2s ease;
        }

        .sidebar-nav-item i {
            width: 20px;
            text-align: center;
            font-size: 1rem;
            color: #94a3b8;
            transition: color 0.2s ease;
        }

        .sidebar-nav-item:hover {
            color: #ffffff;
            background-color: var(--atk-sidebar-hover);
        }

        .sidebar-nav-item:hover i {
            color: #38bdf8;
        }

        .sidebar-nav-item.active {
            color: #ffffff;
            background: linear-gradient(90deg, #2563eb, #1d4ed8);
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.25);
        }

        .sidebar-nav-item.active i {
            color: #ffffff;
        }

        .sidebar-user-box {
            padding: 16px;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            display: flex;
            align-items: center;
            gap: 12px;
            background-color: rgba(15, 23, 42, 0.6);
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            min-width: 40px;
            min-height: 40px;
            border-radius: 50%;
            background: #3b82f6;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            flex-shrink: 0;
            aspect-ratio: 1 / 1;
        }

        /* Main Content Layout */
        #content-wrapper {
            margin-left: 260px;
            width: calc(100% - 260px);
            max-width: calc(100% - 260px);
            min-width: 0;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            box-sizing: border-box;
            overflow-x: clip;
        }

        /* Desktop Collapsed Sidebar State */
        body.sidebar-collapsed #sidebar-wrapper {
            transform: translateX(-100%);
        }

        body.sidebar-collapsed #content-wrapper {
            margin-left: 0;
            width: 100%;
            max-width: 100%;
        }

        .top-navbar {
            background-color: #ffffff;
            border-bottom: 1px solid var(--atk-border);
            padding: 10px clamp(12px, 1.5vw, 24px);
            position: sticky;
            top: 0;
            z-index: 1020;
            box-shadow: 0 1px 3px rgba(0,0,0,0.03);
            width: 100%;
            max-width: 100%;
            min-width: 0;
            box-sizing: border-box;
        }

        /* Custom Flatpickr Indonesian Theme & Mobile Adaptability */
        .flatpickr-calendar {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif !important;
            border-radius: 14px !important;
            border: 1px solid #e2e8f0 !important;
            box-shadow: 0 15px 30px -5px rgba(15, 23, 42, 0.15), 0 10px 15px -6px rgba(15, 23, 42, 0.08) !important;
            overflow: hidden;
            max-width: min(320px, calc(100vw - 20px)) !important;
            z-index: 99999 !important;
        }

        .flatpickr-months {
            background: #ffffff;
            border-top-left-radius: 14px;
            border-top-right-radius: 14px;
            padding: 8px 6px 4px 6px;
        }

        .flatpickr-current-month {
            font-size: 0.95rem !important;
            font-weight: 700 !important;
            color: #0f172a !important;
            padding-top: 2px !important;
        }

        .flatpickr-current-month .cur-month {
            font-weight: 700 !important;
            color: #0f172a !important;
        }

        .flatpickr-current-month input.cur-year {
            font-weight: 700 !important;
            color: #1e293b !important;
        }

        .flatpickr-weekdays {
            background: #f8fafc;
            border-bottom: 1px solid #f1f5f9;
            padding: 4px 0;
        }

        span.flatpickr-weekday {
            color: #64748b !important;
            font-weight: 600 !important;
            font-size: 0.78rem !important;
        }

        .flatpickr-day {
            border-radius: 8px !important;
            color: #1e293b;
            font-weight: 500;
            font-size: 0.85rem;
            transition: all 0.15s ease-in-out;
            height: 36px;
            line-height: 36px;
            margin: 1px 0;
        }

        .flatpickr-day.today {
            border-color: #2563eb !important;
            color: #2563eb !important;
            font-weight: 700;
        }

        .flatpickr-day.selected, 
        .flatpickr-day.startRange, 
        .flatpickr-day.endRange {
            background: #2563eb !important;
            border-color: #2563eb !important;
            color: #ffffff !important;
            font-weight: 700;
            box-shadow: 0 2px 6px rgba(37, 99, 235, 0.35);
        }

        .flatpickr-day:hover {
            background: #f1f5f9 !important;
            border-color: #f1f5f9 !important;
        }

        .flatpickr-day.selected:hover {
            background: #1d4ed8 !important;
            border-color: #1d4ed8 !important;
        }

        .flatpickr-footer-actions {
            background: #f8fafc;
            border-top: 1px solid #e2e8f0;
            padding: 8px 14px;
        }

        .flatpickr-alt-input {
            cursor: pointer !important;
            background-color: #ffffff !important;
        }

        .main-container {
            padding: clamp(14px, 2vw, 24px);
            flex-grow: 1;
            width: 100%;
            max-width: 100%;
            min-width: 0;
            box-sizing: border-box;
        }

        /* Card Styles */
        .card {
            border: 1px solid var(--atk-border);
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.03);
            background-color: #ffffff;
            max-width: 100%;
            min-width: 0;
        }

        .card-header {
            background-color: transparent;
            border-bottom: 1px solid var(--atk-border);
            padding: 14px 18px;
            font-weight: 600;
        }

        /* Stat Cards */
        .stat-card {
            border-radius: 12px;
            padding: 16px 14px;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            overflow: hidden;
        }

        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.06);
        }

        .stat-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.15rem;
            flex-shrink: 0;
        }

        /* Buttons & Badges */
        .btn-primary {
            background-color: var(--atk-primary);
            border-color: var(--atk-primary);
            border-radius: 8px;
            font-weight: 500;
            padding: 8px 16px;
        }

        .btn-primary:hover {
            background-color: var(--atk-primary-hover);
            border-color: var(--atk-primary-hover);
        }

        .badge-soft-success {
            background-color: #dcfce7;
            color: #166534;
        }

        .badge-soft-warning {
            background-color: #fef3c7;
            color: #92400e;
        }

        .badge-soft-danger {
            background-color: #fee2e2;
            color: #991b1b;
        }

        .badge-soft-primary {
            background-color: #dbeafe;
            color: #1e40af;
        }

        /* Modern User Dropdown Menu */
        .user-dropdown-menu {
            min-width: 225px;
            max-width: min(280px, calc(100vw - 24px));
            border-radius: 12px !important;
            border: 1px solid rgba(226, 232, 240, 0.9) !important;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.04) !important;
            padding: 6px 0 !important;
            animation: dropdownFadeIn 0.18s cubic-bezier(0.16, 1, 0.3, 1);
        }

        @keyframes dropdownFadeIn {
            from {
                opacity: 0;
                transform: translateY(-6px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .user-dropdown-menu .dropdown-item {
            font-size: 0.86rem;
            font-weight: 500;
            color: #334155;
            padding: 8px 12px;
            transition: all 0.15s ease-in-out;
            border-radius: 8px;
            margin: 2px 6px;
            width: calc(100% - 12px);
        }

        .user-dropdown-menu .dropdown-item:hover,
        .user-dropdown-menu .dropdown-item:focus {
            background-color: #f1f5f9;
            color: #0f172a;
        }

        .user-dropdown-menu .dropdown-item.text-danger {
            color: #ef4444 !important;
        }

        .user-dropdown-menu .dropdown-item.text-danger:hover,
        .user-dropdown-menu .dropdown-item.text-danger:focus {
            background-color: #fef2f2 !important;
            color: #dc2626 !important;
        }

        .user-dropdown-menu .dropdown-divider {
            margin: 5px 0 !important;
            border-top: 1px solid #f1f5f9 !important;
            opacity: 1;
        }

        /* Table Design */
        .table > :not(caption) > * > * {
            padding: 12px 16px;
            vertical-align: middle;
        }

        .table-hover tbody tr:hover {
            background-color: #f8fafc;
        }

        /* Mobile-First Image & Media Fluidity */
        img, svg, video, canvas {
            max-width: 100%;
            height: auto;
        }

        /* Mobile-First Table Container */
        .table-responsive {
            width: 100%;
            max-width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        /* Global Responsive & Zoom Resilience */
        .pagination {
            flex-wrap: wrap;
            margin-bottom: 0;
            gap: 2px;
        }
        .pagination .page-item .page-link {
            min-width: 32px;
            text-align: center;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            height: 32px;
            padding: 0 8px;
            font-size: 0.82rem;
            border-radius: 6px !important;
            margin: 0 1px;
        }
        .pagination .page-item.active .page-link {
            background-color: var(--atk-primary);
            border-color: var(--atk-primary);
            color: #ffffff;
            box-shadow: 0 2px 6px rgba(37, 99, 235, 0.25);
        }
        .card-footer {
            width: 100%;
            box-sizing: border-box;
        }
        .mobile-pagination {
            width: 100%;
        }

        /* Mobile Responsive */
        @media (max-width: 991.98px) {
            #sidebar-wrapper {
                transform: translateX(-100%);
                width: 270px;
                max-width: 82vw;
            }
            #sidebar-wrapper.show {
                transform: translateX(0);
            }
            #content-wrapper {
                margin-left: 0;
                width: 100%;
                max-width: 100%;
            }
            .sidebar-backdrop {
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background-color: rgba(15, 23, 42, 0.6);
                backdrop-filter: blur(2px);
                z-index: 1030;
                display: none;
            }
            .sidebar-backdrop.show {
                display: block;
            }
        }

        /* Extreme Small Screens (320px - 576px) */
        @media (max-width: 575.98px) {
            .top-navbar {
                padding: 10px 12px;
            }
            .main-container {
                padding: 10px 8px;
            }
            .card-header, .card-body, .card-footer {
                padding: 12px 10px !important;
            }
            .card-body.p-0 {
                padding: 0 !important;
            }
            .text-nowrap, .nowrap-money {
                white-space: nowrap !important;
            }
            .stat-card {
                padding: 10px 10px !important;
                border-radius: 10px !important;
            }
            .table > :not(caption) > * > * {
                padding: 8px 8px;
                font-size: 0.8rem;
            }
            h1, .h1 { font-size: 1.35rem; }
            h2, .h2 { font-size: 1.25rem; }
            h3, .h3 { font-size: 1.15rem; }
            h4, .h4 { font-size: 1rem; }
            h5, .h5 { font-size: 0.92rem; }
            h6, .h6 { font-size: 0.85rem; }
            .btn-sm {
                padding: 5px 8px;
                font-size: 0.78rem;
            }
        }
    </style>
    @yield('styles')
</head>
<body>

    <!-- Sidebar Backdrop for Mobile -->
    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

    <!-- Sidebar -->
    <nav id="sidebar-wrapper">
        <a href="{{ auth()->user()->role === 'admin' ? route('dashboard') : route('pos.index') }}" class="sidebar-brand">
            <img src="{{ asset('favicon.svg') }}" alt="Logo" width="38" height="38" class="rounded-3 shadow-sm">
            <div>
                <div class="lh-1">ATK <span class="text-primary">POS</span></div>
                <small class="text-secondary fw-normal" style="font-size: 0.75rem;">Kasir & Stok ATK</small>
            </div>
        </a>

        <div class="sidebar-menu">
            @if(auth()->user()->role === 'admin')
            <div class="menu-header">Utama</div>
            <a href="{{ route('dashboard') }}" class="sidebar-nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="fa-solid fa-chart-pie"></i>
                <span>Dashboard</span>
            </a>
            @endif

            <div class="menu-header">Kasir & Penjualan</div>
            <a href="{{ route('pos.index') }}" class="sidebar-nav-item {{ request()->routeIs('pos.*') ? 'active' : '' }}">
                <i class="fa-solid fa-calculator"></i>
                <span>Kasir POS</span>
                <span class="badge bg-primary ms-auto" style="font-size: 0.65rem;">POS</span>
            </a>
            <a href="{{ route('sales.index') }}" class="sidebar-nav-item {{ request()->routeIs('sales.*') ? 'active' : '' }}">
                <i class="fa-solid fa-receipt"></i>
                <span>Riwayat Penjualan</span>
            </a>
            <a href="{{ route('customers.index') }}" class="sidebar-nav-item {{ request()->routeIs('customers.*') ? 'active' : '' }}">
                <i class="fa-solid fa-address-book"></i>
                <span>Pelanggan &amp; Piutang</span>
            </a>
            <a href="{{ route('returns.index') }}" class="sidebar-nav-item {{ request()->routeIs('returns.*') ? 'active' : '' }}">
                <i class="fa-solid fa-rotate-left"></i>
                <span>Retur Barang</span>
            </a>
            <a href="{{ route('cashier.closing') }}" class="sidebar-nav-item {{ request()->routeIs('cashier.closing*') ? 'active' : '' }}">
                <i class="fa-solid fa-file-invoice-dollar"></i>
                <span>Laporan Harian Kasir</span>
                <span class="badge bg-success ms-auto" style="font-size: 0.65rem;">Shift</span>
            </a>

            @if(auth()->user()->role === 'admin')
            <div class="menu-header">Manajemen Master</div>
            <a href="{{ route('products.index') }}" class="sidebar-nav-item {{ request()->routeIs('products.*') ? 'active' : '' }}">
                <i class="fa-solid fa-boxes-stacked"></i>
                <span>Katalog Data Barang</span>
            </a>
            <a href="{{ route('categories.index') }}" class="sidebar-nav-item {{ request()->routeIs('categories.*') ? 'active' : '' }}">
                <i class="fa-solid fa-tags"></i>
                <span>Kategori Barang</span>
            </a>
            <a href="{{ route('suppliers.index') }}" class="sidebar-nav-item {{ request()->routeIs('suppliers.*') ? 'active' : '' }}">
                <i class="fa-solid fa-truck-field"></i>
                <span>Data Supplier</span>
            </a>

            <div class="menu-header">Inventori & Stok</div>
            <a href="{{ route('purchases.index') }}" class="sidebar-nav-item {{ request()->routeIs('purchases.*') ? 'active' : '' }}">
                <i class="fa-solid fa-cart-flatbed"></i>
                <span>Barang Masuk (Beli)</span>
            </a>
            <a href="{{ route('stock-outs.index') }}" class="sidebar-nav-item {{ request()->routeIs('stock-outs.*') ? 'active' : '' }}">
                <i class="fa-solid fa-box-archive"></i>
                <span>Barang Keluar</span>
            </a>
            <a href="{{ route('stock-opnames.index') }}" class="sidebar-nav-item {{ request()->routeIs('stock-opnames.*') ? 'active' : '' }}">
                <i class="fa-solid fa-list-check"></i>
                <span>Stock Opname Fisik</span>
            </a>
            <a href="{{ route('stocks.index') }}" class="sidebar-nav-item {{ request()->routeIs('stocks.*') ? 'active' : '' }}">
                <i class="fa-solid fa-clipboard-check"></i>
                <span>Cek Stok & Kartu Stok</span>
            </a>

            <div class="menu-header">Keuangan & Pengaturan</div>
            <a href="{{ route('expenses.index') }}" class="sidebar-nav-item {{ request()->routeIs('expenses.*') ? 'active' : '' }}">
                <i class="fa-solid fa-wallet"></i>
                <span>Biaya Operasional</span>
            </a>
            <a href="{{ route('reports.index') }}" class="sidebar-nav-item {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                <i class="fa-solid fa-chart-line"></i>
                <span>Laporan & Keuntungan</span>
            </a>
            <a href="{{ route('notifications.index') }}" class="sidebar-nav-item {{ request()->routeIs('notifications.*') ? 'active' : '' }}">
                <i class="fa-solid fa-bell"></i>
                <span>Pusat Notifikasi</span>
            </a>
            <a href="{{ route('settings.index') }}" class="sidebar-nav-item {{ request()->routeIs('settings.*') ? 'active' : '' }}">
                <i class="fa-solid fa-sliders"></i>
                <span>Pengaturan Toko &amp; Struk</span>
            </a>
            <a href="{{ route('users.index') }}" class="sidebar-nav-item {{ request()->routeIs('users.*') ? 'active' : '' }}">
                <i class="fa-solid fa-users-gear"></i>
                <span>Pengguna Sistem</span>
            </a>
            @else
            <div class="menu-header">Kontrol Barang & Stok</div>
            <a href="{{ route('products.index') }}" class="sidebar-nav-item {{ request()->routeIs('products.*') ? 'active' : '' }}">
                <i class="fa-solid fa-boxes-stacked"></i>
                <span>Katalog Data Barang</span>
            </a>
            <a href="{{ route('stocks.index') }}" class="sidebar-nav-item {{ request()->routeIs('stocks.*') ? 'active' : '' }}">
                <i class="fa-solid fa-clipboard-check"></i>
                <span>Cek Stok & Kartu Stok</span>
            </a>

            <div class="menu-header">Notifikasi & Log</div>
            <a href="{{ route('notifications.index') }}" class="sidebar-nav-item {{ request()->routeIs('notifications.*') ? 'active' : '' }}">
                <i class="fa-solid fa-bell"></i>
                <span>Pusat Notifikasi</span>
            </a>
            @endif
        </div>

        <!-- Sidebar User Footer -->
        <div class="sidebar-user-box">
            <div class="user-avatar" style="background: #2563eb; font-weight: 700;">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>
            <div class="flex-grow-1 overflow-hidden">
                <div class="text-white text-truncate fw-semibold" style="font-size: 0.88rem;">{{ auth()->user()->name }}</div>
                <div class="text-secondary d-flex align-items-center gap-1" style="font-size: 0.75rem;">
                    @if(auth()->user()->role === 'kasir')
                    <span class="badge bg-primary px-2 py-0" style="font-size: 0.65rem;">
                        KASIR <span class="text-success ms-1">●</span> Online
                    </span>
                    @else
                    <span class="badge bg-danger px-2 py-0" style="font-size: 0.65rem;">
                        ADMIN <span class="text-success ms-1">●</span> Online
                    </span>
                    @endif
                </div>
            </div>
            <form action="{{ route('logout') }}" method="POST" class="m-0">
                @csrf
                <button type="submit" class="btn btn-sm btn-outline-light border-0 text-secondary" title="Logout" onclick="return confirm('Apakah Anda yakin ingin keluar?')">
                    <i class="fa-solid fa-arrow-right-from-bracket"></i>
                </button>
            </form>
        </div>
    </nav>

    <!-- Main Content -->
    <div id="content-wrapper">
        <!-- Top Navbar -->
        <header class="top-navbar d-flex align-items-center justify-content-between flex-nowrap gap-2 min-w-0 w-100">
            <div class="d-flex align-items-center gap-2 gap-sm-3 min-w-0 flex-grow-1">
                <button class="btn btn-light border flex-shrink-0" id="sidebarToggle" type="button" title="Buka/Tutup Menu Sidebar" aria-label="Buka atau tutup menu" style="width: 38px; height: 38px; min-width: 38px; display: inline-flex; align-items: center; justify-content: center; border-radius: 10px;">
                    <i class="fa-solid fa-bars"></i>
                </button>
                <div class="d-none d-sm-block min-w-0 flex-grow-1">
                    <h5 class="mb-0 fw-bold text-dark" style="font-size: clamp(0.92rem, 1.1vw, 1.12rem); line-height: 1.25;">@yield('page_title', 'ATK POS')</h5>
                    <small class="text-muted d-block" style="font-size: clamp(0.72rem, 0.85vw, 0.82rem); line-height: 1.3;">@yield('page_subtitle', 'Sistem Kasir dan Stok Alat Tulis Kantor')</small>
                </div>
                <div class="d-block d-sm-none min-w-0 flex-grow-1 fw-bold text-dark" style="font-size: 0.9rem; line-height: 1.25; word-break: break-word;">
                    @yield('title', 'ATK POS')
                </div>
            </div>

            <div class="d-flex align-items-center gap-2 gap-sm-2 gap-md-2 gap-lg-3 ms-auto flex-shrink-0">
                <!-- Live Realtime Clock Pill (shown on xxl screens >= 1400px so it never crowds laptops / 100% zoom) -->
                <div class="d-none d-xxl-flex align-items-center gap-2 px-3 py-1 bg-light border rounded-pill text-secondary flex-shrink-0" style="font-size: 0.8rem;" id="liveClockPill">
                    <i class="fa-regular fa-clock text-primary"></i>
                    <span id="liveClockText" class="font-monospace"></span>
                </div>

                <!-- Notification Bell -->
                <a href="{{ route('notifications.index') }}" class="btn btn-light border position-relative d-inline-flex align-items-center justify-content-center text-secondary p-0 flex-shrink-0" style="width: 38px; height: 38px; min-width: 38px; border-radius: 10px;" title="Pusat Notifikasi" aria-label="Pusat Notifikasi">
                    <i class="fa-solid fa-bell fs-6"></i>
                    @php
                        $notifCount = \App\Models\Product::where('is_service', false)->where('stok', '<=', \Illuminate\Support\Facades\DB::raw('stok_minimum'))->count();
                    @endphp
                    @if($notifCount > 0 && !session('notifications_marked_read'))
                    <span style="position: absolute; top: 6px; right: 6px; width: 9px; height: 9px; border-radius: 50%; background-color: #ef4444; border: 2px solid #ffffff;"></span>
                    @endif
                </a>

                <!-- Buka Kasir Button -->
                <a href="{{ route('pos.index') }}" class="btn btn-primary d-inline-flex align-items-center justify-content-center gap-2 shadow-sm text-nowrap px-2 px-sm-3 py-2 fw-medium flex-shrink-0" style="height: 38px; min-width: 38px; border-radius: 10px;" title="Buka Kasir POS">
                    <i class="fa-solid fa-cash-register"></i>
                    <span class="d-none d-sm-inline">Buka Kasir</span>
                </a>

                <!-- User Dropdown -->
                <div class="dropdown flex-shrink-0">
                    <button class="btn btn-light border d-inline-flex align-items-center justify-content-center p-0 flex-shrink-0" style="height: 38px; border-radius: 10px; padding: 0 8px !important; min-width: 38px;" type="button" data-bs-toggle="dropdown" aria-expanded="false" title="{{ auth()->user()->name }}">
                        <span style="width: 26px; height: 26px; border-radius: 50%; background: #2563eb; color: #fff; display: inline-flex; align-items: center; justify-content: center; font-size: 0.75rem; font-weight: 700; flex-shrink: 0;">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </span>
                        <i class="fa-solid fa-chevron-down ms-1 text-muted" style="font-size: 0.65rem;"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end user-dropdown-menu shadow-lg">
                        <!-- Profile Header -->
                        <li class="px-3 pt-2 pb-2">
                            <div class="fw-bold text-dark text-truncate" style="font-size: 0.92rem; line-height: 1.25;">
                                {{ auth()->user()->name }}
                            </div>
                            <div class="text-muted text-truncate mt-1" style="font-size: 0.78rem; line-height: 1.2;">
                                {{ auth()->user()->email }}
                            </div>
                            <div class="mt-2">
                                <span class="badge {{ auth()->user()->role === 'admin' ? 'bg-danger' : 'bg-primary' }} text-uppercase fw-semibold"
                                      style="font-size: 0.65rem; padding: 3px 8px; border-radius: 5px; letter-spacing: 0.5px;">
                                    {{ strtoupper(auth()->user()->role) }}
                                </span>
                            </div>
                        </li>
                        <li><hr class="dropdown-divider"></li>

                        <!-- Main Menu Items -->
                        @if(auth()->user()->role === 'admin')
                        <li>
                            <a class="dropdown-item d-flex align-items-center gap-3" href="{{ route('dashboard') }}">
                                <i class="fa-solid fa-chart-pie text-primary text-center flex-shrink-0" style="width: 18px; font-size: 0.95rem;"></i>
                                <span>Dashboard</span>
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item d-flex align-items-center gap-3" href="{{ route('users.index') }}">
                                <i class="fa-solid fa-users text-secondary text-center flex-shrink-0" style="width: 18px; font-size: 0.95rem;"></i>
                                <span>Kelola Pengguna</span>
                            </a>
                        </li>
                        @endif
                        <li>
                            <a class="dropdown-item d-flex align-items-center gap-3" href="{{ route('cashier.closing') }}">
                                <i class="fa-solid fa-file-invoice-dollar text-success text-center flex-shrink-0" style="width: 18px; font-size: 0.95rem;"></i>
                                <span>Laporan Harian (Closing)</span>
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item d-flex align-items-center gap-3" href="{{ route('notifications.index') }}">
                                <i class="fa-solid fa-bell text-warning text-center flex-shrink-0" style="width: 18px; font-size: 0.95rem;"></i>
                                <span>Pusat Notifikasi</span>
                            </a>
                        </li>
                        <li><hr class="dropdown-divider"></li>

                        <!-- Logout Item -->
                        <li>
                            <form action="{{ route('logout') }}" method="POST" class="m-0 p-0">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger d-flex align-items-center gap-3" onclick="return confirm('Yakin ingin logout?')">
                                    <i class="fa-solid fa-arrow-right-from-bracket text-center flex-shrink-0" style="width: 18px; font-size: 0.95rem;"></i>
                                    <span>Keluar (Logout)</span>
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        <!-- Flash Notifications -->
        <main class="main-container">
            @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show d-flex align-items-start gap-2 shadow-sm py-2 px-3 mb-3 border-0" style="border-radius: 10px; font-size: 0.88rem; background-color: #ecfdf5; color: #065f46;" role="alert">
                <i class="fa-solid fa-circle-check text-success flex-shrink-0 mt-1"></i>
                <div class="fw-medium flex-grow-1 min-w-0 text-break me-2">{{ session('success') }}</div>
                <button type="button" class="btn-close p-2 ms-auto flex-shrink-0" data-bs-dismiss="alert" aria-label="Tutup" style="font-size: 0.7rem;"></button>
            </div>
            @endif

            @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show d-flex align-items-start gap-2 shadow-sm py-2 px-3 mb-3 border-0" style="border-radius: 10px; font-size: 0.88rem; background-color: #fef2f2; color: #991b1b;" role="alert">
                <i class="fa-solid fa-circle-xmark text-danger flex-shrink-0 mt-1"></i>
                <div class="fw-medium flex-grow-1 min-w-0 text-break me-2">{{ session('error') }}</div>
                <button type="button" class="btn-close p-2 ms-auto flex-shrink-0" data-bs-dismiss="alert" aria-label="Tutup" style="font-size: 0.7rem;"></button>
            </div>
            @endif

            @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                <div class="d-flex align-items-center gap-2 fw-semibold mb-1">
                    <i class="fa-solid fa-triangle-exclamation fs-5"></i>
                    <span>Terdapat beberapa kesalahan input:</span>
                </div>
                <ul class="mb-0 ps-4">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            @endif

            @yield('content')
        </main>

        <!-- Footer -->
        <footer class="mt-auto py-3 px-4 bg-white border-top text-center text-muted" style="font-size: 0.85rem;">
            <div>&copy; {{ date('Y') }} <strong>ATK POS</strong> - Sistem Kasir dan Manajemen Stok Toko Alat Tulis Kantor.</div>
        </footer>
    </div>

    <!-- Bootstrap 5.3 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- JsBarcode (Visual Barcode Generator) -->
    <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js"></script>

    <!-- html5-qrcode (Camera Barcode & QR Scanner) -->
    <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>

    <!-- Flatpickr (Indonesian Datepicker) -->
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10ns/id.js"></script>
    <script>
        // Full Indonesian Locale Definition for Flatpickr
        const IndonesianFlatpickrLocale = {
            weekdays: {
                shorthand: ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'],
                longhand: ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu']
            },
            months: {
                shorthand: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
                longhand: [
                    'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
                    'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
                ]
            },
            firstDayOfWeek: 1,
            ordinal: () => '',
            rangeSeparator: ' s/d ',
            weekAbbreviation: 'Mg',
            scrollTitle: 'Gulir untuk mengubah',
            toggleTitle: 'Klik untuk beralih',
            amPM: ['Pagi', 'Malam'],
            yearAriaLabel: 'Tahun',
            monthAriaLabel: 'Bulan',
            hourAriaLabel: 'Jam',
            minuteAriaLabel: 'Menit',
            time_24hr: true
        };

        if (typeof flatpickr !== 'undefined') {
            flatpickr.localize(IndonesianFlatpickrLocale);
        }

        // Initialize all date inputs across the application with Indonesian Flatpickr
        function initIndonesianDatepickers() {
            if (typeof flatpickr === 'undefined') return;

            document.querySelectorAll("input[type='date'], input.datepicker-id").forEach(function(el) {
                if (el._flatpickr) return;

                const customClasses = el.className.replace('is-invalid', '').trim();
                const placeholderText = el.getAttribute('placeholder') || 'Pilih tanggal...';

                flatpickr(el, {
                    locale: IndonesianFlatpickrLocale,
                    dateFormat: "Y-m-d",
                    altInput: true,
                    altFormat: "d/m/Y",
                    altInputClass: customClasses + ' flatpickr-alt-input bg-white',
                    allowInput: true,
                    disableMobile: true, // Guarantees 100% Indonesian picker on mobile and desktop
                    onReady: function(selectedDates, dateStr, instance) {
                        if (instance.altInput && placeholderText) {
                            instance.altInput.setAttribute('placeholder', placeholderText);
                        }

                        // Bottom Action Bar: "Hapus" (Clear) and "Hari Ini" (Today)
                        const footer = document.createElement('div');
                        footer.className = 'flatpickr-footer-actions d-flex align-items-center justify-content-between p-2 border-top bg-light';
                        footer.style.cssText = 'border-bottom-left-radius: 12px; border-bottom-right-radius: 12px;';

                        const clearBtn = document.createElement('button');
                        clearBtn.type = 'button';
                        clearBtn.className = 'btn btn-sm btn-link text-danger text-decoration-none fw-semibold p-0';
                        clearBtn.style.fontSize = '0.82rem';
                        clearBtn.innerHTML = '<i class="fa-solid fa-trash-can me-1" style="font-size: 0.75rem;"></i>Hapus';
                        clearBtn.addEventListener('click', function(e) {
                            e.preventDefault();
                            e.stopPropagation();
                            instance.clear();
                            instance.close();
                            instance.element.dispatchEvent(new Event('change', { bubbles: true }));
                            if (instance.element.getAttribute('onchange')) {
                                eval(instance.element.getAttribute('onchange'));
                            }
                        });

                        const todayBtn = document.createElement('button');
                        todayBtn.type = 'button';
                        todayBtn.className = 'btn btn-sm btn-link text-primary text-decoration-none fw-semibold p-0';
                        todayBtn.style.fontSize = '0.82rem';
                        todayBtn.innerHTML = '<i class="fa-regular fa-calendar-check me-1" style="font-size: 0.75rem;"></i>Hari Ini';
                        todayBtn.addEventListener('click', function(e) {
                            e.preventDefault();
                            e.stopPropagation();
                            instance.setDate(new Date());
                            instance.close();
                            instance.element.dispatchEvent(new Event('change', { bubbles: true }));
                            if (instance.element.getAttribute('onchange')) {
                                eval(instance.element.getAttribute('onchange'));
                            }
                        });

                        footer.appendChild(clearBtn);
                        footer.appendChild(todayBtn);
                        instance.calendarContainer.appendChild(footer);
                    },
                    onChange: function(selectedDates, dateStr, instance) {
                        instance.element.dispatchEvent(new Event('change', { bubbles: true }));
                        if (instance.element.getAttribute('onchange')) {
                            eval(instance.element.getAttribute('onchange'));
                        }
                    }
                });
            });
        }

        window.initIndonesianDatepickers = initIndonesianDatepickers;
        document.addEventListener('DOMContentLoaded', initIndonesianDatepickers);
    </script>

    <!-- Sidebar Responsive Toggle Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const sidebar = document.getElementById('sidebar-wrapper');
            const toggle = document.getElementById('sidebarToggle');
            const backdrop = document.getElementById('sidebarBackdrop');

            // Restore desktop sidebar collapsed state from localStorage
            if (window.innerWidth >= 992 && localStorage.getItem('atk_sidebar_collapsed') === 'true') {
                document.body.classList.add('sidebar-collapsed');
            }

            if (toggle) {
                toggle.addEventListener('click', function () {
                    if (window.innerWidth < 992) {
                        sidebar.classList.toggle('show');
                        backdrop.classList.toggle('show');
                    } else {
                        document.body.classList.toggle('sidebar-collapsed');
                        localStorage.setItem('atk_sidebar_collapsed', document.body.classList.contains('sidebar-collapsed') ? 'true' : 'false');
                    }
                });
            }

            if (backdrop) {
                backdrop.addEventListener('click', function () {
                    sidebar.classList.remove('show');
                    backdrop.classList.remove('show');
                });
            }

            // Close sidebar on mobile when nav link clicked
            document.querySelectorAll('.sidebar-nav-item').forEach(item => {
                item.addEventListener('click', function () {
                    if (window.innerWidth < 992) {
                        sidebar.classList.remove('show');
                        backdrop.classList.remove('show');
                    }
                });
            });

            // Window resize handler
            window.addEventListener('resize', function () {
                if (window.innerWidth >= 992) {
                    if (backdrop) backdrop.classList.remove('show');
                    if (sidebar) sidebar.classList.remove('show');
                    if (localStorage.getItem('atk_sidebar_collapsed') === 'true') {
                        document.body.classList.add('sidebar-collapsed');
                    } else {
                        document.body.classList.remove('sidebar-collapsed');
                    }
                } else {
                    document.body.classList.remove('sidebar-collapsed');
                }
            });
        });

        // Real-time Indonesian Clock for Top Navbar
        function updateLiveClock() {
            const clockEl = document.getElementById('liveClockText');
            if (!clockEl) return;
            const now = new Date();
            const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
            const months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

            const dayName = days[now.getDay()];
            const dateNum = now.getDate();
            const monthName = months[now.getMonth()];
            const year = now.getFullYear();

            const hours = String(now.getHours()).padStart(2, '0');
            const minutes = String(now.getMinutes()).padStart(2, '0');
            const seconds = String(now.getSeconds()).padStart(2, '0');

            clockEl.textContent = `${dayName}, ${dateNum} ${monthName} ${year} • ${hours}:${minutes}:${seconds} WIB`;
        }
        setInterval(updateLiveClock, 1000);
        updateLiveClock();

        // Helper for formatting Rupiah in Javascript
        function formatRupiah(amount) {
            return 'Rp ' + Number(amount).toLocaleString('id-ID');
        }
    </script>

    @yield('scripts')
</body>
</html>

