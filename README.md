# BookHub — Laravel

Toko buku online BookHub, dikonversi dari prototipe statis menjadi aplikasi Laravel 11 penuh.

## Prasyarat

- PHP >= 8.2 dengan ekstensi: `pdo_sqlite` (atau `pdo_mysql`), `mbstring`, `openssl`, `tokenizer`, `json`, `ctype`, `fileinfo`
- Composer

## Instalasi

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Buka http://localhost:8000

## Struktur utama

- `app/Http/Controllers/Store` — halaman publik: beranda, katalog, detail buku, keranjang, checkout, pesanan
- `app/Http/Controllers/Admin` — dashboard admin: buku, kategori, pesanan, pelanggan, inventaris, laporan
- `app/Http/Controllers/Auth` — login customer, login admin, registrasi
- `app/Models` — Book, Category, User, Order, OrderItem, Cart, CartItem
- `app/Services/CartService` — keranjang berbasis cookie + tabel database
- `database/migrations` — skema: categories, books, users, orders, order_items, carts, cart_items
- `database/seeders` — data contoh (9 kategori, 16 buku, akun demo, 5 pesanan)
- `resources/views` — Blade: `layouts/`, `store/`, `admin/`, `auth/`, `partials/`, `pagination/`

## Akun demo

- Admin: `admin@bookhub.com` / `admin123`
- Customer: `customer@gmail.com` / `user123`

## Rute penting

| Rute | Keterangan |
|------|------------|
| `/` | Beranda |
| `/buku` | Katalog (filter kategori, pencarian, urutan) |
| `/buku/{id}` | Detail buku |
| `/keranjang` | Keranjang |
| `/checkout` | Checkout |
| `/pesanan` | Pesanan saya |
| `/masuk`, `/daftar` | Login/daftar customer |
| `/masuk/admin` | Login admin |
| `/admin` | Dashboard admin (dilindungi middleware `admin`) |

## Konfigurasi database

Default memakai SQLite (`database/database.sqlite`, dibuat otomatis saat migrate).
Untuk MySQL, isi `DB_HOST`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` di `.env` dan ubah `DB_CONNECTION=mysql`.
