<?php

use App\Livewire\Purchases\Create;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\User;
use Livewire\Livewire;

it('allows an admin to create a purchase and increments stock levels', function () {
    $admin = User::factory()->create(['is_admin' => true]);
    $product = Product::factory()->create(['stock_level' => 5]);

    Livewire::actingAs($admin)
        ->test(Create::class)
        ->set('purchase_order_number', 'PO-2026-001')
        ->set('received_at', '2026-03-31')
        ->set('lines.0.product_id', $product->id)
        ->set('lines.0.units_received', 10)
        ->call('save')
        ->assertHasNoErrors()
        ->assertRedirect();

    expect(Purchase::count())->toBe(1);
    expect($product->fresh()->stock_level)->toBe(15);
});
