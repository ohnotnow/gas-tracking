<?php

use App\Livewire\Categories\Index;
use App\Models\Category;
use App\Models\User;
use Livewire\Livewire;

it('renders the categories list for authenticated users', function () {
    $user = User::factory()->create();
    Category::factory()->create(['name' => 'Gas Cylinders']);
    Category::factory()->create(['name' => 'Dry Ice']);

    Livewire::actingAs($user)
        ->test(Index::class)
        ->assertSee('Gas Cylinders')
        ->assertSee('Dry Ice')
        ->assertStatus(200);
});

it('allows an admin to create a category', function () {
    $admin = User::factory()->create(['is_admin' => true]);

    Livewire::actingAs($admin)
        ->test(Index::class)
        ->set('name', 'Waste Solvent')
        ->call('create')
        ->assertHasNoErrors();

    expect(Category::where('name', 'Waste Solvent')->exists())->toBeTrue();
});

it('prevents non-admin users from creating a category', function () {
    $user = User::factory()->create(['is_admin' => false]);

    Livewire::actingAs($user)
        ->test(Index::class)
        ->set('name', 'Nope')
        ->call('create')
        ->assertForbidden();

    expect(Category::where('name', 'Nope')->exists())->toBeFalse();
});

it('filters categories by search term', function () {
    $user = User::factory()->create();
    Category::factory()->create(['name' => 'Gas Cylinders']);
    Category::factory()->create(['name' => 'Dry Ice']);

    Livewire::actingAs($user)
        ->test(Index::class)
        ->set('search', 'Gas')
        ->assertSee('Gas Cylinders')
        ->assertDontSee('Dry Ice');
});

it('allows an admin to delete a category', function () {
    $admin = User::factory()->create(['is_admin' => true]);
    $category = Category::factory()->create(['name' => 'To Delete']);

    Livewire::actingAs($admin)
        ->test(Index::class)
        ->call('delete', $category->id)
        ->assertHasNoErrors();

    expect(Category::find($category->id))->toBeNull();
});
