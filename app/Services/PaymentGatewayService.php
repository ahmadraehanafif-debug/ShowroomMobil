<?php

namespace App\Services;

use App\Models\User;

class PaymentGatewayService
{
    public function process(User $user, array $data): array
    {
        $gateway = env('PAYMENT_GATEWAY', 'mock');

        if ($gateway === 'midtrans') {
            try {
                return $this->processMidtrans($user, $data);
            } catch (\Throwable $e) {
                logger()->error('Midtrans processing failed: ' . $e->getMessage());
                // fallback to mock so UI still shows instructions
                return $this->processMock($user, $data);
            }
        }

        // default: mock gateway (local/dev)
        return $this->processMock($user, $data);
    }

    protected function processMidtrans(User $user, array $data): array
    {
        // require midtrans/midtrans via composer
        // composer require midtrans/midtrans

        // prepare midtrans config
        \Midtrans\Config::$serverKey = config('midtrans.server_key');
        \Midtrans\Config::$isProduction = config('midtrans.is_production');

        $amount = (int) ($data['amount'] ?? 0);
        $orderId = 'INV-' . now()->format('YmdHis') . '-' . rand(1000, 9999);

        // default transaction details
        $params = [
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => $amount,
            ],
            'customer_details' => [
                'first_name' => $user->name ?? 'Customer',
                'email' => $user->email ?? null,
            ],
        ];

        $paymentType = $data['payment_type'] ?? 'Bank Transfer';

        // If Virtual Account requested, create bank_transfer type transaction
        if (strtolower($paymentType) === 'virtual account' || strtolower($paymentType) === 'virtual_account' || strtolower($paymentType) === 'virtualaccount') {
            // midtrans expects 'payment_type' => 'bank_transfer' and 'bank' in 'bank_transfer' details
            $bank = strtolower($data['bank_name'] ?? 'bca');
            // map common names to midtrans codes
            $bankMap = [
                'bca' => 'bca',
                'bni' => 'bni',
                'bri' => 'bri',
                'mandiri' => 'mandiri',
                'permata' => 'permata',
                'cimb' => 'cimb',
                'cimb niaga' => 'cimb',
            ];
            $midtransBank = $bankMap[$bank] ?? ($bankMap[str_replace(' ', '', $bank)] ?? $bank);

            $params['payment_type'] = 'bank_transfer';
            $params['bank_transfer'] = [
                'bank' => $midtransBank,
            ];

            $result = \Midtrans\Transaction::create($params);

            // try to extract VA number and instructions
            $vaNumber = null;
            if (isset($result->va_numbers) && is_array($result->va_numbers) && count((array)$result->va_numbers) > 0) {
                $vaNumber = $result->va_numbers[0]->va_number ?? null;
            } elseif (isset($result->permata_va_number)) {
                $vaNumber = $result->permata_va_number;
            }

            $instructions = "Pembayaran via Midtrans Virtual Account\n";
            if ($vaNumber) {
                $instructions .= "Nomor VA: {$vaNumber}\n";
            }
            $instructions .= "Jumlah: Rp " . number_format($amount, 0, ',', '.') . "\n";
            $instructions .= "Selesaikan pembayaran sesuai instruksi bank Anda.";

            return [
                'status' => 'pending',
                'transaction_id' => $result->transaction_id ?? $orderId,
                'gateway' => 'Midtrans',
                'description' => $data['description'] ?? 'Pembayaran via Midtrans VA',
                'instructions' => $instructions,
                'va_number' => $vaNumber ?? null,
                'order_id' => $orderId,
                'expires_at' => now()->addDay(),
            ];
        }

        // Otherwise, create snap token for client-side payment (card/SNAP)
        $params['enabled_payments'] = ['credit_card', 'gopay', 'shopeepay', 'qris'];
        $params['item_details'] = [[
            'id' => 'purchase-' . Str::random(6),
            'price' => $amount,
            'quantity' => 1,
            'name' => $data['description'] ?? 'Pembayaran',
        ]];

        $snapToken = \Midtrans\Snap::getSnapToken($params);

        return [
            'status' => 'pending',
            'transaction_id' => $orderId,
            'gateway' => 'Midtrans',
            'description' => $data['description'] ?? 'Pembayaran via Midtrans Snap',
            'snap_token' => $snapToken,
            'order_id' => $orderId,
            'expires_at' => now()->addHour(),
        ];
    }

    protected function processMock(User $user, array $data): array
    {
        $type = $data['payment_type'] ?? 'Bank Transfer';
        $bankName = $data['bank_name'] ?? 'BCA';
        $amount = $data['amount'] ?? 0;
        $transactionId = 'PAY-' . now()->format('YmdHis') . '-' . rand(1000, 9999);
        $expiresAt = now()->addDay();

        $bankAccounts = [
            'BCA' => '1234567890',
            'Mandiri' => '9876543210',
            'BNI' => '1122334455',
            'BRI' => '5566778899',
            'CIMB Niaga' => '6677889900',
            'Permata' => '4455667788',
            'BTN' => '3322110099',
            'Danamon' => '2211009988',
            'Maybank' => '1100998877',
            'OCBC NISP' => '9988776655',
            'Panin' => '8877665544',
            'Sinarmas' => '7766554433',
            'UOB' => '6655443322',
            'BTPN' => '5544332211',
        ];

        $accountNumber = $bankAccounts[$bankName] ?? '0000000000';
        $formattedAmount = 'Rp ' . number_format($amount, 0, ',', '.');

        if ($type === 'Virtual Account') {
            $instructions = "Gunakan Virtual Account pada bank {$bankName}.\n" .
                "Nomor VA: VA-" . rand(100000000, 999999999) . "\n" .
                "Jumlah yang harus dibayar: {$formattedAmount}\n" .
                "Maksimal lakukan pembayaran sebelum: " . $expiresAt->format('d M Y H:i') . ".\n" .
                "Simpan bukti pembayaran untuk verifikasi admin.";
        } else {
            $instructions = "Transfer dana ke rekening bank {$bankName}.\n" .
                "Nomor rekening: {$accountNumber}\n" .
                "Atas nama: Showroom Mobil Indonesia\n" .
                "Jumlah pembayaran: {$formattedAmount}\n" .
                "Konfirmasi pembayaran ke admin setelah selesai.";
        }

        return [
            'status' => 'pending',
            'transaction_id' => $transactionId,
            'gateway' => 'Mock Gateway',
            'description' => $data['description'] ?? 'Pembayaran mobil melalui mock gateway',
            'instructions' => $instructions,
            'expires_at' => $expiresAt,
        ];
    }
}
