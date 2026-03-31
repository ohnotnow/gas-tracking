<?php

use App\Enums\TagStatus;
use App\Livewire\Reports\CylinderRentalOutstanding;
use App\Models\CylinderTag;
use App\Models\Order;
use App\Models\OrderLine;
use App\Models\User;
use Livewire\Livewire;

it('shows all outstanding cylinders with tag numbers', function () {
    $user = User::factory()->create();
    $tag = CylinderTag::factory()->create(['tag_number' => 42, 'status' => TagStatus::InUse]);
    $order = Order::factory()->create(['order_date' => '2026-03-01']);
    OrderLine::factory()->create([
        'order_id' => $order->id,
        'cylinder_tag_id' => $tag->id,
        'returned_at' => null,
        'unit_price' => 42.50,
    ]);

    // Returned cylinder (should not appear)
    $returnedTag = CylinderTag::factory()->create(['tag_number' => 99, 'status' => TagStatus::Available]);
    OrderLine::factory()->create([
        'order_id' => $order->id,
        'cylinder_tag_id' => $returnedTag->id,
        'returned_at' => now(),
    ]);

    Livewire::actingAs($user)
        ->test(CylinderRentalOutstanding::class)
        ->assertSee('42')
        ->assertDontSee('99')
        ->assertStatus(200);
});
