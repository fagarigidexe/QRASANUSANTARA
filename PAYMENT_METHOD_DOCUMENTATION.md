# Dokumentasi Fitur Metode Pembayaran E-Waroeng

## 📋 Daftar Isi

1. [Gambaran Umum](#gambaran-umum)
2. [Cara Kerja](#cara-kerja)
3. [Fitur Utama](#fitur-utama)
4. [Panduan Penggunaan](#panduan-penggunaan)
5. [API Routes](#api-routes)
6. [Database Schema](#database-schema)

---

## 🎯 Gambaran Umum

Sistem pembayaran E-Waroeng memungkinkan pelanggan memilih metode pembayaran di halaman pertama (Beranda) sebelum melakukan pemesanan. Metode pembayaran yang dipilih akan otomatis digunakan untuk semua transaksi hingga metode diubah atau session berakhir.

**Metode Pembayaran yang Didukung:**

- **💳 QRIS** - Pembayaran digital via QRIS
- **💵 Tunai** - Pembayaran secara tunai

---

## 🔄 Cara Kerja

### Flow Pembayaran:

```
1. Pelanggan membuka Beranda → Melihat pilihan metode pembayaran
        ↓
2. Pelanggan memilih QRIS atau Tunai → Metode disimpan di Session
        ↓
3. Pelanggan memesan makanan → Pesanan dibuat dengan metode pembayaran pilihan
        ↓
4. Pesanan masuk ke sistem Kasir → Menampilkan metode pembayaran
        ↓
5. Kasir memproses pembayaran sesuai metode yang dipilih
        ↓
6. Pesanan ditandai sebagai "Selesai"
```

---

## ✨ Fitur Utama

### 1. Pemilihan Metode Pembayaran

- **Lokasi**: Halaman Beranda (`/beranda`)
- **UI**: Dua tombol yang jelas - QRIS dan Tunai
- **Status Aktif**: Menampilkan badge metode pembayaran aktif

### 2. Penyimpanan Session

- Metode pembayaran disimpan di Laravel Session
- Otomatis diterapkan ke semua pesanan baru
- Dapat diubah kapan saja di halaman Beranda

### 3. Database Orders

- Setiap pesanan menyimpan metode pembayaran (`payment_method`)
- Status pesanan: `pending`, `completed`, `cancelled`
- Tracking total pembayaran

### 4. Dashboard Kasir

- Melihat semua pesanan dengan metode pembayaran
- Filter berdasarkan status dan metode pembayaran
- Memproses pembayaran sesuai metode

---

## 📖 Panduan Penggunaan

### Untuk Pelanggan (di Beranda):

1. **Masuk ke halaman Beranda**

    ```
    URL: /beranda
    ```

2. **Pilih Metode Pembayaran**
    - Klik tombol **QRIS** untuk pembayaran digital
    - Klik tombol **Tunai** untuk pembayaran tunai

3. **Konfirmasi Metode**
    - Akan melihat badge metode pembayaran aktif
    - Dapat mengubah kapan saja dengan klik tombol lain

4. **Lakukan Pemesanan**
    - Metode pembayaran otomatis diterapkan saat checkout

### Untuk Kasir (di Dashboard):

1. **Buka Kelola Pesanan**

    ```
    URL: /orders atau Menu → Pesanan
    ```

2. **Lihat Daftar Pesanan**
    - Kolom "Metode Pembayaran" menampilkan QRIS atau Tunai
    - Status menampilkan kondisi pesanan

3. **Proses Pembayaran**
    - Klik tombol "Lihat" untuk detail pesanan
    - Lihat metode pembayaran yang digunakan
    - Klik "Bayar [Metode]" untuk menyelesaikan
    - Pesanan akan ditandai "Selesai"

---

## 🔌 API Routes

### Public Routes (Semua):

```
POST   /set-payment-method          - Set metode pembayaran ke session
GET    /clear-payment-method         - Clear metode pembayaran dari session
GET    /api/payment-method           - Get metode pembayaran saat ini
```

### Protected Routes (Authenticated):

```
GET    /orders                       - Lihat semua pesanan
GET    /orders/{id}                  - Lihat detail pesanan
```

### API Routes (Private):

```
POST   /api/orders                        - Create pesanan baru
POST   /api/orders/{id}/complete-payment  - Selesaikan pembayaran
POST   /api/orders/{id}/cancel            - Batalkan pesanan
```

### Contoh Request:

**Set Payment Method:**

```bash
curl -X POST http://localhost/set-payment-method \
  -H "Content-Type: application/x-www-form-urlencoded" \
  -d "payment_method=qris"
```

**Get Payment Method:**

```bash
curl http://localhost/api/payment-method
```

**Create Order:**

```bash
curl -X POST http://localhost/api/orders \
  -H "Content-Type: application/json" \
  -H "X-CSRF-TOKEN: token" \
  -d '{
    "total_amount": 50000,
    "notes": "Makanan pedas"
  }'
```

---

## 🗄️ Database Schema

### Orders Table

```sql
CREATE TABLE orders (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    order_number VARCHAR(255) UNIQUE NOT NULL,
    payment_method ENUM('qris', 'cash') DEFAULT 'qris',
    status ENUM('pending', 'completed', 'cancelled') DEFAULT 'pending',
    total_amount DECIMAL(10, 2) DEFAULT 0,
    notes TEXT NULL,
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);
```

**Kolom:**

- `id` - ID unik pesanan
- `order_number` - Nomor pesanan unik (format: ORD-YYYYMMDD-0001)
- `payment_method` - Metode pembayaran (qris/cash)
- `status` - Status pesanan (pending/completed/cancelled)
- `total_amount` - Jumlah pembayaran
- `notes` - Catatan pesanan
- `created_at` - Waktu pembuatan
- `updated_at` - Waktu update terakhir

---

## 🛠️ File Struktur

```
app/
├── Http/
│   └── Controllers/
│       ├── PaymentMethodController.php  (Handle pemilihan metode)
│       └── OrderController.php          (Handle pesanan)
├── Models/
│   └── Order.php                        (Model Order)

database/
└── migrations/
    └── 2026_06_25_000000_create_orders_table.php

resources/views/
├── beranda.blade.php                    (Halaman pemilihan metode)
└── orders/
    ├── index.blade.php                  (Daftar pesanan)
    └── show.blade.php                   (Detail pesanan)

routes/
└── web.php                              (Routes definition)

public/css/
└── style.css                            (Styling payment method)
```

---

## 🎨 Styling

### Payment Method Buttons:

- **Warna Default**: Putih dengan border abu-abu
- **Warna Hover**: Border hijau dengan shadow
- **Warna Active**: Gradien hijau dengan text putih

### Status Badges:

- **Pending** (Menunggu): Orange
- **Completed** (Selesai): Hijau
- **Cancelled** (Dibatalkan): Merah

### Payment Method Badges:

- **QRIS**: Hijau muda dengan icon 💳
- **Tunai**: Orange muda dengan icon 💵

---

## 📱 Responsive Design

Sistem mendukung semua ukuran layar:

- **Desktop** (>992px): Layout 2 kolom untuk buttons
- **Tablet** (768px-992px): Layout 1 kolom dengan spacing
- **Mobile** (<600px): Full width buttons vertikal

---

## ⚠️ Catatan Penting

1. **Session Persistence**: Metode pembayaran tersimpan di session dan akan hilang saat user logout atau session expired
2. **Default Value**: Jika tidak memilih, default metode adalah QRIS
3. **Order Number**: Nomor pesanan otomatis generate dengan format ORD-YYYYMMDD-XXXX
4. **Payment Processing**: Proses pembayaran sepenuhnya di handle oleh Kasir melalui dashboard

---

## 🔐 Security

- CSRF Token diperlukan untuk semua POST request
- Payment method validation di backend
- Session verification untuk membuat pesanan

---

## 📞 Support

Untuk pertanyaan atau masalah, hubungi tim development E-Waroeng.

---

**Versi**: 1.0
**Update**: 25 Juni 2026
