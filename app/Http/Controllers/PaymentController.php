<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    public function showPayForm(Request $request, $bookingId)
    {
        $booking = Booking::with('car')->findOrFail($bookingId);
        return view('payments.create', ['booking' => $booking]);
    }

    public function createVA(Request $request)
    {
        $request->validate([
            'booking_id' => 'required|exists:bookings,id',
            'bank' => 'required|in:bca_va,bni_va,bri_va,mandiri_bill',
        ]);

        $booking = Booking::with('car')->findOrFail($request->booking_id);
        $user = $booking->user;
        $amount = $booking->car->price ?? 0;
        $orderId = 'INV-' . time() . '-' . $booking->id;

        // prepare midtrans
        \Midtrans\Config::$serverKey = config('midtrans.server_key');
        \Midtrans\Config::$isProduction = config('midtrans.is_production');

        $params = [
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => (int) $amount,
            ],
            'customer_details' => [
                'first_name' => $booking->customer_name ?? ($user->name ?? 'Customer'),
                'email' => $booking->customer_email ?? ($user->email ?? null),
            ],
            'enabled_payments' => [$request->bank],
            'item_details' => [[
                'id' => 'booking-' . $booking->id,
                'price' => (int) $amount,
                'quantity' => 1,
                'name' => 'Booking #' . $booking->id,
            ]],
        ];

        try {
            $snapToken = \Midtrans\Snap::getSnapToken($params);

            $payment = Payment::create([
                'user_id' => $user->id ?? null,
                'booking_id' => $booking->id,
                'order_id' => $orderId,
                'amount' => $amount,
                'bank' => $request->bank,
                'status' => 'pending',
                'snap_token' => $snapToken,
            ]);

            return response()->json(['success' => true, 'snap_token' => $snapToken]);
        } catch (\Exception $e) {
            \Log::error('Midtrans createVA error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Gagal membuat pembayaran'], 500);
        }
    }

    public function callback(Request $request)
    {
        $payload = $request->all();

        // Basic validation
        $orderId = $payload['order_id'] ?? $payload['orderId'] ?? null;
        $status = $payload['transaction_status'] ?? $payload['transactionStatus'] ?? null;
        $paymentType = $payload['payment_type'] ?? $payload['paymentType'] ?? null;
        $statusCode = $payload['status_code'] ?? null;
        $grossAmount = $payload['gross_amount'] ?? null;
        $signatureKey = $payload['signature_key'] ?? null;

        if (!$orderId) {
            return response('order_id missing', 400);
        }

        if ($signatureKey && $statusCode && $grossAmount) {
            $expectedSignature = hash('sha512', $orderId . $statusCode . $grossAmount . config('midtrans.server_key'));
            if (!hash_equals($expectedSignature, $signatureKey)) {
                return response('invalid signature', 403);
            }
        }

        $payment = Payment::where('order_id', $orderId)->first();

        if (!$payment) {
            return response('payment not found', 404);
        }

        // Map midtrans statuses to our statuses
        $newStatus = 'pending';
        if (in_array($status, ['capture','settlement'])) {
            $newStatus = 'completed';
        } elseif (in_array($status, ['deny','cancel','failure'])) {
            $newStatus = 'failed';
        } elseif ($status === 'expire') {
            $newStatus = 'expired';
        } else {
            $newStatus = 'pending';
        }

        if ($paymentType) {
            $payment->payment_type = $paymentType;
        }

        // update va number if present
        if (isset($payload['va_numbers']) && is_array($payload['va_numbers']) && count($payload['va_numbers']) > 0) {
            $payment->va_number = $payload['va_numbers'][0]['va_number'] ?? $payload['va_number'] ?? null;
            $payment->bank_name = $payload['va_numbers'][0]['bank'] ?? $payment->bank_name;
        } elseif (isset($payload['va_number'])) {
            $payment->va_number = $payload['va_number'];
        }

        if (isset($payload['transaction_id'])) {
            $payment->transaction_id = $payload['transaction_id'];
        }

        $payment->status = $newStatus;
        if ($newStatus === 'completed') {
            $payment->paid_at = now();
        }

        $payment->save();

        // update booking and car status if payment completed
        if ($newStatus === 'completed' && $payment->booking_id) {
            $booking = Booking::find($payment->booking_id);
            if ($booking) {
                $booking->update(['status' => 'confirmed']);
                if ($booking->car) {
                    $booking->car->update(['is_sold' => true]);
                }
            }
        }

        return response('OK', 200);
    }

    public function status($order_id)
    {
        $payment = Payment::where('order_id', $order_id)->firstOrFail();
        return response()->json(['order_id' => $payment->order_id, 'status' => $payment->status, 'va_number' => $payment->va_number]);
    }
}
