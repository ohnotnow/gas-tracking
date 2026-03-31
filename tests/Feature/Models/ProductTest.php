<?php

use App\Models\Category;
use App\Models\Product;
use App\Models\Supplier;

it('can create a product with category and supplier relationships', function () {
    $category = Category::factory()->create(['name' => 'Gas Cylinders']);
    $supplier = Supplier::factory()->create(['name' => 'BOC']);

    $product = Product::factory()->create([
        'code' => 'N2-W',
        'name' => 'Nitrogen (W size)',
        'category_id' => $category->id,
        'supplier_id' => $supplier->id,
        'unit_size' => 'W',
        'unit_price' => 45.50,
    ]);

    expect($product->name)->toBe('Nitrogen (W size)');
    expect($product->category->id)->toBe($category->id);
    expect($product->supplier->id)->toBe($supplier->id);
});
