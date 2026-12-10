@extends('layouts.app')

@section('title', 'Detail Pesanan - E-Waroeng')

@section('content')
    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
        <style>
            .order-detail-container {
                max-width: 600px;
                margin: 30px auto;
                padding: 20px;
            }

            .order-card {
                background: white;
                border-radius: 12px;
                box-shadow: 0 2px 12px rgba(0, 0, 0, 0.1);
                padding: 30px;
                margin-bottom: 20px;
            }

            .order-header {
                display: flex;
                justify-content: space-between;
                align-items: center;
                border-bottom: 2px solid #e0e0e0;
                padding-bottom: 20px;
                margin-bottom: 20px;
            }

            .order-number {
                font-size: 24px;
                font-weight: 700;
                color: #12B710;
            }

            .order-info {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 20px;
                margin-bottom: 20px;
            }

            .info-item {
                padding: 15px;
                background: #f5f5f5;
                border-radius: 8px;
            }

            .info-label {
                font-size: 12px;
                font-weight: 600;
                color: #999;
                text-transform: uppercase;
                margin-bottom: 8px;
            }

            .info-value {
                font-size: 16px;
                font-weight: 600;
                color: #333;
            }

            .payment-info {
                display: flex;
                justify-content: space-between;
                align-items: center;
                padding: 20px;
                background: linear-gradient(135deg, #f5f5f5, #fafafa);
                border-radius: 8px;
                margin-bottom: 20px;
            }

            .payment-label {
                font-size: 14px;
                color: #666;
            }

            .payment-method {
                font-size: 18px;
                font-weight: 700;
            }

            .payment-badge {
                display: inline-block;
                padding: 8px 16px;
                border-radius: 20px;
                font-size: 13px;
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

            .amount-section {
                padding: 20px;
                background: #f5f5f5;
                border-radius: 8px;
                margin-bottom: 20px;
            }

            .amount-row {
                display: flex;
                justify-content: space-between;
                margin-bottom: 10px;
                font-size: 14px;
            }

            .amount-total {
                display: flex;
                justify-content: space-between;
                padding-top: 10px;
                border-top: 2px solid #ddd;
                font-size: 20px;
                font-weight: 700;
                color: #12B710;
            }

            .status-section {
                padding: 20px;
                background: linear-gradient(135deg, #e8f5e9, #f1f8f6);
                border-radius: 8px;
                margin-bottom: 20px;
                text-align: center;
            }

            .status-label {
                font-size: 12px;
                color: #666;
                margin-bottom: 8px;
            }

            .status-badge {
                display: inline-block;
                padding: 10px 20px;
                border-radius: 20px;
                font-size: 14px;
                font-weight: 600;
                color: white;
            }

            .status-badge.pending {
                background: #ff9800;
            }

            .status-badge.completed {
                background: #4CAF50;
            }

            .status-badge.cancelled {
                background: #f44336;
            }

            .notes {
                padding: 15px;
                background: #f5f5f5;
                border-radius: 8px;
                margin-bottom: 20px;
            }

            .notes-label {
                font-size: 12px;
                font-weight: 600;
                color: #999;
                margin-bottom: 8px;
            }

            .notes-text {
                font-size: 14px;
                color: #666;
                line-height: 1.6;
            }

            .action-buttons {
                display: flex;
                gap: 10px;
            }

            .btn-action {
                flex: 1;
                padding: 12px;
                border: none;
                border-radius: 6px;
                font-weight: 600;
                cursor: pointer;
                font-size: 14px;
            }

            .btn-complete {
                background: #4CAF50;
                color: white;
            }

            .btn-complete:hover {
                background: #3a8d3a;
            }

            .btn-cancel {
                background: #f44336;
                color: white;
            }

            .btn-cancel:hover {
                background: #d32f2f;
            }

            .btn-back {
                background: #e0e0e0;
                color: #333;
            }

            .btn-back:hover {
                background: #ccc;
            }
        </style>
    @endpush

    <div class="dashboard-page">
        <div class="dashboard-header">
            <h1>📋 Detail Pesanan</h1>
        </div>

        <div class="order-detail-container">
            <div class="order-card">
                <div class="order-header">
                    <div class="order-number">{{ $order->order_number }}</div>
                    <span class="status-badge {{ $order->status }}">
                        {{ $order->status_label }}
                    </span>
                </div>

                <div class="order-info">
                    <div class="info-item">
                        <div class="info-label">Tanggal Pesanan</div>
                        <div class="info-value">{{ $order->created_at->format('d/m/Y') }}</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Waktu Pesanan</div>
                        <div class="info-value">{{ $order->created_at->format('H:i') }} WIB</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Nomor Meja</div>
                        <div class="info-value">{{ $order->table_number ? 'Meja ' . $order->table_number : '-' }}</div>
                    </div>
                </div>

                <div class="payment-info">
                    <div>
                        <div class="payment-label">Metode Pembayaran</div>
                        <div class="payment-method">
                            <span class="payment-badge {{ $order->payment_method }}">
                                {{ $order->payment_method === 'qris' ? '💳 QRIS' : '💵 Tunai' }}
                            </span>
                        </div>
                    </div>
                </div>

                <div class="notes">
                    <div class="notes-label">Pesanan</div>
                    <div class="notes-text">{{ $order->items_description ?? 'Tidak ada detail pesanan' }}</div>
                </div>

                <div class="amount-section">
                    <div class="amount-row">
                        <span>Subtotal:</span>
                        <span>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                    </div>
                    <div class="amount-row">
                        <span>Pajak (10%):</span>
                        <span>Rp {{ number_format($order->total_amount * 0.1, 0, ',', '.') }}</span>
                    </div>
                    <div class="amount-total">
                        <span>Total:</span>
                        <span>Rp {{ number_format($order->total_amount * 1.1, 0, ',', '.') }}</span>
                    </div>
                </div>

                @if ($order->notes)
                    <div class="notes">
                        <div class="notes-label">Catatan</div>
                        <div class="notes-text">{{ $order->notes }}</div>
                    </div>
                @endif

                <div class="action-buttons">
                    <a href="{{ route('orders.index') }}" class="btn-action btn-back">← Kembali</a>
                    @if ($order->status === 'pending')
                        <button class="btn-action btn-complete" onclick="completeOrder({{ $order->id }})">
                            ✓ Bayar {{ $order->payment_method === 'qris' ? 'QRIS' : 'Tunai' }}
                        </button>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <script>
        function completeOrder(orderId) {
            const method = '{{ $order->payment_method }}';
            const methodLabel = method === 'qris' ? 'QRIS' : 'Tunai';

            if (confirm(`Konfirmasi pembayaran melalui ${methodLabel}?`)) {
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
                            location.href = '{{ route('orders.index') }}';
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
