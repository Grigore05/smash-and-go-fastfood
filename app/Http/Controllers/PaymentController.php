<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class PaymentController extends Controller
{
    public function checkout(string $orderNumber): Response|RedirectResponse
    {
        $order = Order::with('items')
            ->where('order_number', $orderNumber)
            ->firstOrFail();

        if ($order->payment_method !== 'card' || $order->payment_status === 'paid') {
            return redirect()->route('orders.show', $order->order_number);
        }

        $payload = json_encode([
            'event' => 'payment.succeeded',
            'order_number' => $order->order_number,
            'amount' => (float) $order->total,
            'transaction_id' => 'TXN-' . strtoupper(uniqid()),
        ]);

        $signature = hash_hmac('sha256', $payload, config('services.payment.webhook_secret'));

        $failedPayload = json_encode([
            'event' => 'payment.failed',
            'order_number' => $order->order_number,
            'amount' => (float) $order->total,
            'transaction_id' => 'TXN-' . strtoupper(uniqid()),
        ]);

        $failedSignature = hash_hmac('sha256', $failedPayload, config('services.payment.webhook_secret'));

        return Inertia::render('Orders/PaymentGateway', [
            'order' => $order,
            'simulatedWebhook' => [
                'payload' => $payload,
                'signature' => $signature,
                'failed_payload' => $failedPayload,
                'failed_signature' => $failedSignature,
            ],
        ]);
    }
}