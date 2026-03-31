<div>
    <flux:heading size="xl" class="mb-6">New Order</flux:heading>

    <div class="max-w-4xl space-y-8">
        <div class="grid grid-cols-2 gap-4">
            <flux:select wire:model="customer_id" label="Customer" placeholder="Select customer...">
                @foreach ($customers as $customer)
                    <flux:select.option :value="$customer->id">{{ $customer->surname }}, {{ $customer->initial }} — {{ $customer->location }}</flux:select.option>
                @endforeach
            </flux:select>
            <flux:select wire:model="budget_id" label="Budget Centre" placeholder="Select budget...">
                @foreach ($budgets as $budget)
                    <flux:select.option :value="$budget->id">{{ $budget->budget_centre }} — {{ $budget->budget_holder }}</flux:select.option>
                @endforeach
            </flux:select>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <flux:input wire:model="order_date" label="Order Date" type="date" />
            <flux:select wire:model="source" label="Source" placeholder="Select source...">
                @foreach ($sources as $src)
                    <flux:select.option :value="$src->value">{{ $src->label() }}</flux:select.option>
                @endforeach
            </flux:select>
        </div>

        <flux:separator />

        <div>
            <flux:heading size="lg" class="mb-4">Line Items</flux:heading>

            @foreach ($lines as $index => $line)
                <div class="grid grid-cols-12 gap-3 mb-3 items-end" wire:key="line-{{ $index }}">
                    <div class="col-span-4">
                        <flux:select wire:model.live="lines.{{ $index }}.product_id" label="{{ $index === 0 ? 'Product' : '' }}" placeholder="Select product...">
                            @foreach ($products as $product)
                                <flux:select.option :value="$product->id">{{ $product->name }}</flux:select.option>
                            @endforeach
                        </flux:select>
                    </div>
                    <div class="col-span-1">
                        <flux:input wire:model="lines.{{ $index }}.quantity" label="{{ $index === 0 ? 'Qty' : '' }}" type="number" min="1" />
                    </div>
                    <div class="col-span-2">
                        <flux:input wire:model="lines.{{ $index }}.unit_price" label="{{ $index === 0 ? 'Price (£)' : '' }}" type="number" step="0.01" />
                    </div>
                    <div class="col-span-3">
                        @if (isset($cylinderLines[$index]) && $cylinderLines[$index])
                            <flux:select wire:model="lines.{{ $index }}.cylinder_tag_id" label="{{ $index === 0 ? 'Tag' : '' }}" placeholder="Select tag...">
                                @foreach ($availableTags as $tag)
                                    <flux:select.option :value="$tag->id">#{{ $tag->tag_number }}</flux:select.option>
                                @endforeach
                            </flux:select>
                        @endif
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
            <flux:button variant="primary" wire:click="save">Create Order</flux:button>
            <flux:button :href="route('orders.index')" wire:navigate>Cancel</flux:button>
        </div>
    </div>
</div>
