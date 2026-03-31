<?php

use App\Enums\CustomerSource;
use App\Enums\OrderSource;
use App\Enums\TagStatus;

it('has the correct customer source cases', function () {
    expect(CustomerSource::cases())->toHaveCount(2);
    expect(CustomerSource::Chemistry->value)->toBe('chemistry');
    expect(CustomerSource::External->value)->toBe('external');
});

it('returns correct labels for customer source', function () {
    expect(CustomerSource::Chemistry->label())->toBe('Chemistry');
    expect(CustomerSource::External->label())->toBe('External');
});

it('returns correct colours for customer source', function () {
    expect(CustomerSource::Chemistry->colour())->toBe('blue');
    expect(CustomerSource::External->colour())->toBe('amber');
});

it('has the correct order source cases', function () {
    expect(OrderSource::cases())->toHaveCount(2);
    expect(OrderSource::Internal->value)->toBe('internal');
    expect(OrderSource::External->value)->toBe('external');
});

it('returns correct labels for order source', function () {
    expect(OrderSource::Internal->label())->toBe('Internal');
    expect(OrderSource::External->label())->toBe('External');
});

it('returns correct colours for order source', function () {
    expect(OrderSource::Internal->colour())->toBe('blue');
    expect(OrderSource::External->colour())->toBe('amber');
});

it('has the correct tag status cases', function () {
    expect(TagStatus::cases())->toHaveCount(3);
    expect(TagStatus::Available->value)->toBe('available');
    expect(TagStatus::InUse->value)->toBe('in_use');
    expect(TagStatus::Retired->value)->toBe('retired');
});

it('returns correct labels for tag status', function () {
    expect(TagStatus::Available->label())->toBe('Available');
    expect(TagStatus::InUse->label())->toBe('In Use');
    expect(TagStatus::Retired->label())->toBe('Retired');
});

it('returns correct colours for tag status', function () {
    expect(TagStatus::Available->colour())->toBe('green');
    expect(TagStatus::InUse->colour())->toBe('sky');
    expect(TagStatus::Retired->colour())->toBe('zinc');
});
