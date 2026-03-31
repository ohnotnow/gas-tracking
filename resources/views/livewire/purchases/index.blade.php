<div>
    <div class="flex items-center justify-between mb-6">
        <flux:heading size="xl">Purchases</flux:heading>

        @can('create', App\Models\Purchase::class)
            <flux:button variant="primary" :href="route('purchases.create')" wire:navigate>New Purchase</flux:button>
        @endcan
    </div>

    <div class="mb-4">
        <flux:input wire:model.live.debounce="search" placeholder="Search by PO number..." icon="magnifying-glass" />
    </div>

    <flux:table>
        <flux:table.columns>
            <flux:table.column>PO Number</flux:table.column>
            <flux:table.column>Received</flux:table.column>
            <flux:table.column>Items</flux:table.column>
            <flux:table.column></flux:table.column>
        </flux:table.columns>

        <flux:table.rows>
            @forelse ($purchases as $purchase)
                <flux:table.row :key="$purchase->id">
                    <flux:table.cell variant="strong">{{ $purchase->purchase_order_number }}</flux:table.cell>
                    <flux:table.cell>{{ $purchase->received_at->format('d/m/Y') }}</flux:table.cell>
                    <flux:table.cell>{{ $purchase->lines_count }}</flux:table.cell>
                    <flux:table.cell>
                        <flux:button size="sm" variant="ghost" icon="eye" :href="route('purchases.show', $purchase)" wire:navigate />
                    </flux:table.cell>
                </flux:table.row>
            @empty
                <flux:table.row>
                    <flux:table.cell colspan="4">
                        <flux:text class="text-center">No purchases recorded.</flux:text>
                    </flux:table.cell>
                </flux:table.row>
            @endforelse
        </flux:table.rows>
    </flux:table>
</div>
