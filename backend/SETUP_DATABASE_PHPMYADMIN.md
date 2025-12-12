# 🗄️ Setup Database dengan PHPMyAdmin - Jasa Titip Mie Gacoan

## 📋 Langkah-langkah Setup

### 1. Buat Database di PHPMyAdmin

1. **Buka PHPMyAdmin**
   - Buka browser dan ketik: `http://localhost/phpmyadmin`
   - Atau `http://localhost:8080/phpmyadmin` (sesuai port XAMPP/WAMP Anda)

2. **Login ke PHPMyAdmin**
   - Username: `root`
   - Password: (kosongkan atau sesuai password MySQL Anda)
   - Klik "Go" atau tekan Enter

3. **Buat Database Baru**
   - Di sidebar kiri, klik **"New"** atau **"Database"** di menu atas
   - Atau klik ikon **"+"** di samping "New"

4. **Isi Form Database**
   - **Database name:** `mie_gacoan`
   - **Collation:** Pilih `utf8mb4_unicode_ci`
   - Klik tombol **"Create"** atau **"Create database"**

5. **Verifikasi**
   - Database `mie_gacoan` akan muncul di sidebar kiri
   - Jika muncul, berarti database berhasil dibuat ✅

---

### 2. Update Konfigurasi Laravel (.env)

1. **Buka file `.env`** di folder `backend`

2. **Update bagian database:**
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=mie_gacoan
   DB_USERNAME=root
   DB_PASSWORD=
   ```
   
   **Catatan:**
   - `DB_PASSWORD=` biarkan kosong jika MySQL tidak pakai password
   - Jika ada password, isi: `DB_PASSWORD=password_anda`

3. **Save file `.env`**

---

### 3. Test Koneksi Database

**Via Terminal/Command Prompt:**

```bash
cd backend
php artisan migrate:status
```

Jika muncul tabel migrations, berarti koneksi berhasil! ✅

Jika error, cek:
- Pastikan database `mie_gacoan` sudah dibuat
- Pastikan username/password di `.env` benar
- Pastikan MySQL service berjalan di XAMPP/WAMP

---

### 4. Jalankan Migrations

```bash
cd backend
php artisan migrate
```

**Output yang diharapkan:**
```
Running migrations...
  2025_11_02_124147_create_menus_table ................................. DONE
  2025_11_02_124159_create_orders_table ................................ DONE
  2025_11_02_124208_create_order_items_table ............................ DONE
  2025_11_02_123533_create_personal_access_tokens_table ................ DONE
```

✅ **Selesai!** Tables sudah dibuat di database `mie_gacoan`

---

### 5. Seed Data Menu (Optional)

Untuk menambahkan data menu contoh:

```bash
cd backend
php artisan db:seed
```

**Output yang diharapkan:**
```
Seeding database...
  Database\Seeders\MenuSeeder ........................................... DONE
```

✅ Data menu sudah ditambahkan!

---

## ✅ Verifikasi di PHPMyAdmin

1. **Refresh PHPMyAdmin**
   - Klik database `mie_gacoan` di sidebar kiri

2. **Cek Tables**
   - Anda akan melihat tabel-tabel berikut:
     - ✅ `menus` - Daftar menu
     - ✅ `orders` - Data pesanan
     - ✅ `order_items` - Detail item pesanan
     - ✅ `migrations` - Migration history
     - ✅ `cache`, `cache_locks`, `jobs`, `job_batches`, `sessions` - Laravel system tables
     - ✅ `personal_access_tokens` - Untuk authentication

3. **Cek Data Menu**
   - Klik tabel `menus`
   - Klik tab **"Browse"** atau **"View"**
   - Anda akan melihat menu-menu contoh yang sudah di-seed:
     - Mie Gacoan Original
     - Mie Gacoan Extra Spicy
     - Nasi Gacoan Original
     - Es Teh Manis
     - dll

---

## 🔍 Screenshot Guide (Visual)

### Step 1: PHPMyAdmin Login
```
┌─────────────────────────────────────┐
│  PHPMyAdmin                          │
│  ────────────────────────────────    │
│  Username: [root        ]            │
│  Password: [            ]            │
│            [   Go   ]                │
└─────────────────────────────────────┘
```

### Step 2: Create Database
```
Sidebar                    Main Area
┌──────────┐   ┌──────────────────────────────┐
│ New      │   │ Create database              │
│ +        │   │ ─────────────────────────── │
│          │   │ Database name:               │
│          │   │ [mie_gacoan           ]      │
│          │   │                              │
│          │   │ Collation:                    │
│          │   │ [utf8mb4_unicode_ci ▼]       │
│          │   │                              │
│          │   │       [ Create ]             │
└──────────┘   └──────────────────────────────┘
```

### Step 3: Tables Overview
```
┌────────────────────────────────────────────┐
│ mie_gacoan Database                        │
├────────────────────────────────────────────┤
│ Tables:                                    │
│  ✅ menus (8 rows)                         │
│  ✅ orders (0 rows)                        │
│  ✅ order_items (0 rows)                   │
│  ✅ migrations (4 rows)                    │
│  ✅ personal_access_tokens (0 rows)        │
└────────────────────────────────────────────┘
```

---

## 🐛 Troubleshooting

### Error: "Access denied for user 'root'@'localhost'"

**Solusi:**
1. Cek password MySQL di `.env`
2. Jika ada password, update: `DB_PASSWORD=password_anda`
3. Atau buat user baru di PHPMyAdmin:
   - Klik tab **"User accounts"**
   - Klik **"Add user account"**
   - Isi username dan password
   - Berikan privileges untuk database `mie_gacoan`

### Error: "Unknown database 'mie_gacoan'"

**Solusi:**
1. Pastikan database sudah dibuat di PHPMyAdmin
2. Refresh PHPMyAdmin
3. Pastikan nama database di `.env` sama dengan di PHPMyAdmin (case sensitive)

### Error: "SQLSTATE[HY000] [2002] Connection refused"

**Solusi:**
1. Pastikan MySQL service berjalan di XAMPP/WAMP
2. Di XAMPP: Pastikan MySQL di Control Panel berstatus "Running"
3. Cek port MySQL (default: 3306)

### Error: "Table 'menus' already exists"

**Solusi:**
```bash
# Jika table sudah ada tapi mau reset
cd backend
php artisan migrate:fresh --seed
```

⚠️ **PERINGATAN:** Ini akan menghapus semua data!

---

## 📝 Quick Reference

### Perintah Terminal Lengkap:

```bash
# 1. Masuk ke folder backend
cd backend

# 2. Cek status migrations
php artisan migrate:status

# 3. Jalankan migrations (buat tables)
php artisan migrate

# 4. Seed data menu
php artisan db:seed

# 5. Reset database (hapus semua + buat ulang)
php artisan migrate:fresh --seed
```

### File Konfigurasi:

**`.env` file:**
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=mie_gacoan
DB_USERNAME=root
DB_PASSWORD=
```

---

## ✅ Checklist Setup

- [ ] Database `mie_gacoan` dibuat di PHPMyAdmin
- [ ] File `.env` sudah di-update dengan konfigurasi MySQL
- [ ] MySQL service berjalan di XAMPP/WAMP
- [ ] Migrations berhasil dijalankan (`php artisan migrate`)
- [ ] Data menu sudah di-seed (`php artisan db:seed`)
- [ ] Tables muncul di PHPMyAdmin
- [ ] Data menu bisa dilihat di tabel `menus`

---

## 🎉 Selesai!

Database sudah siap digunakan. Sekarang Anda bisa:
- ✅ Mengakses API endpoints
- ✅ Melihat data menu di PHPMyAdmin
- ✅ Membuat order melalui API
- ✅ Melihat order di database

**Selamat! Database setup selesai! 🚀**






