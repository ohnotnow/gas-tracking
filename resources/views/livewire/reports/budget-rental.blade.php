<div>
    <div class="flex items-center justify-between mb-6">
        <flux:heading size="xl">Cylinder Rental by Budget Centre</flux:heading>
        <flux:button onclick="window.print()">Print</flux:button>
    </div>

    <div class="flex gap-4 mb-6">
        <flux:select wire:model.live="budget_id" label="Budget Centre" placeholder="Select budget...">
            @foreach ($budgets as $b)
                <flux:select.option :value="$b->id">{{ $b->budget_centre }} — {{ $b->budget_holder }}</flux:select.option>
            @endforeach
        </flux:select>
    </div>

    @if ($budget)
        <div class="mb-4">
            <flux:text><span class="font-medium">{{ $budget->budget_centre }}</span> — {{ $budget->dept_code }} — {{ $budget->budget_holder }}</flux:text>
        </div>

        <flux:heading size="lg" class="mb-3">Outstanding ({{ $outstanding->count() }})</flux:heading>
        <flux:table>
            <flux:table.columns>
                <flux:table.column>Tag</flux:table.column>
                <flux:table.column>Gas Type</flux:table.column>
                <flux:table.column>Order Date</flux:table.column>
                <flux:table.column>Days Out</flux:table.column>
            </flux:table.columns>
            <flux:table.rows>
                @forelse ($outstanding as $line)
                    <flux:table.row :key="$line->id">
                        <flux:table.cell variant="strong">#{{ $line->cylinderTag->tag_number }}</flux:table.cell>
                        <flux:table.cell>{{ $line->product->name }}</flux:table.cell>
                        <flux:table.cell>{{ $line->order->order_date->format('d/m/Y') }}</flux:table.cell>
                        <flux:table.cell>{{ $line->order->order_date->diffInDays(now()) }} days</flux:table.cell>
                    </flux:table.row>
                @empty
                    <flux:table.row>
                        <flux:table.cell colspan="4">
                            <flux:text class="text-center">No outstanding cylinders.</flux:text>
                        </flux:table.cell>
                    </flux:table.row>
                @endforelse
            </flux:table.rows>
        </flux:table>

        <flux:heading size="lg" class="mt-8 mb-3">Returned ({{ $returned->count() }})</flux:heading>
        <flux:table>
            <flux:table.columns>
                <flux:table.column>Tag</flux:table.column>
                <flux:table.column>Gas Type</flux:table.column>
                <flux:table.column>Order Date</flux:table.column>
                <flux:table.column>Returned</flux:table.column>
                <flux:table.column>Days Out</flux:table.column>
            </flux:table.columns>
            <flux:table.rows>
                @forelse ($returned as $line)
                    <flux:table.row :key="$line->id">
                        <flux:table.cell variant="strong">#{{ $line->cylinderTag->tag_number }}</flux:table.cell>
                        <flux:table.cell>{{ $line->product->name }}</flux:table.cell>
                        <flux:table.cell>{{ $line->order->order_date->format('d/m/Y') }}</flux:table.cell>
                        <flux:table.cell>{{ $line->returned_at->format('d/m/Y') }}</flux:table.cell>
                        <flux:table.cell>{{ $line->order->order_date->diffInDays($line->returned_at) }} days</flux:table.cell>
                    </flux:table.row>
                @empty
                    <flux:table.row>
                        <flux:table.cell colspan="5">
                            <flux:text class="text-center">No returned cylinders.</flux:text>
                        </flux:table.cell>
                    </flux:table.row>
                @endforelse
            </flux:table.rows>
        </flux:table>
    @else
        <flux:text>Select a budget centre to view cylinder rental.</flux:text>
    @endif
</div>
