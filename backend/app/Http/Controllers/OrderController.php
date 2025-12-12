<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;

class OrderController extends Controller
{
    /**
     * Buat order baru dari data keranjang
     */
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'nama_pemesan' => 'required|string|max:255',
            'items' => 'required|array|min:1',
            'items.*.menu_id' => 'required|exists:menus,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            DB::beginTransaction();

            // Hitung total amount
            $totalAmount = 0;
            $items = [];
            
            foreach ($request->items as $item) {
                $menu = \App\Models\Menu::findOrFail($item['menu_id']);
                $subtotal = $menu->harga * $item['quantity'];
                $totalAmount += $subtotal;
                
                $items[] = [
                    'menu_id' => $item['menu_id'],
                    'quantity' => $item['quantity'],
                    'subtotal' => $subtotal,
                ];
            }

            // Buat order
            $order = Order::create([
                'nama_pemesan' => $request->nama_pemesan,
                'total_amount' => $totalAmount,
                'status' => 'pending',
            ]);

            // Buat order items
            foreach ($items as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'menu_id' => $item['menu_id'],
                    'quantity' => $item['quantity'],
                    'subtotal' => $item['subtotal'],
                ]);
            }

            DB::commit();

            // Load relationships untuk response
            $order->load('orderItems.menu');

            return response()->json([
                'success' => true,
                'message' => 'Order berhasil dibuat',
                'data' => $order,
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            
            return response()->json([
                'success' => false,
                'message' => 'Gagal membuat order',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Mengambil detail order berdasarkan ID
     */
    public function show($id): JsonResponse
    {
        $order = Order::with('orderItems.menu')->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $order,
        ]);
    }

    /**
     * Upload bukti pembayaran
     */
    public function uploadPaymentProof(Request $request, $id): JsonResponse
    {
        $request->validate([
            'payment_proof' => 'required|image|mimes:jpeg,png,jpg|max:5120'
        ]);

        $order = Order::findOrFail($id);
        
        if ($request->hasFile('payment_proof')) {
            $file = $request->file('payment_proof');
            $filename = 'order_' . $order->id . '_' . time() . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('payment-proofs', $filename, 'public');
            
            $order->payment_proof = $path;
            $order->status = 'pending_verification';
            $order->save();
        }

        return response()->json([
            'success' => true,
            'message' => 'Bukti pembayaran berhasil diupload',
            'data' => $order->fresh(['orderItems.menu']),
        ]);
    }
}
