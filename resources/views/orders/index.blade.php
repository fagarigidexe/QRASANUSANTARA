@extends('layouts.app')

@section('title', 'Kelola Pesanan - E-Waroeng')

@section('content')
    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
        <style>
            .orders-container {
                padding: 20px;
            }

            .orders-header {
                display: flex;
                justify-content: space-between;
                align-items: center;
                margin-bottom: 30px;
            }

            .orders-table {
                width: 100%;
                border-collapse: collapse;
                background: white;
                border-radius: 8px;
                overflow: hidden;
                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            }

            .orders-table thead {
                background: #f8f9fa;
                border-bottom: 2px solid #e0e0e0;
            }

            .orders-table th {
                padding: 15px;
                text-align: left;
                font-weight: 600;
                color: #333;
                font-size: 14px;
            }

            .orders-table td {
                padding: 15px;
                border-bottom: 1px solid #e0e0e0;
            }

            .orders-table tbody tr:hover {
                background: #f5f5f5;
            }

            .order-number {
                font-weight: 600;
                color: #12B710;
            }

            .payment-badge {
                display: inline-block;
                padding: 5px 12px;
                border-radius: 20px;
                font-size: 12px;
                font-weight: 600;
            }

            .payment-badge.qris {
                background: #e8f5e9;
                color: #2e7d32;
            }

            .payment-badge.cash {
                background: #fff3e0;
                color: #e65100;
            }

            .status-badge {
                display: inline-block;
                padding: 5px 12px;
                border-radius: 20px;
                font-size: 12px;
                font-weight: 600;
            }

            .status-badge.pending {
                background: #fff3e0;
                color: #e65100;
            }

            .status-badge.completed {
                background: #e8f5e9;
                color: #2e7d32;
            }

            .status-badge.cancelled {
                background: #ffebee;
                color: #c62828;
            }

            .action-buttons {
                display: flex;
                gap: 8px;
            }

            .btn-small {
                padding: 6px 12px;
                border: none;
                border-radius: 4px;
                cursor: pointer;
                font-size: 12px;
                font-weight: 600;
            }

            .btn-view {
                background: #12B710;
                color: white;
            }

            .btn-view:hover {
                background: #0d8a08;
            }

            .btn-complete {
                background: #4CAF50;
                color: white;
            }

            .btn-complete:hover {
                background: #3a8d3a;
            }

            .no-orders {
                text-align: center;
                padding: 40px;
                color: #999;
            }

            .pagination {
                display: flex;
                justify-content: center;
                gap: 10px;
                margin-top: 20px;
            }
        </style>
    @endpush

    <div class="dashboard-page">
        <div class="dashboard-header">
            <h1>📋 Kelola Pesanan</h1>
            <p class="role-badge">Manajemen Pesanan</p>
        </div>

        <form method="GET" action="{{ route('orders.index') }}"
            style="margin-bottom:24px; display:flex; gap:12px; flex-wrap:wrap; align-items:flex-end;">
            <div style="flex:1; min-width:220px;">
                <label for="date" style="display:block; margin-bottom:6px; font-weight:700; color:#334155;">Pilih
                    tanggal</label>
                <input type="date" id="date" name="date" value="{{ $selectedDate ?? '' }}"
                    style="width:100%; padding:10px 12px; border:1px solid #cbd5e1; border-radius:10px;" />
            </div>
            <button type="submit" class="btn btn-primary btn-small" style="padding:10px 18px;">Tampilkan</button>
            @if (!empty($selectedDate))
                <button type="button" onclick="window.print()" class="btn btn-secondary btn-small"
                    style="padding:10px 18px;">Cetak Hasil
                    {{ \Illuminate\Support\Carbon::parse($selectedDate)->format('d/m/Y') }}</button>
            @endif
        </form>

        @if (!empty($selectedDate))
            <div class="summary-panel" style="display:flex; flex-wrap:wrap; gap:16px; margin-bottom:24px;">
                <div
                    style="flex:1; min-width:220px; padding:18px; border-radius:16px; background:#eef8ff; border:1px solid #c8e6ff;">
                    <div
                        style="font-size:12px; font-weight:700; color:#2563eb; text-transform:uppercase; letter-spacing:.08em;">
                        Ringkasan {{ \Illuminate\Support\Carbon::parse($selectedDate)->format('d/m/Y') }}</div>
                    <div style="font-size:32px; font-weight:700; color:#0f3d91; margin:12px 0 4px;">{{ $dateCount }}
                    </div>
                    <div style="color:#475569;">Pesanan pelanggan</div>
                    <div style="margin-top:10px; font-size:16px; font-weight:700; color:#0f3d91;">Rp
                        {{ number_format($dateRevenue ?? 0, 0, ',', '.') }}</div>
                </div>
            </div>
        @else
            <div style="margin-bottom:24px; color:#475569; font-size:15px;">
                Pilih tanggal terlebih dahulu untuk melihat ringkasan pesanan harian.
            </div>
        @endif

        <div class="orders-container">
            @if ($orders->count() > 0)
                <div class="orders-header">
                    <h2>Daftar Pesanan (Total: {{ $orders->total() }})</h2>
                </div>

                <table class="orders-table">
                    <thead>
                        <tr>
                            <th>No. Pesanan</th>
                            <th>Meja</th>
                            <th>Jumlah</th>
                            <th>Metode Pembayaran</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($orders as $order)
                            <tr>
                                <td class="order-number">{{ $order->order_number }}</td>
                                <td>{{ $order->table_number ? 'Meja ' . $order->table_number : '-' }}</td>
                                <td>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                                <td>
                                    <span class="payment-badge {{ $order->payment_method }}">
                                        {{ $order->payment_method === 'qris' ? '💳 QRIS' : '💵 Tunai' }}
                                    </span>
                                </td>
                                <td>
                                    <span class="status-badge {{ $order->status }}">
                                        {{ $order->status_label }}
                                    </span>
                                </td>
                                <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="{{ route('orders.show', $order) }}" class="btn-small btn-view">Lihat</a>
                                        @if ($order->status === 'pending')
                                            <button class="btn-small btn-complete"
                                                onclick="completeOrder({{ $order->id }})">Bayar</button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="pagination">
                    {{ $orders->links() }}
                </div>
            @else
                <div class="no-orders">
                    <h3>Tidak ada pesanan</h3>
                    <p>Belum ada pesanan yang tercatat di sistem.</p>
                </div>
            @endif
        </div>
    </div>

    <script>
        function completeOrder(orderId) {
            if (confirm('Yakin ingin menyelesaikan pembayaran pesanan ini?')) {
                fetch(`/api/orders/${orderId}/complete-payment`, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'Content-Type': 'application/json',
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            alert(data.message);
                            if (data.receipt_url) {
                                window.open(data.receipt_url, '_blank');
                            }
                            location.reload();
                        } else {
                            alert('Error: ' + data.message);
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Terjadi kesalahan');
                    });
            }
        }
    </script>
@endsection
