<div>
    <div class="flex items-center justify-between mb-6">
        <flux:heading size="xl">Orders</flux:heading>

        @can('create', App\Models\Order::class)
            <flux:button variant="primary" :href="route('orders.create')" wire:navigate>New Order</flux:button>
        @endcan
    </div>

    <div class="flex gap-4 mb-4">
        <div class="flex-1">
            <flux:input wire:model.live.debounce="search" placeholder="Search by customer or budget centre..." icon="magnifying-glass" />
        </div>
        <flux:select wire:model.live="sourceFilter" placeholder="All sources">
            <flux:select.option value="">All</flux:select.option>
            @foreach ($sources as $source)
                <flux:select.option :value="$source->value">{{ $source->label() }}</flux:select.option>
            @endforeach
        </flux:select>
    </div>

    <flux:table>
        <flux:table.columns>
            <flux:table.column>Date</flux:table.column>
            <flux:table.column>Customer</flux:table.column>
            <flux:table.column>Budget Centre</flux:table.column>
            <flux:table.column>Source</flux:table.column>
            <flux:table.column>Lines</flux:table.column>
            <flux:table.column></flux:table.column>
        </flux:table.columns>

        <flux:table.rows>
            @forelse ($orders as $order)
                <flux:table.row :key="$order->id">
                    <flux:table.cell>{{ $order->order_date->format('d/m/Y') }}</flux:table.cell>
                    <flux:table.cell variant="strong">{{ $order->customer->surname }}, {{ $order->customer->initial }}</flux:table.cell>
                    <flux:table.cell>{{ $order->budget->budget_centre }}</flux:table.cell>
                    <flux:table.cell>
                        <flux:badge size="sm" :color="$order->source->colour()">{{ $order->source->label() }}</flux:badge>
                    </flux:table.cell>
                    <flux:table.cell>{{ $order->lines_count }}</flux:table.cell>
                    <flux:table.cell>
                        <flux:button size="sm" variant="ghost" icon="eye" :href="route('orders.show', $order)" wire:navigate />
                    </flux:table.cell>
                </flux:table.row>
            @empty
                <flux:table.row>
                    <flux:table.cell colspan="6">
                        <flux:text class="text-center">No orders found.</flux:text>
                    </flux:table.cell>
                </flux:table.row>
            @endforelse
        </flux:table.rows>
    </flux:table>
</div>
