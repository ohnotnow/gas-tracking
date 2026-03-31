<div>
    <div class="flex items-center justify-between mb-6">
        <flux:heading size="xl">Order #{{ $order->id }}</flux:heading>
        <flux:button :href="route('orders.index')" wire:navigate>Back to Orders</flux:button>
    </div>

    <div class="grid grid-cols-2 gap-6 mb-8 max-w-2xl">
        <div>
            <flux:text class="font-medium">Customer</flux:text>
            <flux:text>{{ $order->customer->surname }}, {{ $order->customer->initial }}</flux:text>
        </div>
        <div>
            <flux:text class="font-medium">Budget Centre</flux:text>
            <flux:text>{{ $order->budget->budget_centre }} — {{ $order->budget->budget_holder }}</flux:text>
        </div>
        <div>
            <flux:text class="font-medium">Order Date</flux:text>
            <flux:text>{{ $order->order_date->format('d/m/Y') }}</flux:text>
        </div>
        <div>
            <flux:text class="font-medium">Source</flux:text>
            <flux:badge size="sm" :color="$order->source->colour()">{{ $order->source->label() }}</flux:badge>
        </div>
    </div>

    <flux:heading size="lg" class="mb-4">Line Items</flux:heading>

    <flux:table>
        <flux:table.columns>
            <flux:table.column>Product</flux:table.column>
            <flux:table.column>Qty</flux:table.column>
            <flux:table.column>Unit Price</flux:table.column>
            <flux:table.column>Total</flux:table.column>
            <flux:table.column>Tag</flux:table.column>
            <flux:table.column>Status</flux:table.column>
        </flux:table.columns>

        <flux:table.rows>
            @foreach ($order->lines as $line)
                <flux:table.row :key="$line->id">
                    <flux:table.cell>{{ $line->product->name }}</flux:table.cell>
                    <flux:table.cell>{{ $line->quantity }}</flux:table.cell>
                    <flux:table.cell>&pound;{{ number_format($line->unit_price, 2) }}</flux:table.cell>
                    <flux:table.cell variant="strong">&pound;{{ number_format($line->unit_price * $line->quantity, 2) }}</flux:table.cell>
                    <flux:table.cell>
                        @if ($line->cylinderTag)
                            #{{ $line->cylinderTag->tag_number }}
                        @else
                            —
                        @endif
                    </flux:table.cell>
                    <flux:table.cell>
                        @if ($line->cylinderTag)
                            @if ($line->returned_at)
                                <flux:badge size="sm" color="green">Returned {{ $line->returned_at->format('d/m/Y') }}</flux:badge>
                            @else
                                <flux:badge size="sm" color="sky">Outstanding</flux:badge>
                            @endif
                        @endif
                    </flux:table.cell>
                </flux:table.row>
            @endforeach
        </flux:table.rows>
    </flux:table>
</div>
