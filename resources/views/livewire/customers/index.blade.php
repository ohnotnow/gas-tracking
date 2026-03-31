<div>
    <div class="flex items-center justify-between mb-6">
        <flux:heading size="xl">Customers</flux:heading>

        @can('create', App\Models\Customer::class)
            <flux:button variant="primary" wire:click="openCreateModal">New Customer</flux:button>
        @endcan
    </div>

    <div class="flex gap-4 mb-4">
        <div class="flex-1">
            <flux:input wire:model.live.debounce="search" placeholder="Search by surname or location..." icon="magnifying-glass" />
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
            <flux:table.column>Surname</flux:table.column>
            <flux:table.column>Initial</flux:table.column>
            <flux:table.column>Location</flux:table.column>
            <flux:table.column>Source</flux:table.column>
            <flux:table.column>Orders</flux:table.column>
            @can('create', App\Models\Customer::class)
                <flux:table.column></flux:table.column>
            @endcan
        </flux:table.columns>

        <flux:table.rows>
            @forelse ($customers as $customer)
                <flux:table.row :key="$customer->id">
                    <flux:table.cell variant="strong">{{ $customer->surname }}</flux:table.cell>
                    <flux:table.cell>{{ $customer->initial }}</flux:table.cell>
                    <flux:table.cell>{{ $customer->location }}</flux:table.cell>
                    <flux:table.cell>
                        <flux:badge size="sm" :color="$customer->source->colour()">{{ $customer->source->label() }}</flux:badge>
                    </flux:table.cell>
                    <flux:table.cell>{{ $customer->orders_count }}</flux:table.cell>
                    @can('update', $customer)
                        <flux:table.cell>
                            <div class="flex justify-end gap-2">
                                <flux:button size="sm" variant="ghost" icon="pencil" wire:click="edit({{ $customer->id }})" />
                                <flux:button size="sm" variant="ghost" icon="trash" wire:click="delete({{ $customer->id }})" wire:confirm="Are you sure you want to delete this customer?" />
                            </div>
                        </flux:table.cell>
                    @endcan
                </flux:table.row>
            @empty
                <flux:table.row>
                    <flux:table.cell colspan="6">
                        <flux:text class="text-center">No customers found.</flux:text>
                    </flux:table.cell>
                </flux:table.row>
            @endforelse
        </flux:table.rows>
    </flux:table>

    <flux:modal name="customer-form" class="md:w-96">
        <div class="space-y-6">
            <div>
                <flux:heading size="lg">{{ $editingId ? 'Edit' : 'New' }} Customer</flux:heading>
            </div>

            <flux:input wire:model="surname" label="Surname" />
            <flux:input wire:model="initial" label="Initial" maxlength="1" />
            <flux:input wire:model="location" label="Location" />
            <flux:select wire:model="source" label="Source" placeholder="Select source...">
                @foreach ($sources as $src)
                    <flux:select.option :value="$src->value">{{ $src->label() }}</flux:select.option>
                @endforeach
            </flux:select>

            <div class="flex">
                <flux:spacer />
                <flux:button variant="primary" wire:click="save">{{ $editingId ? 'Update' : 'Create' }}</flux:button>
            </div>
        </div>
    </flux:modal>
</div>
