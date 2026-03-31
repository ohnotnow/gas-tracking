<div>
    <div class="flex items-center justify-between mb-6">
        <flux:heading size="xl">Outstanding Cylinders Rental</flux:heading>
        <flux:button onclick="window.print()">Print</flux:button>
    </div>

    <div class="flex gap-4 mb-6">
        <flux:select wire:model.live="source_filter" label="Source" placeholder="All sources">
            <flux:select.option value="">All</flux:select.option>
            @foreach ($sources as $source)
                <flux:select.option :value="$source->value">{{ $source->label() }}</flux:select.option>
            @endforeach
        </flux:select>
    </div>

    <flux:table>
        <flux:table.columns>
            <flux:table.column>Tag</flux:table.column>
            <flux:table.column>Gas Type</flux:table.column>
            <flux:table.column>Customer</flux:table.column>
            <flux:table.column>Budget Centre</flux:table.column>
            <flux:table.column>Order Date</flux:table.column>
            <flux:table.column>Days Out</flux:table.column>
            <flux:table.column>Unit Price</flux:table.column>
        </flux:table.columns>

        <flux:table.rows>
            @forelse ($lines as $line)
                <flux:table.row :key="$line->id">
                    <flux:table.cell variant="strong">#{{ $line->cylinderTag->tag_number }}</flux:table.cell>
                    <flux:table.cell>{{ $line->product->name }}</flux:table.cell>
                    <flux:table.cell>{{ $line->order->customer->surname }}, {{ $line->order->customer->initial }}</flux:table.cell>
                    <flux:table.cell>{{ $line->order->budget->budget_centre }}</flux:table.cell>
                    <flux:table.cell>{{ $line->order->order_date->format('d/m/Y') }}</flux:table.cell>
                    <flux:table.cell>{{ $line->order->order_date->diffInDays(now()) }} days</flux:table.cell>
                    <flux:table.cell>&pound;{{ number_format($line->unit_price, 2) }}</flux:table.cell>
                </flux:table.row>
            @empty
                <flux:table.row>
                    <flux:table.cell colspan="7">
                        <flux:text class="text-center">No outstanding cylinders.</flux:text>
                    </flux:table.cell>
                </flux:table.row>
            @endforelse

            @if ($lines->count() > 0)
                <flux:table.row>
                    <flux:table.cell variant="strong">{{ $lines->count() }} cylinders</flux:table.cell>
                    <flux:table.cell colspan="5"></flux:table.cell>
                    <flux:table.cell variant="strong">&pound;{{ number_format($totalValue, 2) }}</flux:table.cell>
                </flux:table.row>
            @endif
        </flux:table.rows>
    </flux:table>
</div>
