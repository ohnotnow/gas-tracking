<?php

namespace App\Livewire\Reports;

use App\Enums\OrderSource;
use App\Models\Category;
use App\Models\OrderLine;
use Livewire\Attributes\Url;
use Livewire\Component;

class RechargeDetail extends Component
{
    #[Url]
    public $from_date = '';

    #[Url]
    public $to_date = '';

    #[Url]
    public $source_filter = '';

    #[Url]
    public $category_filter = '';

    public function mount(): void
    {
        $this->from_date = $this->from_date ?: now()->startOfMonth()->format('Y-m-d');
        $this->to_date = $this->to_date ?: now()->format('Y-m-d');
    }

    public function render()
    {
        $lines = OrderLine::query()
            ->with(['order.customer', 'order.budget', 'product', 'cylinderTag'])
            ->whereHas('order', function ($q) {
                $q->whereBetween('order_date', [$this->from_date, $this->to_date]);
                if ($this->source_filter) {
                    $q->where('source', $this->source_filter);
                }
            })
            ->when($this->category_filter, fn ($q) => $q->whereHas('product', fn ($pq) => $pq->where('category_id', $this->category_filter)))
            ->get()
            ->sortBy(fn ($line) => $line->order->order_date);

        $grandTotal = $lines->sum(fn ($line) => $line->unit_price * $line->quantity);

        return view('livewire.reports.recharge-detail', [
            'lines' => $lines,
            'grandTotal' => $grandTotal,
            'sources' => OrderSource::cases(),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }
}
