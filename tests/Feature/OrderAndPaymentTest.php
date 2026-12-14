<?php

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('order total and options are calculated strictly on backend', function () {
    $category = Category::create(['name' => 'Burgeri', 'slug' => 'burgeri']);
    $product = Product::create([
        'category_id' => $category->id,
        'name' => 'Test Burger',
        'slug' => 'test-burger',
        'base_price' => 100.00,
        'is_available' => true,
    ]);
    $option = $product->options()->create([
        'group_name' => 'Extra',
        'name' => 'Cheese',
        'price_delta' => 20.00,
        'is_required' => false,
    ]);

    $response = $this->post(route('orders.store'), [
        'delivery_type' => 'delivery',
        'customer_name' => 'Grigore',
        'customer_phone' => '+37360123456',
        'delivery_address' => 'Str. Stefan cel Mare 1',
        'payment_method' => 'cash',
        'items' => [
            [
                'product_id' => $product->id,
                'quantity' => 2,
                'option_ids' => [$option->id],
            ],
        ],
    ]);

    $order = Order::firstOrFail();

    expect((float) $order->subtotal)->toBe(240.00)
        ->and((float) $order->delivery_fee)->toBe(45.00)
        ->and((float) $order->total)->toBe(285.00);

    $response->assertRedirect(route('orders.show', $order->order_number));
});

test('payment webhook rejects invalid HMAC signature', function () {
    $payload = json_encode(['event' => 'payment.succeeded', 'order_number' => 'SG-FAKE']);

    $this->call(
        'POST',
        route('webhooks.payment'),
        [],
        [],
        [],
        ['HTTP_X_SIGNATURE' => 'invalid-signature', 'CONTENT_TYPE' => 'application/json'],
        $payload
    )->assertStatus(401);
});

test('payment webhook marks order as paid when signature is valid', function () {
    $order = Order::create([
        'order_number' => 'SG-261214-ABCD',
        'status' => 'pending',
        'delivery_type' => 'pickup',
        'customer_name' => 'Ion',
        'customer_phone' => '+37369000000',
        'subtotal' => 150.00,
        'delivery_fee' => 0.00,
        'total' => 150.00,
        'payment_method' => 'card',
        'payment_status' => 'unpaid',
    ]);

    $order->payments()->create([
        'provider' => 'card_gateway',
        'amount' => 150.00,
        'status' => 'pending',
    ]);

    $payload = json_encode([
        'event' => 'payment.succeeded',
        'order_number' => $order->order_number,
        'transaction_id' => 'TXN-99999',
    ]);

    $signature = hash_hmac('sha256', $payload, config('services.payment.webhook_secret'));

    $this->call(
        'POST',
        route('webhooks.payment'),
        [],
        [],
        [],
        ['HTTP_X_SIGNATURE' => $signature, 'CONTENT_TYPE' => 'application/json'],
        $payload
    )->assertOk()->assertJson(['status' => 'processed']);

    $order->refresh();

    expect($order->payment_status)->toBe('paid')
        ->and($order->status)->toBe('paid');
});

test('customer cannot access admin orders panel', function () {
    $customer = User::factory()->create(['role' => 'customer']);

    $this->actingAs($customer)
        ->get(route('admin.orders.index'))
        ->assertForbidden();
});