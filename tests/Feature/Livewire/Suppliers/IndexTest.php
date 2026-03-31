<?php

use App\Livewire\Suppliers\Index;
use App\Models\Supplier;
use App\Models\User;
use Livewire\Livewire;

it('renders the suppliers list for authenticated users', function () {
    $user = User::factory()->create();
    Supplier::factory()->create(['name' => 'BOC']);
    Supplier::factory()->create(['name' => 'Air Liquide']);

    Livewire::actingAs($user)
        ->test(Index::class)
        ->assertSee('BOC')
        ->assertSee('Air Liquide')
        ->assertStatus(200);
});

it('allows an admin to create a supplier', function () {
    $admin = User::factory()->create(['is_admin' => true]);

    Livewire::actingAs($admin)
        ->test(Index::class)
        ->set('name', 'Linde')
        ->call('create')
        ->assertHasNoErrors();

    expect(Supplier::where('name', 'Linde')->exists())->toBeTrue();
});
