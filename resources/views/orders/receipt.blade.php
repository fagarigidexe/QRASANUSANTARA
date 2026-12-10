@extends('layouts.app')

@section('title', 'Karcis Pesanan - E-Waroeng')

@section('content')
    <style>
        .receipt-page {
            max-width: 700px;
            margin: 30px auto;
            padding: 20px;
        }

        .receipt-card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 2px 16px rgba(0, 0, 0, 0.08);
            padding: 30px;
        }

        .receipt-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 30px;
        }

        .receipt-title {
            font-size: 28px;
            font-weight: 700;
            color: #0f3d91;
            margin-bottom: 8px;
        }

        .receipt-subtitle {
            font-size: 14px;
            color: #475569;
        }

        .receipt-meta {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
            margin-bottom: 24px;
        }

        .receipt-meta-item {
            background: #f7f9fc;
            border-radius: 12px;
            padding: 16px;
        }

        .receipt-meta-label {
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .08em;
            color: #64748b;
            margin-bottom: 6px;
        }

        .receipt-meta-value {
            font-size: 16px;
            font-weight: 700;
            color: #111827;
        }

        .receipt-items {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 28px;
        }

        .receipt-items th,
        .receipt-items td {
            padding: 14px 12px;
            border-bottom: 1px solid #e2e8f0;
            text-align: left;
        }

        .receipt-items th {
            font-size: 13px;
            color: #475569;
            font-weight: 700;
            text-transform: uppercase;
        }

        .receipt-total {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 18px 0;
            border-top: 2px solid #e2e8f0;
            font-size: 18px;
            font-weight: 700;
            color: #0f3d91;
        }

        .receipt-note {
            background: #f8fafc;
            border-radius: 12px;
            padding: 18px;
            color: #334155;
            line-height: 1.6;
            margin-top: 20px;
        }

        @media print {

            .receipt-header a,
            .print-button {
                display: none;
            }
        }
    </style>

    <div class="receipt-page">
        <div class="receipt-card">
            <div class="receipt-header">
                <div>
                    <div class="receipt-title">Karcis Pesanan</div>
                    <div class="receipt-subtitle">Order #{{ $order->order_number }}</div>
                </div>
                <div>
                    <a href="{{ route('orders.index') }}" class="btn btn-secondary btn-small">← Kembali</a>
                </div>
            </div>

            <div class="receipt-meta">
                <div class="receipt-meta-item">
                    <div class="receipt-meta-label">Tanggal</div>
                    <div class="receipt-meta-value">{{ $order->created_at->format('d/m/Y') }}</div>
                </div>
                <div class="receipt-meta-item">
                    <div class="receipt-meta-label">Waktu</div>
                    <div class="receipt-meta-value">{{ $order->created_at->format('H:i') }} WIB</div>
                </div>
                <div class="receipt-meta-item">
                    <div class="receipt-meta-label">Meja</div>
                    <div class="receipt-meta-value">{{ $order->table_number ? 'Meja ' . $order->table_number : '-' }}</div>
                </div>
                <div class="receipt-meta-item">
                    <div class="receipt-meta-label">Pembayaran</div>
                    <div class="receipt-meta-value">{{ $order->payment_method_label }}</div>
                </div>
            </div>

            <table class="receipt-items">
                <thead>
                    <tr>
                        <th>Menu</th>
                        <th>Jumlah</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>{{ $order->items_description ?? 'Tidak ada detail pesanan' }}</td>
                        <td>1</td>
                    </tr>
                </tbody>
            </table>

            <div class="receipt-total">
                <span>Total Bayar</span>
                <span>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
            </div>

            @if ($order->notes)
                <div class="receipt-note">
                    <strong>Catatan:</strong> {{ $order->notes }}
                </div>
            @endif

            <div style="margin-top:24px; display:flex; gap:12px;">
                <button class="btn btn-primary print-button" onclick="window.print()">Cetak Karcis</button>
                <a class="btn btn-secondary" href="{{ route('orders.index') }}">Selesai</a>
            </div>
        </div>
    </div>
@endsection
