<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Waroeng | Sistem Pembayaran</title>

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">

    <!-- Favicon -->
    <link rel="icon" href="{{ asset('images/logo1.png') }}">
</head>

<body>
    <main class="landing-page">
        <section class="landing-container">

            <!-- Header -->
            <header class="landing-header">

                <!-- Logo -->
                <div class="logo-wrapper">
                    <div class="logo-circle">
                        <img src="{{ asset('images/logo1.png') }}" alt="Logo E-Waroeng">
                    </div>
                </div>

                <!-- Title -->
                <div class="title-wrapper">
                    <h1 class="main-title">E-WAROENG</h1>
                    <p class="subtitle">
                        Pilih metode pembayaran untuk melanjutkan ke halaman utama.
                    </p>
                </div>
            </header>

            <!-- Payment Options -->
            <section class="payment-section">
                <div class="payment-menu">

                    <div class="table-select"
                        style="margin-bottom:24px; display:flex; gap:12px; align-items:center; justify-content:center;">
                        <label for="tableNumber" style="font-weight:700; color:#333;">Nomor Meja</label>
                        <input id="tableNumber" type="number" name="table_number" min="1"
                            value="{{ old('table_number', session('table_number', 1)) }}"
                            style="width:120px; padding:14px 16px; border-radius:16px; border:1px solid #ddd; background:#fff; text-align:center;" />
                    </div>

                    <!-- QRIS -->
                    <form method="POST" action="{{ route('payment.set') }}" class="payment-form">
                        @csrf
                        <input type="hidden" name="payment_method" value="qris">
                        <input type="hidden" name="table_number"
                            value="{{ old('table_number', session('table_number', 1)) }}">
                        <button type="submit" class="payment-card">
                            <div class="payment-icon">
                                <img src="{{ asset('images/qris.png') }}" alt="QRIS">
                            </div>

                            <div class="payment-content">
                                <h3>QRIS</h3>
                                <p>Pembayaran menggunakan QRIS</p>
                            </div>

                            <div class="payment-arrow">
                                &#8250;
                            </div>
                        </button>
                    </form>

                    <!-- CASH -->
                    <form method="POST" action="{{ route('payment.set') }}" class="payment-form">
                        @csrf
                        <input type="hidden" name="payment_method" value="cash">
                        <input type="hidden" name="table_number"
                            value="{{ old('table_number', session('table_number', 1)) }}">
                        <button type="submit" class="payment-card">
                            <div class="payment-icon">
                                <img src="{{ asset('images/cash.png') }}" alt="Cash">
                            </div>

                            <div class="payment-content">
                                <h3>CASH</h3>
                                <p>Pembayaran secara tunai</p>
                            </div>

                            <div class="payment-arrow">
                                &#8250;
                            </div>
                        </button>
                    </form>

                </div>
            </section>

            <!-- Footer -->
            <footer class="landing-footer">
                <p>&copy; {{ date('Y') }} E-Waroeng. All Rights Reserved.</p>
            </footer>

        </section>
    </main>
</body>

</html>
