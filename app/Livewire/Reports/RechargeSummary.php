<?php

namespace App\Livewire\Reports;

use App\Enums\OrderSource;
use App\Models\Category;
use App\Models\OrderLine;
use Livewire\Attributes\Url;
use Livewire\Component;

class RechargeSummary extends Component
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
        $rows = OrderLine::query()
            ->join('orders', 'order_lines.order_id', '=', 'orders.id')
            ->join('budgets', 'orders.budget_id', '=', 'budgets.id')
            ->join('products', 'order_lines.product_id', '=', 'products.id')
            ->whereBetween('orders.order_date', [$this->from_date, $this->to_date])
            ->when($this->source_filter, fn ($q) => $q->where('orders.source', $this->source_filter))
            ->when($this->category_filter, fn ($q) => $q->where('products.category_id', $this->category_filter))
            ->selectRaw('budgets.id as budget_id, budgets.budget_centre, budgets.dept_code, budgets.budget_holder, sum(order_lines.unit_price * order_lines.quantity) as total_charges')
            ->groupBy('budgets.id', 'budgets.budget_centre', 'budgets.dept_code', 'budgets.budget_holder')
            ->orderBy('budgets.budget_centre')
            ->get();

        $grandTotal = $rows->sum('total_charges');

        return view('livewire.reports.recharge-summary', [
            'rows' => $rows,
            'grandTotal' => $grandTotal,
            'sources' => OrderSource::cases(),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }
}
