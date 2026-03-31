<div>
    <flux:heading size="xl" class="mb-6">Dashboard</flux:heading>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <flux:link :href="route('returns.index')" wire:navigate class="block">
            <div class="rounded-lg border border-zinc-200 dark:border-zinc-700 p-6">
                <flux:text class="text-sm">Cylinders Outstanding</flux:text>
                <flux:heading size="xl">{{ $outstandingCount }}</flux:heading>
            </div>
        </flux:link>
        <flux:link :href="route('tags.index')" wire:navigate class="block">
            <div class="rounded-lg border border-zinc-200 dark:border-zinc-700 p-6">
                <flux:text class="text-sm">Available Tags</flux:text>
                <flux:heading size="xl">{{ $availableTagCount }}</flux:heading>
            </div>
        </flux:link>
        <flux:link :href="route('orders.index')" wire:navigate class="block">
            <div class="rounded-lg border border-zinc-200 dark:border-zinc-700 p-6">
                <flux:text class="text-sm">Orders This Month</flux:text>
                <flux:heading size="xl">{{ $ordersThisMonth }}</flux:heading>
            </div>
        </flux:link>
    </div>

    @can('create', App\Models\Order::class)
        <div class="flex gap-3 mb-8">
            <flux:button variant="primary" :href="route('orders.create')" wire:navigate>New Order</flux:button>
            <flux:button :href="route('returns.index')" wire:navigate>Process Returns</flux:button>
            <flux:button :href="route('tags.index')" wire:navigate>Manage Tags</flux:button>
        </div>
    @endcan

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <div>
            <flux:heading size="lg" class="mb-4">Cylinders by Gas Type</flux:heading>
            <flux:table>
                <flux:table.columns>
                    <flux:table.column>Gas Type</flux:table.column>
                    <flux:table.column>Count</flux:table.column>
                </flux:table.columns>
                <flux:table.rows>
                    @forelse ($cylindersByType as $row)
                        <flux:table.row>
                            <flux:table.cell>{{ $row->name }}</flux:table.cell>
                            <flux:table.cell variant="strong">{{ $row->total }}</flux:table.cell>
                        </flux:table.row>
                    @empty
                        <flux:table.row>
                            <flux:table.cell colspan="2">
                                <flux:text class="text-center">No outstanding cylinders.</flux:text>
                            </flux:table.cell>
                        </flux:table.row>
                    @endforelse
                </flux:table.rows>
            </flux:table>
        </div>

        <div>
            <flux:heading size="lg" class="mb-4">Recent Orders</flux:heading>
            <flux:table>
                <flux:table.columns>
                    <flux:table.column>Date</flux:table.column>
                    <flux:table.column>Customer</flux:table.column>
                    <flux:table.column>Budget</flux:table.column>
                    <flux:table.column>Lines</flux:table.column>
                </flux:table.columns>
                <flux:table.rows>
                    @forelse ($recentOrders as $order)
                        <flux:table.row>
                            <flux:table.cell>
                                <flux:link :href="route('orders.show', $order)" wire:navigate>{{ $order->order_date->format('d/m/Y') }}</flux:link>
                            </flux:table.cell>
                            <flux:table.cell>{{ $order->customer->surname }}</flux:table.cell>
                            <flux:table.cell>{{ $order->budget->budget_centre }}</flux:table.cell>
                            <flux:table.cell>{{ $order->lines_count }}</flux:table.cell>
                        </flux:table.row>
                    @empty
                        <flux:table.row>
                            <flux:table.cell colspan="4">
                                <flux:text class="text-center">No orders yet.</flux:text>
                            </flux:table.cell>
                        </flux:table.row>
                    @endforelse
                </flux:table.rows>
            </flux:table>
        </div>
    </div>
</div>
