<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PayosService
{
    public function ready()
    {
        return env('PAYOS_CLIENT_ID') && env('PAYOS_API_KEY') && env('PAYOS_CHECKSUM_KEY');
    }

    public function checkoutUrl($orderCode, $amount, $description, $returnUrl, $cancelUrl, $buyerName, $buyerEmail, $buyerPhone)
    {
        if (!$this->ready()) {
            throw new \RuntimeException('Chưa cấu hình thanh toán online.');
        }
        $amount = (int) $amount;
        if ($amount < 1000) {
            throw new \RuntimeException('Số tiền chưa đủ để thanh toán online.');
        }

        $description = mb_substr($description, 0, 25);
        $data = [
            'amount' => $amount,
            'cancelUrl' => $cancelUrl,
            'description' => $description,
            'orderCode' => (int) $orderCode,
            'returnUrl' => $returnUrl,
        ];
        ksort($data);
        $pairs = [];
        foreach ($data as $key => $value) {
            $pairs[] = $key . '=' . $value;
        }

        $response = Http::withHeaders([
            'x-client-id' => env('PAYOS_CLIENT_ID'),
            'x-api-key' => env('PAYOS_API_KEY'),
        ])->post('https://api-merchant.payos.vn/v2/payment-requests', [
            'orderCode' => (int) $orderCode,
            'amount' => $amount,
            'description' => $description,
            'items' => [[
                'name' => $description,
                'quantity' => 1,
                'price' => $amount,
            ]],
            'returnUrl' => $returnUrl,
            'cancelUrl' => $cancelUrl,
            'buyerName' => $buyerName,
            'buyerEmail' => $buyerEmail,
            'buyerPhone' => $buyerPhone ?: '0000000000',
            'signature' => hash_hmac('sha256', implode('&', $pairs), env('PAYOS_CHECKSUM_KEY')),
        ]);

        $json = $response->json();
        if ((string) data_get($json, 'code') === '231') {
            $existing = $this->openCheckoutUrl($orderCode);
            if ($existing) {
                return $existing;
            }
            throw new \RuntimeException('PAYOS_ORDER_STALE');
        }
        if (!$response->ok() || empty($json['data']['checkoutUrl'])) {
            Log::error('PayOS course payment failed', ['body' => $json]);
            throw new \RuntimeException('Không tạo được link thanh toán.');
        }

        return $json['data']['checkoutUrl'];
    }

    public function openCheckoutUrl($orderCode)
    {
        if (!$this->ready() || !$orderCode) {
            return null;
        }
        $response = Http::withHeaders([
            'x-client-id' => env('PAYOS_CLIENT_ID'),
            'x-api-key' => env('PAYOS_API_KEY'),
        ])->get('https://api-merchant.payos.vn/v2/payment-requests/' . $orderCode);
        $status = strtoupper((string) data_get($response->json(), 'data.status'));
        $url = data_get($response->json(), 'data.checkoutUrl');
        if (!$response->ok() || !$url || in_array($status, ['CANCELLED', 'EXPIRED', 'PAID'], true)) {
            return null;
        }

        return $url;
    }

    public function payment($orderCode)
    {
        if (!$this->ready() || !$orderCode) {
            return null;
        }
        $response = Http::withHeaders([
            'x-client-id' => env('PAYOS_CLIENT_ID'),
            'x-api-key' => env('PAYOS_API_KEY'),
        ])->get('https://api-merchant.payos.vn/v2/payment-requests/' . $orderCode);
        if (!$response->ok()) {
            Log::warning('PayOS payment lookup failed', ['order' => $orderCode, 'status' => $response->status()]);
            return null;
        }

        return [
            'status' => strtoupper((string) data_get($response->json(), 'data.status')),
            'amount' => (int) data_get($response->json(), 'data.amount', 0),
        ];
    }

    public function isPaid($orderCode)
    {
        $payment = $this->payment($orderCode);

        return $payment && $payment['status'] === 'PAID';
    }
}
