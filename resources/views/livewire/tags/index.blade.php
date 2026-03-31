<div>
    <div class="flex items-center justify-between mb-6">
        <flux:heading size="xl">Cylinder Tags</flux:heading>

        @can('create', App\Models\CylinderTag::class)
            <flux:modal.trigger name="bulk-create">
                <flux:button variant="primary">Add Tags</flux:button>
            </flux:modal.trigger>
        @endcan
    </div>

    <div class="flex gap-4 mb-4">
        <div class="flex-1">
            <flux:input wire:model.live.debounce="search" placeholder="Search by tag number..." icon="magnifying-glass" />
        </div>
        <flux:select wire:model.live="statusFilter" placeholder="All statuses">
            <flux:select.option value="">All</flux:select.option>
            @foreach ($statuses as $status)
                <flux:select.option :value="$status->value">{{ $status->label() }}</flux:select.option>
            @endforeach
        </flux:select>
    </div>

    <flux:table>
        <flux:table.columns>
            <flux:table.column>Tag Number</flux:table.column>
            <flux:table.column>Status</flux:table.column>
            @can('create', App\Models\CylinderTag::class)
                <flux:table.column></flux:table.column>
            @endcan
        </flux:table.columns>

        <flux:table.rows>
            @forelse ($tags as $tag)
                <flux:table.row :key="$tag->id">
                    <flux:table.cell variant="strong">{{ $tag->tag_number }}</flux:table.cell>
                    <flux:table.cell>
                        <flux:badge size="sm" :color="$tag->status->colour()">{{ $tag->status->label() }}</flux:badge>
                    </flux:table.cell>
                    @can('update', $tag)
                        <flux:table.cell>
                            <div class="flex justify-end gap-2">
                                @if ($tag->status === App\Enums\TagStatus::Available)
                                    <flux:button size="sm" variant="ghost" wire:click="retire({{ $tag->id }})" wire:confirm="Retire this tag?">Retire</flux:button>
                                @elseif ($tag->status === App\Enums\TagStatus::Retired)
                                    <flux:button size="sm" variant="ghost" wire:click="reactivate({{ $tag->id }})">Reactivate</flux:button>
                                @endif
                            </div>
                        </flux:table.cell>
                    @endcan
                </flux:table.row>
            @empty
                <flux:table.row>
                    <flux:table.cell colspan="3">
                        <flux:text class="text-center">No tags found.</flux:text>
                    </flux:table.cell>
                </flux:table.row>
            @endforelse
        </flux:table.rows>
    </flux:table>

    <flux:modal name="bulk-create" class="md:w-96">
        <div class="space-y-6">
            <div>
                <flux:heading size="lg">Add Tags</flux:heading>
                <flux:text class="mt-2">Create a range of new tag numbers.</flux:text>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <flux:input wire:model="bulkFrom" label="From" type="number" />
                <flux:input wire:model="bulkTo" label="To" type="number" />
            </div>

            <div class="flex">
                <flux:spacer />
                <flux:button variant="primary" wire:click="bulkCreate">Create Tags</flux:button>
            </div>
        </div>
    </flux:modal>
</div>
