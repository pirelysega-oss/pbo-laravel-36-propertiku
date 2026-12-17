# PropertiKu (Properti Nusantara) — Sistem Informasi & Smart Matching Properti

Aplikasi web berbasis Laravel 12 untuk pengelolaan inventaris properti, pencarian & rekomendasi **Smart Matching**, simulasi cicilan KPR, pengajuan survei, manajemen transaksi, dan pelaporan berbasis peran (`admin` dan `user`).

---

## Fitur Utama

### Publik & Pencari Properti (`guest` / `user`)
- **Katalog Properti & Filter**: Pencarian berdasarkan kata kunci/kode, kota, kategori, jenis (`dijual` / `disewa`), dan pengurutan.
- **Smart Matching Berbasis Database**: Menghitung skor kecocokan (`0%–100%`) seluruh properti tersedia di database berdasarkan budget minimal/maksimal, kota, jenis, kategori, kamar tidur, kamar mandi, dan luas bangunan, lengkap dengan alasan kecocokan dan estimasi cicilan.
- **Detail Properti & Simulasi Cicilan KPR**: Simulasi angsuran bulanan, uang muka, pokok pinjaman, dan total bunga menggunakan `InstallmentCalculator`.
- **Autentikasi & Registrasi**: Login, registrasi akun baru (`role: user`), dan logout dengan proteksi CSRF dan sesi.
- **Favorit Saya & Survei Saya**: Simpan/hapus daftar favorit dan ajukan/batalkan jadwal kunjungan survei properti.
- **Ringkasan Properti (`UserPropertyReport`)**: Rekapitulasi properti tersedia untuk pengguna.

### Administrator (`admin`)
- **Dashboard Statistik**: Ringkasan jumlah properti, properti tersedia, kategori, lokasi, survei menunggu, transaksi, serta akses cepat seluruh menu CRUD.
- **CRUD Properti**: Tambah, edit, cari, filter status (`tersedia`, `terjual`, `disewa`), dan hapus properti (otomatis menghasilkan kode unik `PRP-...` via `PropertyCode`).
- **CRUD Kategori & Lokasi**: Pengelolaan master data kategori dan lokasi dengan proteksi relasi terhadap properti aktif.
- **CRUD Agen & Pengguna**: Pengelolaan akun admin/agen/pengguna beserta role dan nomor telepon.
- **Manajemen Pengajuan Survei**: Filter dan pembaruan status survei (`menunggu`, `disetujui`, `ditolak`, `selesai`).
- **CRUD Transaksi**: Pencatatan dan pembaruan transaksi (`TRX-...`); transaksi berstatus `selesai` otomatis memperbarui status properti melalui `PropertyListing::markAsSold()` / `markAsRented()` dan melempar `InvalidPropertyOperationException` jika properti tidak tersedia.
- **Laporan Inventaris (`AdminPropertyReport`)**: Rekapitulasi nilai total aset, status properti, dan tabel inventaris lengkap (`/laporan`, khusus role `admin`).

---

## Pemetaan 14 Materi PBO

| No | Materi PBO | Implementasi di Project |
|---|---|---|
| 1 | **Class & Object** | `PropertyListing`, `PropertyInquiry`, `InstallmentCalculator`, `SmartMatcher`, `PropertyCode`, `PropertyService`, `ReportService`, `SmartMatchingService`, `TransactionService` |
| 2 | **Property & Method** | Properti & method domain pada `PropertyListing`, `SmartMatcher`, `PropertyInquiry`, dan Eloquent Models |
| 3 | **Constructor** | `PropertyListing::__construct()`, `PropertyInquiry::__construct()`, `SmartMatcher::__construct()`, `AbstractPropertyReport::__construct()` |
| 4 | **Encapsulation** | Properti `private` & `protected` dengan validasi getter/setter pada `PropertyListing`, `PropertyInquiry`, dan `SmartMatcher` |
| 5 | **Inheritance** | `AbstractPropertyReport` diturunkan oleh `AdminPropertyReport` dan `UserPropertyReport` |
| 6 | **Polymorphism** | Override method `generate()` pada `AdminPropertyReport` dan `UserPropertyReport` |
| 7 | **Abstraction** | `abstract class AbstractPropertyReport` dengan method abstrak `generate()` dan helper `summarizeRecords()` |
| 8 | **Interface** | `App\Contracts\Reportable` diimplementasikan oleh `AbstractPropertyReport` |
| 9 | **Static / Final / Trait** | `final class InstallmentCalculator` (`static monthly()` & `simulate()`), `PropertyCode::generate()` (`static`), dan trait `HasFormattedPrice` pada `Property`, `Transaction`, & `AbstractPropertyReport` |
| 10 | **Exception** | `App\Exceptions\InvalidPropertyOperationException` dilempar oleh `PropertyListing`, `PropertyInquiry`, `InstallmentCalculator`, `SmartMatcher` dan ditangani via `try/catch` di Service/Controller |
| 11 | **Relasi Objek & DB** | Relasi Eloquent (`belongsTo` & `hasMany`) pada `User`, `Category`, `Location`, `Property`, `Favorite`, `Inquiry`, `Transaction` |
| 12 | **MVC & Service Layer** | Pemisahan `routes/web.php`, `Controllers`, `Services`, `Domain`, `Models`, dan `Blade Views` |
| 13 | **Testing & Publikasi** | `tests/Unit/DomainPboTest.php`, `tests/Feature/PropertyAccessTest.php`, `tests/Feature/FullApplicationAuditTest.php`, `tests/Feature/ExampleTest.php` |
| 14 | **Dokumentasi** | `README.md` lengkap beserta daftar fitur, pemetaan PBO, skema database, dan panduan menjalankan aplikasi |

---

## Struktur Database & Relasi

Tabel utama:
- `users` (`id`, `name`, `email`, `password`, `role`, `phone`)
- `categories` (`id`, `name`, `description`)
- `locations` (`id`, `city`, `province`, `address`)
- `properties` (`id`, `code`, `title`, `slug`, `description`, `price`, `type`, `status`, `bedrooms`, `bathrooms`, `area`, `image_url`, `category_id`, `location_id`, `agent_id`)
- `favorites` (`id`, `user_id`, `property_id`)
- `inquiries` (`id`, `user_id`, `property_id`, `visit_date`, `message`, `status`)
- `transactions` (`id`, `transaction_code`, `user_id`, `property_id`, `amount`, `transaction_date`, `status`, `notes`)

Relasi Eloquent:
- `Property` `belongsTo` `Category`, `Location`, `User` (`agent_id`) dan `hasMany` `Favorite`, `Inquiry`, `Transaction`
- `Category` & `Location` `hasMany` `Property`
- `User` `hasMany` `Property` (`agent_id`), `Favorite`, `Inquiry`, `Transaction`

---

## Cara Menjalankan Aplikasi

### Prasyarat
- PHP 8.2+ (ekstensi `pdo_sqlite` / `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`)
- Composer

### Langkah Cepat (SQLite - Siap Pakai)
1. Masuk ke folder project:
   ```bash
   cd properti_nusantara_laravel
   ```
2. Jika `vendor` belum terpasang, jalankan:
   ```bash
   composer install
   ```
3. Pastikan file `.env` sudah tersedia (salin dari `.env.example` jika belum ada) dan generate key:
   ```bash
   php artisan key:generate
   ```
4. Jalankan migration dan seeder:
   ```bash
   php artisan migrate --seed
   ```
5. Jalankan server lokal:
   ```bash
   php artisan serve
   ```
6. Buka browser ke `http://127.0.0.1:8000`.

### Opsional: Menggunakan MySQL
Ubah konfigurasi `.env` berikut lalu buat database `properti_nusantara`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=properti_nusantara
DB_USERNAME=root
DB_PASSWORD=
```
Kemudian jalankan `php artisan migrate --seed`.

---

## Akun Demo

| Role | Email | Password |
|---|---|---|
| **Admin** | `admin@properti.test` | `password` |
| **User** | `user@properti.test` | `password` |
| **Agen (Admin)** | `agen@properti.test` | `password` |

---

## Menjalankan Automated Test

```bash
php artisan test
```
Seluruh unit test (`DomainPboTest`) dan feature test (`PropertyAccessTest`, `FullApplicationAuditTest`, `ExampleTest`) menggunakan database SQLite `:memory:` sehingga aman dijalankan kapan saja.
