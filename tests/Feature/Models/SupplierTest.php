<?php

use App\Models\Supplier;

it('can create a supplier', function () {
    $supplier = Supplier::factory()->create(['name' => 'BOC']);

    expect($supplier)->toBeInstanceOf(Supplier::class);
    expect($supplier->name)->toBe('BOC');
});
