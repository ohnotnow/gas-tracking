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
    Route::get('/reports', \App\Livewire\Reports\Index::class)->name('reports.index');
    Route::get('/reports/recharge-summary', \App\Livewire\Reports\RechargeSummary::class)->name('reports.recharge-summary');
    Route::get('/reports/recharge-detail', \App\Livewire\Reports\RechargeDetail::class)->name('reports.recharge-detail');
    Route::get('/reports/rental-outstanding', \App\Livewire\Reports\CylinderRentalOutstanding::class)->name('reports.rental-outstanding');
    Route::get('/reports/rental-returned', \App\Livewire\Reports\CylinderRentalReturned::class)->name('reports.rental-returned');
    Route::get('/reports/budget-orders', \App\Livewire\Reports\BudgetOrders::class)->name('reports.budget-orders');
    Route::get('/reports/budget-gas-orders', \App\Livewire\Reports\BudgetGasOrders::class)->name('reports.budget-gas-orders');
    Route::get('/reports/budget-rental', \App\Livewire\Reports\BudgetRental::class)->name('reports.budget-rental');
    Route::get('/purchases', \App\Livewire\Purchases\Index::class)->name('purchases.index');
    Route::get('/purchases/create', \App\Livewire\Purchases\Create::class)->name('purchases.create');
    Route::get('/purchases/{purchase}', \App\Livewire\Purchases\Show::class)->name('purchases.show');
    Route::get('/stock', \App\Livewire\Stock\Index::class)->name('stock.index');
});
