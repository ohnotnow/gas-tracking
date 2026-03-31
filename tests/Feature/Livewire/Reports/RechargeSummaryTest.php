<?php

use App\Livewire\Reports\RechargeSummary;
use App\Models\Budget;
use App\Models\Order;
use App\Models\OrderLine;
use App\Models\User;
use Livewire\Livewire;

it('shows correct totals per budget centre for a date range', function () {
    $user = User::factory()->create();
    $budget1 = Budget::factory()->create(['budget_centre' => 'BC50210']);
    $budget2 = Budget::factory()->create(['budget_centre' => 'BC50215']);

    $order1 = Order::factory()->create(['budget_id' => $budget1->id, 'order_date' => '2026-03-15']);
    OrderLine::factory()->create(['order_id' => $order1->id, 'unit_price' => 42.50, 'quantity' => 2]);
    OrderLine::factory()->create(['order_id' => $order1->id, 'unit_price' => 55.00, 'quantity' => 1]);

    $order2 = Order::factory()->create(['budget_id' => $budget2->id, 'order_date' => '2026-03-20']);
    OrderLine::factory()->create(['order_id' => $order2->id, 'unit_price' => 30.00, 'quantity' => 3]);

    // Order outside date range (should be excluded)
    $order3 = Order::factory()->create(['budget_id' => $budget1->id, 'order_date' => '2026-01-01']);
    OrderLine::factory()->create(['order_id' => $order3->id, 'unit_price' => 100.00, 'quantity' => 1]);

    Livewire::actingAs($user)
        ->test(RechargeSummary::class)
        ->set('from_date', '2026-03-01')
        ->set('to_date', '2026-03-31')
        ->assertSee('BC50210')
        ->assertSee('140.00')  // (42.50 * 2) + (55.00 * 1)
        ->assertSee('BC50215')
        ->assertSee('90.00')   // 30.00 * 3
        ->assertSee('230.00')  // grand total
        ->assertStatus(200);
});
