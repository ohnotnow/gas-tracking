<?php

use App\Models\Product;
use App\Models\Purchase;
use App\Models\PurchaseLine;

it('can create a purchase with lines', function () {
    $purchase = Purchase::factory()->create([
        'purchase_order_number' => 'PO-2024-001',
    ]);
    $product = Product::factory()->create();

    $line = PurchaseLine::factory()->create([
        'purchase_id' => $purchase->id,
        'product_id' => $product->id,
        'units_received' => 10,
    ]);

    expect($purchase->lines)->toHaveCount(1);
    expect($line->purchase->id)->toBe($purchase->id);
    expect($line->product->id)->toBe($product->id);
});
