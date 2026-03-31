<?php

namespace App\Livewire;

use App\Models\CylinderTag;
use App\Models\Order;
use App\Models\OrderLine;
use Livewire\Component;

class HomePage extends Component
{
    public function render()
    {
        $outstandingCount = OrderLine::outstanding()->count();
        $availableTagCount = CylinderTag::available()->count();
        $ordersThisMonth = Order::whereMonth('order_date', now()->month)
            ->whereYear('order_date', now()->year)
            ->count();

        $cylindersByType = OrderLine::outstanding()
            ->join('products', 'order_lines.product_id', '=', 'products.id')
            ->selectRaw('products.name, count(*) as total')
            ->groupBy('products.name')
            ->orderByDesc('total')
            ->get();

        $recentOrders = Order::with(['customer', 'budget'])
            ->withCount('lines')
            ->orderByDesc('order_date')
            ->limit(10)
            ->get();

        return view('livewire.home-page', compact(
            'outstandingCount',
            'availableTagCount',
            'ordersThisMonth',
            'cylindersByType',
            'recentOrders',
        ));
    }
}
