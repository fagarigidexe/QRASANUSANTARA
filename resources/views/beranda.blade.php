@extends('layouts.beranda')

@section('title', 'Menu - E-Waroeng')

@push('styles')
    <style>
        .cart-summary {
            position: fixed;
            left: 50%;
            bottom: 20px;
            transform: translateX(-50%);
            width: min(980px, calc(100% - 40px));
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: rgba(18, 183, 16, 0.95);
            color: white;
            border-radius: 999px;
            padding: 14px 24px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.18);
            z-index: 1000;
        }

        .cart-summary span {
            font-size: 16px;
            font-weight: 600;
        }

        .cart-summary[aria-hidden="true"] {
            display: none;
        }

        .checkout-modal,
        .checkout-success-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.55);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 2000;
            padding: 20px;
        }

        .checkout-modal.active,
        .checkout-success-overlay.active {
            display: flex;
        }

        .checkout-panel,
        .success-panel {
            width: min(960px, 100%);
            max-height: calc(100vh - 60px);
            overflow-y: auto;
            background: #f6f8fb;
            border-radius: 28px;
            box-shadow: 0 30px 80px rgba(0, 0, 0, 0.25);
            padding: 28px;
            position: relative;
        }

        .checkout-panel h3,
        .success-panel h3 {
            margin-top: 0;
            font-size: 28px;
            color: #153521;
        }

        .checkout-panel .section {
            margin-bottom: 24px;
        }

        .cart-item {
            display: grid;
            grid-template-columns: 80px 1fr auto;
            gap: 18px;
            margin-bottom: 18px;
            padding: 18px;
            border-radius: 18px;
            background: white;
            align-items: center;
        }

        .cart-item img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 18px;
        }

        .cart-item-info h4 {
            margin: 0 0 6px;
            font-size: 16px;
            font-weight: 700;
        }

        .cart-item-info p {
            margin: 0;
            color: #666;
            font-size: 14px;
        }

        .cart-item-actions {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 8px;
        }

        .cart-item-actions button {
            width: 32px;
            height: 32px;
            border: none;
            border-radius: 10px;
            background: #12b710;
            color: white;
            cursor: pointer;
            font-size: 18px;
            line-height: 1;
        }

        .checkout-summary {
            background: white;
            border-radius: 20px;
            padding: 22px;
            box-shadow: inset 0 0 0 1px rgba(0, 0, 0, 0.05);
        }

        .summary-row,
        .payment-methods {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 14px;
        }

        .summary-row:last-child {
            font-weight: 700;
        }

        .payment-option {
            flex: 1;
            padding: 18px;
            border-radius: 18px;
            background: white;
            border: 2px solid transparent;
            display: flex;
            align-items: center;
            justify-content: space-between;
            cursor: pointer;
        }

        .payment-option.active {
            border-color: #12b710;
            background: #f0fff3;
        }

        .payment-option span {
            font-size: 15px;
            font-weight: 700;
        }

        .checkout-panel button,
        .success-panel button,
        .btn.btn-checkout {
            border: none;
            border-radius: 999px;
            padding: 14px 26px;
            background: #12b710;
            color: white;
            cursor: pointer;
            font-weight: 700;
            letter-spacing: .02em;
        }

        .checkout-panel .close-modal,
        .success-panel .close-modal {
            position: absolute;
            top: 18px;
            right: 18px;
            width: 44px;
            height: 44px;
            border: none;
            border-radius: 50%;
            background: white;
            color: #333;
            font-size: 24px;
            cursor: pointer;
        }

        .success-panel {
            text-align: center;
        }

        .success-panel .success-icon {
            width: 120px;
            height: 120px;
            margin: 0 auto 24px;
            border-radius: 50%;
            background: #12b710;
            display: grid;
            place-items: center;
            color: white;
            font-size: 42px;
        }

        .success-panel p {
            color: #444;
            margin-bottom: 28px;
            line-height: 1.75;
        }
    </style>
@endpush

@section('content')
    <div class="home-page">

        <!-- BACKGROUND IMAGE -->
        <div class="hero-banner">

            <img src="{{ asset('images/aneka.jpg') }}" alt="Banner">

            <div class="banner-overlay"></div>

            <div class="banner-content">

                <h1>E-Waroeng</h1>

                <p>
                    Temukan makanan favoritmu dengan mudah dan cepat.
                </p>

            </div>

        </div>

        <!-- TOP PICKS -->
        <section class="section-area">

            <div class="section-header">
                <h2>Top Picks</h2>
                <a href="#">See all</a>
            </div>

            <div class="top-grid">
                @forelse($featured as $menu)
                    <div class="food-card">
                        <img src="{{ $menu->image_url }}" alt="{{ $menu->name }}">

                        <div class="food-info">
                            <h4>{{ $menu->name }}</h4>
                            <p>{{ $menu->formatted_price }}</p>
                        </div>
                    </div>
                @empty
                    <p style="grid-column: 1/-1; text-align: center; color: #999;">
                        Belum ada menu featured
                    </p>
                @endforelse
            </div>

        </section>

        <!-- MENU -->
        <section class="section-area">

            <div class="section-header">
                <h2>Menu</h2>
            </div>

            <div class="menu-grid">
                @forelse($menus as $menu)
                    <div class="menu-item" title="{{ $menu->name }} - {{ $menu->formatted_price }}"
                        data-id="{{ $menu->id }}" data-name="{{ $menu->name }}"
                        data-price="{{ $menu->formatted_price }}" data-price-value="{{ $menu->price }}"
                        data-description="{{ e($menu->description) }}" data-image="{{ $menu->image_url }}"
                        data-stock="{{ $menu->stock ?? 0 }}">
                        <img src="{{ $menu->image_url }}" alt="{{ $menu->name }}">
                        <div
                            style="position: absolute; bottom: 0; left: 0; right: 0; background: linear-gradient(to top, rgba(0,0,0,0.7), transparent); padding: 20px 15px; color: white;">
                            <h4 style="margin: 0 0 5px 0; font-size: 16px;">{{ $menu->name }}</h4>
                            <p style="margin: 0; font-size: 14px; font-weight: 600;">{{ $menu->formatted_price }}</p>
                            <p style="margin: 4px 0 0 0; font-size: 12px; color: #d1f6cc;">Stok: {{ $menu->stock ?? 0 }}
                                buah</p>
                        </div>
                    </div>
                @empty
                    <p style="grid-column: 1/-1; text-align: center; color: #999;">
                        Belum ada menu tersedia
                    </p>
                @endforelse
            </div>

        </section>

    </div>

    <div class="menu-detail-overlay" id="menuDetailOverlay" aria-hidden="true">
        <div class="menu-detail-card">
            <button class="close-detail" id="closeMenuDetail" aria-label="Tutup detail menu">×</button>
            <div class="menu-detail-content">
                <div class="menu-detail-image">
                    <img id="detailImage" src="" alt="Detail Menu">
                </div>
                <div class="menu-detail-info">
                    <span class="menu-detail-badge">Detail Menu</span>
                    <h3 id="detailName">Nama Menu</h3>
                    <p class="detail-price" id="detailPrice">Rp 0</p>
                    <p class="detail-stock" id="detailStock" style="margin:0 0 12px 0; font-size:14px; color:#12b710;">Stok
                        tersedia: 0 buah</p>
                    <p class="detail-description" id="detailDescription">Deskripsi menu akan muncul di sini.</p>
                    <div class="menu-quantity">
                        <button type="button" id="qtyDecrease">-</button>
                        <span id="qtyValue">1</span>
                        <button type="button" id="qtyIncrease">+</button>
                    </div>
                    <button type="button" class="btn btn-order" id="detailOrderButton">Tambah ke Keranjang</button>
                </div>
            </div>
            <div class="checkout-bar">
                <div class="checkout-info">
                    <span>Total</span>
                    <strong id="checkoutTotal">Rp 0</strong>
                </div>
                <button type="button" class="btn btn-checkout" id="checkoutButton" disabled>Check Out</button>
            </div>
        </div>
    </div>

    <div class="cart-summary" id="cartSummary" aria-hidden="true">
        <div>
            <span id="cartCount">0</span> item di keranjang • <strong id="cartSubtotal">Rp 0</strong>
        </div>
        <button type="button" class="btn btn-checkout" id="openCartButton" disabled>Checkout</button>
    </div>

    <div class="checkout-modal" id="checkoutModal" aria-hidden="true">
        <div class="checkout-panel">
            <button class="close-modal" id="closeCheckoutModal">×</button>
            <h3>Checkout Pesanan</h3>

            <div class="section">
                <div class="summary-row" style="font-size:14px; color:#666; margin-bottom:8px;">
                    <span>Ulasan pesanan</span>
                    <span id="checkoutItemCount">0 item</span>
                </div>
                <div class="checkout-field"
                    style="margin-bottom:18px; display:flex; gap:12px; flex-wrap:wrap; align-items:center;">
                    <label for="tableNumber" style="font-weight:700; min-width:120px;">Nomor Meja</label>
                    <input id="tableNumber" type="number" min="1" value="{{ session('table_number', 1) }}"
                        style="width:140px; padding:12px; border-radius:14px; border:1px solid #ddd; background:#fff;" />
                </div>
                <div id="cartItemsContainer"></div>
            </div>

            <div class="section payment-methods" style="display:flex; flex-direction:column; gap:10px;">
                <div
                    style="padding:18px; border-radius:18px; background:#fff; border:1px solid rgba(0,0,0,0.08); display:flex; justify-content:space-between; align-items:center; gap:12px;">
                    <div>
                        <div style="font-size:14px; color:#666;">Metode pembayaran</div>
                        <div id="selectedPaymentMethodLabel" style="font-weight:700; font-size:16px; color:#111;"></div>
                    </div>
                    <div id="selectedPaymentMethodHint" style="font-size:14px; color:#666;"></div>
                </div>
            </div>

            <div class="checkout-summary">
                <div class="summary-row">
                    <span>Subtotal</span>
                    <span id="checkoutSubtotal">Rp 0</span>
                </div>
                <div class="summary-row">
                    <span>Biaya layanan</span>
                    <span id="checkoutFee">Rp 0</span>
                </div>
                <div class="summary-row" style="font-size:18px; margin-top:16px;">
                    <span>Total</span>
                    <strong id="checkoutTotalSummary">Rp 0</strong>
                </div>
                <div style="margin-top:18px; display:flex; gap:12px; flex-wrap:wrap; align-items:center;">
                    <button type="button" class="btn btn-checkout" id="submitOrderButton">Bayar Sekarang</button>
                    <button type="button" class="btn btn-checkout" id="cancelOrderButton"
                        style="background:#ccc; color:#111;">Batal</button>
                </div>
            </div>
        </div>
    </div>

    <div class="checkout-success-overlay" id="checkoutSuccessOverlay" aria-hidden="true">
        <div class="success-panel">
            <button class="close-modal" id="closeSuccessOverlay">×</button>
            <div class="success-icon">✓</div>
            <h3>Pesanan Berhasil!</h3>
            <p>Terima kasih. Pesananmu telah dibuat dan sedang menunggu proses pembayaran.</p>
            <button type="button" class="btn btn-checkout" id="returnHomeButton">Kembali ke Beranda</button>
        </div>
    </div>

    <script>
        const cartSummary = document.getElementById('cartSummary');
        const cartCountEl = document.getElementById('cartCount');
        const cartSubtotalEl = document.getElementById('cartSubtotal');
        const openCartButton = document.getElementById('openCartButton');
        const checkoutButton = document.getElementById('checkoutButton');
        const checkoutModal = document.getElementById('checkoutModal');
        const closeCheckoutModal = document.getElementById('closeCheckoutModal');
        const cartItemsContainer = document.getElementById('cartItemsContainer');
        const checkoutItemCount = document.getElementById('checkoutItemCount');
        const checkoutSubtotal = document.getElementById('checkoutSubtotal');
        const checkoutFee = document.getElementById('checkoutFee');
        const checkoutTotalSummary = document.getElementById('checkoutTotalSummary');
        const submitOrderButton = document.getElementById('submitOrderButton');
        const cancelOrderButton = document.getElementById('cancelOrderButton');
        const successOverlay = document.getElementById('checkoutSuccessOverlay');
        const closeSuccessOverlay = document.getElementById('closeSuccessOverlay');
        const returnHomeButton = document.getElementById('returnHomeButton');
        const tableNumberInput = document.getElementById('tableNumber');
        const selectedPaymentMethodLabel = document.getElementById('selectedPaymentMethodLabel');
        const selectedPaymentMethodHint = document.getElementById('selectedPaymentMethodHint');
        const detailOrderButton = document.getElementById('detailOrderButton');
        const closeMenuDetail = document.getElementById('closeMenuDetail');
        const overlay = document.getElementById('menuDetailOverlay');
        const detailImage = document.getElementById('detailImage');
        const detailName = document.getElementById('detailName');
        const detailPrice = document.getElementById('detailPrice');
        const detailDescription = document.getElementById('detailDescription');
        const detailStock = document.getElementById('detailStock');
        const qtyValue = document.getElementById('qtyValue');
        const qtyDecrease = document.getElementById('qtyDecrease');
        const qtyIncrease = document.getElementById('qtyIncrease');
        const menuItems = document.querySelectorAll('.menu-item');

        let currentPrice = 0;
        let currentQty = 1;
        let currentMenu = null;
        let cart = [];
        let paymentMethod = '{{ session('payment_method', 'qris') }}';
        let tableNumber = Number(tableNumberInput.value) || 1;

        function formatRupiah(value) {
            return 'Rp ' + Number(value).toLocaleString('id-ID');
        }

        function calculateTotals() {
            const subtotal = cart.reduce((sum, item) => sum + item.price * item.quantity, 0);
            const fee = Math.round(subtotal * 0.05);
            const total = subtotal + fee;
            return {
                subtotal,
                fee,
                total
            };
        }

        function updateCartUI() {
            const {
                subtotal
            } = calculateTotals();
            const count = cart.reduce((sum, item) => sum + item.quantity, 0);
            cartCountEl.textContent = count;
            cartSubtotalEl.textContent = formatRupiah(subtotal);
            cartSummary.setAttribute('aria-hidden', count === 0 ? 'true' : 'false');

            openCartButton.disabled = count === 0;
            checkoutButton.disabled = count === 0;
            document.getElementById('checkoutTotal').textContent = formatRupiah(subtotal);
        }

        function updateDetailTotal() {
            if (!currentMenu) {
                return;
            }
            const total = currentMenu.price * currentQty;
            document.getElementById('checkoutTotal').textContent = formatRupiah(total);
        }

        function renderCartItems() {
            cartItemsContainer.innerHTML = '';
            const {
                subtotal,
                fee,
                total
            } = calculateTotals();
            checkoutSubtotal.textContent = formatRupiah(subtotal);
            checkoutFee.textContent = formatRupiah(fee);
            checkoutTotalSummary.textContent = formatRupiah(total);
            checkoutItemCount.textContent = `${cart.length} item`;

            if (cart.length === 0) {
                cartItemsContainer.innerHTML =
                    '<p style="color:#666;">Keranjang kosong. Tambahkan menu terlebih dahulu.</p>';
                return;
            }

            cart.forEach(item => {
                const row = document.createElement('div');
                row.classList.add('cart-item');
                row.innerHTML = `
                    <img src="${item.image}" alt="${item.name}">
                    <div class="cart-item-info">
                        <h4>${item.name}</h4>
                        <p>${formatRupiah(item.price)} x ${item.quantity}</p>
                    </div>
                    <div class="cart-item-actions">
                        <button type="button" data-action="decrease" data-id="${item.id}">-</button>
                        <button type="button" data-action="increase" data-id="${item.id}">+</button>
                    </div>
                `;
                cartItemsContainer.appendChild(row);
            });
        }

        function updateSelectedPaymentLabel() {
            const label = paymentMethod === 'cash' ? '💵 Tunai' : '💳 QRIS';
            const hint = paymentMethod === 'cash' ? 'Bayar saat diambil' : 'Bayar digital';
            selectedPaymentMethodLabel.textContent = label;
            selectedPaymentMethodHint.textContent = hint;
        }

        function openCheckoutModal() {
            renderCartItems();
            updateSelectedPaymentLabel();
            checkoutModal.classList.add('active');
            checkoutModal.setAttribute('aria-hidden', 'false');
        }

        function closeCheckout() {
            checkoutModal.classList.remove('active');
            checkoutModal.setAttribute('aria-hidden', 'true');
        }

        function openSuccessOverlay() {
            successOverlay.classList.add('active');
            successOverlay.setAttribute('aria-hidden', 'false');
        }

        function closeSuccess() {
            successOverlay.classList.remove('active');
            successOverlay.setAttribute('aria-hidden', 'true');
        }

        function addToCart(menu) {
            const existing = cart.find(item => item.id === menu.id);
            if (existing) {
                existing.quantity += menu.quantity;
            } else {
                cart.push({
                    ...menu
                });
            }
            updateCartUI();
            if (openCartButton.disabled) {
                openCartButton.disabled = false;
                checkoutButton.disabled = false;
            }
            alert(`${menu.name} telah ditambahkan ke keranjang`);
        }

        function updateCartItem(id, delta) {
            const item = cart.find(row => row.id === id);
            if (!item) return;
            item.quantity += delta;
            if (item.quantity <= 0) {
                cart = cart.filter(row => row.id !== id);
            }
            updateCartUI();
            renderCartItems();
        }

        menuItems.forEach(item => {
            item.addEventListener('click', () => {
                const menu = {
                    id: Number(item.dataset.id),
                    name: item.dataset.name,
                    description: item.dataset.description || 'Tidak ada deskripsi tersedia.',
                    image: item.dataset.image,
                    price: Number(item.dataset.priceValue),
                    formattedPrice: item.dataset.price,
                    stock: Number(item.dataset.stock || 0),
                };

                currentMenu = menu;
                currentQty = 1;
                detailName.textContent = menu.name;
                detailPrice.textContent = menu.formattedPrice;
                detailDescription.textContent = menu.description;
                detailStock.textContent = `Stok tersedia: ${menu.stock} buah`;
                detailImage.src = menu.image;
                detailImage.alt = menu.name;
                qtyValue.textContent = currentQty;
                currentPrice = menu.price;
                updateDetailTotal();
                checkoutButton.disabled = false;
                overlay.classList.add('active');
                overlay.setAttribute('aria-hidden', 'false');
            });
        });

        detailOrderButton.addEventListener('click', () => {
            if (!currentMenu) return;
            const requestedQuantity = currentQty;
            const existing = cart.find(item => item.id === currentMenu.id);
            const totalRequested = existing ? existing.quantity + requestedQuantity : requestedQuantity;
            if (totalRequested > currentMenu.stock) {
                alert(`Stok ${currentMenu.name} hanya tersisa ${currentMenu.stock} buah.`);
                return;
            }
            addToCart({
                ...currentMenu,
                quantity: currentQty
            });
            closeOverlay();
        });

        qtyDecrease.addEventListener('click', () => {
            if (currentQty > 1) {
                currentQty -= 1;
                qtyValue.textContent = currentQty;
                updateDetailTotal();
            }
        });

        qtyIncrease.addEventListener('click', () => {
            currentQty += 1;
            qtyValue.textContent = currentQty;
            updateDetailTotal();
        });

        openCartButton.addEventListener('click', openCheckoutModal);
        checkoutButton.addEventListener('click', () => {
            if (!currentMenu && cart.length === 0) {
                alert('Pilih menu terlebih dahulu sebelum checkout.');
                return;
            }

            if (currentMenu) {
                addToCart({
                    ...currentMenu,
                    quantity: currentQty
                });
                currentMenu = null;
                updateCartUI();
            }

            openCheckoutModal();
        });
        closeCheckoutModal.addEventListener('click', closeCheckout);
        cancelOrderButton.addEventListener('click', closeCheckout);
        closeSuccessOverlay.addEventListener('click', closeSuccess);
        returnHomeButton.addEventListener('click', () => {
            closeSuccess();
            cart = [];
            updateCartUI();
        });

        cartItemsContainer.addEventListener('click', event => {
            const button = event.target.closest('button');
            if (!button) return;
            const action = button.dataset.action;
            const id = Number(button.dataset.id);
            if (action === 'decrease') {
                updateCartItem(id, -1);
            } else if (action === 'increase') {
                updateCartItem(id, 1);
            }
        });

        tableNumberInput.addEventListener('change', () => {
            const value = Number(tableNumberInput.value);
            tableNumber = value >= 1 ? value : 1;
            tableNumberInput.value = tableNumber;
        });

        submitOrderButton.addEventListener('click', () => {
            const {
                total
            } = calculateTotals();
            if (cart.length === 0) {
                alert('Keranjang masih kosong. Tambahkan menu terlebih dahulu.');
                return;
            }

            submitOrderButton.disabled = true;
            submitOrderButton.textContent = 'Memproses...';

            fetch('{{ route('api.orders.create') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify({
                        total_amount: total,
                        payment_method: paymentMethod,
                        table_number: tableNumber,
                        notes: `Pesanan ${cart.length} item`,
                        items: cart.map(item => ({
                            menu_id: item.id,
                            quantity: item.quantity,
                        })),
                    }),
                })
                .then(response => response.json())
                .then(data => {
                    submitOrderButton.disabled = false;
                    submitOrderButton.textContent = 'Bayar Sekarang';

                    if (data.success) {
                        closeCheckout();
                        if (paymentMethod === 'qris' && data.qr_code_url) {
                            document.getElementById('checkoutSuccessOverlay').querySelector('.success-panel p')
                                .innerHTML =
                                'Silakan scan QRIS berikut untuk menyelesaikan pembayaran:' +
                                '<br/><br/><img src="' + data.qr_code_url +
                                '" alt="QRIS QR code" style="max-width:100%; border-radius:20px; box-shadow:0 10px 30px rgba(0,0,0,0.12);" />';
                        } else {
                            document.getElementById('checkoutSuccessOverlay').querySelector('.success-panel p')
                                .textContent =
                                'Pesanan berhasil dibuat. Silakan bayar di tempat saat pengambilan.';
                        }
                        openSuccessOverlay();
                    } else {
                        alert('Gagal membuat pesanan: ' + (data.message || 'Terjadi kesalahan.'));
                    }
                })
                .catch(error => {
                    console.error(error);
                    submitOrderButton.disabled = false;
                    submitOrderButton.textContent = 'Bayar Sekarang';
                    alert('Gagal menghubungi server. Silakan coba lagi.');
                });
        });

        function closeOverlay() {
            overlay.classList.remove('active');
            overlay.setAttribute('aria-hidden', 'true');
        }

        closeMenuDetail.addEventListener('click', closeOverlay);
        overlay.addEventListener('click', event => {
            if (event.target === overlay) {
                closeOverlay();
            }
        });

        updateCartUI();
    </script>
@endsection
