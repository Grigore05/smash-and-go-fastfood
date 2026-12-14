<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class OrderService
{
    public const FREE_DELIVERY_THRESHOLD = 300.00;
    public const DELIVERY_FEE = 45.00;

    /**
    public function createOrder(array $data, ?User $user = null): Order
    {
        return DB::transaction(function () use ($data, $user) {
            $subtotal = 0.0;
            $preparedItems = [];

            foreach ($data['items'] as $itemInput) {
                $product = Product::with('options')
                    ->where('id', $itemInput['product_id'])
                    ->where('is_available', true)
                    ->first();

                if (! $product) {
                    throw ValidationException::withMessages([
                        'items' => 'Unul dintre produse nu mai este disponibil în meniu.',
                    ]);
                }

                $requestedOptionIds = collect($itemInput['option_ids'] ?? [])
                    ->map(fn ($id) => (int) $id)
                    ->unique()
                    ->values();

                $requiredGroups = $product->options
                    ->where('is_required', true)
                    ->pluck('group_name')
                    ->unique();

                foreach ($requiredGroups as $groupName) {
                    $hasSelection = $product->options
                        ->where('group_name', $groupName)
                        ->whereIn('id', $requestedOptionIds)
                        ->isNotEmpty();

                    if (! $hasSelection) {
                        throw ValidationException::withMessages([
                            'items' => "Selectează o opțiune obligatorie ({$groupName}) pentru {$product->name}.",
                        ]);
                    }
                }

                $validOptions = $product->options
                    ->whereIn('id', $requestedOptionIds)
                    ->values();

                $optionsDelta = (float) $validOptions->sum('price_delta');
                $unitPrice = round((float) $product->base_price + $optionsDelta, 2);
                $quantity = (int) $itemInput['quantity'];
                $lineTotal = round($unitPrice * $quantity, 2);

                $subtotal += $lineTotal;

                $preparedItems[] = [
                    'product_id' => $product->id,
                    'product_name_snapshot' => $product->name,
                    'options_snapshot' => $validOptions->map(fn ($opt) => [
                        'id' => $opt->id,
                        'group_name' => $opt->group_name,
                        'name' => $opt->name,
                        'price_delta' => (float) $opt->price_delta,
                    ])->all(),
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'total_price' => $lineTotal,
                ];
            }

            $subtotal = round($subtotal, 2);
            $deliveryType = $data['delivery_type'];
            $deliveryFee = ($deliveryType === 'delivery' && $subtotal < self::FREE_DELIVERY_THRESHOLD)
                ? self::DELIVERY_FEE
                : 0.00;
            $total = round($subtotal + $deliveryFee, 2);

            $order = Order::create([
                'user_id' => $user?->id,
                'order_number' => 'SG-' . now()->format('ymd') . '-' . strtoupper(Str::random(4)),
                'status' => 'pending',
                'delivery_type' => $deliveryType,
                'customer_name' => $data['customer_name'],
                'customer_phone' => $data['customer_phone'],
                'delivery_address' => $deliveryType === 'delivery' ? $data['delivery_address'] : null,
                'subtotal' => $subtotal,
                'delivery_fee' => $deliveryFee,
                'total' => $total,
                'payment_method' => $data['payment_method'],
                'payment_status' => 'unpaid',
                'notes' => $data['notes'] ?? null,
            ]);
     */
    public function createOrder(array $data, ?User $user = null): Order
    {
        return DB::transaction(function () use ($data, $user) {$subtotal = 0.0;
            $preparedItems = [];

            foreach ($data['items'] as $itemInput) {$product = Product::with('options')
                    ->where('id', $itemInput['product_id'])
                    ->where('is_available', true)
                    ->first();

                if (! $product) {
                    throw ValidationException::withMessages([
                        'items' => 'Unul dintre produse nu mai este disponibil în meniu.',
                    ]);
                }

                $requestedOptionIds = collect($itemInput['option_ids'] ?? [])
                    ->map(fn ($id) => (int)$id)
                    ->unique()
                    ->values();

                $requiredGroups =$product->options
                    ->where('is_required', true)
                    ->pluck('group_name')
                    ->unique();

                foreach ($requiredGroups as$groupName) {
                    $hasSelection =$product->options
                        ->where('group_name', $groupName)
                        ->whereIn('id', $requestedOptionIds)
                        ->isNotEmpty();

                    if (! $hasSelection) {
                        throw ValidationException::withMessages([
                            'items' => "Selectează o opțiune obligatorie ({$groupName}) pentru {$product->name}.",
                        ]);
                    }
                }

                $validOptions =$product->options
                    ->whereIn('id', $requestedOptionIds)
                    ->values();

                $optionsDelta = (float)$validOptions->sum('price_delta');
                $unitPrice = round((float)$product->base_price + $optionsDelta, 2);$quantity = (int) $itemInput['quantity'];$lineTotal = round($unitPrice * $quantity, 2);

                $subtotal +=$lineTotal;

                $preparedItems[] = [
                    'product_id' => $product->id,
                    'product_name_snapshot' => $product->name,
                    'options_snapshot' => $validOptions->map(fn ($opt) => [
                        'id' => $opt->id,
                        'group_name' => $opt->group_name,
                        'name' => $opt->name,
                        'price_delta' => (float) $opt->price_delta,
                    ])->all(),
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'total_price' => $lineTotal,
                ];
            }

            $subtotal = round($subtotal, 2);$deliveryType = $data['delivery_type'];$deliveryFee = ($deliveryType === 'delivery' &&$subtotal < self::FREE_DELIVERY_THRESHOLD)
                ? self::DELIVERY_FEE
                : 0.00;
            $total = round($subtotal +$deliveryFee, 2);

            $order = Order::create([
                'user_id' => $user?->id,
                'order_number' => 'SG-' . now()->format('ymd') . '-' . strtoupper(Str::random(4)),
                'status' => 'pending',
                'delivery_type' => $deliveryType,
                'customer_name' => $data['customer_name'],
                'customer_phone' => $data['customer_phone'],
                'delivery_address' => $deliveryType === 'delivery' ?$data['delivery_address'] : null,
                'subtotal' => $subtotal,
                'delivery_fee' => $deliveryFee,
                'total' => $total,
                'payment_method' => $data['payment_method'],
                'payment_status' => 'unpaid',
                'notes' => $data['notes'] ?? null,
            ]);

            $order->items()->createMany($preparedItems);

            Payment::create([
                'order_id' => $order->id,
                'provider' => $data['payment_method'] === 'card' ? 'card_gateway' : 'cash',
                'amount' => $total,
                'status' => 'pending',
            ]);

            return $order->load('items');
        });
    }
}