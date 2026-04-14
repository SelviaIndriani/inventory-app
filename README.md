# Sistem Manajemen Inventaris

Aplikasi manajemen inventaris sederhana menggunakan **Laravel 13** + **Livewire 4** + **Tailwind CSS v4**.

## Fitur

- Daftar produk dengan kolom: Nama, Kategori, Stok, Harga
- Pencarian real-time berdasarkan nama produk
- Tambah & edit produk via modal (tanpa page refresh)
- Hapus produk dengan konfirmasi modal
- Validasi form (nama min 3 karakter, stok angka positif, harga wajib diisi)
- Pagination

## Cara Menjalankan

### Prasyarat
- PHP >= 8.3
- Composer
- Node.js & NPM

### Langkah Instalasi

```bash
# 1. Clone repositori
git clone <repo-url>
cd inventory-app

# 2. Install dependensi PHP
composer install

# 3. Salin file environment
cp .env.example .env

# 4. Generate app key
php artisan key:generate

# 5. Buat file database SQLite
touch database/database.sqlite

# 6. Jalankan migrasi dan seeder
php artisan migrate --seed

# 7. Install dependensi Node & build assets
npm install
npm run build

# 8. Jalankan server
php artisan serve
```

Buka browser di `http://localhost:8000`

### Development (dengan hot reload)

```bash
# Terminal 1
php artisan serve

# Terminal 2
npm run dev
```

## Stack Teknologi

| Teknologi | Versi |
|-----------|-------|
| Laravel | 13.x |
| Livewire | 4.x |
| Tailwind CSS | 4.x |
| Database | SQLite |
| PHP | 8.3+ |
