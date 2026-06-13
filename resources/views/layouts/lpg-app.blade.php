<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Merchant LPG') }}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/GAS_LPG-removebg-preview.png') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        /* Base Global Setup */
        body {
            background-color: #E2E4DC;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, Arial, sans-serif;
            color: #000000;
            margin: 0;
            padding: 0;
            overflow-x: hidden;
        }

        /* NAVBAR ATAS */
        .top-navbar {
            background-color: #E2E4DC;
            height: 70px;
            border-bottom: 2px solid #BCBEB6;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 2rem 0 1.5rem;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
        }

        .navbar-left {
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }

        .brand-logo-img {
            height: 48px;
            width: auto;
            object-fit: contain;
        }

        .navbar-page-title {
            color: #BCBEB6;
            font-size: 1.15rem;
            font-weight: 500;
        }

        .navbar-right-user {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #2D3748;
            font-weight: 700;
            font-size: 1.05rem;
            background-color: rgba(255, 255, 255, 0.5);
            padding: 6px 14px;
            border-radius: 20px;
            border: 1px solid #BCBEB6;
        }

        .navbar-right-user i {
            color: #00A651;
            font-size: 1.1rem;
        }

        /* CONTAINER LAYOUT */
        .main-layout-container {
            display: flex;
            margin-top: 70px;
            min-height: calc(100vh - 70px);
        }

        /* SIDEBAR */
        .main-sidebar {
            width: 250px;
            background-color: #FFFFFF;
            border-right: 2px solid #BCBEB6;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            flex-shrink: 0;
            position: sticky;
            top: 70px;
            height: calc(100vh - 70px);
        }

        .sidebar-links-wrapper {
            display: flex;
            flex-direction: column;
            width: 100%;
        }

        .sidebar-item-nav {
            display: flex;
            align-items: center;
            gap: 12px;
            width: 100%;
            padding: 1.2rem 1.2rem;
            color: #2D3748;
            text-decoration: none;
            font-weight: 700;
            font-size: 1.1rem;
            line-height: 1.3;
            border: none;
            background: transparent;
            transition: all 0.2s ease;
        }

        .sidebar-item-nav i {
            font-size: 1.25rem;
            width: 24px;
            text-align: center;
            color: #4A5568;
            transition: color 0.2s ease;
        }

        .sidebar-item-nav.active {
            background-color: #DCDEDB !important;
            color: #000000;
        }
        
        .sidebar-item-nav.active i {
            color: #00A651;
        }

        .sidebar-item-nav:hover:not(.active) {
            background-color: #F4F5F2;
            color: #000000;
        }
        
        .sidebar-item-nav:hover:not(.active) i {
            color: #000000;
        }

        .sidebar-footer-logout {
            padding: 2rem 1.2rem;
        }

        .btn-action-logout {
            color: #FF3B30 !important;
            font-weight: 700;
            font-size: 1.2rem;
            letter-spacing: 0.5px;
            border: none;
            background: transparent;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            cursor: pointer;
            transition: transform 0.2s ease;
        }

        .btn-action-logout:hover {
            transform: scale(1.03);
        }

        /* AREA KONTEN */
        .right-layout-content {
            display: flex;
            flex-direction: column;
            flex-grow: 1;
            background-color: #E2E4DC;
        }

        .page-content-wrapper {
            flex-grow: 1;
            padding: 2.5rem;
        }

        .main-app-footer {
            background-color: #FFFFFF;
            border-top: 2px solid #BCBEB6;
            padding: 1rem 2.5rem;
            color: #4A5568;
            font-size: 0.9rem;
            font-weight: 500;
        }
    </style>
</head>
<body>

    <nav class="top-navbar">
        <div class="navbar-left">
            <img src="{{ asset('images/GAS_LPG-removebg-preview.png') }}" alt="LPG Logo" class="brand-logo-img">
            <span class="navbar-page-title">
                @if(request()->is('agen/master-lpg')) Panel Agen - Master LPG
                @elseif(request()->is('datalpg')) Data LPG 
                @elseif(request()->is('riwayat')) Riwayat Transaksi 
                @else Transaksi Penjualan 
                @endif
            </span>
        </div>

        <div class="navbar-right-user">
            <i class="fa-solid fa-circle-user"></i>
            <span>{{ Auth::check() ? (Auth::user()->name ?? Auth::user()->username) : 'Guest' }}</span>
        </div>
    </nav>

    <div class="main-layout-container">
        
        <aside class="main-sidebar">
            <div class="sidebar-links-wrapper">
                @if(Auth::check() && Auth::user()->role === 'agen')
                    <a href="{{ route('dashboard') }}" class="sidebar-item-nav {{ request()->is('dashboard') ? 'active' : '' }}">
                        <i class="fas fa-chart-pie"></i>
                        <span>Dashboard</span>
                    </a>
                    <a href="{{ route('agen.users.index') }}" class="sidebar-item-nav {{ request()->is('agen/users*') ? 'active' : '' }}">
                        <i class="fas fa-users-gear"></i>
                        <span>Kelola<br>Akun</span>
                    </a>
                    <a href="{{ route('agen.pangkalan.index') }}" class="sidebar-item-nav {{ request()->is('agen/pangkalan') ? 'active' : '' }}">
                        <i class="fas fa-store"></i>
                        <span>Data<br>Pangkalan</span>
                    </a>
                    <a href="{{ route('agen.mst_data_lpg') }}" class="sidebar-item-nav {{ request()->is('agen/master-lpg') ? 'active' : '' }}">
                        <i class="fas fa-boxes-stacked"></i>
                        <span>Master Stok<br>LPG</span>
                    </a>
                   <a href="{{ route('agen.nik.index') }}" class="sidebar-item-nav {{ request()->is('agen/master-nik*') ? 'active' : '' }}">
                        <i class="fas fa-id-card"></i>
                        <span>Master<br>NIK</span>
                    </a>

                    <a href="{{ route('agen.riwayat') }}" class="sidebar-item-nav {{ request()->is('agen/riwayat') ? 'active' : '' }}">
                        <i class="fas fa-history"></i>
                        <span>Riwayat<br>Transaksi</span>
                    </a>
                    <a href="{{ route('agen.riwayat_pasokan') }}" class="sidebar-item-nav {{ request()->is('agen/riwayat-pasokan') ? 'active' : '' }}">
                        <i class="fas fa-history"></i>
                        <span>Riwayat<br>Pasokan    </span>
                    </a>
                @else
                    <a href="{{ route('pangkalan.dashboard') }}" class="sidebar-item-nav {{ request()->is('pangkalan/dashboard') ? 'active' : '' }}">
                        <i class="fas fa-chart-pie"></i>
                        <span>Dashboard</span>
                    </a>
                    <a href="{{ url('/transaksi') }}" class="sidebar-item-nav {{ request()->is('transaksi') || request()->is('/') ? 'active' : '' }}">
                        <i class="fas fa-shopping-cart"></i>
                        <span>Transaksi<br>Penjualan</span>
                    </a>
                    <a href="{{ url('/datalpg') }}" class="sidebar-item-nav {{ request()->is('datalpg') ? 'active' : '' }}">
                        <i class="fas fa-table"></i>
                        <span>Data LPG</span>
                    </a>
                    <a href="{{ url('/riwayat') }}" class="sidebar-item-nav {{ request()->is('riwayat') ? 'active' : '' }}">
                        <i class="fas fa-history"></i>
                        <span>Riwayat<br>Transaksi</span>
                    </a>
                @endif
            </div>

            <div class="sidebar-footer-logout">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn-action-logout">
                        <i class="fa-solid fa-right-from-bracket"></i> LOGOUT
                    </button>
                </form>
            </div>
        </aside>

        <div class="right-layout-content">
            <main class="page-content-wrapper">
                @yield('content')
            </main>

            <footer class="main-app-footer d-flex justify-content-between align-items-center">
                <div>
                    <strong>Monitoring Subsidi LPG 3Kg</strong> &copy; {{ date('Y') }}. All Rights Reserved.
                </div>
                <div class="d-flex align-items-center gap-3 text-secondary small">
                    <span><i class="fa-solid fa-shield-halved text-success me-1"></i> Sistem Terbimbing</span>
                    <span>v1.2.0</span>
                </div>
            </footer>
        </div>

    </div>

    <script src="https://code.highcharts.com/highcharts.js"></script>
    <script src="https://code.highcharts.com/modules/exporting.js"></script>
    <script src="https://code.highcharts.com/modules/export-data.js"></script>
    <script src="https://code.highcharts.com/modules/accessibility.js"></script>

@stack('scripts')

    @stack('scripts')
</body>
</html>
@push('scripts')
    @vite('resources/js/app-alpine.js')
@endpush