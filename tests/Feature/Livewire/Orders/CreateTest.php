<?php

use App\Enums\TagStatus;
use App\Livewire\Orders\Create;
use App\Models\Budget;
use App\Models\Category;
use App\Models\Customer;
use App\Models\CylinderTag;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Livewire\Livewire;

it('allows an admin to create an order with a cylinder line and tag assignment', function () {
    $admin = User::factory()->create(['is_admin' => true]);
    $customer = Customer::factory()->create();
    $budget = Budget::factory()->create();
    $gasCategory = Category::factory()->create(['name' => 'Gas Cylinders']);
    $product = Product::factory()->create(['category_id' => $gasCategory->id, 'unit_price' => 42.50]);
    $tag = CylinderTag::factory()->create(['tag_number' => 1, 'status' => TagStatus::Available]);

    Livewire::actingAs($admin)
        ->test(Create::class)
        ->set('customer_id', $customer->id)
        ->set('budget_id', $budget->id)
        ->set('order_date', '2026-03-31')
        ->set('source', 'internal')
        ->set('lines.0.product_id', $product->id)
        ->set('lines.0.quantity', 1)
        ->set('lines.0.unit_price', 42.50)
        ->set('lines.0.cylinder_tag_id', $tag->id)
        ->call('save')
        ->assertHasNoErrors()
        ->assertRedirect();

    expect(Order::count())->toBe(1);
    $order = Order::first();
    expect($order->lines)->toHaveCount(1);
    expect($order->lines->first()->cylinder_tag_id)->toBe($tag->id);
    expect($tag->fresh()->status)->toBe(TagStatus::InUse);
});
