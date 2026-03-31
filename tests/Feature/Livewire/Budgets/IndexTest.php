<?php

use App\Livewire\Budgets\Index;
use App\Models\Budget;
use App\Models\User;
use Livewire\Livewire;

it('renders the budgets list for authenticated users', function () {
    $user = User::factory()->create();
    Budget::factory()->create(['budget_centre' => 'BC50210']);

    Livewire::actingAs($user)
        ->test(Index::class)
        ->assertSee('BC50210')
        ->assertStatus(200);
});

it('allows an admin to create a budget', function () {
    $admin = User::factory()->create(['is_admin' => true]);

    Livewire::actingAs($admin)
        ->test(Index::class)
        ->set('budget_centre', 'BC99999')
        ->set('dept_code', 'PHY')
        ->set('budget_holder', 'Prof. Example')
        ->call('create')
        ->assertHasNoErrors();

    expect(Budget::where('budget_centre', 'BC99999')->exists())->toBeTrue();
});
