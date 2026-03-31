<?php

namespace App\Livewire\Purchases;

use App\Models\Purchase;
use Livewire\Attributes\Url;
use Livewire\Component;

class Index extends Component
{
    #[Url]
    public $search = '';

    public function render()
    {
        $purchases = Purchase::query()
            ->withCount('lines')
            ->when($this->search, fn ($query) => $query->where('purchase_order_number', 'like', '%'.$this->search.'%'))
            ->orderByDesc('received_at')
            ->get();

        return view('livewire.purchases.index', compact('purchases'));
    }
}
