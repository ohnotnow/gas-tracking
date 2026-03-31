<?php

namespace App\Livewire\Reports;

use App\Models\Budget;
use App\Models\OrderLine;
use Livewire\Attributes\Url;
use Livewire\Component;

class BudgetRental extends Component
{
    #[Url]
    public $budget_id = '';

    public function render()
    {
        $budget = $this->budget_id ? Budget::find($this->budget_id) : null;

        $outstanding = collect();
        $returned = collect();

        if ($budget) {
            $outstanding = OrderLine::outstanding()
                ->with(['order.customer', 'product', 'cylinderTag'])
                ->whereHas('order', fn ($q) => $q->where('budget_id', $budget->id))
                ->get()
                ->sortBy('cylinderTag.tag_number');

            $returned = OrderLine::query()
                ->whereNotNull('returned_at')
                ->whereNotNull('cylinder_tag_id')
                ->with(['order.customer', 'product', 'cylinderTag'])
                ->whereHas('order', fn ($q) => $q->where('budget_id', $budget->id))
                ->get()
                ->sortByDesc('returned_at');
        }

        return view('livewire.reports.budget-rental', [
            'budget' => $budget,
            'outstanding' => $outstanding,
            'returned' => $returned,
            'budgets' => Budget::orderBy('budget_centre')->get(),
        ]);
    }
}
