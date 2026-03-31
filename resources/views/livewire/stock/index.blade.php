<div>
    <div class="flex items-center justify-between mb-6">
        <div>
            <flux:heading size="xl">Stock Overview</flux:heading>
            @if ($lowStockCount > 0)
                <flux:text class="mt-1">
                    <flux:badge size="sm" color="amber">{{ $lowStockCount }} products below reorder level</flux:badge>
                </flux:text>
            @endif
        </div>
    </div>

    <div class="flex flex-wrap gap-4 mb-4">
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
        <flux:checkbox wire:model.live="lowStockOnly" label="Low stock only" />
    </div>

    <flux:table>
        <flux:table.columns>
            <flux:table.column>Code</flux:table.column>
            <flux:table.column>Product</flux:table.column>
            <flux:table.column>Category</flux:table.column>
            <flux:table.column>Size</flux:table.column>
            <flux:table.column>Stock</flux:table.column>
            <flux:table.column>Reorder</flux:table.column>
            <flux:table.column>Status</flux:table.column>
        </flux:table.columns>

        <flux:table.rows>
            @forelse ($products as $product)
                <flux:table.row :key="$product->id">
                    <flux:table.cell variant="strong">{{ $product->code }}</flux:table.cell>
                    <flux:table.cell>{{ $product->name }}</flux:table.cell>
                    <flux:table.cell>{{ $product->category->name }}</flux:table.cell>
                    <flux:table.cell>{{ $product->unit_size }}</flux:table.cell>
                    <flux:table.cell>{{ $product->stock_level }}</flux:table.cell>
                    <flux:table.cell>{{ $product->reorder_level }}</flux:table.cell>
                    <flux:table.cell>
                        @if ($product->stock_level === 0)
                            <flux:badge size="sm" color="red">Out</flux:badge>
                        @elseif ($product->stock_level <= $product->reorder_level)
                            <flux:badge size="sm" color="amber">Low</flux:badge>
                        @else
                            <flux:badge size="sm" color="green">OK</flux:badge>
                        @endif
                    </flux:table.cell>
                </flux:table.row>
            @empty
                <flux:table.row>
                    <flux:table.cell colspan="7">
                        <flux:text class="text-center">No products found.</flux:text>
                    </flux:table.cell>
                </flux:table.row>
            @endforelse
        </flux:table.rows>
    </flux:table>
</div>
