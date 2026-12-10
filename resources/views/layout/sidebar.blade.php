<div class="sidebar">

    <h2>E-Waroeng</h2>

    <ul>

        <li>
            <a href="/dashboard">
                Dashboard
            </a>
        </li>

        {{-- ADMIN --}}
        @if (auth()->user()->role == 'admin')
            <li>
                <a href="/menu-management">
                    Kelola Menu
                </a>
            </li>

            <li>
                <a href="#">
                    Laporan
                </a>
            </li>

            <li>
                <a href="#">
                    Kelola Kasir
                </a>
            </li>
        @endif

        {{-- KASIR --}}
        @if (auth()->user()->role == 'kasir')
            <li>
                <a href="/pesanan">
                    Pesanan Masuk
                </a>
            </li>

            <li>
                <a href="#">
                    Pembayaran
                </a>
            </li>
        @endif

    </ul>

</div>
