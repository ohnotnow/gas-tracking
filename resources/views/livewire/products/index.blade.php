<div>
    <div class="flex items-center justify-between mb-6">
        <flux:heading size="xl">Products</flux:heading>

        @can('create', App\Models\Product::class)
            <flux:button variant="primary" :href="route('products.create')" wire:navigate>New Product</flux:button>
        @endcan
    </div>

    <div class="flex flex-wrap gap-4 mb-4">
        <div class="flex-1 min-w-48">
            <flux:input wire:model.live.debounce="search" placeholder="Search by name or code..." icon="magnifying-glass" />
        </div>
        <flux:select wire:model.live="categoryFilter" placeholder="All categories">
            <flux:select.option value="">All categories</flux:select.option>
            @foreach ($categories as $category)
                <flux:select.option :value="$category->id">{{ $category->name }}</flux:select.option>
            @endforeach
        </flux:select>
        <flux:select wire:model.live="supplierFilter" placeholder="All suppliers">
            <flux:select.option value="">All suppliers</flux:select.option>
            @foreach ($suppliers as $supplier)
                <flux:select.option :value="$supplier->id">{{ $supplier->name }}</flux:select.option>
            @endforeach
        </flux:select>
    </div>

    <flux:table>
        <flux:table.columns>
            <flux:table.column>Code</flux:table.column>
            <flux:table.column>Name</flux:table.column>
            <flux:table.column>Category</flux:table.column>
            <flux:table.column>Supplier</flux:table.column>
            <flux:table.column>Size</flux:table.column>
            <flux:table.column>Price</flux:table.column>
            <flux:table.column>Stock</flux:table.column>
            @can('create', App\Models\Product::class)
                <flux:table.column></flux:table.column>
            @endcan
        </flux:table.columns>

        <flux:table.rows>
            @forelse ($products as $product)
                <flux:table.row :key="$product->id">
                    <flux:table.cell variant="strong">{{ $product->code }}</flux:table.cell>
                    <flux:table.cell>{{ $product->name }}</flux:table.cell>
                    <flux:table.cell>{{ $product->category->name }}</flux:table.cell>
                    <flux:table.cell>{{ $product->supplier->name }}</flux:table.cell>
                    <flux:table.cell>{{ $product->unit_size }}</flux:table.cell>
                    <flux:table.cell>&pound;{{ number_format($product->unit_price, 2) }}</flux:table.cell>
                    <flux:table.cell>
                        @if ($product->stock_level <= $product->reorder_level)
                            <flux:badge size="sm" color="red">{{ $product->stock_level }}</flux:badge>
                        @else
                            {{ $product->stock_level }}
                        @endif
                    </flux:table.cell>
                    @can('update', $product)
                        <flux:table.cell>
                            <div class="flex justify-end gap-2">
                                <flux:button size="sm" variant="ghost" icon="pencil" :href="route('products.edit', $product)" wire:navigate />
                                <flux:button size="sm" variant="ghost" icon="trash" wire:click="delete({{ $product->id }})" wire:confirm="Are you sure you want to delete this product?" />
                            </div>
                        </flux:table.cell>
                    @endcan
                </flux:table.row>
            @empty
                <flux:table.row>
                    <flux:table.cell colspan="8">
                        <flux:text class="text-center">No products found.</flux:text>
                    </flux:table.cell>
                </flux:table.row>
            @endforelse
        </flux:table.rows>
    </flux:table>
</div>
