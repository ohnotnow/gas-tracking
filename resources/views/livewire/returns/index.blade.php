<div>
    <div class="flex items-center justify-between mb-6">
        <flux:heading size="xl">Cylinder Returns</flux:heading>

        @can('create', App\Models\Order::class)
            @if (count($selected) > 0)
                <flux:button variant="primary" wire:click="returnSelected" wire:confirm="Return {{ count($selected) }} cylinders?">
                    Return Selected ({{ count($selected) }})
                </flux:button>
            @endif
        @endcan
    </div>

    <div class="flex gap-4 mb-4">
        <div class="flex-1">
            <flux:input wire:model.live.debounce="search" placeholder="Search by tag number or customer..." icon="magnifying-glass" />
        </div>
        <flux:select wire:model.live="productFilter" placeholder="All gas types">
            <flux:select.option value="">All</flux:select.option>
            @foreach ($products as $product)
                <flux:select.option :value="$product->id">{{ $product->name }}</flux:select.option>
            @endforeach
        </flux:select>
    </div>

    <flux:table>
        <flux:table.columns>
            @can('create', App\Models\Order::class)
                <flux:table.column></flux:table.column>
            @endcan
            <flux:table.column>Tag</flux:table.column>
            <flux:table.column>Gas Type</flux:table.column>
            <flux:table.column>Customer</flux:table.column>
            <flux:table.column>Order Date</flux:table.column>
            <flux:table.column>Days Out</flux:table.column>
            @can('create', App\Models\Order::class)
                <flux:table.column></flux:table.column>
            @endcan
        </flux:table.columns>

        <flux:table.rows>
            @forelse ($outstanding as $line)
                <flux:table.row :key="$line->id">
                    @can('create', App\Models\Order::class)
                        <flux:table.cell>
                            <flux:checkbox wire:model.live="selected" :value="$line->id" />
                        </flux:table.cell>
                    @endcan
                    <flux:table.cell variant="strong">#{{ $line->cylinderTag->tag_number }}</flux:table.cell>
                    <flux:table.cell>{{ $line->product->name }}</flux:table.cell>
                    <flux:table.cell>{{ $line->order->customer->surname }}, {{ $line->order->customer->initial }}</flux:table.cell>
                    <flux:table.cell>{{ $line->order->order_date->format('d/m/Y') }}</flux:table.cell>
                    <flux:table.cell>
                        @if ($line->order->order_date->diffInDays(now()) > 180)
                            <flux:badge size="sm" color="red">{{ $line->order->order_date->diffInDays(now()) }} days</flux:badge>
                        @elseif ($line->order->order_date->diffInDays(now()) > 90)
                            <flux:badge size="sm" color="amber">{{ $line->order->order_date->diffInDays(now()) }} days</flux:badge>
                        @else
                            {{ $line->order->order_date->diffInDays(now()) }} days
                        @endif
                    </flux:table.cell>
                    @can('create', App\Models\Order::class)
                        <flux:table.cell>
                            <div class="flex gap-2">
                                <flux:button size="sm" wire:click="returnLine({{ $line->id }})" wire:confirm="Return this cylinder?">Return</flux:button>
                                <flux:button size="sm" variant="ghost" wire:click="disposeLine({{ $line->id }})" wire:confirm="Dispose of this cylinder? The tag will be retired.">Dispose</flux:button>
                            </div>
                        </flux:table.cell>
                    @endcan
                </flux:table.row>
            @empty
                <flux:table.row>
                    <flux:table.cell colspan="7">
                        <flux:text class="text-center">No outstanding cylinders.</flux:text>
                    </flux:table.cell>
                </flux:table.row>
            @endforelse
        </flux:table.rows>
    </flux:table>
</div>
