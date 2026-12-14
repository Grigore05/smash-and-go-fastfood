<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentWebhookController extends Controller
{
    public function handle(Request $request): JsonResponse
    {
        $rawPayload = $request->getContent();
        $signature = (string) $request->header('X-Signature', '');
        $expectedSignature = hash_hmac('sha256', $rawPayload, config('services.payment.webhook_secret'));

        if (! hash_equals($expectedSignature, $signature)) {
            return response()->json(['error' => 'Invalid signature'], 401);
        }

        $data = json_decode($rawPayload, true);

        if (! is_array($data) || empty($data['order_number']) || empty($data['event'])) {
            return response()->json(['error' => 'Malformed payload'], 400);
        }

        return DB::transaction(function () use ($data) {
            $order = Order::where('order_number', $data['order_number'])
                ->lockForUpdate()
                ->first();

            if (! $order) {
                return response()->json(['error' => 'Order not found'], 404);
            }

            if ($order->payment_status === 'paid') {
                return response()->json(['status' => 'already_processed']);
            }

            $payment = $order->payments()->latest()->first();

            if ($data['event'] === 'payment.succeeded') {
                $order->update([
                    'payment_status' => 'paid',
                    'status' => $order->status === 'pending' ? 'paid' : $order->status,
                ]);

                if ($payment) {
                    $payment->update([
                        'transaction_id' => $data['transaction_id'] ?? null,
                        'status' => 'succeeded',
                        'raw_payload' => $data,
                    ]);
                }
            } elseif ($data['event'] === 'payment.failed') {
                $order->update(['payment_status' => 'failed']);

                if ($payment) {
                    $payment->update([
                        'transaction_id' => $data['transaction_id'] ?? null,
                        'status' => 'failed',
                        'raw_payload' => $data,
                    ]);
                }
            }

            return response()->json(['status' => 'processed']);
        });
    }
}