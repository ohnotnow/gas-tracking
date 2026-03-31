<?php

namespace App\Livewire\Tags;

use App\Enums\TagStatus;
use App\Models\CylinderTag;
use Livewire\Attributes\Url;
use Livewire\Component;

class Index extends Component
{
    #[Url]
    public $search = '';

    #[Url]
    public $statusFilter = '';

    public $bulkFrom = '';

    public $bulkTo = '';

    public function render()
    {
        $tags = CylinderTag::query()
            ->when($this->search, fn ($query) => $query->where('tag_number', 'like', '%'.$this->search.'%'))
            ->when($this->statusFilter, fn ($query) => $query->where('status', $this->statusFilter))
            ->orderBy('tag_number')
            ->get();

        return view('livewire.tags.index', [
            'tags' => $tags,
            'statuses' => TagStatus::cases(),
        ]);
    }

    public function bulkCreate(): void
    {
        $this->authorize('create', CylinderTag::class);

        $this->validate([
            'bulkFrom' => 'required|integer|min:1',
            'bulkTo' => 'required|integer|min:1|gte:bulkFrom',
        ]);

        for ($i = (int) $this->bulkFrom; $i <= (int) $this->bulkTo; $i++) {
            CylinderTag::firstOrCreate(
                ['tag_number' => $i],
                ['status' => TagStatus::Available],
            );
        }

        $this->reset('bulkFrom', 'bulkTo');
        $this->modal('bulk-create')->close();
    }

    public function retire(CylinderTag $tag): void
    {
        $this->authorize('update', $tag);

        if ($tag->status === TagStatus::InUse) {
            return;
        }

        $tag->update(['status' => TagStatus::Retired]);
    }

    public function reactivate(CylinderTag $tag): void
    {
        $this->authorize('update', $tag);

        $tag->update(['status' => TagStatus::Available]);
    }
}
