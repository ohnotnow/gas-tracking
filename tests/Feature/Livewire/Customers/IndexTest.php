<?php

use App\Enums\CustomerSource;
use App\Livewire\Customers\Index;
use App\Models\Customer;
use App\Models\User;
use Livewire\Livewire;

it('renders the customers list for authenticated users', function () {
    $user = User::factory()->create();
    Customer::factory()->create(['surname' => 'Campbell', 'source' => CustomerSource::Chemistry]);
    Customer::factory()->create(['surname' => 'Murray', 'source' => CustomerSource::External]);

    Livewire::actingAs($user)
        ->test(Index::class)
        ->assertSee('Campbell')
        ->assertSee('Murray')
        ->assertStatus(200);
});

it('allows an admin to create a customer', function () {
    $admin = User::factory()->create(['is_admin' => true]);

    Livewire::actingAs($admin)
        ->test(Index::class)
        ->set('surname', 'Wallace')
        ->set('initial', 'D')
        ->set('location', 'Lab 512')
        ->set('source', 'chemistry')
        ->call('create')
        ->assertHasNoErrors();

    $customer = Customer::where('surname', 'Wallace')->first();
    expect($customer)->not->toBeNull();
    expect($customer->source)->toBe(CustomerSource::Chemistry);
});

it('validates required fields when creating a customer', function () {
    $admin = User::factory()->create(['is_admin' => true]);

    Livewire::actingAs($admin)
        ->test(Index::class)
        ->set('surname', '')
        ->set('initial', '')
        ->set('location', '')
        ->set('source', '')
        ->call('create')
        ->assertHasErrors(['surname', 'initial', 'location', 'source']);

    expect(Customer::count())->toBe(0);
});

it('filters customers by source', function () {
    $user = User::factory()->create();
    Customer::factory()->create(['surname' => 'Internal', 'source' => CustomerSource::Chemistry]);
    Customer::factory()->create(['surname' => 'External', 'source' => CustomerSource::External]);

    Livewire::actingAs($user)
        ->test(Index::class)
        ->set('sourceFilter', 'external')
        ->assertSee('External')
        ->assertDontSee('Internal');
});
