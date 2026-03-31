<?php

use App\Enums\TagStatus;
use App\Models\CylinderTag;

it('can create a cylinder tag with default available status', function () {
    $tag = CylinderTag::factory()->create(['tag_number' => 42]);

    expect($tag->tag_number)->toBe(42);
    expect($tag->status)->toBe(TagStatus::Available);
});

it('returns only available tags with the available scope', function () {
    CylinderTag::factory()->create(['tag_number' => 1, 'status' => TagStatus::Available]);
    CylinderTag::factory()->create(['tag_number' => 2, 'status' => TagStatus::InUse]);
    CylinderTag::factory()->create(['tag_number' => 3, 'status' => TagStatus::Available]);
    CylinderTag::factory()->create(['tag_number' => 4, 'status' => TagStatus::Retired]);

    $available = CylinderTag::available()->get();

    expect($available)->toHaveCount(2);
    expect($available->pluck('tag_number')->all())->toBe([1, 3]);
});
