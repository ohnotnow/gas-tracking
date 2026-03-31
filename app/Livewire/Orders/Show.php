<?php

namespace App\Livewire\Orders;

use App\Models\Order;
use Livewire\Component;

class Show extends Component
{
    public Order $order;

    public function mount(Order $order): void
    {
        $this->order = $order->load(['customer', 'budget', 'lines.product', 'lines.cylinderTag']);
    }

    public function render()
    {
        return view('livewire.orders.show');
    }
}
