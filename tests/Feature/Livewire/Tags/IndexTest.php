<?php

use App\Enums\TagStatus;
use App\Livewire\Tags\Index;
use App\Models\CylinderTag;
use App\Models\User;
use Livewire\Livewire;

it('renders the tags list for authenticated users', function () {
    $user = User::factory()->create();
    CylinderTag::factory()->create(['tag_number' => 1, 'status' => TagStatus::Available]);
    CylinderTag::factory()->create(['tag_number' => 2, 'status' => TagStatus::InUse]);

    Livewire::actingAs($user)
        ->test(Index::class)
        ->assertSee('1')
        ->assertSee('2')
        ->assertStatus(200);
});

it('allows an admin to retire an available tag', function () {
    $admin = User::factory()->create(['is_admin' => true]);
    $tag = CylinderTag::factory()->create(['tag_number' => 10, 'status' => TagStatus::Available]);

    Livewire::actingAs($admin)
        ->test(Index::class)
        ->call('retire', $tag->id);

    expect($tag->fresh()->status)->toBe(TagStatus::Retired);
});

it('prevents retiring an in-use tag', function () {
    $admin = User::factory()->create(['is_admin' => true]);
    $tag = CylinderTag::factory()->create(['tag_number' => 20, 'status' => TagStatus::InUse]);

    Livewire::actingAs($admin)
        ->test(Index::class)
        ->call('retire', $tag->id);

    expect($tag->fresh()->status)->toBe(TagStatus::InUse);
});

it('allows an admin to bulk create tags', function () {
    $admin = User::factory()->create(['is_admin' => true]);

    Livewire::actingAs($admin)
        ->test(Index::class)
        ->set('bulkFrom', 1)
        ->set('bulkTo', 5)
        ->call('bulkCreate')
        ->assertHasNoErrors();

    expect(CylinderTag::count())->toBe(5);
    expect(CylinderTag::where('tag_number', 1)->exists())->toBeTrue();
    expect(CylinderTag::where('tag_number', 5)->exists())->toBeTrue();
});
