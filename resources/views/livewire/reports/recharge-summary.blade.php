<div>
    <div class="flex items-center justify-between mb-6">
        <flux:heading size="xl">Recharge Summary</flux:heading>
        <flux:button onclick="window.print()">Print</flux:button>
    </div>

    <div class="flex flex-wrap gap-4 mb-6">
        <flux:input wire:model.live="from_date" label="From" type="date" />
        <flux:input wire:model.live="to_date" label="To" type="date" />
        <flux:select wire:model.live="source_filter" label="Source" placeholder="All sources">
            <flux:select.option value="">All</flux:select.option>
            @foreach ($sources as $source)
                <flux:select.option :value="$source->value">{{ $source->label() }}</flux:select.option>
            @endforeach
        </flux:select>
        <flux:select wire:model.live="category_filter" label="Category" placeholder="All categories">
            <flux:select.option value="">All</flux:select.option>
            @foreach ($categories as $category)
                <flux:select.option :value="$category->id">{{ $category->name }}</flux:select.option>
            @endforeach
        </flux:select>
    </div>

    <flux:table>
        <flux:table.columns>
            <flux:table.column>Budget Centre</flux:table.column>
            <flux:table.column>Dept Code</flux:table.column>
            <flux:table.column>Budget Holder</flux:table.column>
            <flux:table.column>Total Charges</flux:table.column>
        </flux:table.columns>

        <flux:table.rows>
            @forelse ($rows as $row)
                <flux:table.row>
                    <flux:table.cell variant="strong">{{ $row->budget_centre }}</flux:table.cell>
                    <flux:table.cell>{{ $row->dept_code }}</flux:table.cell>
                    <flux:table.cell>{{ $row->budget_holder }}</flux:table.cell>
                    <flux:table.cell>&pound;{{ number_format($row->total_charges, 2) }}</flux:table.cell>
                </flux:table.row>
            @empty
                <flux:table.row>
                    <flux:table.cell colspan="4">
                        <flux:text class="text-center">No charges for this period.</flux:text>
                    </flux:table.cell>
                </flux:table.row>
            @endforelse

            @if ($rows->count() > 0)
                <flux:table.row>
                    <flux:table.cell colspan="3" variant="strong">Grand Total</flux:table.cell>
                    <flux:table.cell variant="strong">&pound;{{ number_format($grandTotal, 2) }}</flux:table.cell>
                </flux:table.row>
            @endif
        </flux:table.rows>
    </flux:table>
</div>
