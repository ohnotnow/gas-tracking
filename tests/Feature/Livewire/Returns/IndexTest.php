<?php

use App\Enums\TagStatus;
use App\Livewire\Returns\Index;
use App\Models\CylinderTag;
use App\Models\Order;
use App\Models\OrderLine;
use App\Models\Product;
use App\Models\User;
use Livewire\Livewire;

it('shows outstanding cylinders', function () {
    $user = User::factory()->create();
    $tag = CylinderTag::factory()->create(['tag_number' => 42, 'status' => TagStatus::InUse]);
    $order = Order::factory()->create();
    OrderLine::factory()->create([
        'order_id' => $order->id,
        'product_id' => Product::factory()->create()->id,
        'cylinder_tag_id' => $tag->id,
        'returned_at' => null,
    ]);

    Livewire::actingAs($user)
        ->test(Index::class)
        ->assertSee('42')
        ->assertStatus(200);
});

it('allows an admin to return a single cylinder', function () {
    $admin = User::factory()->create(['is_admin' => true]);
    $tag = CylinderTag::factory()->create(['tag_number' => 10, 'status' => TagStatus::InUse]);
    $order = Order::factory()->create();
    $line = OrderLine::factory()->create([
        'order_id' => $order->id,
        'cylinder_tag_id' => $tag->id,
        'returned_at' => null,
    ]);

    Livewire::actingAs($admin)
        ->test(Index::class)
        ->call('returnLine', $line->id);

    expect($line->fresh()->returned_at)->not->toBeNull();
    expect($tag->fresh()->status)->toBe(TagStatus::Available);
});
