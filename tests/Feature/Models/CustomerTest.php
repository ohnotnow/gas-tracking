<?php

use App\Enums\CustomerSource;
use App\Models\Customer;

it('can create a customer with an enum source', function () {
    $customer = Customer::factory()->create([
        'surname' => 'Smith',
        'initial' => 'J',
        'location' => 'Lab 204',
        'source' => CustomerSource::Chemistry,
    ]);

    expect($customer->surname)->toBe('Smith');
    expect($customer->source)->toBe(CustomerSource::Chemistry);
});
