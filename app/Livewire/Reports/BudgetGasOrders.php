<?php

namespace App\Livewire\Reports;

use App\Models\Budget;
use App\Models\Category;
use App\Models\OrderLine;
use Livewire\Attributes\Url;
use Livewire\Component;

class BudgetGasOrders extends Component
{
    #[Url]
    public $budget_id = '';

    #[Url]
    public $from_date = '';

    #[Url]
    public $to_date = '';

    public function mount(): void
    {
        $this->from_date = $this->from_date ?: now()->startOfMonth()->format('Y-m-d');
        $this->to_date = $this->to_date ?: now()->format('Y-m-d');
    }

    public function render()
    {
        $budget = $this->budget_id ? Budget::find($this->budget_id) : null;
        $gasCategoryId = Category::where('name', 'Gas Cylinders')->value('id');

        $lines = collect();
        if ($budget) {
            $lines = OrderLine::query()
                ->with(['order.customer', 'product', 'cylinderTag'])
                ->whereHas('product', fn ($q) => $q->where('category_id', $gasCategoryId))
                ->whereHas('order', fn ($q) => $q->where('budget_id', $budget->id)
                    ->whereBetween('order_date', [$this->from_date, $this->to_date]))
                ->get()
                ->sortBy(fn ($line) => $line->order->order_date);
        }

        $grandTotal = $lines->sum(fn ($line) => $line->unit_price * $line->quantity);

        return view('livewire.reports.budget-gas-orders', [
            'budget' => $budget,
            'lines' => $lines,
            'grandTotal' => $grandTotal,
            'budgets' => Budget::orderBy('budget_centre')->get(),
        ]);
    }
}
