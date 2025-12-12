<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Midtrans\Config;
use Midtrans\Snap;

class PaymentController extends Controller
{
    public function __construct()
    {
        // Set Midtrans configuration
        Config::$serverKey = env('MIDTRANS_SERVER_KEY');
        Config::$isProduction = env('MIDTRANS_IS_PRODUCTION', false);
        Config::$isSanitized = true;
        Config::$is3ds = true;
    }

    /**
     * Create transaction dan generate Snap Token
     */
    public function createTransaction(Request $request): JsonResponse
    {
        // Check Midtrans configuration first
        if (empty(Config::$serverKey)) {
            return response()->json([
                'success' => false,
                'message' => 'Midtrans Server Key tidak dikonfigurasi. Pastikan MIDTRANS_SERVER_KEY sudah diisi di .env',
                'error' => 'Missing Midtrans configuration',
            ], 500);
        }

        $request->validate([
            'order_id' => 'required|exists:orders,id',
        ]);

        try {
            $order = Order::with('orderItems.menu')->findOrFail($request->order_id);

            // Pastikan order belum dibayar
            if ($order->status === 'success') {
                return response()->json([
                    'success' => false,
                    'message' => 'Order sudah dibayar',
                ], 400);
            }

            // Prepare item details untuk Midtrans
            $itemDetails = [];
            foreach ($order->orderItems as $item) {
                $itemDetails[] = [
                    'id' => $item->menu->id,
                    'price' => (int) $item->menu->harga, // Convert to integer (Midtrans requirement)
                    'quantity' => $item->quantity,
                    'name' => $item->menu->nama,
                ];
            }

            // Prepare transaction parameters
            $transactionParams = [
                'transaction_details' => [
                    'order_id' => 'ORDER-' . $order->id . '-' . time(),
                    'gross_amount' => (int) $order->total_amount, // Convert to integer (Midtrans requirement)
                ],
                'item_details' => $itemDetails,
                'customer_details' => [
                    'first_name' => $order->nama_pemesan,
                ],
                // Enable QRIS dan payment methods lainnya
                'enabled_payments' => [
                    'qris',
                    'credit_card',
                    'bank_transfer',
                    'echannel',
                    'mandiri_clickpay',
                    'cimb_clicks',
                    'bca_klikbca',
                    'bca_klikpay',
                    'bri_epay',
                    'telkomsel_cash',
                    'echannel',
                    'permata_va',
                    'bca_va',
                    'bni_va',
                    'bri_va',
                    'cimb_va',
                ],
            ];

            // Generate Snap Token
            $snapToken = Snap::getSnapToken($transactionParams);

            // Update order dengan midtrans_order_id
            $order->update([
                'midtrans_order_id' => $transactionParams['transaction_details']['order_id'],
            ]);

            return response()->json([
                'success' => true,
                'snap_token' => $snapToken,
                'order' => $order,
            ]);

        } catch (\Exception $e) {
            \Log::error('Payment transaction error: ' . $e->getMessage());
            \Log::error('Stack trace: ' . $e->getTraceAsString());
            
            // Get detailed error message
            $errorMessage = $e->getMessage();
            
            // Check common Midtrans errors
            if (strpos($errorMessage, '401') !== false || strpos($errorMessage, 'Unauthorized') !== false) {
                $errorMessage = 'Midtrans Server Key tidak valid. Periksa konfigurasi MIDTRANS_SERVER_KEY di .env';
            } elseif (strpos($errorMessage, '400') !== false) {
                $errorMessage = 'Format data transaksi tidak valid. ' . $errorMessage;
            }
            
            return response()->json([
                'success' => false,
                'message' => 'Gagal membuat transaksi pembayaran. ' . $errorMessage,
                'error' => $errorMessage,
            ], 500);
        }
    }

    /**
     * Handle webhook dari Midtrans
     */
    public function handleWebhook(Request $request): JsonResponse
    {
        try {
            $notification = $request->all();

            // Verify signature (opsional, untuk production)
            // $verified = \Midtrans\Notification::verify($notification);
            // if (!$verified) {
            //     return response()->json(['message' => 'Invalid signature'], 400);
            // }

            $orderId = $notification['order_id'];
            $transactionStatus = $notification['transaction_status'];
            $paymentType = $notification['payment_type'] ?? null;
            $fraudStatus = $notification['fraud_status'] ?? null;

            // Extract order ID dari format: ORDER-{order_id}-{timestamp}
            $parts = explode('-', $orderId);
            $dbOrderId = $parts[1] ?? null;

            if (!$dbOrderId) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid order ID format',
                ], 400);
            }

            $order = Order::find($dbOrderId);

            if (!$order) {
                return response()->json([
                    'success' => false,
                    'message' => 'Order not found',
                ], 404);
            }

            // Update status berdasarkan notifikasi
            if ($transactionStatus == 'settlement' || $transactionStatus == 'capture') {
                if ($fraudStatus == 'accept') {
                    $order->update([
                        'status' => 'success',
                        'payment_id' => $notification['transaction_id'] ?? $orderId,
                    ]);
                }
            } elseif ($transactionStatus == 'pending') {
                // Tetap pending
            } elseif ($transactionStatus == 'deny' || $transactionStatus == 'expire' || $transactionStatus == 'cancel') {
                $order->update([
                    'status' => 'failed',
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Webhook processed',
            ]);

        } catch (\Exception $e) {
            \Log::error('Midtrans webhook error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Webhook processing failed',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
