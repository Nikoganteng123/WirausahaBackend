# Setup Midtrans untuk Jasa Titip Mie Gacoan

## Konfigurasi .env

Tambahkan konfigurasi berikut di file `.env`:

```env
# Midtrans Configuration
MIDTRANS_SERVER_KEY=your_server_key_here
MIDTRANS_CLIENT_KEY=your_client_key_here
MIDTRANS_IS_PRODUCTION=false
```

## Cara Mendapatkan Midtrans Keys

1. **Daftar di Midtrans**
   - Kunjungi https://dashboard.midtrans.com/
   - Daftar atau login ke akun Anda

2. **Ambil Server Key dan Client Key**
   - Masuk ke Settings → Access Keys
   - Copy **Server Key** dan **Client Key**
   - Untuk development, gunakan **Sandbox Keys**
   - Untuk production, gunakan **Production Keys**

3. **Update .env**
   ```env
   MIDTRANS_SERVER_KEY=SB-Mid-server-xxxxxxxxxxxxx  # Sandbox Server Key
   MIDTRANS_CLIENT_KEY=SB-Mid-client-xxxxxxxxxxxxx  # Sandbox Client Key
   MIDTRANS_IS_PRODUCTION=false  # Set true untuk production
   ```

## Setup Webhook URL

1. **Untuk Development (Local)**
   - Gunakan tool seperti **ngrok** untuk expose local server
   - Install ngrok: https://ngrok.com/
   - Jalankan: `ngrok http 8000`
   - Copy URL yang diberikan (contoh: `https://abc123.ngrok.io`)
   - Di Midtrans Dashboard → Settings → Configuration → Payment Notification URL
   - Masukkan: `https://abc123.ngrok.io/api/webhook/payment`

2. **Untuk Production**
   - Di Midtrans Dashboard → Settings → Configuration → Payment Notification URL
   - Masukkan: `https://yourdomain.com/api/webhook/payment`

## Testing Payment Flow

1. Buat order melalui API: `POST /api/orders`
2. Generate payment token: `POST /api/payment` dengan `order_id`
3. Gunakan `snap_token` di frontend untuk buka Midtrans payment popup
4. Test pembayaran dengan menggunakan card test dari Midtrans:
   - Card Number: `4811111111111114`
   - CVV: `123`
   - Expiry: Bulan/tahun apapun di masa depan
5. Setelah pembayaran, webhook akan otomatis update status order

## Status Transaksi Midtrans

- `pending` - Pembayaran masih pending
- `settlement` - Pembayaran berhasil
- `capture` - Pembayaran berhasil (untuk credit card)
- `deny` - Pembayaran ditolak
- `expire` - Waktu pembayaran habis
- `cancel` - Pembayaran dibatalkan

## Troubleshooting

1. **Snap Token tidak muncul**
   - Pastikan Server Key sudah benar di `.env`
   - Check apakah `MIDTRANS_IS_PRODUCTION` sesuai dengan key yang digunakan

2. **Webhook tidak terpanggil**
   - Pastikan webhook URL sudah dikonfigurasi di Midtrans Dashboard
   - Untuk local, pastikan menggunakan ngrok atau tool serupa
   - Check logs di `storage/logs/laravel.log`

3. **Order status tidak update**
   - Check apakah webhook endpoint bisa diakses dari Midtrans
   - Verify signature (uncomment di PaymentController untuk production)






