@extends('layouts.app')

@section('title', 'Kelola Menu - E-Waroeng Admin')

@section('content')
    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
        <style>
            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }

            body {
                background: #f5f5f5;
            }

            .dashboard-wrapper {
                display: flex;
                height: 100vh;
            }

            .sidebar {
                width: 260px;
                background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%);
                color: white;
                padding: 20px;
                overflow-y: auto;
                box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
            }

            .sidebar-logo {
                font-size: 20px;
                font-weight: 700;
                margin-bottom: 30px;
                padding-bottom: 20px;
                border-bottom: 1px solid rgba(255, 255, 255, 0.2);
            }

            .sidebar-menu {
                list-style: none;
            }

            .sidebar-menu li {
                margin-bottom: 10px;
            }

            .sidebar-menu a {
                display: flex;
                align-items: center;
                padding: 12px 15px;
                color: rgba(255, 255, 255, 0.8);
                text-decoration: none;
                border-radius: 6px;
                transition: all 0.3s ease;
                font-size: 14px;
            }

            .sidebar-menu a:hover,
            .sidebar-menu a.active {
                background: rgba(255, 255, 255, 0.2);
                color: white;
            }

            .sidebar-menu .icon {
                margin-right: 12px;
                font-size: 16px;
            }

            .main-content {
                flex: 1;
                overflow-y: auto;
                padding: 30px;
            }

            .content-header {
                display: flex;
                justify-content: space-between;
                align-items: center;
                margin-bottom: 30px;
            }

            .content-header h1 {
                font-size: 28px;
                color: #1e3a8a;
            }

            .stats-grid {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
                gap: 15px;
                margin-bottom: 30px;
            }

            .stat-card {
                background: white;
                padding: 20px;
                border-radius: 8px;
                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
                border-left: 4px solid #12B710;
                transition: transform 0.3s ease;
            }

            .stat-card:hover {
                transform: translateY(-5px);
            }

            .stat-number {
                font-size: 32px;
                font-weight: 700;
                color: #12B710;
                margin: 10px 0;
            }

            .stat-label {
                font-size: 14px;
                color: #999;
            }

            .section-header {
                display: flex;
                justify-content: space-between;
                align-items: center;
                margin-bottom: 20px;
            }

            .section-header h2 {
                font-size: 18px;
                color: #333;
            }

            .btn-new {
                background: #12B710;
                color: white;
                padding: 10px 20px;
                border: none;
                border-radius: 6px;
                cursor: pointer;
                text-decoration: none;
                font-weight: 600;
                display: inline-block;
                transition: background 0.3s ease;
            }

            .btn-new:hover {
                background: #0d8a08;
            }

            .menu-table {
                width: 100%;
                border-collapse: collapse;
                background: white;
                border-radius: 8px;
                overflow: hidden;
                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            }

            .menu-table thead {
                background: #f8f9fa;
                border-bottom: 2px solid #e0e0e0;
            }

            .menu-table th {
                padding: 15px;
                text-align: left;
                font-weight: 600;
                color: #333;
                font-size: 14px;
            }

            .menu-table td {
                padding: 15px;
                border-bottom: 1px solid #e0e0e0;
            }

            .menu-table tbody tr:hover {
                background: #f5f5f5;
            }

            .menu-image {
                width: 60px;
                height: 60px;
                object-fit: cover;
                border-radius: 6px;
            }

            .menu-name {
                font-weight: 600;
                color: #333;
            }

            .menu-category {
                display: inline-block;
                padding: 4px 12px;
                background: #e3f2fd;
                color: #1976d2;
                border-radius: 20px;
                font-size: 12px;
                font-weight: 600;
            }

            .status-badge {
                display: inline-block;
                padding: 4px 12px;
                border-radius: 20px;
                font-size: 12px;
                font-weight: 600;
            }

            .status-active {
                background: #e8f5e9;
                color: #2e7d32;
            }

            .status-inactive {
                background: #ffebee;
                color: #c62828;
            }

            .action-buttons {
                display: flex;
                gap: 8px;
                flex-wrap: wrap;
            }

            .btn-small {
                padding: 6px 12px;
                border: none;
                border-radius: 4px;
                cursor: pointer;
                font-size: 12px;
                font-weight: 600;
                text-decoration: none;
                display: inline-block;
                transition: all 0.3s ease;
            }

            .btn-edit {
                background: #2196F3;
                color: white;
            }

            .btn-edit:hover {
                background: #1976D2;
            }

            .btn-delete {
                background: #f44336;
                color: white;
            }

            .btn-delete:hover {
                background: #d32f2f;
            }

            .btn-toggle {
                background: #FF9800;
                color: white;
            }

            .btn-toggle:hover {
                background: #F57C00;
            }

            .btn-featured {
                background: #FFC107;
                color: #333;
            }

            .btn-featured:hover {
                background: #FFA000;
            }

            .alert {
                padding: 15px;
                border-radius: 6px;
                margin-bottom: 20px;
                font-size: 14px;
            }

            .alert-success {
                background: #c8e6c9;
                color: #2e7d32;
                border: 1px solid #81c784;
            }

            .alert-error {
                background: #ffcdd2;
                color: #c62828;
                border: 1px solid #ef5350;
            }

            .pagination {
                display: flex;
                justify-content: center;
                gap: 10px;
                margin-top: 20px;
            }

            .no-menu {
                text-align: center;
                padding: 40px;
                color: #999;
            }

            @media (max-width: 768px) {
                .dashboard-wrapper {
                    flex-direction: column;
                }

                .sidebar {
                    width: 100%;
                    padding: 15px;
                }

                .main-content {
                    padding: 20px;
                }

                .content-header h1 {
                    font-size: 20px;
                }

                .action-buttons {
                    gap: 5px;
                }

                .btn-small {
                    padding: 5px 8px;
                    font-size: 11px;
                }
            }
        </style>
    @endpush

    <div class="dashboard-wrapper">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="sidebar-logo">
                🍔 E-Waroeng Admin
            </div>

            <ul class="sidebar-menu">
                <li>
                    <a href="{{ route('dashboard') }}" class="sidebar-link">
                        <span class="icon">📊</span>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.menu.index') }}" class="sidebar-link active">
                        <span class="icon">🍽️</span>
                        <span>Kelola Menu</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('orders.index') }}" class="sidebar-link">
                        <span class="icon">📦</span>
                        <span>Pesanan</span>
                    </a>
                </li>
                <li style="margin-top: 30px; border-top: 1px solid rgba(255, 255, 255, 0.2); padding-top: 20px;">
                    <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                        @csrf
                        <button type="submit" class="sidebar-link"
                            style="width: 100%; text-align: left; background: none; border: none; padding: 12px 15px; cursor: pointer;">
                            <span class="icon">🚪</span>
                            <span>Logout</span>
                        </button>
                    </form>
                </li>
            </ul>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <!-- Header -->
            <div class="content-header">
                <h1>🍽️ Kelola Menu Makanan</h1>
            </div>

            <!-- Success/Error Messages -->
            @if ($errors->any())
                <div class="alert alert-error">
                    <strong>Error:</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Stats -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-label">📊 Total Menu</div>
                    <div class="stat-number">{{ $stats['total'] }}</div>
                </div>
                <div class="stat-card">
                    <div class="stat-label">✅ Menu Aktif</div>
                    <div class="stat-number">{{ $stats['active'] }}</div>
                </div>
                <div class="stat-card">
                    <div class="stat-label">⭐ Menu Featured</div>
                    <div class="stat-number">{{ $stats['featured'] }}</div>
                </div>
            </div>

            <!-- Section Header with Button -->
            <div class="section-header">
                <h2>Daftar Menu ({{ $menus->total() }})</h2>
                <a href="{{ route('admin.menu.create') }}" class="btn-new">+ Tambah Menu Baru</a>
            </div>

            <!-- Menu Table -->
            @if ($menus->count() > 0)
                <table class="menu-table">
                    <thead>
                        <tr>
                            <th>Foto</th>
                            <th>Nama Makanan</th>
                            <th>Harga</th>
                            <th>Kategori</th>
                            <th>Status</th>
                            <th>Featured</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($menus as $menu)
                            <tr>
                                <td>
                                    <img src="{{ $menu->image_url }}" alt="{{ $menu->name }}" class="menu-image">
                                </td>
                                <td>
                                    <div class="menu-name">{{ $menu->name }}</div>
                                    <small style="color: #999;">{{ Str::limit($menu->description, 50) }}</small>
                                </td>
                                <td>
                                    <strong>{{ $menu->formatted_price }}</strong>
                                </td>
                                <td>
                                    <span class="menu-category">{{ ucfirst($menu->category) }}</span>
                                </td>
                                <td>
                                    <span
                                        class="status-badge {{ $menu->is_active ? 'status-active' : 'status-inactive' }}">
                                        {{ $menu->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td>
                                    @if ($menu->is_featured)
                                        <span style="color: #FFC107;">⭐ Featured</span>
                                    @else
                                        <span style="color: #ccc;">☆ Biasa</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="{{ route('admin.menu.edit', $menu) }}" class="btn-small btn-edit">
                                            Edit
                                        </a>
                                        <form action="{{ route('admin.menu.toggle-featured', $menu) }}" method="POST"
                                            style="display: inline;">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn-small btn-featured"
                                                title="{{ $menu->is_featured ? 'Hapus Featured' : 'Jadikan Featured' }}">
                                                {{ $menu->is_featured ? 'Hapus' : 'Featured' }}
                                            </button>
                                        </form>
                                        <form action="{{ route('admin.menu.toggle-active', $menu) }}" method="POST"
                                            style="display: inline;">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                class="btn-small btn-toggle">{{ $menu->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                                        </form>
                                        <form action="{{ route('admin.menu.destroy', $menu) }}" method="POST"
                                            style="display: inline;"
                                            onsubmit="return confirm('Yakin hapus menu ini? Ini tidak bisa dikembalikan.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-small btn-delete">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="pagination">
                    {{ $menus->links() }}
                </div>
            @else
                <div class="no-menu">
                    <h3>Belum ada menu</h3>
                    <p>Mulai dengan menambahkan menu makanan baru.</p>
                    <a href="{{ route('admin.menu.create') }}" class="btn-new" style="margin-top: 15px;">
                        + Tambah Menu
                    </a>
                </div>
            @endif
        </div>
    </div>
@endsection
