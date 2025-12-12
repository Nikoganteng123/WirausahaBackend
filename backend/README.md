# Laravel API Backend

Backend API untuk aplikasi Vue.js yang berjalan di `http://localhost:3000`.

## Setup Awal

1. **Install Dependencies**
   ```bash
   composer install
   ```

2. **Setup Environment**
   - Salin file `.env.example` menjadi `.env` (jika belum ada)
   - Generate application key:
     ```bash
     php artisan key:generate
     ```

3. **Konfigurasi Database**

   **Opsi 1: SQLite (Default - untuk development cepat)**
   - File `.env` sudah dikonfigurasi dengan `DB_CONNECTION=sqlite`
   - Database file: `database/database.sqlite` (sudah dibuat otomatis)

   **Opsi 2: MySQL**
   - Update file `.env`:
     ```env
     DB_CONNECTION=mysql
     DB_HOST=127.0.0.1
     DB_PORT=3306
     DB_DATABASE=laravel
     DB_USERNAME=root
     DB_PASSWORD=
     ```
   - Buat database di MySQL terlebih dahulu

   **Opsi 3: PostgreSQL**
   - Update file `.env`:
     ```env
     DB_CONNECTION=pgsql
     DB_HOST=127.0.0.1
     DB_PORT=5432
     DB_DATABASE=laravel
     DB_USERNAME=postgres
     DB_PASSWORD=
     ```
   - Buat database di PostgreSQL terlebih dahulu

4. **Run Migrations & Seeders**
   ```bash
   php artisan migrate
   php artisan db:seed
   ```
   Seeder akan menambahkan menu contoh (Mie Gacoan, Nasi Gacoan, Minuman)

5. **Setup Midtrans** (Lihat `MIDTRANS_SETUP.md` untuk detail)
   - Tambahkan konfigurasi di `.env`:
     ```env
     MIDTRANS_SERVER_KEY=your_server_key
     MIDTRANS_CLIENT_KEY=your_client_key
     MIDTRANS_IS_PRODUCTION=false
     ```

6. **Jalankan Server**
   ```bash
   php artisan serve
   ```
   Server akan berjalan di `http://localhost:8000`

## Konfigurasi CORS

CORS sudah dikonfigurasi untuk mengizinkan request dari frontend Vue.js di `http://localhost:3000`.

Konfigurasi ada di:
- `bootstrap/app.php` - Middleware configuration
- `config/sanctum.php` - Stateful domains configuration
- `.env` - Environment variables (tambahkan jika belum ada):
  ```env
  APP_URL=http://localhost:8000
  FRONTEND_URL=http://localhost:3000
  SANCTUM_STATEFUL_DOMAINS=localhost,localhost:3000,127.0.0.1,127.0.0.1:8000
  ```

## API Routes

Semua API routes berada di `routes/api.php` dan diakses melalui prefix `/api`:

### Menu
- `GET /api/menus` - Ambil semua menu

### Order
- `POST /api/orders` - Buat order baru dari data keranjang
  ```json
  {
    "nama_pemesan": "John Doe",
    "items": [
      {
        "menu_id": 1,
        "quantity": 2
      }
    ]
  }
  ```

### Payment (Midtrans)
- `POST /api/payment` - Generate Snap Token untuk pembayaran
  ```json
  {
    "order_id": 1
  }
  ```
  Response:
  ```json
  {
    "success": true,
    "snap_token": "xxxx-xxxx-xxxx",
    "order": {...}
  }
  ```

### Webhook
- `POST /api/webhook/payment` - Endpoint untuk menerima notifikasi dari Midtrans

### Admin Panel
- `GET /api/admin/orders` - Lihat semua order dengan filter
  - Query params: `?status=success`, `?paid_only=true`, `?unpaid_only=true`
- `GET /api/admin/orders/{id}` - Lihat detail order tertentu

### Lainnya
- `GET /api/health` - Health check endpoint

## Authentication dengan Sanctum

Laravel Sanctum sudah diinstall dan dikonfigurasi. Untuk menggunakan authentication:

1. User model sudah menggunakan `HasApiTokens` trait
2. Middleware `auth:sanctum` tersedia untuk protecting routes
3. Frontend dapat mengirim request dengan:
   - Cookie-based authentication (untuk SPA)
   - Token-based authentication (untuk mobile apps)

## Struktur Project

```
backend/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   ├── Models/
│   └── Providers/
├── routes/
│   ├── api.php      # API routes
│   └── web.php      # Web routes
├── database/
│   ├── migrations/
│   └── seeders/
└── config/
```

## Fitur Aplikasi Jasa Titip Mie Gacoan

- ✅ Manajemen menu (Mie Gacoan, Nasi Gacoan, Minuman)
- ✅ Sistem pemesanan dengan keranjang belanja
- ✅ Integrasi pembayaran Midtrans (Snap Payment)
- ✅ Webhook untuk update status pembayaran otomatis
- ✅ Tracking status order (pending, success, failed)

## Struktur Database

### Tables
- `menus` - Daftar menu makanan dan minuman
- `orders` - Data pesanan
- `order_items` - Detail item dalam setiap pesanan

### Models
- `Menu` - Model untuk menu
- `Order` - Model untuk order
- `OrderItem` - Model untuk order item

## Catatan Penting

- Backend berjalan di port **8000**
- Frontend Vue.js berjalan di port **3000**
- Frontend sudah dikonfigurasi dengan proxy ke `/api` → `http://localhost:8000`
- Pastikan kedua server (frontend & backend) berjalan bersamaan untuk development
- Untuk testing Midtrans di local, gunakan ngrok untuk expose webhook URL
- Lihat `MIDTRANS_SETUP.md` untuk panduan setup Midtrans lengkap
