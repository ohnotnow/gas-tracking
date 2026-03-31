<?php

namespace App\Livewire\Purchases;

use App\Models\Purchase;
use Livewire\Component;

class Show extends Component
{
    public Purchase $purchase;

    public function mount(Purchase $purchase): void
    {
        $this->purchase = $purchase->load('lines.product');
    }

    public function render()
    {
        return view('livewire.purchases.show');
    }
}
