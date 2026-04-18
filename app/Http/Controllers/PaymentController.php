<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    // ==========================================
    // PAYMENT PAGE - Pilih Metode
    // ==========================================
    public function index($orderNumber)
    {
        $order = Order::where('order_number', $orderNumber)
                      ->where('user_id', auth()->id())
                      ->with(['orderItems.menu', 'payment'])
                      ->firstOrFail();

        if ($order->payment_status === 'paid') {
            return redirect()->route('order.detail', $orderNumber)
                ->with('info', 'Pesanan ini sudah dibayar!');
        }

        $midtransClientKey = env('MIDTRANS_CLIENT_KEY');
        $isProduction      = env('MIDTRANS_IS_PRODUCTION', false);

        return view('payment.index', compact('order', 'midtransClientKey', 'isProduction'));
    }

    // ==========================================
    // CREATE MIDTRANS PAYMENT
    // ==========================================
    public function create(Request $request)
    {
        $request->validate([
            'order_number' => 'required|string',
        ]);

        $order = Order::where('order_number', $request->order_number)
                      ->where('user_id', auth()->id())
                      ->firstOrFail();

        if ($order->payment_status === 'paid') {
            return response()->json([
                'success' => false,
                'message' => 'Pesanan sudah dibayar!'
            ], 400);
        }

        try {
            // Setup Midtrans
            \Midtrans\Config::$serverKey    = env('MIDTRANS_SERVER_KEY');
            \Midtrans\Config::$isProduction = env('MIDTRANS_IS_PRODUCTION', false);
            \Midtrans\Config::$isSanitized  = true;
            \Midtrans\Config::$is3ds        = true;

            $params = [
                'transaction_details' => [
                    'order_id'     => $order->order_number,
                    'gross_amount' => (int) $order->total,
                ],
                'customer_details' => [
                    'first_name' => $order->customer_name,
                    'phone'      => $order->customer_phone,
                    'email'      => auth()->user()->email,
                ],
                'item_details' => $this->buildItemDetails($order),
                'enabled_payments' => [
                    'gopay', 'shopeepay', 'other_qris',
                    'bca_va', 'bni_va', 'bri_va', 'permata_va', 'other_va',
                    'echannel', 'credit_card'
                ],
            ];

            $snapToken = \Midtrans\Snap::getSnapToken($params);

            // Simpan atau update payment record
            Payment::updateOrCreate(
                ['order_id' => $order->id],
                [
                    'transaction_id' => $order->order_number,
                    'payment_method' => 'midtrans',
                    'amount'         => $order->total,
                    'status'         => 'pending',
                    'snap_token'     => $snapToken,
                ]
            );

            return response()->json([
                'success'    => true,
                'snap_token' => $snapToken,
            ]);

        } catch (\Exception $e) {
            Log::error('Midtrans Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal membuat transaksi: ' . $e->getMessage()
            ], 500);
        }
    }

    // ==========================================
    // PAYMENT MANUAL (CASH, TRANSFER MANUAL)
    // ==========================================
    public function manualPayment(Request $request)
    {
        $request->validate([
            'order_number'   => 'required|string',
            'payment_method' => 'required|in:cash,bank_transfer,gopay_manual,qris_manual',
            'proof_image'    => 'required_if:payment_method,bank_transfer,gopay_manual,qris_manual|nullable|image|max:2048',
        ], [
            'payment_method.required'      => 'Pilih metode pembayaran!',
            'proof_image.required_if'      => 'Upload bukti transfer wajib untuk metode ini!',
            'proof_image.image'            => 'File harus berupa gambar!',
            'proof_image.max'              => 'Ukuran gambar maksimal 2MB!',
        ]);

        $order = Order::where('order_number', $request->order_number)
                      ->where('user_id', auth()->id())
                      ->firstOrFail();

        if ($order->payment_status === 'paid') {
            return response()->json([
                'success' => false,
                'message' => 'Pesanan sudah dibayar!'
            ], 400);
        }

        DB::beginTransaction();
        try {
            $proofPath = null;

            // Upload bukti transfer
            if ($request->hasFile('proof_image')) {
                $file      = $request->file('proof_image');
                $filename  = 'payment_' . $order->order_number . '_' . time() . '.' . $file->extension();
                $proofPath = $file->storeAs('payment_proofs', $filename, 'public');
            }

            // Buat payment record
            $payment = Payment::create([
                'order_id'        => $order->id,
                'transaction_id'  => 'MANUAL-' . $order->order_number . '-' . time(),
                'payment_method'  => $request->payment_method,
                'amount'          => $order->total,
                'status'          => $request->payment_method === 'cash' ? 'success' : 'pending',
                'payment_response'=> json_encode([
                    'proof_path' => $proofPath,
                    'note'       => $request->notes ?? '',
                    'paid_at'    => now()->format('Y-m-d H:i:s'),
                ]),
                'paid_at'         => $request->payment_method === 'cash' ? now() : null,
            ]);

            // Jika CASH, langsung update order
            if ($request->payment_method === 'cash') {
                $order->update([
                    'payment_status' => 'paid',
                    'status'         => 'confirmed',
                    'confirmed_at'   => now(),
                ]);
            }

            DB::commit();

            $message = $request->payment_method === 'cash'
                ? 'Pembayaran cash berhasil dicatat! Pesanan dikonfirmasi. 🎉'
                : 'Bukti pembayaran berhasil dikirim! Menunggu verifikasi admin. ⏳';

            return response()->json([
                'success' => true,
                'message' => $message,
                'redirect' => $request->payment_method === 'cash'
                    ? route('payment.success', ['order_id' => $order->order_number])
                    : route('order.detail', $order->order_number),
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Manual Payment Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal memproses pembayaran: ' . $e->getMessage()
            ], 500);
        }
    }

    // ==========================================
    // MIDTRANS NOTIFICATION HANDLER
    // ==========================================
    public function notification(Request $request)
    {
        try {
            \Midtrans\Config::$serverKey    = env('MIDTRANS_SERVER_KEY');
            \Midtrans\Config::$isProduction = env('MIDTRANS_IS_PRODUCTION', false);

            $notification = new \Midtrans\Notification();

            $transactionStatus = $notification->transaction_status;
            $orderId           = $notification->order_id;
            $fraudStatus       = $notification->fraud_status ?? 'accept';
            $paymentType       = $notification->payment_type;

            $order = Order::where('order_number', $orderId)->first();

            if (!$order) {
                return response()->json(['status' => 'order not found'], 404);
            }

            $payment = Payment::where('order_id', $order->id)->first();

            if ($transactionStatus == 'capture') {
                if ($fraudStatus == 'challenge') {
                    $this->updatePaymentStatus($order, $payment, 'pending', $paymentType);
                } else if ($fraudStatus == 'accept') {
                    $this->updatePaymentStatus($order, $payment, 'success', $paymentType);
                }
            } else if ($transactionStatus == 'settlement') {
                $this->updatePaymentStatus($order, $payment, 'success', $paymentType);
            } else if ($transactionStatus == 'pending') {
                $this->updatePaymentStatus($order, $payment, 'pending', $paymentType);
            } else if (in_array($transactionStatus, ['deny', 'cancel', 'expire'])) {
                $this->updatePaymentStatus($order, $payment, 'failed', $paymentType);
            }

            return response()->json(['status' => 'ok']);

        } catch (\Exception $e) {
            Log::error('Midtrans Notification Error: ' . $e->getMessage());
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }

    // ==========================================
    // SUCCESS PAGE
    // ==========================================
    public function success(Request $request)
    {
        return view('payment.success', [
            'orderNumber' => $request->order_id ?? ''
        ]);
    }

    // ==========================================
    // FAILED PAGE
    // ==========================================
    public function failed(Request $request)
    {
        return view('payment.failed', [
            'orderNumber' => $request->order_id ?? ''
        ]);
    }

    // ==========================================
    // HELPER: Update Payment Status
    // ==========================================
    private function updatePaymentStatus(Order $order, ?Payment $payment, string $status, string $paymentType): void
    {
        if ($payment) {
            $payment->update([
                'status'         => $status,
                'payment_method' => $paymentType,
                'paid_at'        => $status === 'success' ? now() : null,
            ]);
        }

        if ($status === 'success') {
            $order->update([
                'payment_status' => 'paid',
                'status'         => 'confirmed',
                'confirmed_at'   => now(),
            ]);
        } elseif ($status === 'failed') {
            $order->update(['payment_status' => 'unpaid']);
        }
    }

    // ==========================================
    // HELPER: Build Item Details untuk Midtrans
    // ==========================================
    private function buildItemDetails(Order $order): array
    {
        $items = [];

        foreach ($order->orderItems as $item) {
            $items[] = [
                'id'       => 'MENU-' . $item->menu_id,
                'price'    => (int) $item->price,
                'quantity' => $item->quantity,
                'name'     => substr($item->menu_name, 0, 50),
            ];
        }

        // Tax
        $items[] = [
            'id'       => 'TAX',
            'price'    => (int) $order->tax,
            'quantity' => 1,
            'name'     => 'Pajak PPN 11%',
        ];

        // Delivery fee
        if ($order->delivery_fee > 0) {
            $items[] = [
                'id'       => 'DELIVERY',
                'price'    => (int) $order->delivery_fee,
                'quantity' => 1,
                'name'     => 'Ongkos Kirim',
            ];
        }

        return $items;
    }
}