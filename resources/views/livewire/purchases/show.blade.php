<div>
    <div class="flex items-center justify-between mb-6">
        <flux:heading size="xl">Purchase {{ $purchase->purchase_order_number }}</flux:heading>
        <flux:button :href="route('purchases.index')" wire:navigate>Back to Purchases</flux:button>
    </div>

    <div class="grid grid-cols-2 gap-6 mb-8 max-w-md">
        <div>
            <flux:text class="font-medium">PO Number</flux:text>
            <flux:text>{{ $purchase->purchase_order_number }}</flux:text>
        </div>
        <div>
            <flux:text class="font-medium">Received</flux:text>
            <flux:text>{{ $purchase->received_at->format('d/m/Y') }}</flux:text>
        </div>
    </div>

    <flux:heading size="lg" class="mb-4">Items Received</flux:heading>

    <flux:table>
        <flux:table.columns>
            <flux:table.column>Product</flux:table.column>
            <flux:table.column>Units Received</flux:table.column>
        </flux:table.columns>

        <flux:table.rows>
            @foreach ($purchase->lines as $line)
                <flux:table.row :key="$line->id">
                    <flux:table.cell>{{ $line->product->name }}</flux:table.cell>
                    <flux:table.cell>{{ $line->units_received }}</flux:table.cell>
                </flux:table.row>
            @endforeach
        </flux:table.rows>
    </flux:table>
</div>
