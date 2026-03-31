<?php

namespace App\Livewire\Reports;

use App\Enums\OrderSource;
use App\Models\OrderLine;
use Livewire\Attributes\Url;
use Livewire\Component;

class CylinderRentalReturned extends Component
{
    #[Url]
    public $from_date = '';

    #[Url]
    public $to_date = '';

    #[Url]
    public $source_filter = '';

    public function mount(): void
    {
        $this->from_date = $this->from_date ?: now()->startOfMonth()->format('Y-m-d');
        $this->to_date = $this->to_date ?: now()->format('Y-m-d');
    }

    public function render()
    {
        $lines = OrderLine::query()
            ->whereNotNull('returned_at')
            ->whereNotNull('cylinder_tag_id')
            ->whereBetween('returned_at', [$this->from_date, $this->to_date.' 23:59:59'])
            ->with(['order.customer', 'order.budget', 'product', 'cylinderTag'])
            ->when($this->source_filter, fn ($q) => $q->whereHas('order', fn ($oq) => $oq->where('source', $this->source_filter)))
            ->get()
            ->sortBy('cylinderTag.tag_number');

        return view('livewire.reports.cylinder-rental-returned', [
            'lines' => $lines,
            'sources' => OrderSource::cases(),
        ]);
    }
}
