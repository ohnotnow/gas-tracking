<div>
    <flux:heading size="xl" class="mb-6">{{ $product ? 'Edit' : 'New' }} Product</flux:heading>

    <div class="max-w-2xl space-y-6">
        <div class="grid grid-cols-2 gap-4">
            <flux:input wire:model="code" label="Code" />
            <flux:input wire:model="name" label="Name" />
        </div>

        <div class="grid grid-cols-2 gap-4">
            <flux:select wire:model="category_id" label="Category" placeholder="Select category...">
                @foreach ($categories as $category)
                    <flux:select.option :value="$category->id">{{ $category->name }}</flux:select.option>
                @endforeach
            </flux:select>
            <flux:select wire:model="supplier_id" label="Supplier" placeholder="Select supplier...">
                @foreach ($suppliers as $supplier)
                    <flux:select.option :value="$supplier->id">{{ $supplier->name }}</flux:select.option>
                @endforeach
            </flux:select>
        </div>

        <div class="grid grid-cols-3 gap-4">
            <flux:input wire:model="unit_size" label="Unit Size" />
            <flux:input wire:model="unit_price" label="Unit Price (£)" type="number" step="0.01" />
            <flux:input wire:model="account_code" label="Account Code" maxlength="4" />
        </div>

        <div class="grid grid-cols-2 gap-4">
            <flux:input wire:model="supplier_code" label="Supplier Code" />
            <flux:input wire:model="supplier_size" label="Supplier Size" />
        </div>

        <div class="grid grid-cols-2 gap-4">
            <flux:input wire:model="stock_level" label="Stock Level" type="number" />
            <flux:input wire:model="reorder_level" label="Reorder Level" type="number" />
        </div>

        <flux:checkbox wire:model="is_discontinued" label="Discontinued" />

        <flux:textarea wire:model="notes" label="Notes" rows="3" />

        <div class="flex gap-2">
            <flux:button variant="primary" wire:click="save">{{ $product ? 'Update' : 'Create' }} Product</flux:button>
            <flux:button :href="route('products.index')" wire:navigate>Cancel</flux:button>
        </div>
    </div>
</div>
