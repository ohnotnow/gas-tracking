<?php

namespace App\Providers;

use App\Models\Budget;
use App\Models\Category;
use App\Models\Customer;
use App\Models\CylinderTag;
use App\Models\Order;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\Supplier;
use App\Policies\AdminPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $models = [Category::class, Supplier::class, Customer::class, Budget::class, Product::class, CylinderTag::class, Order::class, Purchase::class];

        foreach ($models as $model) {
            Gate::policy($model, AdminPolicy::class);
        }
    }
}
