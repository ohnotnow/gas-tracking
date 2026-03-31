<div>
    <div class="flex items-center justify-between mb-6">
        <flux:heading size="xl">Suppliers</flux:heading>

        @can('create', App\Models\Supplier::class)
            <flux:button variant="primary" wire:click="openCreateModal">New Supplier</flux:button>
        @endcan
    </div>

    <div class="mb-4">
        <flux:input wire:model.live.debounce="search" placeholder="Search suppliers..." icon="magnifying-glass" />
    </div>

    <flux:table>
        <flux:table.columns>
            <flux:table.column>Name</flux:table.column>
            <flux:table.column>Products</flux:table.column>
            @can('create', App\Models\Supplier::class)
                <flux:table.column></flux:table.column>
            @endcan
        </flux:table.columns>

        <flux:table.rows>
            @forelse ($suppliers as $supplier)
                <flux:table.row :key="$supplier->id">
                    <flux:table.cell>{{ $supplier->name }}</flux:table.cell>
                    <flux:table.cell>{{ $supplier->products_count }}</flux:table.cell>
                    @can('update', $supplier)
                        <flux:table.cell>
                            <div class="flex justify-end gap-2">
                                <flux:button size="sm" variant="ghost" icon="pencil" wire:click="edit({{ $supplier->id }})" />
                                <flux:button size="sm" variant="ghost" icon="trash" wire:click="delete({{ $supplier->id }})" wire:confirm="Are you sure you want to delete this supplier?" />
                            </div>
                        </flux:table.cell>
                    @endcan
                </flux:table.row>
            @empty
                <flux:table.row>
                    <flux:table.cell colspan="3">
                        <flux:text class="text-center">No suppliers found.</flux:text>
                    </flux:table.cell>
                </flux:table.row>
            @endforelse
        </flux:table.rows>
    </flux:table>

    <flux:modal name="supplier-form" class="md:w-96">
        <div class="space-y-6">
            <div>
                <flux:heading size="lg">{{ $editingId ? 'Edit' : 'New' }} Supplier</flux:heading>
            </div>

            <flux:input wire:model="name" label="Name" placeholder="Supplier name" />

            <div class="flex">
                <flux:spacer />
                <flux:button variant="primary" wire:click="save">{{ $editingId ? 'Update' : 'Create' }}</flux:button>
            </div>
        </div>
    </flux:modal>
</div>
