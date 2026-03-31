<?php

use App\Models\Category;
use App\Models\CylinderTag;
use App\Models\Order;
use App\Models\OrderLine;
use App\Models\Product;

it('can create an order line with relationships', function () {
    $order = Order::factory()->create();
    $category = Category::factory()->create(['name' => 'Gas Cylinders']);
    $product = Product::factory()->create(['category_id' => $category->id]);
    $tag = CylinderTag::factory()->create();

    $line = OrderLine::factory()->create([
        'order_id' => $order->id,
        'product_id' => $product->id,
        'cylinder_tag_id' => $tag->id,
        'unit_price' => 45.50,
        'quantity' => 1,
    ]);

    expect($line->order->id)->toBe($order->id);
    expect($line->product->id)->toBe($product->id);
    expect($line->cylinderTag->id)->toBe($tag->id);
});

it('returns only outstanding cylinder lines with the outstanding scope', function () {
    $category = Category::factory()->create(['name' => 'Gas Cylinders']);
    $gasProduct = Product::factory()->create(['category_id' => $category->id]);
    $nonGasCategory = Category::factory()->create(['name' => 'Dry Ice']);
    $nonGasProduct = Product::factory()->create(['category_id' => $nonGasCategory->id]);

    // Outstanding cylinder (should be included)
    $outstandingLine = OrderLine::factory()->create([
        'product_id' => $gasProduct->id,
        'cylinder_tag_id' => CylinderTag::factory()->create()->id,
        'returned_at' => null,
    ]);

    // Returned cylinder (should be excluded)
    OrderLine::factory()->create([
        'product_id' => $gasProduct->id,
        'cylinder_tag_id' => CylinderTag::factory()->create()->id,
        'returned_at' => now(),
    ]);

    // Non-cylinder product without tag (should be excluded)
    OrderLine::factory()->create([
        'product_id' => $nonGasProduct->id,
        'cylinder_tag_id' => null,
        'returned_at' => null,
    ]);

    $outstanding = OrderLine::outstanding()->get();

    expect($outstanding)->toHaveCount(1);
    expect($outstanding->first()->id)->toBe($outstandingLine->id);
});

it('marks an order line as returned and updates the tag status', function () {
    $tag = CylinderTag::factory()->create(['status' => \App\Enums\TagStatus::InUse]);
    $line = OrderLine::factory()->create([
        'cylinder_tag_id' => $tag->id,
        'returned_at' => null,
    ]);

    $line->markAsReturned();

    expect($line->fresh()->returned_at)->not->toBeNull();
    expect($tag->fresh()->status)->toBe(\App\Enums\TagStatus::Available);
});

it('disposes a cylinder by setting returned_at and retiring the tag', function () {
    $tag = CylinderTag::factory()->create(['status' => \App\Enums\TagStatus::InUse]);
    $line = OrderLine::factory()->create([
        'cylinder_tag_id' => $tag->id,
        'returned_at' => null,
    ]);

    $line->markAsDisposed();

    expect($line->fresh()->returned_at)->not->toBeNull();
    expect($tag->fresh()->status)->toBe(\App\Enums\TagStatus::Retired);
});
