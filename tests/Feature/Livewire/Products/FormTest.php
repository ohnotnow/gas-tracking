<?php

use App\Livewire\Products\Form;
use App\Models\Category;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\User;
use Livewire\Livewire;

it('allows an admin to create a product', function () {
    $admin = User::factory()->create(['is_admin' => true]);
    $category = Category::factory()->create();
    $supplier = Supplier::factory()->create();

    Livewire::actingAs($admin)
        ->test(Form::class)
        ->set('code', 'TEST-1')
        ->set('name', 'Test Gas')
        ->set('category_id', $category->id)
        ->set('supplier_id', $supplier->id)
        ->set('unit_size', 'W')
        ->set('unit_price', 42.50)
        ->set('account_code', '4210')
        ->set('stock_level', 10)
        ->set('reorder_level', 3)
        ->call('save')
        ->assertHasNoErrors()
        ->assertRedirect(route('products.index'));

    expect(Product::where('code', 'TEST-1')->exists())->toBeTrue();
});
