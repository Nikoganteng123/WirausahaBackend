# 📡 API Documentation - Jasa Titip Mie Gacoan

**Base URL:** `http://localhost:8000/api`  
**Content-Type:** `application/json`  
**Accept:** `application/json`

---

## 🔑 Konfigurasi Frontend

Tambahkan di file `.env` atau `config` frontend:

```env
VITE_API_URL=http://localhost:8000/api
VITE_MIDTRANS_CLIENT_KEY=your_client_key_here
```

Atau di `vite.config.js`:
```js
define: {
  'process.env.VITE_API_URL': JSON.stringify('http://localhost:8000/api'),
  'process.env.VITE_MIDTRANS_CLIENT_KEY': JSON.stringify('your_client_key_here')
}
```

---

## 📋 Daftar Endpoint

1. [GET /api/menus](#1-get-apimenus)
2. [POST /api/orders](#2-post-apiorders)
3. [POST /api/payment](#3-post-apipayment)
4. [GET /api/admin/orders](#4-get-apiadminorders) *(Optional - untuk admin)*
5. [GET /api/health](#5-get-apihealth)

---

## 1. GET /api/menus

Mengambil semua menu yang tersedia.

### Request

```http
GET /api/menus
```

### Response Success (200)

```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "kategori": "Mie Gacoan",
      "nama": "Mie Gacoan Original",
      "harga": "15000.00",
      "level_opsional": "Level 1-5",
      "created_at": "2024-11-02T12:00:00.000000Z",
      "updated_at": "2024-11-02T12:00:00.000000Z"
    },
    {
      "id": 2,
      "kategori": "Mie Gacoan",
      "nama": "Mie Gacoan Extra Spicy",
      "harga": "16000.00",
      "level_opsional": "Level 1-10",
      "created_at": "2024-11-02T12:00:00.000000Z",
      "updated_at": "2024-11-02T12:00:00.000000Z"
    },
    {
      "id": 3,
      "kategori": "Nasi Gacoan",
      "nama": "Nasi Gacoan Original",
      "harga": "14000.00",
      "level_opsional": "Level 1-5",
      "created_at": "2024-11-02T12:00:00.000000Z",
      "updated_at": "2024-11-02T12:00:00.000000Z"
    },
    {
      "id": 4,
      "kategori": "Minuman",
      "nama": "Es Teh Manis",
      "harga": "5000.00",
      "level_opsional": null,
      "created_at": "2024-11-02T12:00:00.000000Z",
      "updated_at": "2024-11-02T12:00:00.000000Z"
    }
  ]
}
```

### Contoh Implementasi (Vue.js)

```js
// services/menuService.js
import axios from 'axios'

const api = axios.create({
  baseURL: import.meta.env.VITE_API_URL || 'http://localhost:8000/api',
  headers: {
    'Content-Type': 'application/json',
    'Accept': 'application/json'
  }
})

export const menuService = {
  async getAllMenus() {
    try {
      const response = await api.get('/menus')
      return response.data.data
    } catch (error) {
      console.error('Error fetching menus:', error)
      throw error
    }
  },
  
  getMenusByCategory(menus, category) {
    return menus.filter(menu => menu.kategori === category)
  }
}
```

### Error Handling

```js
try {
  const menus = await menuService.getAllMenus()
  // Use menus
} catch (error) {
  if (error.response) {
    // Server responded with error
    console.error('Server error:', error.response.data)
  } else if (error.request) {
    // Request made but no response
    console.error('Network error:', error.request)
    // Fallback ke data lokal jika diperlukan
  } else {
    console.error('Error:', error.message)
  }
}
```

---

## 2. POST /api/orders

Membuat order baru dari data keranjang.

### Request

```http
POST /api/orders
Content-Type: application/json

{
  "nama_pemesan": "John Doe",
  "items": [
    {
      "menu_id": 1,
      "quantity": 2
    },
    {
      "menu_id": 3,
      "quantity": 1
    }
  ]
}
```

### Request Body Fields

| Field | Type | Required | Description |
|-------|------|----------|-------------|
| `nama_pemesan` | string | ✅ Yes | Nama pemesan |
| `items` | array | ✅ Yes | Array of order items |
| `items[].menu_id` | integer | ✅ Yes | ID menu dari `/api/menus` |
| `items[].quantity` | integer | ✅ Yes | Jumlah item (min: 1) |

### Response Success (201)

```json
{
  "success": true,
  "message": "Order berhasil dibuat",
  "data": {
    "id": 1,
    "nama_pemesan": "John Doe",
    "total_amount": "45500.00",
    "status": "pending",
    "payment_id": null,
    "midtrans_order_id": null,
    "created_at": "2024-11-02T20:00:00.000000Z",
    "updated_at": "2024-11-02T20:00:00.000000Z",
    "order_items": [
      {
        "id": 1,
        "order_id": 1,
        "menu_id": 1,
        "quantity": 2,
        "subtotal": "30000.00",
        "created_at": "2024-11-02T20:00:00.000000Z",
        "updated_at": "2024-11-02T20:00:00.000000Z",
        "menu": {
          "id": 1,
          "kategori": "Mie Gacoan",
          "nama": "Mie Gacoan Original",
          "harga": "15000.00",
          "level_opsional": "Level 1-5",
          "created_at": "2024-11-02T12:00:00.000000Z",
          "updated_at": "2024-11-02T12:00:00.000000Z"
        }
      },
      {
        "id": 2,
        "order_id": 1,
        "menu_id": 3,
        "quantity": 1,
        "subtotal": "15500.00",
        "created_at": "2024-11-02T20:00:00.000000Z",
        "updated_at": "2024-11-02T20:00:00.000000Z",
        "menu": {
          "id": 3,
          "kategori": "Nasi Gacoan",
          "nama": "Nasi Gacoan Original",
          "harga": "15500.00",
          "level_opsional": "Level 1-5",
          "created_at": "2024-11-02T12:00:00.000000Z",
          "updated_at": "2024-11-02T12:00:00.000000Z"
        }
      }
    ]
  }
}
```

**⚠️ PENTING:** Simpan `data.id` dari response ini untuk digunakan di endpoint `/api/payment`

### Response Error (422) - Validation Error

```json
{
  "success": false,
  "message": "Validation error",
  "errors": {
    "nama_pemesan": [
      "The nama pemesan field is required."
    ],
    "items": [
      "The items field is required."
    ],
    "items.0.menu_id": [
      "The selected items.0.menu_id is invalid."
    ]
  }
}
```

### Response Error (500) - Server Error

```json
{
  "success": false,
  "message": "Gagal membuat order",
  "error": "Error message details"
}
```

### Contoh Implementasi (Vue.js)

```js
// services/orderService.js
import api from './api' // axios instance yang sama

export const orderService = {
  async createOrder(orderData) {
    try {
      // Format data dari cart ke format yang diharapkan API
      const payload = {
        nama_pemesan: orderData.customerName, // dari form input
        items: orderData.cartItems.map(item => ({
          menu_id: item.id, // ID dari menu
          quantity: item.quantity
        }))
      }
      
      const response = await api.post('/orders', payload)
      return response.data.data // Return order object dengan id
    } catch (error) {
      if (error.response) {
        // Validation errors
        if (error.response.status === 422) {
          throw new Error(error.response.data.message + ': ' + 
            JSON.stringify(error.response.data.errors))
        }
        throw new Error(error.response.data.message || 'Gagal membuat order')
      }
      throw new Error('Network error: Tidak bisa terhubung ke server')
    }
  }
}
```

### Contoh Penggunaan di Component

```vue
<script setup>
import { ref } from 'vue'
import { orderService } from '@/services/orderService'
import { useCartStore } from '@/stores/cart'

const cartStore = useCartStore()
const customerName = ref('')
const isLoading = ref(false)
const error = ref(null)

const handleCheckout = async () => {
  // Validasi
  if (!customerName.value.trim()) {
    error.value = 'Nama pemesan harus diisi'
    return
  }
  
  if (cartStore.cartItems.length === 0) {
    error.value = 'Keranjang kosong'
    return
  }
  
  isLoading.value = true
  error.value = null
  
  try {
    // 1. Create order
    const order = await orderService.createOrder({
      customerName: customerName.value,
      cartItems: cartStore.cartItems
    })
    
    console.log('Order created:', order)
    // order.id akan digunakan untuk payment
    
    // 2. Lanjut ke payment (lihat section berikutnya)
    // ...
    
  } catch (err) {
    error.value = err.message
  } finally {
    isLoading.value = false
  }
}
</script>
```

---

## 3. POST /api/payment

Generate Snap Token untuk pembayaran Midtrans.

### Request

```http
POST /api/payment
Content-Type: application/json

{
  "order_id": 1
}
```

### Request Body Fields

| Field | Type | Required | Description |
|-------|------|----------|-------------|
| `order_id` | integer | ✅ Yes | ID order dari response `/api/orders` |

### Response Success (200)

```json
{
  "success": true,
  "snap_token": "xxxx-xxxx-xxxx-xxxx-xxxx",
  "order": {
    "id": 1,
    "nama_pemesan": "John Doe",
    "total_amount": "45500.00",
    "status": "pending",
    "midtrans_order_id": "ORDER-1-1698923456",
    "created_at": "2024-11-02T20:00:00.000000Z",
    "updated_at": "2024-11-02T20:00:00.000000Z"
  }
}
```

**⚠️ PENTING:** Gunakan `snap_token` untuk membuka Midtrans payment dialog

### Response Error (400)

```json
{
  "success": false,
  "message": "Order sudah dibayar"
}
```

### Response Error (404)

```json
{
  "success": false,
  "message": "Order not found"
}
```

### Contoh Implementasi (Vue.js)

```js
// services/paymentService.js
import api from './api'

export const paymentService = {
  async createTransaction(orderId) {
    try {
      const response = await api.post('/payment', {
        order_id: orderId
      })
      return {
        snapToken: response.data.snap_token,
        order: response.data.order
      }
    } catch (error) {
      if (error.response) {
        throw new Error(error.response.data.message || 'Gagal membuat transaksi')
      }
      throw new Error('Network error')
    }
  }
}
```

### Integrasi Midtrans Snap.js

#### 1. Load Midtrans Script

```vue
<script setup>
import { onMounted, onUnmounted } from 'vue'

let snapScript = null

onMounted(() => {
  // Load Midtrans Snap.js script
  snapScript = document.createElement('script')
  snapScript.src = 'https://app.sandbox.midtrans.com/snap/snap.js'
  snapScript.setAttribute('data-client-key', import.meta.env.VITE_MIDTRANS_CLIENT_KEY)
  document.body.appendChild(snapScript)
})

onUnmounted(() => {
  if (snapScript) {
    document.body.removeChild(snapScript)
  }
})
</script>
```

#### 2. Payment Handler

```vue
<script setup>
import { paymentService } from '@/services/paymentService'
import { useRouter } from 'vue-router'

const router = useRouter()

const handlePayment = async (orderId) => {
  try {
    // 1. Get snap_token dari backend
    const { snapToken, order } = await paymentService.createTransaction(orderId)
    
    // 2. Open Midtrans payment dialog
    window.snap.pay(snapToken, {
      onSuccess: (result) => {
        console.log('Payment success:', result)
        // Redirect ke success page
        router.push({
          name: 'Success',
          query: {
            order_id: order.id,
            status: 'success'
          }
        })
      },
      onPending: (result) => {
        console.log('Payment pending:', result)
        // Redirect dengan status pending
        router.push({
          name: 'Success',
          query: {
            order_id: order.id,
            status: 'pending'
          }
        })
      },
      onError: (result) => {
        console.error('Payment error:', result)
        alert('Pembayaran gagal. Silakan coba lagi.')
      },
      onClose: () => {
        console.log('User closed payment dialog')
        // Bisa tambahkan logic jika user tutup dialog
      }
    })
  } catch (error) {
    alert('Gagal memproses pembayaran: ' + error.message)
  }
}
</script>
```

#### 3. Complete Checkout Flow

```vue
<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { orderService } from '@/services/orderService'
import { paymentService } from '@/services/paymentService'
import { useCartStore } from '@/stores/cart'

const router = useRouter()
const cartStore = useCartStore()

const customerName = ref('')
const isLoading = ref(false)

const handleCheckout = async () => {
  isLoading.value = true
  
  try {
    // Step 1: Create order
    const order = await orderService.createOrder({
      customerName: customerName.value,
      cartItems: cartStore.cartItems
    })
    
    // Step 2: Create payment transaction
    const { snapToken } = await paymentService.createTransaction(order.id)
    
    // Step 3: Open Midtrans dialog
    window.snap.pay(snapToken, {
      onSuccess: () => {
        cartStore.clearCart() // Clear cart setelah sukses
        router.push({
          name: 'Success',
          query: { order_id: order.id, status: 'success' }
        })
      },
      onPending: () => {
        router.push({
          name: 'Success',
          query: { order_id: order.id, status: 'pending' }
        })
      },
      onError: () => {
        alert('Pembayaran gagal')
      }
    })
  } catch (error) {
    alert('Error: ' + error.message)
  } finally {
    isLoading.value = false
  }
}
</script>
```

---

## 4. GET /api/admin/orders *(Optional)*

Lihat semua order (untuk admin panel).

### Request

```http
GET /api/admin/orders
GET /api/admin/orders?status=success
GET /api/admin/orders?paid_only=true
GET /api/admin/orders?unpaid_only=true
```

### Query Parameters

| Parameter | Type | Description |
|-----------|------|-------------|
| `status` | string | Filter by status: `pending`, `success`, `failed` |
| `paid_only` | boolean | Hanya order yang sudah dibayar (`status=success`) |
| `unpaid_only` | boolean | Hanya order yang belum dibayar (`status=pending`) |

### Response Success (200)

```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "nama_pemesan": "John Doe",
      "total_amount": "45500.00",
      "status": "success",
      "payment_id": "TXN-xxx",
      "midtrans_order_id": "ORDER-1-1698923456",
      "created_at": "2024-11-02T20:00:00.000000Z",
      "updated_at": "2024-11-02T20:05:00.000000Z",
      "order_items": [
        {
          "id": 1,
          "quantity": 2,
          "subtotal": "30000.00",
          "menu": {
            "id": 1,
            "nama": "Mie Gacoan Original",
            "harga": "15000.00"
          }
        }
      ]
    }
  ],
  "summary": {
    "total": 10,
    "success": 7,
    "pending": 2,
    "failed": 1
  }
}
```

---

## 5. GET /api/health

Health check endpoint untuk testing koneksi.

### Request

```http
GET /api/health
```

### Response Success (200)

```json
{
  "status": "ok",
  "message": "API is running",
  "timestamp": "2024-11-02T20:00:00.000000Z"
}
```

---

## 🔄 Complete Flow Diagram

```
User di Cart Page
    ↓
1. User isi nama pemesan
    ↓
2. User klik "Pesan & Bayar"
    ↓
3. POST /api/orders
   {
     nama_pemesan: "John Doe",
     items: [{ menu_id: 1, quantity: 2 }]
   }
    ↓
4. Terima response: { data: { id: 1, ... } }
    ↓
5. POST /api/payment
   {
     order_id: 1
   }
    ↓
6. Terima response: { snap_token: "xxx-xxx-xxx" }
    ↓
7. window.snap.pay(snap_token, { ... })
    ↓
8. User bayar di Midtrans dialog
    ↓
9. onSuccess callback
    ↓
10. Redirect ke Success page
    ↓
11. Midtrans kirim webhook → POST /api/webhook/payment
    ↓
12. Backend update order status menjadi "success"
```

---

## ⚠️ Error Handling Best Practices

### 1. Network Errors

```js
try {
  const response = await api.get('/menus')
  return response.data.data
} catch (error) {
  if (error.response) {
    // Server responded with error status
    console.error('Server error:', error.response.status, error.response.data)
  } else if (error.request) {
    // Request made but no response (network error)
    console.error('Network error:', error.request)
    // Fallback ke data lokal atau tampilkan pesan
    throw new Error('Tidak bisa terhubung ke server. Periksa koneksi internet Anda.')
  } else {
    // Something else happened
    console.error('Error:', error.message)
  }
  throw error
}
```

### 2. Validation Errors

```js
try {
  const order = await orderService.createOrder(data)
} catch (error) {
  if (error.response?.status === 422) {
    // Validation errors
    const errors = error.response.data.errors
    // Tampilkan error per field
    Object.keys(errors).forEach(field => {
      console.error(`${field}: ${errors[field].join(', ')}`)
    })
  }
}
```

### 3. User-Friendly Error Messages

```js
const getErrorMessage = (error) => {
  if (error.response) {
    switch (error.response.status) {
      case 422:
        return 'Data yang diisi tidak valid. Periksa kembali form Anda.'
      case 400:
        return error.response.data.message || 'Permintaan tidak valid.'
      case 404:
        return 'Data tidak ditemukan.'
      case 500:
        return 'Terjadi kesalahan di server. Silakan coba lagi nanti.'
      default:
        return 'Terjadi kesalahan. Silakan coba lagi.'
    }
  } else if (error.request) {
    return 'Tidak bisa terhubung ke server. Periksa koneksi internet Anda.'
  }
  return 'Terjadi kesalahan yang tidak diketahui.'
}
```

---

## 🧪 Testing Endpoints

### Menggunakan cURL

```bash
# 1. Get menus
curl http://localhost:8000/api/menus

# 2. Create order
curl -X POST http://localhost:8000/api/orders \
  -H "Content-Type: application/json" \
  -d '{
    "nama_pemesan": "Test User",
    "items": [
      {"menu_id": 1, "quantity": 2}
    ]
  }'

# 3. Create payment
curl -X POST http://localhost:8000/api/payment \
  -H "Content-Type: application/json" \
  -d '{"order_id": 1}'

# 4. Health check
curl http://localhost:8000/api/health
```

### Menggunakan Postman/Insomnia

Import collection berikut atau buat manual:

1. **GET Menus**
   - Method: `GET`
   - URL: `http://localhost:8000/api/menus`

2. **POST Order**
   - Method: `POST`
   - URL: `http://localhost:8000/api/orders`
   - Body (JSON):
     ```json
     {
       "nama_pemesan": "John Doe",
       "items": [
         {"menu_id": 1, "quantity": 2}
       ]
     }
     ```

3. **POST Payment**
   - Method: `POST`
   - URL: `http://localhost:8000/api/payment`
   - Body (JSON):
     ```json
     {
       "order_id": 1
     }
     ```

---

## 📝 Notes

1. **CORS**: Backend sudah dikonfigurasi untuk accept request dari `http://localhost:3000`
2. **Format Harga**: Harga dari API dalam format string dengan 2 decimal (contoh: `"15000.00"`)
3. **Order ID**: Simpan `order.id` setelah create order untuk digunakan di payment endpoint
4. **Snap Token**: Token dari payment endpoint digunakan sekali saja, tidak bisa digunakan ulang
5. **Status Order**: 
   - `pending` - Belum dibayar
   - `success` - Sudah dibayar (update otomatis via webhook)
   - `failed` - Pembayaran gagal/dibatalkan

---

## 🆘 Troubleshooting

### Error: "Network Error" atau "CORS Error"
- Pastikan backend berjalan di `http://localhost:8000`
- Check apakah CORS sudah dikonfigurasi di backend
- Pastikan frontend menggunakan proxy atau `VITE_API_URL` yang benar

### Error: "Validation error"
- Pastikan semua field required sudah diisi
- Check format data sesuai dengan yang diharapkan
- Pastikan `menu_id` ada di database (sudah di-seed)

### Error: "Snap token tidak muncul"
- Pastikan Midtrans keys sudah dikonfigurasi di backend `.env`
- Check console browser untuk error dari Midtrans script
- Pastikan Midtrans script sudah di-load sebelum memanggil `window.snap.pay()`

### Order status tidak update setelah pembayaran
- Pastikan webhook URL sudah dikonfigurasi di Midtrans Dashboard
- Untuk development, gunakan ngrok untuk expose local server
- Check logs di `backend/storage/logs/laravel.log`

---

**Version:** 1.0.0  
**Last Updated:** November 2024  
**Contact:** Backend Developer






