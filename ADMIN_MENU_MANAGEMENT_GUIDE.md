# Dashboard Admin Menu Management - E-Waroeng

## 📋 Daftar Isi

1. [Gambaran Umum](#gambaran-umum)
2. [Fitur Utama](#fitur-utama)
3. [Setup & Installation](#setup--installation)
4. [Cara Penggunaan](#cara-penggunaan)
5. [Database Schema](#database-schema)
6. [API Endpoints](#api-endpoints)
7. [File Struktur](#file-struktur)

---

## 🎯 Gambaran Umum

Dashboard Admin Menu Management memungkinkan admin mengelola semua menu makanan E-Waroeng dengan mudah. Setiap perubahan menu otomatis akan ditampilkan di halaman Beranda pelanggan.

**Fitur Utama:**

- ✅ Tambah menu makanan baru
- ✅ Edit menu yang ada (judul, harga, foto)
- ✅ Hapus menu
- ✅ Upload foto makanan
- ✅ Kategori menu (makanan, minuman, dessert)
- ✅ Tandai menu sebagai "Featured" (Top Picks)
- ✅ Aktifkan/nonaktifkan menu
- ✅ Statistik menu dashboard

---

## ✨ Fitur Utama

### 1. **Kelola Menu**

- **URL**: `/admin/menu`
- **Akses**: Hanya Admin
- **Fungsi**: Melihat daftar semua menu, edit, hapus, toggle featured/aktif

### 2. **Tambah Menu Baru**

- **URL**: `/admin/menu/create`
- **Form Input**:
    - Nama makanan (required)
    - Harga dalam Rp (required)
    - Kategori: Makanan / Minuman / Dessert (required)
    - Deskripsi (optional)
    - Foto makanan (required) - JPG, PNG, GIF max 2MB
    - Checkbox: Aktif & Featured

### 3. **Edit Menu**

- **URL**: `/admin/menu/{id}/edit`
- **Fungsi**: Mengubah semua informasi menu
- **Preview Foto**: Lihat foto sebelum dan sesudah edit

### 4. **Toggle Featured**

- Menandai menu sebagai "Top Picks"
- Maksimal 3 menu featured akan tampil di halaman beranda
- Default featured sesuai urutan terbaru

### 5. **Toggle Active**

- Menu nonaktif tidak akan tampil di beranda
- Berguna untuk menu yang sedang out of stock

### 6. **Hapus Menu**

- Menghapus menu dan fotonya secara permanen
- Tidak dapat dipulihkan

---

## 🚀 Setup & Installation

### 1. **Jalankan Migrasi Database**

Migrasi akan membuat tabel `menus`:

```bash
php artisan migrate
```

### 2. **Seed Data Menu (Optional)**

Untuk menambahkan data menu dummy untuk testing:

```bash
php artisan db:seed --class=MenuSeeder
```

Atau seed semua:

```bash
php artisan db:seed
```

### 3. **Membuat Storage Link** (Untuk upload foto)

```bash
php artisan storage:link
```

**Catatan**: Pastikan folder `storage/app/public` sudah ada dan writeable.

### 4. **Update DatabaseSeeder**

Edit `database/seeders/DatabaseSeeder.php`:

```php
public function run(): void
{
    $this->call([
        // ...existing seeders...
        MenuSeeder::class,
    ]);
}
```

---

## 📖 Cara Penggunaan

### **Akses Dashboard Admin Menu**

1. Login dengan akun admin
2. Klik menu "Kelola Menu Makanan" atau buka `/admin/menu`

### **Tambah Menu Baru**

1. Klik tombol "+ Tambah Menu Baru"
2. Isi form:
    - **Nama Makanan**: Contoh "Indomie Kuah"
    - **Harga**: 15000
    - **Kategori**: Pilih "Makanan"
    - **Deskripsi**: (Optional)
    - **Foto**: Upload gambar makanan
    - **Aktif**: Centang untuk aktif (default: checked)
    - **Featured**: Centang untuk dijadikan Top Picks
3. Klik "✓ Simpan Menu"

### **Edit Menu**

1. Di tabel menu, klik tombol "Edit"
2. Ubah informasi yang diinginkan
3. Untuk mengubah foto, pilih file baru
4. Klik "✓ Simpan Perubahan"

### **Jadikan Featured (Top Picks)**

1. Di tabel menu, klik tombol "Featured" atau "Hapus" (jika sudah featured)
2. Menu akan ditampilkan/dihapus dari Top Picks

### **Aktifkan/Nonaktifkan Menu**

1. Di tabel menu, klik tombol "Aktifkan" atau "Nonaktifkan"
2. Menu yang nonaktif tidak akan tampil di beranda

### **Hapus Menu**

1. Di tabel menu, klik tombol "Hapus"
2. Konfirmasi penghapusan
3. Menu akan dihapus beserta fotonya

---

## 🗄️ Database Schema

### Tabel: `menus`

```sql
CREATE TABLE menus (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) UNIQUE NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    image VARCHAR(255) NOT NULL,
    description TEXT NULLABLE,
    category ENUM('makanan', 'minuman', 'dessert') DEFAULT 'makanan',
    is_featured BOOLEAN DEFAULT 0,
    is_active BOOLEAN DEFAULT 1,
    created_at TIMESTAMP,
    updated_at TIMESTAMP,

    INDEX(is_active),
    INDEX(is_featured)
);
```

### Kolom Detail:

| Kolom         | Type          | Keterangan                        |
| ------------- | ------------- | --------------------------------- |
| `id`          | BIGINT        | ID unik menu                      |
| `name`        | VARCHAR(255)  | Nama makanan, unik                |
| `price`       | DECIMAL(10,2) | Harga dalam Rupiah                |
| `image`       | VARCHAR(255)  | Path foto di storage              |
| `description` | TEXT          | Deskripsi makanan                 |
| `category`    | ENUM          | Kategori: makanan/minuman/dessert |
| `is_featured` | BOOLEAN       | Apakah tampil di Top Picks        |
| `is_active`   | BOOLEAN       | Apakah tampil di beranda          |
| `created_at`  | TIMESTAMP     | Waktu dibuat                      |
| `updated_at`  | TIMESTAMP     | Waktu update terakhir             |

---

## 🔗 API Endpoints

### Admin Routes

```
GET     /admin/menu                      - Daftar semua menu
GET     /admin/menu/create               - Form tambah menu
POST    /admin/menu                      - Simpan menu baru
GET     /admin/menu/{id}/edit            - Form edit menu
PATCH   /admin/menu/{id}                 - Update menu
DELETE  /admin/menu/{id}                 - Hapus menu
PATCH   /admin/menu/{id}/toggle-featured - Toggle featured status
PATCH   /admin/menu/{id}/toggle-active   - Toggle active status
```

### Public Routes

```
GET     /beranda                         - Tampilkan beranda dengan menu
```

---

## 📁 File Struktur

```
app/
├── Http/
│   └── Controllers/
│       └── MenuController.php              - Menu management logic
├── Models/
│   └── Menu.php                            - Menu model

database/
├── migrations/
│   └── 2026_06_25_000001_create_menus_table.php
└── seeders/
    └── MenuSeeder.php                      - Data dummy menu

resources/views/
├── beranda.blade.php                       - Halaman beranda (display menu)
└── admin/menu/
    ├── index.blade.php                     - Daftar menu admin
    ├── create.blade.php                    - Form tambah menu
    └── edit.blade.php                      - Form edit menu

public/css/
└── style.css                               - CSS beranda (updated)

routes/
└── web.php                                 - Routes definition (updated)
```

---

## 🎨 Display Menu di Beranda

### **Top Picks Section**

- Menampilkan 3 menu pertama dengan `is_featured = true`
- Card style dengan foto, nama, dan harga
- Diambil dari: `Menu::active()->featured()->take(3)`

### **Menu Section**

- Menampilkan semua menu dengan `is_active = true`
- Grid 3 kolom
- Overlay teks judul dan harga di bawah foto
- Diambil dari: `Menu::active()`

---

## 🖼️ Upload Foto

### Lokasi Penyimpanan:

```
storage/app/public/menus/
```

### URL Akses Publik:

```
/storage/menus/filename.jpg
```

### Persyaratan Foto:

- Format: JPG, PNG, GIF
- Ukuran Max: 2MB
- Rekomendasi: Minimal 400x300px

---

## 🔐 Keamanan

- **Authorization**: Hanya user dengan role `admin` yang bisa akses
- **Validation**: Semua input divalidasi di backend
- **File Upload**: Validasi tipe dan ukuran file
- **CSRF Protection**: Semua form dilindungi CSRF token

---

## 📱 Responsive

### Desktop (>992px)

- Grid 3 kolom untuk menu
- Layout optimal dengan spacing penuh

### Tablet (768px-992px)

- Grid 2 kolom untuk menu
- Form full width

### Mobile (<600px)

- Grid 1 kolom untuk menu
- Form full width

---

## 🛠️ Troubleshooting

### **Foto tidak tampil di beranda**

- Pastikan `php artisan storage:link` sudah dijalankan
- Cek folder `storage/app/public/menus/` sudah ada
- Pastikan file foto ada di server

### **Tidak bisa upload foto**

- Cek folder `storage/app/public/` punya permission write (755)
- Cek ukuran foto tidak lebih dari 2MB
- Cek format file (JPG, PNG, GIF)

### **Menu tidak muncul di beranda**

- Pastikan `is_active = 1`
- Cek query di controller: `Menu::active()`
- Periksa permissions role admin

---

## 📊 Statistics di Dashboard Admin

Menampilkan:

- **Total Menu**: Jumlah semua menu
- **Menu Aktif**: Menu dengan `is_active = true`
- **Menu Featured**: Menu dengan `is_featured = true`

---

## 🚦 Status Menu

| Status       | Featured | Active | Ditampilkan              |
| ------------ | -------- | ------ | ------------------------ |
| Draft        | ❌       | ❌     | ❌ Tidak                 |
| Nonaktif     | ❌       | ❌     | ❌ Tidak                 |
| Aktif Normal | ❌       | ✅     | ✅ Ya (Menu Section)     |
| Top Picks    | ✅       | ✅     | ✅ Ya (Top Picks + Menu) |

---

## 💡 Tips

1. **Foto Berkualitas**: Gunakan foto asli untuk tampilan lebih menarik
2. **Kategori**: Atur kategori sesuai jenis makanan untuk filter di masa depan
3. **Featured**: Maksimal 3 menu featured untuk Top Picks
4. **Deskripsi**: Tambahkan deskripsi menarik untuk setiap menu
5. **Harga**: Update harga secara berkala

---

## 📞 Support

Untuk pertanyaan atau masalah, hubungi tim development E-Waroeng.

---

**Versi**: 1.0
**Update**: 25 Juni 2026
**Last Modified**: Menu management system fully implemented
