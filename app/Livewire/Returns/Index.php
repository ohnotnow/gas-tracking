<?php

namespace App\Livewire\Returns;

use App\Models\OrderLine;
use App\Models\Product;
use Livewire\Attributes\Url;
use Livewire\Component;

class Index extends Component
{
    #[Url]
    public $search = '';

    #[Url]
    public $productFilter = '';

    public array $selected = [];

    public function render()
    {
        $outstanding = OrderLine::outstanding()
            ->with(['order.customer', 'product', 'cylinderTag'])
            ->when($this->search, fn ($query) => $query->where(function ($q) {
                $q->whereHas('cylinderTag', fn ($tq) => $tq->where('tag_number', 'like', '%'.$this->search.'%'))
                    ->orWhereHas('order.customer', fn ($cq) => $cq->where('surname', 'like', '%'.$this->search.'%'));
            }))
            ->when($this->productFilter, fn ($query) => $query->where('product_id', $this->productFilter))
            ->orderBy(
                \App\Models\Order::select('order_date')
                    ->whereColumn('orders.id', 'order_lines.order_id')
                    ->limit(1)
            )
            ->get();

        return view('livewire.returns.index', [
            'outstanding' => $outstanding,
            'products' => Product::whereHas('orderLines', fn ($q) => $q->outstanding())->orderBy('name')->get(),
        ]);
    }

    public function returnLine(OrderLine $line): void
    {
        $this->authorize('update', $line->order);

        $line->markAsReturned();
    }

    public function returnSelected(): void
    {
        $lines = OrderLine::whereIn('id', $this->selected)->get();

        foreach ($lines as $line) {
            $this->authorize('update', $line->order);
            $line->markAsReturned();
        }

        $this->selected = [];
    }

    public function disposeLine(OrderLine $line): void
    {
        $this->authorize('update', $line->order);

        $line->markAsDisposed();
    }
}
