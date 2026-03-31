<?php

use Illuminate\Support\Facades\Route;

require __DIR__.'/sso-auth.php';
Route::middleware('auth')->group(function () {
    Route::get('/', \App\Livewire\HomePage::class)->name('home');
    Route::get('/categories', \App\Livewire\Categories\Index::class)->name('categories.index');
    Route::get('/suppliers', \App\Livewire\Suppliers\Index::class)->name('suppliers.index');
    Route::get('/customers', \App\Livewire\Customers\Index::class)->name('customers.index');
    Route::get('/budgets', \App\Livewire\Budgets\Index::class)->name('budgets.index');
    Route::get('/products', \App\Livewire\Products\Index::class)->name('products.index');
    Route::get('/products/create', \App\Livewire\Products\Form::class)->name('products.create');
    Route::get('/products/{product}/edit', \App\Livewire\Products\Form::class)->name('products.edit');
    Route::get('/tags', \App\Livewire\Tags\Index::class)->name('tags.index');
    Route::get('/orders', \App\Livewire\Orders\Index::class)->name('orders.index');
    Route::get('/orders/create', \App\Livewire\Orders\Create::class)->name('orders.create');
    Route::get('/orders/{order}', \App\Livewire\Orders\Show::class)->name('orders.show');
    Route::get('/returns', \App\Livewire\Returns\Index::class)->name('returns.index');
});
