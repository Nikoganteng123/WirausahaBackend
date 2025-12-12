# 📚 Dokumentasi Teknis - Website Jasa Titip Mie Gacoan

## 📖 Daftar Isi

1. [Overview](#overview)
2. [Arsitektur Aplikasi](#arsitektur-aplikasi)
3. [Struktur File Detail](#struktur-file-detail)
4. [Flow Aplikasi](#flow-aplikasi)
5. [API Integration](#api-integration)
6. [State Management](#state-management)
7. [Routing](#routing)
8. [Pembayaran Midtrans](#pembayaran-midtrans)

---

## 🎯 Overview

Aplikasi web untuk jasa titip Mie Gacoan yang memungkinkan user untuk:
1. Melihat daftar menu berdasarkan kategori
2. Menambah item ke keranjang
3. Melakukan checkout dan pembayaran via Midtrans
4. Melihat konfirmasi pesanan

**Tech Stack Frontend:**
- Vue.js 3 (Composition API)
- Vue Router 4
- Vite 5
- Axios
- Midtrans Snap.js

**Tech Stack Backend:**
- Laravel 12
- Laravel Sanctum (Authentication)
- Midtrans PHP SDK
- SQLite/MySQL/PostgreSQL

---

## 🏗️ Arsitektur Aplikasi

```
┌─────────────────────────────────────┐
│         Browser (User)              │
└──────────────┬──────────────────────┘
               │
               ▼
┌─────────────────────────────────────┐
│      Vue.js Frontend (Port 3000)     │
│  ┌──────────────────────────────┐    │
│  │  Router (Vue Router)        │    │
│  └──────────────────────────────┘    │
│  ┌──────────────────────────────┐    │
│  │  Views (Menu/Cart/Success)    │    │
│  └──────────────────────────────┘    │
│  ┌──────────────────────────────┐    │
│  │  Services (API Calls)        │    │
│  └──────────────────────────────┘    │
│  ┌──────────────────────────────┐    │
│  │  Stores (Cart State)         │    │
│  └──────────────────────────────┘    │
└──────────────┬──────────────────────┘
               │ HTTP/Axios
               │ Proxy: /api → http://localhost:8000
               ▼
┌─────────────────────────────────────┐
│    Laravel Backend API (Port 8000)  │
│  ┌──────────────────────────────┐    │
│  │  Controllers                │    │
│  │  - MenuController           │    │
│  │  - OrderController          │    │
│  │  - PaymentController        │    │
│  │  - AdminController          │    │
│  └──────────────────────────────┘    │
│  ┌──────────────────────────────┐    │
│  │  Models                      │    │
│  │  - Menu                      │    │
│  │  - Order                     │    │
│  │  - OrderItem                 │    │
│  └──────────────────────────────┘    │
│  ┌──────────────────────────────┐    │
│  │  Database                    │    │
│  │  - menus                     │    │
│  │  - orders                    │    │
│  │  - order_items              │    │
│  └──────────────────────────────┘    │
└──────────────┬──────────────────────┘
               │ Webhook POST
               ▼
┌─────────────────────────────────────┐
│      Midtrans Payment Gateway        │
│  ┌──────────────────────────────┐    │
│  │  Payment Notification         │    │
│  │  → POST /api/webhook/payment  │    │
│  └──────────────────────────────┘    │
└──────────────────────────────────────┘
```

---

## 📁 Struktur File Detail

### Frontend (`/src/services/`)

#### `api.js`
Konfigurasi Axios dengan base URL dari environment variable.

**Kegunaan:**
- Centralized API configuration
- Auto include headers (Content-Type, Accept)
- Base URL dari `VITE_API_URL`

#### `menuService.js`
Service untuk operasi menu.

**Methods:**
- `getAllMenus()` - Ambil semua menu dari API
- `getMenusByCategory(category)` - Filter menu by kategori

**Contoh:**
```js
import api from './api'

export const menuService = {
  async getAllMenus() {
    const response = await api.get('/menus')
    return response.data.data
  },
  
  getMenusByCategory(menus, category) {
    return menus.filter(menu => menu.kategori === category)
  }
}
```

#### `orderService.js`
Service untuk operasi order dan pembayaran.

**Methods:**
- `createOrder(orderData)` - Buat order dan dapatkan snap_token

**Contoh:**
```js
import api from './api'

export const orderService = {
  async createOrder(orderData) {
    const response = await api.post('/orders', {
      nama_pemesan: orderData.customerName,
      items: orderData.items.map(item => ({
        menu_id: item.id,
        quantity: item.quantity
      }))
    })
    return response.data.data
  }
}
```

### Frontend (`/src/stores/`)

#### `cart.js`
Cart state management menggunakan Vue 3 Composition API.

**State:**
```js
const cartItems = ref([]) // Reactive array
```

**Functions:**
- `addToCart(menu)` - Tambah item, increment jika sudah ada
- `updateQuantity(id, quantity)` - Update jumlah, remove jika <= 0
- `removeFromCart(id)` - Hapus item
- `clearCart()` - Kosongkan semua

**Computed:**
- `totalPrice` - Total harga semua item
- `totalItems` - Total jumlah item (quantity)

### Frontend (`/src/views/`)

#### `Menu.vue`
Halaman utama menampilkan menu.

**Features:**
- Category tabs (Mie Gacoan, Nasi Gacoan, Minuman)
- Grid layout untuk menu items
- Loading & error states
- Fallback ke data lokal jika API error
- "Tambah ke Keranjang" button

**Lifecycle:**
- `onMounted()` → Load menus dari API: `GET /api/menus`

#### `Cart.vue`
Halaman keranjang belanja.

**Features:**
- List semua item di cart
- Quantity controls (+, -)
- Remove item
- Total price calculation
- Form nama pemesan
- "Pesan & Bayar" button
- Midtrans Snap.js integration

**Flow:**
1. User isi nama pemesan
2. User klik "Pesan & Bayar"
3. `handleCheckout()` → POST `/api/orders`
4. Terima response dengan `order` (termasuk `id`)
5. POST `/api/payment` dengan `order_id`
6. Terima `snap_token`
7. `window.snap.pay(token)`
8. Callback handler → Redirect ke Success

#### `Success.vue`
Halaman konfirmasi setelah pembayaran.

**Features:**
- Success icon & message
- Order ID display
- Status message (pending/success)
- "Kembali ke Menu" button

### Backend (`/app/Http/Controllers/`)

#### `MenuController.php`
**Method:**
- `index()` - GET `/api/menus` - Return semua menu

#### `OrderController.php`
**Method:**
- `store()` - POST `/api/orders` - Buat order baru
  - Validasi: `nama_pemesan`, `items` (array dengan `menu_id`, `quantity`)
  - Hitung `total_amount` otomatis
  - Create `Order` dan `OrderItem` records
  - Return order dengan relationships

#### `PaymentController.php`
**Methods:**
- `createTransaction()` - POST `/api/payment`
  - Input: `order_id`
  - Generate Midtrans Snap Token
  - Update order dengan `midtrans_order_id`
  - Return `snap_token` untuk frontend

- `handleWebhook()` - POST `/api/webhook/payment`
  - Terima notification dari Midtrans
  - Update order status berdasarkan `transaction_status`
  - Status mapping:
    - `settlement` / `capture` → `success`
    - `pending` → tetap `pending`
    - `deny` / `expire` / `cancel` → `failed`

#### `AdminController.php`
**Methods:**
- `orders()` - GET `/api/admin/orders` - Lihat semua order dengan filter
  - Query params: `?status=success`, `?paid_only=true`, `?unpaid_only=true`
- `showOrder($id)` - GET `/api/admin/orders/{id}` - Detail order

---

## 🔄 Flow Aplikasi

### Flow 1: User Memilih Menu

```
User → Menu.vue
  ↓
Klik "Tambah ke Keranjang"
  ↓
addToCart(menu) → cart.js
  ↓
Cart items updated (reactive)
  ↓
Navbar badge updated
```

### Flow 2: User Checkout

```
User → Cart.vue
  ↓
Isi form nama pemesan
  ↓
Klik "Pesan & Bayar"
  ↓
handleCheckout()
  ↓
POST /api/orders
  {
    nama_pemesan: "John Doe",
    items: [
      { menu_id: 1, quantity: 2 },
      { menu_id: 3, quantity: 1 }
    ]
  }
  ↓
Backend: OrderController@store
  - Validasi
  - Hitung total_amount
  - Create Order + OrderItems
  - Return order dengan id
  ↓
Frontend terima order.id
  ↓
POST /api/payment
  {
    order_id: 1
  }
  ↓
Backend: PaymentController@createTransaction
  - Load order dengan items
  - Prepare Midtrans params
  - Generate snap_token
  - Update midtrans_order_id
  ↓
Frontend terima snap_token
  ↓
window.snap.pay(snap_token)
  ↓
Midtrans Payment Dialog
  ↓
onSuccess callback
  ↓
clearCart()
  ↓
Redirect → Success.vue?order_id=1
```

### Flow 3: Midtrans Webhook

```
User selesai bayar di Midtrans
  ↓
Midtrans kirim notification
  ↓
POST /api/webhook/payment
  {
    order_id: "ORDER-1-1234567890",
    transaction_status: "settlement",
    ...
  }
  ↓
Backend: PaymentController@handleWebhook
  - Extract order_id dari format
  - Find order di database
  - Update status menjadi "success"
  - Update payment_id
  ↓
Order status updated di database
```

### Flow 4: Load Menu Data

```
Menu.vue mounted
  ↓
menuService.getAllMenus()
  ↓
API call: GET /api/menus
  ↓
Backend: MenuController@index
  - Query semua menu dari database
  - Return JSON response
  ↓
Success → Update menus state
Error → Use fallback data (menuData.js)
  ↓
Render menu cards
```

---

## 🔌 API Integration

### Request Format

**Base URL:** `VITE_API_URL` (default: `http://localhost:8000/api`)

**Headers:**
```json
{
  "Content-Type": "application/json",
  "Accept": "application/json"
}
```

### Endpoints Backend

#### 1. GET /api/menus

**Request:**
```http
GET /api/menus
```

**Response Success (200):**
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
    }
  ]
}
```

**Error Handling:**
- Jika API error → gunakan fallback data dari `menuData.js`

#### 2. POST /api/orders

**Request:**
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

**Response Success (201):**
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
    "created_at": "2024-11-02T12:00:00.000000Z",
    "order_items": [
      {
        "id": 1,
        "order_id": 1,
        "menu_id": 1,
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
}
```

**Response Error (422):**
```json
{
  "success": false,
  "message": "Validation error",
  "errors": {
    "nama_pemesan": ["The nama pemesan field is required."],
    "items": ["The items field is required."]
  }
}
```

#### 3. POST /api/payment

**Request:**
```http
POST /api/payment
Content-Type: application/json

{
  "order_id": 1
}
```

**Response Success (200):**
```json
{
  "success": true,
  "snap_token": "xxx-midtrans-snap-token-xxx",
  "order": {
    "id": 1,
    "midtrans_order_id": "ORDER-1-1698923456",
    ...
  }
}
```

**Response Error (400):**
```json
{
  "success": false,
  "message": "Order sudah dibayar"
}
```

#### 4. POST /api/webhook/payment

**Request (dari Midtrans):**
```http
POST /api/webhook/payment
Content-Type: application/json

{
  "order_id": "ORDER-1-1698923456",
  "transaction_status": "settlement",
  "payment_type": "bank_transfer",
  "fraud_status": "accept",
  "transaction_id": "TXN-xxx",
  ...
}
```

**Response Success (200):**
```json
{
  "success": true,
  "message": "Webhook processed"
}
```

#### 5. GET /api/admin/orders

**Request:**
```http
GET /api/admin/orders?status=success
GET /api/admin/orders?paid_only=true
GET /api/admin/orders?unpaid_only=true
```

**Response Success (200):**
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
      "order_items": [...]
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

## 💾 State Management

### Cart State Structure

```js
cartItems = [
  {
    id: 1,                    // Menu ID
    name: "Mie Gacoan Original", // Menu name
    price: 15000,              // Per item price
    category: "Mie Gacoan",    // Menu category
    quantity: 2               // Jumlah item
  }
]
```

### State Updates

**Add to Cart:**
```js
// Jika item belum ada → push baru
// Jika item sudah ada → increment quantity
```

**Update Quantity:**
```js
// Jika quantity > 0 → update
// Jika quantity <= 0 → remove from cart
```

**Clear Cart:**
```js
// Setelah order berhasil → reset cartItems = []
```

---

## 🛣️ Routing

### Route Configuration (Frontend)

```js
const routes = [
  {
    path: '/',
    redirect: '/menu'  // Default redirect ke menu
  },
  {
    path: '/menu',
    name: 'Menu',
    component: Menu.vue
  },
  {
    path: '/cart',
    name: 'Cart',
    component: Cart.vue
  },
  {
    path: '/success',
    name: 'Success',
    component: Success.vue,
    props: route => ({ 
      order_id: route.query.order_id 
    })
  }
]
```

### Navigation

- **Programmatic:**
  ```js
  router.push('/cart')
  router.push({ name: 'Success', query: { order_id: 'xxx' } })
  ```

- **Declarative:**
  ```vue
  <router-link to="/menu">Menu</router-link>
  ```

---

## 💳 Pembayaran Midtrans

### Setup Frontend

1. **Load Script:**
   ```js
   // Dinamis load dari CDN
   const script = document.createElement('script')
   script.src = 'https://app.sandbox.midtrans.com/snap/snap.js'
   script.setAttribute('data-client-key', MIDTRANS_CLIENT_KEY)
   document.body.appendChild(script)
   
   script.onload = () => {
     window.snap = window.snap
   }
   ```

2. **Payment Flow:**
   ```js
   // Setelah dapat snap_token dari backend
   window.snap.pay(snap_token, {
     onSuccess: (result) => {
       // Payment berhasil
       console.log('Payment success:', result)
       clearCart()
       router.push({ 
         name: 'Success', 
         query: { order_id: order.id } 
       })
     },
     onPending: (result) => {
       // Payment pending
       console.log('Payment pending:', result)
       router.push({ 
         name: 'Success', 
         query: { 
           order_id: order.id,
           status: 'pending' 
         } 
       })
     },
     onError: (result) => {
       // Payment error
       console.error('Payment error:', result)
       alert('Pembayaran gagal. Silakan coba lagi.')
     },
     onClose: () => {
       // User tutup dialog
       console.log('Payment dialog closed')
     }
   })
   ```

### Setup Backend

1. **Konfigurasi .env:**
   ```env
   MIDTRANS_SERVER_KEY=SB-Mid-server-xxxxxxxxxxxxx
   MIDTRANS_CLIENT_KEY=SB-Mid-client-xxxxxxxxxxxxx
   MIDTRANS_IS_PRODUCTION=false
   ```

2. **PaymentController:**
   - `createTransaction()` - Generate snap_token
   - `handleWebhook()` - Handle notification dari Midtrans

### Webhook Configuration

**Untuk Development (Local):**
- Install ngrok: `ngrok http 8000`
- Copy ngrok URL (contoh: `https://abc123.ngrok.io`)
- Di Midtrans Dashboard → Settings → Configuration
- Payment Notification URL: `https://abc123.ngrok.io/api/webhook/payment`

**Untuk Production:**
- Di Midtrans Dashboard → Settings → Configuration
- Payment Notification URL: `https://yourdomain.com/api/webhook/payment`

### Callback Parameters

**onSuccess:**
```json
{
  "order_id": "ORDER-1-1234567890",
  "transaction_status": "settlement",
  "payment_type": "bank_transfer"
}
```

**onPending:**
```json
{
  "order_id": "ORDER-1-1234567890",
  "transaction_status": "pending"
}
```

---

## 🎨 Styling Approach

### CSS Methodology
- **Scoped Styles** - Setiap component punya `<style scoped>`
- **Global Styles** - Di `src/style.css` untuk reset & base styles
- **CSS Variables** - Bisa ditambahkan untuk theming

### Design System

**Colors:**
- Primary: `#667eea` (Purple)
- Secondary: `#764ba2` (Dark Purple)
- Success: `#10b981` (Green)
- Danger: `#ef4444` (Red)
- Warning: `#f59e0b` (Orange)

**Typography:**
- Font: System fonts (-apple-system, BlinkMacSystemFont, Segoe UI, etc.)
- Sizes: Responsive dengan rem units

**Spacing:**
- Consistent padding/margin dengan multiples of 5px/10px

---

## 🐛 Error Handling

### API Errors

```js
try {
  const data = await menuService.getAllMenus()
  menus.value = data
} catch (error) {
  // Fallback ke local data
  console.warn('API error, using fallback')
  menus.value = menuData
}
```

### Payment Errors

```js
window.snap.pay(token, {
  onError: (result) => {
    alert('Pembayaran gagal. Silakan coba lagi.')
    // Log untuk debugging
    console.error('Payment error:', result)
  }
})
```

### Backend Error Handling

**Validation Errors:**
- Return 422 dengan detail errors
- Frontend menampilkan error message

**Server Errors:**
- Return 500 dengan error message
- Log error ke `storage/logs/laravel.log`

---

## 📱 Responsive Design

### Breakpoints

- **Mobile:** < 768px
- **Tablet:** 768px - 1024px
- **Desktop:** > 1024px

### Mobile Optimizations

- Menu grid: `minmax(200px, 1fr)`
- Cart item: Vertical layout
- Touch-friendly buttons (min 44x44px)

---

## ✅ Checklist Development

### Backend
- [x] Setup Laravel API
- [x] Create migrations (menus, orders, order_items)
- [x] Create models dengan relationships
- [x] Create controllers (Menu, Order, Payment, Admin)
- [x] Setup API routes
- [x] Install & configure Midtrans
- [x] Implement webhook handler
- [x] Create seeders untuk menu
- [x] Setup CORS untuk frontend
- [x] Documentation (README, MIDTRANS_SETUP)

### Frontend (Referensi)
- [ ] Setup Vue 3 + Vite
- [ ] Setup Vue Router
- [ ] Setup Axios dengan base URL
- [ ] Buat Cart Store (Composition API)
- [ ] Halaman Menu dengan kategori
- [ ] Halaman Cart dengan CRUD
- [ ] Integrasi Midtrans Snap.js
- [ ] Halaman Success
- [ ] Navbar dengan cart badge
- [ ] Responsive design
- [ ] Error handling & fallback
- [ ] Format currency Rupiah
- [ ] Toast notifications (optional)
- [ ] Loading skeleton (optional)
- [ ] Unit tests (optional)

---

## 📝 Catatan Penting

1. **CORS Configuration**
   - Backend sudah dikonfigurasi untuk accept request dari `http://localhost:3000`
   - Webhook route tidak terkena CSRF protection

2. **Database**
   - Default: SQLite (untuk development cepat)
   - Bisa diubah ke MySQL/PostgreSQL di `.env`

3. **Midtrans Keys**
   - Untuk development: gunakan Sandbox Keys
   - Untuk production: gunakan Production Keys
   - Update `MIDTRANS_IS_PRODUCTION` di `.env`

4. **Webhook Testing**
   - Gunakan ngrok untuk expose local server
   - Update webhook URL di Midtrans Dashboard

5. **Order ID Format**
   - Backend menggunakan format: `ORDER-{order_id}-{timestamp}`
   - Webhook extract `order_id` dari format ini

---

**Last Updated:** November 2024

**Version:** 1.0.0

**Backend Repository:** `backend/`

**Frontend Repository:** `C:\Users\NicholasPalapessy\Documents\Semester 7\Frontend Wirausaha`






