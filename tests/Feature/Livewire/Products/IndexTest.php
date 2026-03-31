<?php

use App\Livewire\Products\Index;
use App\Models\Category;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\User;
use Livewire\Livewire;

it('renders the products list for authenticated users', function () {
    $user = User::factory()->create();
    $category = Category::factory()->create(['name' => 'Gas Cylinders']);
    $supplier = Supplier::factory()->create(['name' => 'BOC']);
    Product::factory()->create(['name' => 'Nitrogen (W size)', 'category_id' => $category->id, 'supplier_id' => $supplier->id]);

    Livewire::actingAs($user)
        ->test(Index::class)
        ->assertSee('Nitrogen (W size)')
        ->assertSee('Gas Cylinders')
        ->assertStatus(200);
});
