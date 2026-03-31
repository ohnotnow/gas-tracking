<?php

namespace App\Livewire\Orders;

use App\Enums\OrderSource;
use App\Models\Order;
use Livewire\Attributes\Url;
use Livewire\Component;

class Index extends Component
{
    #[Url]
    public $search = '';

    #[Url]
    public $sourceFilter = '';

    public function render()
    {
        $orders = Order::query()
            ->with(['customer', 'budget'])
            ->withCount('lines')
            ->when($this->search, fn ($query) => $query->where(function ($q) {
                $q->whereHas('customer', fn ($cq) => $cq->where('surname', 'like', '%'.$this->search.'%'))
                    ->orWhereHas('budget', fn ($bq) => $bq->where('budget_centre', 'like', '%'.$this->search.'%'));
            }))
            ->when($this->sourceFilter, fn ($query) => $query->where('source', $this->sourceFilter))
            ->orderByDesc('order_date')
            ->get();

        return view('livewire.orders.index', [
            'orders' => $orders,
            'sources' => OrderSource::cases(),
        ]);
    }
}
