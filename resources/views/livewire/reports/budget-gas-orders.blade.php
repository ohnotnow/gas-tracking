<div>
    <div class="flex items-center justify-between mb-6">
        <flux:heading size="xl">Gas Orders by Budget Centre</flux:heading>
        <flux:button onclick="window.print()">Print</flux:button>
    </div>

    <div class="flex flex-wrap gap-4 mb-6">
        <flux:select wire:model.live="budget_id" label="Budget Centre" placeholder="Select budget...">
            @foreach ($budgets as $b)
                <flux:select.option :value="$b->id">{{ $b->budget_centre }} — {{ $b->budget_holder }}</flux:select.option>
            @endforeach
        </flux:select>
        <flux:input wire:model.live="from_date" label="From" type="date" />
        <flux:input wire:model.live="to_date" label="To" type="date" />
    </div>

    @if ($budget)
        <div class="mb-4">
            <flux:text><span class="font-medium">{{ $budget->budget_centre }}</span> — {{ $budget->dept_code }} — {{ $budget->budget_holder }}</flux:text>
        </div>

        <flux:table>
            <flux:table.columns>
                <flux:table.column>Date</flux:table.column>
                <flux:table.column>Customer</flux:table.column>
                <flux:table.column>Product</flux:table.column>
                <flux:table.column>Tag</flux:table.column>
                <flux:table.column>Qty</flux:table.column>
                <flux:table.column>Unit Price</flux:table.column>
                <flux:table.column>Line Total</flux:table.column>
            </flux:table.columns>

            <flux:table.rows>
                @forelse ($lines as $line)
                    <flux:table.row :key="$line->id">
                        <flux:table.cell>{{ $line->order->order_date->format('d/m/Y') }}</flux:table.cell>
                        <flux:table.cell>{{ $line->order->customer->surname }}, {{ $line->order->customer->initial }}</flux:table.cell>
                        <flux:table.cell>{{ $line->product->name }}</flux:table.cell>
                        <flux:table.cell>{{ $line->cylinderTag ? '#' . $line->cylinderTag->tag_number : '' }}</flux:table.cell>
                        <flux:table.cell>{{ $line->quantity }}</flux:table.cell>
                        <flux:table.cell>&pound;{{ number_format($line->unit_price, 2) }}</flux:table.cell>
                        <flux:table.cell variant="strong">&pound;{{ number_format($line->unit_price * $line->quantity, 2) }}</flux:table.cell>
                    </flux:table.row>
                @empty
                    <flux:table.row>
                        <flux:table.cell colspan="7">
                            <flux:text class="text-center">No gas orders for this period.</flux:text>
                        </flux:table.cell>
                    </flux:table.row>
                @endforelse

                @if ($lines->count() > 0)
                    <flux:table.row>
                        <flux:table.cell colspan="6" variant="strong">Grand Total</flux:table.cell>
                        <flux:table.cell variant="strong">&pound;{{ number_format($grandTotal, 2) }}</flux:table.cell>
                    </flux:table.row>
                @endif
            </flux:table.rows>
        </flux:table>
    @else
        <flux:text>Select a budget centre to view gas orders.</flux:text>
    @endif
</div>
