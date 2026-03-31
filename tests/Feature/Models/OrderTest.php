<?php

use App\Enums\OrderSource;
use App\Models\Budget;
use App\Models\Customer;
use App\Models\Order;

it('can create an order with customer and budget relationships', function () {
    $customer = Customer::factory()->create();
    $budget = Budget::factory()->create();

    $order = Order::factory()->create([
        'customer_id' => $customer->id,
        'budget_id' => $budget->id,
        'source' => OrderSource::Internal,
    ]);

    expect($order->customer->id)->toBe($customer->id);
    expect($order->budget->id)->toBe($budget->id);
    expect($order->source)->toBe(OrderSource::Internal);
});
