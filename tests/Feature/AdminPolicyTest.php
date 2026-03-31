<?php

use App\Models\Category;
use App\Models\User;

it('allows any authenticated user to view categories', function () {
    $user = User::factory()->create(['is_admin' => false]);
    $category = Category::factory()->create();

    expect($user->can('viewAny', Category::class))->toBeTrue();
    expect($user->can('view', $category))->toBeTrue();
});

it('allows admin users to create, update, and delete categories', function () {
    $admin = User::factory()->create(['is_admin' => true]);
    $category = Category::factory()->create();

    expect($admin->can('create', Category::class))->toBeTrue();
    expect($admin->can('update', $category))->toBeTrue();
    expect($admin->can('delete', $category))->toBeTrue();
});

it('prevents non-admin users from creating, updating, or deleting categories', function () {
    $user = User::factory()->create(['is_admin' => false]);
    $category = Category::factory()->create();

    expect($user->can('create', Category::class))->toBeFalse();
    expect($user->can('update', $category))->toBeFalse();
    expect($user->can('delete', $category))->toBeFalse();
});
