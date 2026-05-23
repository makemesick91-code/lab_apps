# 🦷 Asia Dental Lab Tracking System

Sistem manajemen dan tracking produksi model gigi palsu dari proses masuk hingga pengiriman dan verifikasi penerimaan.

---

## 📋 Fitur Utama

| Modul | Fitur |
|---|---|
| **Auth** | Login, Logout, Ganti Password, Multi-Role |
| **Dashboard** | Statistik realtime, Grafik harian/bulanan, Notifikasi overdue |
| **Order** | CRUD order, Upload foto, QR Code, Tracking timeline |
| **Pengiriman** | Manajemen pengiriman, Upload foto paket, Tracking resi |
| **Verifikasi** | Tanda tangan digital, Foto penerimaan, Link publik |
| **Laporan** | 6 jenis laporan, Export PDF & Excel, Print |
| **Admin** | Manajemen user, klinik, dokter |
| **Tracking Publik** | QR Code tracking tanpa login |

---

## 🔐 Akun Demo

| Role | Email | Password |
|---|---|---|
| Admin | `admin@asiadentallab.com` | `password` |
| Manajemen | `manajemen@asiadentallab.com` | `password` |
| Staff Produksi | `produksi1@asiadentallab.com` | `password` |
| Staff Pengiriman | `pengiriman@asiadentallab.com` | `password` |
| Klinik 1 | `klinik1@klinik.com` | `password` |
| Klinik 2 | `klinik2@klinik.com` | `password` |

---

## ⚙️ Persyaratan Sistem

- **PHP** >= 8.1
- **Composer** >= 2.0
- **MySQL** >= 8.0
- **Node.js** >= 18 (untuk build assets)
- **Extensions**: `pdo_mysql`, `mbstring`, `openssl`, `gd`, `zip`, `bcmath`

---

## 🚀 Instalasi

### 1. Clone & Install Dependencies

```bash
# Clone project
cd asia-dental-lab

# Install PHP dependencies
composer install

# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate
```

### 2. Konfigurasi Database

Edit file `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=asia_dental_lab
DB_USERNAME=root
DB_PASSWORD=your_password

APP_URL=http://localhost:3000
APP_TIMEZONE=Asia/Jakarta
```

### 3. Buat Database

```sql
CREATE DATABASE asia_dental_lab CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 4. Jalankan Migrasi & Seeder

```bash
# Jalankan migrasi
php artisan migrate

# Jalankan seeder (data dummy)
php artisan db:seed

# Atau sekaligus (fresh migration + seed)
php artisan migrate:fresh --seed
```

### 5. Storage Link

```bash
php artisan storage:link
```

### 6. Jalankan Aplikasi

```bash
php artisan serve --port=3000
```

Akses di: **http://localhost:3000**

---

## 📂 Struktur Direktori Penting

```
asia-dental-lab/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Auth/           ← Login, Password
│   │   │   ├── Admin/          ← User, Clinic, Doctor
│   │   │   ├── Api/            ← REST API endpoints
│   │   │   ├── DashboardController.php
│   │   │   ├── OrderController.php
│   │   │   ├── ShipmentController.php
│   │   │   ├── VerificationController.php
│   │   │   ├── ReportController.php
│   │   │   └── TrackingController.php
│   │   └── Middleware/
│   │       ├── CheckRole.php   ← Role-based access
│   │       └── LogActivity.php ← Auto activity logging
│   ├── Models/
│   │   ├── User.php
│   │   ├── Clinic.php
│   │   ├── Doctor.php
│   │   ├── Patient.php
│   │   ├── Order.php
│   │   ├── OrderTracking.php
│   │   ├── OrderImage.php
│   │   ├── Shipment.php
│   │   ├── DeliveryVerification.php
│   │   └── ActivityLog.php
│   └── Exports/
│       └── OrdersExport.php    ← Excel export
├── database/
│   ├── migrations/             ← 11 migration files
│   └── seeders/
│       ├── ClinicSeeder.php    ← 5 klinik dummy
│       ├── DoctorSeeder.php    ← 12 dokter dummy
│       ├── UserSeeder.php      ← 7 user dummy
│       └── OrderSeeder.php     ← 50 order dummy
├── resources/views/
│   ├── layouts/app.blade.php  ← Main layout (sidebar+navbar)
│   ├── auth/                  ← Login, change password
│   ├── dashboard/             ← Dashboard + notifikasi
│   ├── orders/                ← CRUD + print
│   ├── shipments/             ← Pengiriman
│   ├── verifications/         ← Verifikasi penerimaan
│   ├── tracking/              ← Search + public tracking
│   ├── reports/               ← Laporan + PDF template
│   └── admin/                 ← Users, Clinics, Doctors
└── routes/
    ├── web.php                ← Web routes
    └── api.php                ← API routes
```

---

## 🗄️ Struktur Database

```
clinics          → id, code, name, address, city, phone, email
doctors          → id, code, name, clinic_id, specialization, phone
patients         → id, name, clinic_id, doctor_id, date_of_birth
orders           → id, order_number, clinic_id, doctor_id, patient_name,
                   product_type, shade, quantity, deadline, priority, status
order_tracking   → id, order_id, status, notes, updated_by
order_images     → id, order_id, image_path, type
shipments        → id, shipment_number, order_id, courier, tracking_number
delivery_verifications → id, shipment_id, order_id, received_by, signature_path
activity_logs    → id, user_id, action, description, ip_address
users            → id, name, email, role, clinic_id, is_active
```

---

## 🌐 API Endpoints

| Method | Endpoint | Deskripsi |
|---|---|---|
| GET | `/api/orders` | Daftar orders (auth required) |
| GET | `/api/orders/{orderNumber}` | Detail order + tracking (publik) |
| GET | `/api/stats` | Statistik dashboard (auth required) |
| GET | `/api/clinics/{id}/doctors` | Dokter by klinik |

---

## 🎨 Hak Akses Per Role

| Fitur | Admin | Manajemen | Staff Produksi | Staff Pengiriman | Klinik |
|---|:---:|:---:|:---:|:---:|:---:|
| Dashboard | ✅ | ✅ | ✅ | ✅ | ✅ |
| Buat Order | ✅ | ✅ | ✅ | ❌ | ❌ |
| Edit Order | ✅ | ✅ | ✅ | ❌ | ❌ |
| Update Status | ✅ | ✅ | ✅ | ✅ | ❌ |
| Buat Pengiriman | ✅ | ❌ | ❌ | ✅ | ❌ |
| Verifikasi Penerimaan | ✅ | ❌ | ❌ | ❌ | ✅ |
| Laporan | ✅ | ✅ | ✅ | ✅ | ✅ |
| Manajemen User | ✅ | ❌ | ❌ | ❌ | ❌ |
| Manajemen Klinik | ✅ | ✅ | ❌ | ❌ | ❌ |

---

## 🔗 URL Penting

| URL | Deskripsi |
|---|---|
| `/dashboard` | Dashboard utama |
| `/orders` | Daftar order |
| `/orders/create` | Buat order baru |
| `/shipments` | Daftar pengiriman |
| `/verifications` | Verifikasi penerimaan |
| `/tracking` | Cari order (internal) |
| `/track/{orderNumber}` | Tracking publik (tanpa login) |
| `/verify/{orderNumber}` | Verifikasi publik (link dari klinik) |
| `/reports` | Laporan |
| `/admin/users` | Manajemen pengguna |
| `/admin/clinics` | Manajemen klinik |
| `/admin/doctors` | Manajemen dokter |

---

## 🛠️ Perintah Berguna

```bash
# Clear cache
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Optimasi produksi
php artisan optimize
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Backup database (manual)
mysqldump -u root -p asia_dental_lab > backup_$(date +%Y%m%d).sql
```

---

## 🔧 Troubleshooting

**Error: Class not found**
```bash
composer dump-autoload
php artisan clear-compiled
```

**Error: Permission denied (storage)**
```bash
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

**QR Code tidak terbuat:**
- Pastikan ekstensi `gd` atau `imagick` aktif di PHP
- Cek folder `storage/app/public/qrcodes` ada dan writable

**Upload foto gagal:**
- Cek `post_max_size` dan `upload_max_filesize` di `php.ini` (minimal 10M)
- Pastikan `php artisan storage:link` sudah dijalankan

---

## 📦 Package yang Digunakan

| Package | Kegunaan |
|---|---|
| `laravel/framework` | Framework utama |
| `barryvdh/laravel-dompdf` | Export PDF |
| `maatwebsite/excel` | Export Excel |
| `simplesoftwareio/simple-qrcode` | Generate QR Code |
| `laravel/sanctum` | API Authentication |
| `intervention/image` | Image processing |

---

## 📄 Lisensi

MIT License — Asia Dental Laboratory © 2024

---

**Dibuat dengan ❤️ untuk Asia Dental Lab**
