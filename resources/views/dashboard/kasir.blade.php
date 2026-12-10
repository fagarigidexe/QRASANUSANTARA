@extends('layouts.app')

@section('title', 'Dashboard Kasir - E-Waroeng')

@section('content')
    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    @endpush

    <div class="dashboard-wrapper">
        <aside class="dashboard-sidebar">
            <div class="sidebar-avatar-wrap">
                <img class="sidebar-avatar"
                    src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name ?? 'User') }}&background=065f46&color=fff&size=160"
                    alt="{{ Auth::user()->name ?? 'User' }}">
                <div class="sidebar-user">
                    <div class="sidebar-user-name">{{ Auth::user()->name ?? 'Kasir' }}</div>
                    <div class="sidebar-user-email">{{ Auth::user()->email ?? '' }}</div>
                </div>
            </div>

            <div class="sidebar-brand">Kasir E-Waroeng</div>
            <p class="sidebar-desc">Panel kasir — kelola stok, terima pesanan, dan cetak karcis pembayaran.</p>

            <ul class="sidebar-menu">
                <li>
                    <a href="{{ route('dashboard') }}" class="active">
                        <span class="icon">🏠</span>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('orders.index') }}">
                        <span class="icon">🧾</span>
                        <span>Pesanan</span>
                    </a>
                </li>
            </ul>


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
                    <h1 class="panel-title">Dashboard Kasir</h1>
                    <p class="panel-subtitle">Kelola stok menu, terima pesanan pelanggan, dan cetak karcis pembayaran di
                        sini.</p>
                </div>
            </div>

            <div class="notification-card"
                style="margin-bottom:20px; padding:18px; border-radius:18px; background:#f4fff4; border:1px solid #d4f5d4;">
                <h3 style="margin:0 0 10px 0; font-size:16px; color:#0f5132;">Notifikasi Pesanan Masuk</h3>
                @if ($orders->isEmpty())
                    <p style="margin:0; color:#264d23;">Tidak ada pesanan baru saat ini.</p>
                @else
                    <ul style="margin:0; padding-left:20px; color:#264d23;">
                        @foreach ($orders as $order)
                            <li style="margin-bottom:8px;">{{ $order->items_description ?? 'Pesanan tidak tersedia' }}
                                @if ($order->table_number)
                                    (Meja {{ $order->table_number }})
                                @endif
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>

            <div class="stats-grid">
                <div class="stat-card">
                    <h3>Total Pesanan</h3>
                    <p class="stat-number">{{ \App\Models\Order::count() }}</p>
                    <p class="stat-caption">Pesanan tersimpan</p>
                </div>
                <div class="stat-card">
                    <h3>Pending</h3>
                    <p class="stat-number">{{ \App\Models\Order::where('status', 'pending')->count() }}</p>
                </div>
                <div class="stat-card">
                    <h3>Completed</h3>
                    <p class="stat-number">{{ \App\Models\Order::where('status', 'completed')->count() }}</p>
                </div>
                <div class="stat-card">
                    <h3>Total Menu</h3>
                    <p class="stat-number">{{ \App\Models\Menu::count() }}</p>
                </div>
            </div>

            <div class="section">
                <h2 class="section-title">Stok Menu</h2>
                <div class="card-list">
                    @foreach ($menus as $menu)
                        <div class="list-item">
                            <div class="item-info">
                                <p class="item-name">{{ $menu->name }}</p>
                                <p class="item-subtitle">{{ $menu->description ?? '-' }}</p>
                            </div>

                            <div class="stock-form">
                                <form method="POST" action="{{ route('kasir.menu.updateStock', $menu) }}">
                                    @csrf
                                    <input class="stock-input" type="number" name="stock"
                                        value="{{ $menu->stock ?? 0 }}" min="0">
                                    <button class="btn btn-primary btn-small" type="submit">Simpan</button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="section">
                <h2 class="section-title">Pesanan Masuk</h2>
                <div class="card-list">
                    @forelse($orders as $order)
                        <div class="order-item">
                            <div class="order-header">
                                <div>
                                    <div class="order-id">{{ $order->order_number }}</div>
                                    <div class="order-time">{{ $order->created_at->format('d M Y H:i') }}</div>
                                </div>
                                <div>
                                    <span class="payment-method">{{ $order->payment_method_label }}</span>
                                </div>
                            </div>

                            <div class="order-items">
                                <p>Meja: {{ $order->table_number ? 'Meja ' . $order->table_number : '-' }}</p>
                                <p>Pesanan: {{ $order->items_description ?? '—' }}</p>
                                <p>Total: Rp {{ number_format($order->total_amount, 0, ',', '.') }}</p>
                            </div>

                            <div class="order-actions">
                                <form method="POST" action="{{ route('kasir.orders.accept', $order) }}">
                                    @csrf
                                    <button class="btn btn-success btn-small" type="submit">Terima</button>
                                </form>

                                <a href="{{ route('orders.show', $order) }}" class="btn btn-secondary btn-small">Detail</a>
                            </div>
                        </div>
                    @empty
                        <p>Tidak ada pesanan pending.</p>
                    @endforelse
                </div>
            </div>

            <div class="section">
                <h2 class="section-title">Karcis Pembayaran</h2>
                <p>Gunakan halaman detail pesanan untuk mencetak karcis pembayaran. Klik "Detail" pada pesanan lalu gunakan
                    fungsi cetak browser (Ctrl+P).</p>
            </div>
        </main>
    </div>
@endsection
