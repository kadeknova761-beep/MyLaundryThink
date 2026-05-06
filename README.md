# 🧺 MyLaundryThink - Sistem Manajemen Laundry

Aplikasi web manajemen laundry berbasis Laravel 11 + XAMPP dengan fitur lengkap untuk **Owner**, **Staff**, dan **Customer**.

---

## ✨ Fitur Utama

### 🌐 Landing Page (Publik)
- Hero section dengan CTA WhatsApp
- Statistik bisnis (pelanggan, kg cucian, dsb.)
- Showcase layanan dengan harga
- Cara kerja 4 langkah
- Halaman pricing dengan highlight "Paling Laris"
- Testimoni pelanggan
- Peta area layanan (Google Maps embed)
- Form cek status pesanan tanpa login
- Footer lengkap dengan kontak & navigasi

### 👑 Panel Owner
- **Dashboard** — statistik real-time, grafik pendapatan 7 hari, chart pesanan per layanan, performa staff
- **Manajemen Pesanan** — filter lengkap (status, layanan, tanggal, pelanggan), update status dengan notifikasi otomatis
- **Manajemen Staff** — tambah/nonaktifkan staff, lihat statistik & persentase penyelesaian
- **Kelola Layanan** — tambah/edit/nonaktifkan layanan, atur harga, estimasi hari, badge
- **Data Pelanggan** — lihat total pesanan & pengeluaran per pelanggan
- **Laporan** — summary pendapatan per periode (minggu/bulan/tahun), breakdown per layanan
- **Pengaturan** — info bisnis, kontak WhatsApp, area layanan, kode promo

### 👷 Panel Staff
- **Dashboard** — statistik harian, daftar tugas aktif, pesanan belum diambil
- **Kelola Pesanan** — filter pesanan, ambil pesanan baru, update status step-by-step
- **Detail Pesanan** — progress bar visual, input berat cucian (otomatis hitung harga), chat WhatsApp pelanggan, riwayat status

### 👤 Panel Customer
- **Dasbor** — statistik pribadi, pesanan terbaru, akses cepat
- **Buat Pesanan** — pilih layanan (card visual), input alamat & jadwal jemput, kode promo, catatan
- **Riwayat Pesanan** — filter status, progress bar, batalkan pesanan
- **Detail Pesanan** — timeline status lengkap, form ulasan & bintang
- **Profil** — update data diri, alamat, ganti password
- **Cek Pesanan Publik** — tanpa login dengan nomor pesanan

### 🔧 Fitur Sistem
- Role-based access (owner/staff/customer)
- Notifikasi in-app (bell icon)
- Kode promo (persentase & nominal)
- Riwayat perubahan status (audit log)
- WhatsApp integration
- Responsive mobile-friendly

---

## 🚀 Instalasi (XAMPP)

### 1. Prasyarat
- XAMPP (PHP 8.2+, MySQL)
- Composer
- Node.js (opsional)

### 2. Clone / Ekstrak Project
```bash
# Letakkan folder di:
C:\xampp\htdocs\MyLaundryThink
```

### 3. Install Dependencies
```bash
cd C:\xampp\htdocs\MyLaundryThink
composer install
```

### 4. Setup Environment
```bash
cp .env.example .env
php artisan key:generate
```

Edit file `.env`:
```env
APP_NAME=MyLaundryThink
APP_URL=http://localhost/MyLaundryThink/public

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=mylaundry_think
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Buat Database
1. Buka **phpMyAdmin** → http://localhost/phpmyadmin
2. Buat database baru: `mylaundry_think`
3. Collation: `utf8mb4_unicode_ci`

### 6. Migrasi & Seeder
```bash
php artisan migrate --seed
```

### 7. Storage Link
```bash
php artisan storage:link
```

### 8. Akses Aplikasi
Buka: **http://localhost/MyLaundryThink/public**

---

## 🔑 Akun Demo

| Role | Email | Password |
|------|-------|----------|
| **Owner** | owner@mylaundry.com | password |
| **Staff** | budi@mylaundry.com | password |
| **Customer** | rina@example.com | password |

---

## 📂 Struktur Project

```
MyLaundryThink/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AuthController.php
│   │   │   ├── HomeController.php
│   │   │   ├── Owner/DashboardController.php
│   │   │   ├── Staff/DashboardController.php
│   │   │   └── Customer/OrderController.php
│   │   └── Middleware/
│   │       └── RoleMiddleware.php
│   ├── Models/
│   │   ├── User.php
│   │   ├── Order.php
│   │   ├── Service.php
│   │   └── ... (AllModels.php)
│   └── Providers/
│       └── AppServiceProvider.php
├── database/
│   ├── migrations/
│   └── seeders/DatabaseSeeder.php
├── resources/views/
│   ├── layouts/
│   │   ├── app.blade.php       ← Layout publik
│   │   └── admin.blade.php     ← Layout admin (owner/staff)
│   ├── auth/
│   │   ├── login.blade.php
│   │   └── register.blade.php
│   ├── home.blade.php
│   ├── track.blade.php
│   ├── owner/
│   │   ├── dashboard.blade.php
│   │   ├── orders.blade.php
│   │   ├── staff.blade.php
│   │   ├── services.blade.php
│   │   ├── customers.blade.php
│   │   ├── reports.blade.php
│   │   └── settings.blade.php
│   ├── staff/
│   │   ├── dashboard.blade.php
│   │   ├── orders.blade.php
│   │   └── order-detail.blade.php
│   └── customer/
│       ├── dashboard.blade.php
│       ├── orders.blade.php
│       ├── order-detail.blade.php
│       ├── create-order.blade.php
│       └── profile.blade.php
└── routes/web.php
```

---

## 🛠️ Troubleshooting

### Error 500
```bash
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear
```

### Storage tidak bisa diakses
```bash
php artisan storage:link
```

### Permission error (Linux/Mac)
```bash
chmod -R 777 storage bootstrap/cache
```

---

## 📱 Nomor WhatsApp
Ubah di Pengaturan (Owner Panel) → Kontak → Nomor WhatsApp
Format: `6281234567890` (tanpa + dan spasi)

---

**© 2026 MyLaundryThink. Dibuat dengan ❤️ menggunakan Laravel 11**
