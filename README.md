NAMA: FIRELY ADIS SETYO SEGA
KELAS: A
# Properti Nusantara

Aplikasi manajemen properti berbasis Laravel.

## Deskripsi
Properti Nusantara merupakan aplikasi berbasis web yang dikembangkan untuk membantu pengelolaan informasi dan data properti.

## Teknologi
- PHP
- Laravel
- MySQL
- HTML
- CSS
- JavaScript
- Vite

## Struktur Repository

```text
properti_nusantara_laravel_source/
├── .vscode/
├── _laravel_skeleton/
├── properti_nusantara_laravel/
└── README.md
```

## Instalasi

1. Clone repository:

```bash
git clone https://github.com/pirelysega-oss/pbo-laravel-36-propertiku.git
```

2. Masuk ke folder proyek:

```bash
cd pbo-laravel-36-propertiku/properti_nusantara_laravel
```

3. Install dependency:

```bash
composer install
npm install
```

4. Salin file environment:

```bash
cp .env.example .env
```

Untuk Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

5. Generate application key:

```bash
php artisan key:generate
```

6. Atur konfigurasi database di file `.env`.

7. Jalankan migrasi:

```bash
php artisan migrate
```

8. Jalankan aplikasi:

```bash
php artisan serve
```

9. Jalankan Vite:

```bash
npm run dev
```

## Repository

https://github.com/pirelysega-oss/pbo-laravel-36-propertiku
