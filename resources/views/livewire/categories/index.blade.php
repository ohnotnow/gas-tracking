<div>
    <div class="flex items-center justify-between mb-6">
        <flux:heading size="xl">Categories</flux:heading>

        @can('create', App\Models\Category::class)
            <flux:button variant="primary" wire:click="openCreateModal">New Category</flux:button>
        @endcan
    </div>

    <div class="mb-4">
        <flux:input wire:model.live.debounce="search" placeholder="Search categories..." icon="magnifying-glass" />
    </div>

    <flux:table>
        <flux:table.columns>
            <flux:table.column>Name</flux:table.column>
            <flux:table.column>Products</flux:table.column>
            @can('create', App\Models\Category::class)
                <flux:table.column></flux:table.column>
            @endcan
        </flux:table.columns>

        <flux:table.rows>
            @forelse ($categories as $category)
                <flux:table.row :key="$category->id">
                    <flux:table.cell>{{ $category->name }}</flux:table.cell>
                    <flux:table.cell>{{ $category->products_count }}</flux:table.cell>
                    @can('update', $category)
                        <flux:table.cell>
                            <div class="flex justify-end gap-2">
                                <flux:button size="sm" variant="ghost" icon="pencil" wire:click="edit({{ $category->id }})" />
                                <flux:button size="sm" variant="ghost" icon="trash" wire:click="delete({{ $category->id }})" wire:confirm="Are you sure you want to delete this category?" />
                            </div>
                        </flux:table.cell>
                    @endcan
                </flux:table.row>
            @empty
                <flux:table.row>
                    <flux:table.cell colspan="3">
                        <flux:text class="text-center">No categories found.</flux:text>
                    </flux:table.cell>
                </flux:table.row>
            @endforelse
        </flux:table.rows>
    </flux:table>

    <flux:modal name="category-form" class="md:w-96">
        <div class="space-y-6">
            <div>
                <flux:heading size="lg">{{ $editingId ? 'Edit' : 'New' }} Category</flux:heading>
            </div>

            <flux:input wire:model="name" label="Name" placeholder="Category name" />

            <div class="flex">
                <flux:spacer />
                <flux:button variant="primary" wire:click="save">{{ $editingId ? 'Update' : 'Create' }}</flux:button>
            </div>
        </div>
    </flux:modal>
</div>
