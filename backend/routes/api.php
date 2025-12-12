<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/health', function () {
    return response()->json([
        'status' => 'ok',
        'message' => 'API is running',
        'timestamp' => now()->toIso8601String(),
    ]);
});

// Public routes
Route::get('/menus', [MenuController::class, 'index']);
Route::post('/orders', [OrderController::class, 'store']);
Route::get('/orders/{id}', [OrderController::class, 'show']);
Route::post('/orders/{id}/payment-proof', [OrderController::class, 'uploadPaymentProof']);

// Payment routes (Midtrans)
Route::post('/payment', [PaymentController::class, 'createTransaction']);
Route::post('/webhook/payment', [PaymentController::class, 'handleWebhook']);

// Admin routes - Public (login)
Route::post('/admin/login', [AdminController::class, 'login']);

// Admin routes - Protected
Route::middleware('auth:sanctum')->prefix('admin')->group(function () {
    Route::get('/orders', [AdminController::class, 'getAllOrders']);
    Route::get('/orders/{id}', [AdminController::class, 'getOrderDetail']);
    Route::post('/orders/{id}/approve', [AdminController::class, 'approvePayment']);
    Route::post('/orders/{id}/reject', [AdminController::class, 'rejectPayment']);
    Route::post('/orders/{id}/jastip', [AdminController::class, 'updateJastipStatus']);
});

// Route untuk authentication (opsional)
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

