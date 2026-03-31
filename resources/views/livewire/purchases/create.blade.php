<div>
    <flux:heading size="xl" class="mb-6">New Purchase</flux:heading>

    <div class="max-w-3xl space-y-8">
        <div class="grid grid-cols-2 gap-4">
            <flux:input wire:model="purchase_order_number" label="PO Number" />
            <flux:input wire:model="received_at" label="Received Date" type="date" />
        </div>

        <flux:separator />

        <div>
            <flux:heading size="lg" class="mb-4">Line Items</flux:heading>

            @foreach ($lines as $index => $line)
                <div class="grid grid-cols-12 gap-3 mb-3 items-end" wire:key="purchase-line-{{ $index }}">
                    <div class="col-span-7">
                        <flux:select wire:model="lines.{{ $index }}.product_id" label="{{ $index === 0 ? 'Product' : '' }}" placeholder="Select product...">
                            @foreach ($products as $product)
                                <flux:select.option :value="$product->id">{{ $product->name }}</flux:select.option>
                            @endforeach
                        </flux:select>
                    </div>
                    <div class="col-span-3">
                        <flux:input wire:model="lines.{{ $index }}.units_received" label="{{ $index === 0 ? 'Units' : '' }}" type="number" min="1" />
                    </div>
                    <div class="col-span-2">
                        @if (count($lines) > 1)
                            <flux:button size="sm" variant="ghost" icon="trash" wire:click="removeLine({{ $index }})" />
                        @endif
                    </div>
                </div>
            @endforeach

            <flux:button size="sm" variant="ghost" icon="plus" wire:click="addLine">Add Line</flux:button>
        </div>

        <flux:separator />

        <div class="flex gap-2">
            <flux:button variant="primary" wire:click="save">Record Purchase</flux:button>
            <flux:button :href="route('purchases.index')" wire:navigate>Cancel</flux:button>
        </div>
    </div>
</div>
