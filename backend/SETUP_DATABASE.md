# 🗄️ Setup Database - Jasa Titip Mie Gacoan

## Opsi 1: SQLite (Default - Paling Mudah) ✅

**Tidak perlu membuat database manual!** SQLite menggunakan file database.

### Langkah-langkah:

1. **Pastikan file database ada:**
   ```bash
   # File sudah otomatis dibuat di: backend/database/database.sqlite
   ```

2. **Jalankan migrations:**
   ```bash
   cd backend
   php artisan migrate
   ```

3. **Seed data menu (optional):**
   ```bash
   php artisan db:seed
   ```

**Selesai!** Database sudah siap digunakan.

---

## Opsi 2: MySQL

### Langkah-langkah:

1. **Buat database di MySQL:**

   **Cara 1: Via MySQL Command Line**
   ```bash
   mysql -u root -p
   ```
   
   Lalu di MySQL prompt:
   ```sql
   CREATE DATABASE mie_gacoan CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   EXIT;
   ```

   **Cara 2: Via PHPMyAdmin**
   - Buka http://localhost/phpmyadmin
   - Klik "New" atau "Database"
   - Nama database: `mie_gacoan`
   - Collation: `utf8mb4_unicode_ci`
   - Klik "Create"

2. **Update file `.env`:**
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=mie_gacoan
   DB_USERNAME=root
   DB_PASSWORD=        # Isi jika ada password
   ```

3. **Jalankan migrations:**
   ```bash
   cd backend
   php artisan migrate
   ```

4. **Seed data menu (optional):**
   ```bash
   php artisan db:seed
   ```

---

## Opsi 3: PostgreSQL

### Langkah-langkah:

1. **Buat database di PostgreSQL:**

   **Via psql Command Line:**
   ```bash
   psql -U postgres
   ```
   
   Lalu di PostgreSQL prompt:
   ```sql
   CREATE DATABASE mie_gacoan;
   \q
   ```

   **Via pgAdmin:**
   - Buka pgAdmin
   - Klik kanan "Databases" → "Create" → "Database"
   - Name: `mie_gacoan`
   - Owner: `postgres`
   - Klik "Save"

2. **Update file `.env`:**
   ```env
   DB_CONNECTION=pgsql
   DB_HOST=127.0.0.1
   DB_PORT=5432
   DB_DATABASE=mie_gacoan
   DB_USERNAME=postgres
   DB_PASSWORD=        # Isi jika ada password
   ```

3. **Jalankan migrations:**
   ```bash
   cd backend
   php artisan migrate
   ```

4. **Seed data menu (optional):**
   ```bash
   php artisan db:seed
   ```

---

## 📋 Perintah Terminal Lengkap

### Untuk SQLite (Current Setup):

```bash
# Masuk ke folder backend
cd backend

# Jalankan migrations (buat semua tabel)
php artisan migrate

# Seed data menu contoh
php artisan db:seed

# Check apakah sudah berhasil
php artisan tinker
>>> App\Models\Menu::count()
# Harusnya return angka > 0 jika seed berhasil
```

### Untuk MySQL/PostgreSQL:

```bash
# 1. Buat database dulu (lihat langkah di atas)

# 2. Update .env (ganti DB_CONNECTION)

# 3. Masuk ke folder backend
cd backend

# 4. Jalankan migrations
php artisan migrate

# 5. Seed data menu
php artisan db:seed

# 6. Test
php artisan tinker
>>> App\Models\Menu::count()
```

---

## ✅ Verifikasi Database

### Check apakah tables sudah dibuat:

```bash
cd backend
php artisan tinker
```

Lalu di tinker:
```php
// Check menu
App\Models\Menu::count()
// Harusnya return angka menu yang sudah di-seed

// Check apakah bisa query
App\Models\Menu::first()
// Harusnya return menu pertama

// Check order table
DB::table('orders')->get()
// Harusnya return empty array (belum ada order)
```

### Via Database Tool:

**SQLite:**
- Buka file: `backend/database/database.sqlite`
- Gunakan tool seperti: DB Browser for SQLite, VS Code Extension, atau SQLite Viewer online

**MySQL:**
- Buka phpMyAdmin: http://localhost/phpmyadmin
- Pilih database `mie_gacoan`
- Lihat tables: `menus`, `orders`, `order_items`

**PostgreSQL:**
- Buka pgAdmin
- Pilih database `mie_gacoan`
- Lihat tables di "Schemas" → "public" → "Tables"

---

## 🔄 Reset Database (Hapus semua data)

```bash
cd backend

# Rollback semua migrations (hapus semua tables)
php artisan migrate:rollback

# Atau reset dan jalankan ulang
php artisan migrate:fresh

# Reset + seed ulang
php artisan migrate:fresh --seed
```

⚠️ **PERINGATAN:** `migrate:fresh` akan menghapus semua data!

---

## 🐛 Troubleshooting

### Error: "Database tidak ditemukan"

**MySQL:**
```bash
# Pastikan database sudah dibuat
mysql -u root -p -e "SHOW DATABASES;"
# Cek apakah `mie_gacoan` ada di list

# Jika belum, buat dulu
mysql -u root -p -e "CREATE DATABASE mie_gacoan;"
```

**PostgreSQL:**
```bash
# Cek apakah database ada
psql -U postgres -l
# Cek apakah `mie_gacoan` ada di list

# Jika belum, buat dulu
createdb -U postgres mie_gacoan
```

### Error: "Access denied"

**MySQL:**
- Pastikan username dan password di `.env` benar
- Cek apakah user punya akses ke database

**PostgreSQL:**
- Pastikan password di `.env` benar
- Cek file `pg_hba.conf` untuk authentication

### Error: "Table already exists"

```bash
# Jika table sudah ada tapi mau reset
php artisan migrate:fresh --seed
```

---

## 💡 Rekomendasi

- **Development:** Gunakan **SQLite** (paling mudah, tidak perlu setup)
- **Production:** Gunakan **MySQL** atau **PostgreSQL** (lebih robust)

---

## 📝 Catatan

1. **SQLite file:** `backend/database/database.sqlite` (sudah dibuat otomatis)
2. **MySQL database:** Harus dibuat manual sebelum migrate
3. **PostgreSQL database:** Harus dibuat manual sebelum migrate
4. **Seed data:** Menu contoh akan ditambahkan setelah `php artisan db:seed`

**Sekarang Anda bisa pilih opsi mana yang ingin digunakan!**






