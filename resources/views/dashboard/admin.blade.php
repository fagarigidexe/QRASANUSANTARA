@extends('layouts.app')

@section('title', 'Dashboard Admin - E-Waroeng')

@section('content')
    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
        <style>
            .dashboard-wrapper {
                display: flex;
                gap: 24px;
                min-height: 100vh;
                padding: 24px 0;
            }

            .dashboard-sidebar {
                width: 260px;
                background: linear-gradient(135deg, #065f46 0%, #10b981 100%);
                color: #f3e8ff;
                border-radius: 24px;
                padding: 28px 20px;
                position: sticky;
                top: 20px;
                align-self: start;
                box-shadow: 0 24px 60px rgba(6, 95, 70, 0.16);
                display: flex;
                flex-direction: column;
            }

            .sidebar-brand {
                font-size: 22px;
                font-weight: 700;
                margin-bottom: 12px;
            }

            .sidebar-desc {
                font-size: 14px;
                line-height: 1.6;
                color: rgba(243, 232, 255, 0.9);
                margin-bottom: 28px;
            }

            .sidebar-avatar-wrap {
                display: flex;
                gap: 12px;
                align-items: center;
                margin-bottom: 18px;
            }

            .sidebar-avatar {
                width: 72px;
                height: 72px;
                border-radius: 999px;
                object-fit: cover;
                border: 3px solid rgba(255, 255, 255, 0.12);
                box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
            }

            .sidebar-user {
                display: flex;
                flex-direction: column;
                gap: 2px;
            }

            .sidebar-user-name {
                font-weight: 800;
                color: #fff;
                font-size: 16px;
            }

            .sidebar-user-email {
                font-size: 12px;
                color: rgba(255, 255, 255, 0.8);
            }

            .sidebar-menu {
                list-style: none;
                padding: 0;
                margin: 0;
                display: grid;
                gap: 10px;
                flex: 1 1 auto;
            }

            .sidebar-menu a {
                display: flex;
                align-items: center;
                gap: 12px;
                padding: 14px 16px;
                color: #cbd5e1;
                text-decoration: none;
                border-radius: 16px;
                transition: background 0.25s ease, transform 0.25s ease;
                font-weight: 600;
            }

            .sidebar-menu a:hover,
            .sidebar-menu a.active {
                background: rgba(255, 255, 255, 0.08);
                color: #fff;
                transform: translateX(6px);
                box-shadow: 0 8px 24px rgba(109, 40, 217, 0.12);
            }

            .sidebar-menu .icon {
                font-size: 18px;
            }

            .main-panel {
                flex: 1;
                display: flex;
                flex-direction: column;
                gap: 24px;
            }

            .panel-header {
                display: flex;
                justify-content: space-between;
                align-items: flex-start;
                gap: 20px;
            }

            .panel-title {
                font-size: 34px;
                font-weight: 800;
                color: #064e3b;
                margin-bottom: 8px;
            }

            .panel-subtitle {
                color: #475569;
                line-height: 1.8;
                max-width: 720px;
            }

            .btn-new {
                background: linear-gradient(90deg, #10b981 0%, #34d399 100%);
                color: white;
                border-radius: 14px;
                padding: 12px 20px;
                font-weight: 700;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                text-decoration: none;
                box-shadow: 0 10px 30px rgba(16, 185, 129, 0.18);
                transition: transform 0.2s ease, box-shadow 0.2s ease;
            }

            .btn-new:hover {
                transform: translateY(-3px);
                box-shadow: 0 18px 40px rgba(16, 185, 129, 0.2);
            }

            .stats-grid {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
                gap: 20px;
            }

            .stat-card {
                background: linear-gradient(180deg, rgba(255, 255, 255, 0.96) 0%, rgba(255, 255, 255, 0.92) 100%);
                border-radius: 18px;
                border: 1px solid rgba(16, 185, 129, 0.08);
                padding: 22px;
                box-shadow: 0 14px 40px rgba(45, 12, 61, 0.06);
            }

            .stat-card h3 {
                font-size: 14px;
                font-weight: 700;
                color: #64748b;
                margin-bottom: 12px;
                text-transform: uppercase;
                letter-spacing: 0.06em;
            }

            .stat-number {
                font-size: 34px;
                font-weight: 800;
                color: #065f46;
            }

            .stat-caption {
                margin-top: 12px;
                color: #94a3b8;
                font-size: 13px;
            }

            .section {
                background: white;
                border-radius: 24px;
                padding: 28px;
                border: 1px solid #e2e8f0;
                box-shadow: 0 18px 50px rgba(15, 23, 42, 0.05);
            }

            .section-title {
                font-size: 20px;
                font-weight: 700;
                margin-bottom: 20px;
                color: #0f172a;
            }

            .card-list {
                display: grid;
                gap: 16px;
            }

            .list-item {
                display: flex;
                justify-content: space-between;
                align-items: center;
                padding: 18px 20px;
                border: 1px solid #e2e8f0;
                border-radius: 18px;
                transition: background 0.25s ease;
            }

            .list-item:hover {
                background: #f8fafc;
            }

            .item-info {
                display: flex;
                flex-direction: column;
                gap: 4px;
            }

            .item-name {
                font-weight: 700;
                color: #0f172a;
                margin-bottom: 4px;
            }

            .item-subtitle {
                font-size: 14px;
                color: #64748b;
            }

            .item-price,
            .badge {
                font-weight: 700;
            }

            .item-price {
                color: #2563eb;
            }

            .badge-success {
                background: rgba(124, 58, 237, 0.12);
                color: #6d28d9;
                padding: 8px 14px;
                border-radius: 999px;
                font-size: 13px;
            }

            .badge-warning {
                background: #fef3c7;
                color: #92400e;
                padding: 8px 14px;
                border-radius: 999px;
                font-size: 13px;
            }

            .shortcuts {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
                gap: 16px;
            }

            .shortcut-btn {
                display: flex;
                flex-direction: column;
                gap: 14px;
                padding: 20px;
                border-radius: 20px;
                background: #f8fafc;
                text-decoration: none;
                color: #0f172a;
                border: 1px solid #e2e8f0;
                transition: transform 0.25s ease, box-shadow 0.25s ease;
            }

            .shortcut-btn:hover {
                transform: translateY(-2px);
                box-shadow: 0 15px 35px rgba(15, 23, 42, 0.08);
            }

            .shortcut-btn .icon {
                font-size: 26px;
            }

            .shortcut-btn p {
                font-weight: 700;
            }

            .table {
                width: 100%;
                border-collapse: collapse;
                min-width: 640px;
            }

            .table th,
            .table td {
                padding: 16px 18px;
                border-bottom: 1px solid #e2e8f0;
            }

            .table th {
                background: #f8fafc;
                color: #475569;
                font-weight: 700;
            }

            .table tbody tr:hover {
                background: #f8fafc;
            }

            .btn-primary {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                padding: 14px 20px;
                border-radius: 16px;
                background: #2563eb;
                color: white;
                text-decoration: none;
                font-weight: 700;
                transition: background 0.25s ease;
            }

            .btn-primary:hover {
                background: #1d4ed8;
            }

            @media (max-width: 1080px) {
                .dashboard-wrapper {
                    flex-direction: column;
                }

                .dashboard-sidebar {
                    position: relative;
                    top: 0;
                    width: 100%;
                    border-radius: 24px;
                    padding: 22px;
                }

                .main-panel {
                    padding: 0;
                }
            }

            @media (max-width: 720px) {
                .panel-header {
                    flex-direction: column;
                    align-items: stretch;
                }

                .panel-title {
                    font-size: 28px;
                }

                .sidebar-menu a {
                    font-size: 14px;
                }
            }
        </style>
    @endpush

    <div class="dashboard-wrapper">
        <aside class="dashboard-sidebar">
            <div class="sidebar-avatar-wrap">
                <img class="sidebar-avatar"
                    src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name ?? 'User') }}&background=065f46&color=fff&size=160"
                    alt="{{ Auth::user()->name ?? 'User' }}">
                <div class="sidebar-user">
                    <div class="sidebar-user-name">{{ Auth::user()->name ?? 'Admin' }}</div>
                    <div class="sidebar-user-email">{{ Auth::user()->email ?? '' }}</div>
                </div>
            </div>
            <div class="sidebar-brand">E-Waroeng Admin</div>
            <p class="sidebar-desc">Tampilan dashboard modern dengan akses cepat ke kelola menu dan pesanan.</p>

            <ul class="sidebar-menu">
                <li>
                    <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <span class="icon">🏠</span>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.menu.index') }}"
                        class="{{ request()->routeIs('admin.menu.*') ? 'active' : '' }}">
                        <span class="icon">🍽️</span>
                        <span>Kelola Menu</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('orders.index') }}" class="{{ request()->routeIs('orders.*') ? 'active' : '' }}">
                        <span class="icon">🧾</span>
                        <span>Pesanan</span>
                    </a>
                </li>
            </ul>

            <div class="sidebar-shortcuts">
                <a href="/menu-management" class="sidebar-shortcut">
                    <div class="sc-icon">🍔</div>
                    <div class="sc-label">Kelola Menu</div>
                </a>

            </div>

            <div class="sidebar-logout-wrap">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="sidebar-logout">
                        <span class="icon">↩️</span>
                        <span>Log Out</span>
                    </button>
                </form>
            </div>
        </aside>

        <main class="main-panel">
            <div class="panel-header">
                <div>
                    <a href="{{ route('beranda') }}" class="btn btn-secondary btn-small"
                        style="margin-bottom:12px; display:inline-flex; align-items:center; gap:8px;">
                        ← Kembali ke Menu
                    </a>
                    <h1 class="panel-title">Dashboard Admin</h1>
                    <p class="panel-subtitle">Hallo</p>
                </div>
                <a href="{{ route('admin.menu.index') }}" class="btn-new">Kelola Menu</a>
            </div>

            <div class="stats-grid">
                <div class="stat-card">
                    <h3>Total Pesanan</h3>
                    <p class="stat-number">14</p>
                    <p class="stat-caption">Pesanan bulan ini</p>
                </div>

                <div class="stat-card">
                    <h3>Jumlah Kasir</h3>
                    <p class="stat-number">1</p>
                    <p class="stat-caption">Staf terdaftar</p>
                </div>
                <div class="stat-card">
                    <h3>Total Menu</h3>
                    <p class="stat-number">12</p>
                    <p class="stat-caption">Item tersedia</p>
                </div>
            </div>



            <div class="section">
                <h2 class="section-title">🍽️ Menu Populer</h2>
                <div class="card-list">
                    <div class="list-item">
                        <div class="item-info">
                            <p class="item-name">Nasi Goreng Spesial</p>
                            <p class="item-subtitle">125 terjual</p>
                        </div>
                        <span class="item-price">Rp 25.000</span>
                    </div>
                    <div class="list-item">
                        <div class="item-info">
                            <p class="item-name">Mie Goreng Telur</p>
                            <p class="item-subtitle">98 terjual</p>
                        </div>
                        <span class="item-price">Rp 20.000</span>
                    </div>
                    <div class="list-item">
                        <div class="item-info">
                            <p class="item-name">Soto Ayam</p>
                            <p class="item-subtitle">87 terjual</p>
                        </div>
                        <span class="item-price">Rp 18.000</span>
                    </div>
                </div>
                <div style="margin-top: 20px;">
                    <a href="/menu-management" class="btn-primary">Kelola Menu →</a>
                </div>
            </div>

            <!-- Akses Cepat moved to sidebar -->
        </main>
    </div>
@endsection
