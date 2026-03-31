<?php

namespace App\Livewire\Suppliers;

use App\Models\Supplier;
use Livewire\Attributes\Url;
use Livewire\Component;

class Index extends Component
{
    #[Url]
    public $search = '';

    public ?int $editingId = null;

    public string $name = '';

    public function render()
    {
        $suppliers = Supplier::query()
            ->when($this->search, fn ($query) => $query->where('name', 'like', '%'.$this->search.'%'))
            ->withCount('products')
            ->orderBy('name')
            ->get();

        return view('livewire.suppliers.index', compact('suppliers'));
    }

    public function create(): void
    {
        $this->authorize('create', Supplier::class);

        $this->validate(['name' => 'required|string|max:255']);

        Supplier::create(['name' => $this->name]);

        $this->reset('name');
        $this->modal('supplier-form')->close();
    }

    public function edit(Supplier $supplier): void
    {
        $this->authorize('update', $supplier);

        $this->editingId = $supplier->id;
        $this->name = $supplier->name;

        $this->modal('supplier-form')->show();
    }

    public function update(): void
    {
        $supplier = Supplier::findOrFail($this->editingId);
        $this->authorize('update', $supplier);

        $this->validate(['name' => 'required|string|max:255']);

        $supplier->update(['name' => $this->name]);

        $this->reset('editingId', 'name');
        $this->modal('supplier-form')->close();
    }

    public function save(): void
    {
        $this->editingId ? $this->update() : $this->create();
    }

    public function delete(Supplier $supplier): void
    {
        $this->authorize('delete', $supplier);

        $supplier->delete();
    }

    public function openCreateModal(): void
    {
        $this->authorize('create', Supplier::class);

        $this->reset('editingId', 'name');
        $this->modal('supplier-form')->show();
    }
}
