<div>
    <div class="flex items-center justify-between mb-6">
        <flux:heading size="xl">Budgets</flux:heading>

        @can('create', App\Models\Budget::class)
            <flux:button variant="primary" wire:click="openCreateModal">New Budget</flux:button>
        @endcan
    </div>

    <div class="mb-4">
        <flux:input wire:model.live.debounce="search" placeholder="Search by budget centre, holder, or dept code..." icon="magnifying-glass" />
    </div>

    <flux:table>
        <flux:table.columns>
            <flux:table.column>Budget Centre</flux:table.column>
            <flux:table.column>Dept Code</flux:table.column>
            <flux:table.column>Budget Holder</flux:table.column>
            <flux:table.column>Orders</flux:table.column>
            @can('create', App\Models\Budget::class)
                <flux:table.column></flux:table.column>
            @endcan
        </flux:table.columns>

        <flux:table.rows>
            @forelse ($budgets as $budget)
                <flux:table.row :key="$budget->id">
                    <flux:table.cell variant="strong">{{ $budget->budget_centre }}</flux:table.cell>
                    <flux:table.cell>{{ $budget->dept_code }}</flux:table.cell>
                    <flux:table.cell>{{ $budget->budget_holder }}</flux:table.cell>
                    <flux:table.cell>{{ $budget->orders_count }}</flux:table.cell>
                    @can('update', $budget)
                        <flux:table.cell>
                            <div class="flex justify-end gap-2">
                                <flux:button size="sm" variant="ghost" icon="pencil" wire:click="edit({{ $budget->id }})" />
                                <flux:button size="sm" variant="ghost" icon="trash" wire:click="delete({{ $budget->id }})" wire:confirm="Are you sure you want to delete this budget?" />
                            </div>
                        </flux:table.cell>
                    @endcan
                </flux:table.row>
            @empty
                <flux:table.row>
                    <flux:table.cell colspan="5">
                        <flux:text class="text-center">No budgets found.</flux:text>
                    </flux:table.cell>
                </flux:table.row>
            @endforelse
        </flux:table.rows>
    </flux:table>

    <flux:modal name="budget-form" class="md:w-96">
        <div class="space-y-6">
            <div>
                <flux:heading size="lg">{{ $editingId ? 'Edit' : 'New' }} Budget</flux:heading>
            </div>

            <flux:input wire:model="budget_centre" label="Budget Centre" />
            <flux:input wire:model="dept_code" label="Dept Code" maxlength="3" />
            <flux:input wire:model="budget_holder" label="Budget Holder" />

            <div class="flex">
                <flux:spacer />
                <flux:button variant="primary" wire:click="save">{{ $editingId ? 'Update' : 'Create' }}</flux:button>
            </div>
        </div>
    </flux:modal>
</div>
