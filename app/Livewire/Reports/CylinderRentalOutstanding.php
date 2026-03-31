<?php

namespace App\Livewire\Reports;

use App\Enums\OrderSource;
use App\Models\OrderLine;
use Livewire\Attributes\Url;
use Livewire\Component;

class CylinderRentalOutstanding extends Component
{
    #[Url]
    public $source_filter = '';

    public function render()
    {
        $lines = OrderLine::outstanding()
            ->with(['order.customer', 'order.budget', 'product', 'cylinderTag'])
            ->when($this->source_filter, fn ($q) => $q->whereHas('order', fn ($oq) => $oq->where('source', $this->source_filter)))
            ->get()
            ->sortBy('cylinderTag.tag_number');

        return view('livewire.reports.cylinder-rental-outstanding', [
            'lines' => $lines,
            'totalValue' => $lines->sum('unit_price'),
            'sources' => OrderSource::cases(),
        ]);
    }
}
