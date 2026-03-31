<?php

use App\Enums\TagStatus;
use App\Livewire\HomePage;
use App\Models\CylinderTag;
use App\Models\Order;
use App\Models\OrderLine;
use App\Models\User;
use Livewire\Livewire;

it('renders the dashboard with correct stats', function () {
    $user = User::factory()->create();

    // Create some outstanding cylinders
    $tag1 = CylinderTag::factory()->create(['status' => TagStatus::InUse]);
    $tag2 = CylinderTag::factory()->create(['status' => TagStatus::InUse]);
    CylinderTag::factory()->create(['status' => TagStatus::Available]);

    $order = Order::factory()->create(['order_date' => now()]);
    OrderLine::factory()->create(['order_id' => $order->id, 'cylinder_tag_id' => $tag1->id, 'returned_at' => null]);
    OrderLine::factory()->create(['order_id' => $order->id, 'cylinder_tag_id' => $tag2->id, 'returned_at' => null]);

    Livewire::actingAs($user)
        ->test(HomePage::class)
        ->assertSee('2') // outstanding cylinders
        ->assertStatus(200);
});
