<?php

use App\Models\Budget;

it('can create a budget', function () {
    $budget = Budget::factory()->create([
        'budget_centre' => 'BC12345',
        'dept_code' => 'CHM',
        'budget_holder' => 'Prof. Example',
    ]);

    expect($budget->budget_centre)->toBe('BC12345');
    expect($budget->dept_code)->toBe('CHM');
    expect($budget->budget_holder)->toBe('Prof. Example');
});
