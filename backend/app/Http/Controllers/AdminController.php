<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    /**
     * Login admin
     */
    public function login(Request $request): JsonResponse
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $user = User::where('email', $request->email)
                    ->where('role', 'admin')
                    ->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Email atau password salah'
            ], 401);
        }

        $token = $user->createToken('admin-token')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Login berhasil',
            'token' => $token,
            'user' => $user
        ]);
    }

    /**
     * Lihat semua order dengan filter status
     */
    public function orders(Request $request): JsonResponse
    {
        $query = Order::with('orderItems.menu');

        // Filter berdasarkan status
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        // Filter order yang sudah bayar
        if ($request->boolean('paid_only')) {
            $query->whereIn('status', ['paid', 'processing', 'completed']);
        }

        // Filter order yang belum bayar
        if ($request->boolean('unpaid_only')) {
            $query->whereIn('status', ['pending', 'pending_verification']);
        }

        $orders = $query->orderBy('created_at', 'desc')->get();

        return response()->json([
            'success' => true,
            'data' => $orders,
            'summary' => [
                'total' => Order::count(),
                'pending' => Order::whereIn('status', ['pending', 'pending_verification'])->count(),
                'paid' => Order::where('status', 'paid')->count(),
                'processing' => Order::where('status', 'processing')->count(),
                'completed' => Order::where('status', 'completed')->count(),
            ],
        ]);
    }

    /**
     * Lihat detail order tertentu
     */
    public function showOrder($id): JsonResponse
    {
        $order = Order::with('orderItems.menu')->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $order,
        ]);
    }

    /**
     * Get order detail (alias untuk showOrder)
     */
    public function getOrderDetail($id): JsonResponse
    {
        return $this->showOrder($id);
    }

    /**
     * Get all orders (alias untuk orders)
     */
    public function getAllOrders(Request $request): JsonResponse
    {
        return $this->orders($request);
    }

    /**
     * Approve pembayaran
     */
    public function approvePayment($id): JsonResponse
    {
        $order = Order::findOrFail($id);
        
        if ($order->status !== 'pending_verification') {
            return response()->json([
                'success' => false,
                'message' => 'Order tidak dalam status pending verification'
            ], 400);
        }

        $order->status = 'paid';
        $order->save();

        return response()->json([
            'success' => true,
            'message' => 'Pembayaran berhasil di-approve',
            'data' => $order->fresh(['orderItems.menu']),
        ]);
    }

    /**
     * Tolak pembayaran
     */
    public function rejectPayment(Request $request, $id): JsonResponse
    {
        $request->validate([
            'reason' => 'nullable|string|max:500'
        ]);

        $order = Order::findOrFail($id);
        
        if ($order->status !== 'pending_verification') {
            return response()->json([
                'success' => false,
                'message' => 'Order tidak dalam status pending verification'
            ], 400);
        }

        $order->status = 'rejected';
        $order->rejection_reason = $request->reason;
        $order->save();

        return response()->json([
            'success' => true,
            'message' => 'Pembayaran ditolak',
            'data' => $order->fresh(['orderItems.menu']),
        ]);
    }

    /**
     * Update status jastip
     */
    public function updateJastipStatus(Request $request, $id): JsonResponse
    {
        $request->validate([
            'status' => 'required|in:processing,completed'
        ]);

        $order = Order::findOrFail($id);
        
        if ($order->status !== 'paid' && $request->status === 'processing') {
            return response()->json([
                'success' => false,
                'message' => 'Order harus dalam status paid untuk mulai jastip'
            ], 400);
        }

        if ($order->status !== 'processing' && $request->status === 'completed') {
            return response()->json([
                'success' => false,
                'message' => 'Order harus dalam status processing untuk selesai'
            ], 400);
        }

        $order->status = $request->status;
        $order->save();

        return response()->json([
            'success' => true,
            'message' => 'Status jastip berhasil diupdate',
            'data' => $order->fresh(['orderItems.menu']),
        ]);
    }
}
