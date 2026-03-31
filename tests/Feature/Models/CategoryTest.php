<?php

use App\Models\Category;

it('can create a category', function () {
    $category = Category::factory()->create(['name' => 'Gas Cylinders']);

    expect($category)->toBeInstanceOf(Category::class);
    expect($category->name)->toBe('Gas Cylinders');
});
