<?php

namespace App\Livewire\Customers;

use App\Enums\CustomerSource;
use App\Models\Customer;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Url;
use Livewire\Component;

class Index extends Component
{
    #[Url]
    public $search = '';

    #[Url]
    public $sourceFilter = '';

    public ?int $editingId = null;

    public string $surname = '';

    public string $initial = '';

    public string $location = '';

    public string $source = '';

    public function render()
    {
        $customers = Customer::query()
            ->when($this->search, fn ($query) => $query->where(function ($q) {
                $q->where('surname', 'like', '%'.$this->search.'%')
                    ->orWhere('location', 'like', '%'.$this->search.'%');
            }))
            ->when($this->sourceFilter, fn ($query) => $query->where('source', $this->sourceFilter))
            ->withCount('orders')
            ->orderBy('surname')
            ->get();

        return view('livewire.customers.index', [
            'customers' => $customers,
            'sources' => CustomerSource::cases(),
        ]);
    }

    public function create(): void
    {
        $this->authorize('create', Customer::class);

        $this->validate($this->rules());

        Customer::create([
            'surname' => $this->surname,
            'initial' => $this->initial,
            'location' => $this->location,
            'source' => $this->source,
        ]);

        $this->resetForm();
        $this->modal('customer-form')->close();
    }

    public function edit(Customer $customer): void
    {
        $this->authorize('update', $customer);

        $this->editingId = $customer->id;
        $this->surname = $customer->surname;
        $this->initial = $customer->initial;
        $this->location = $customer->location;
        $this->source = $customer->source->value;

        $this->modal('customer-form')->show();
    }

    public function update(): void
    {
        $customer = Customer::findOrFail($this->editingId);
        $this->authorize('update', $customer);

        $this->validate($this->rules());

        $customer->update([
            'surname' => $this->surname,
            'initial' => $this->initial,
            'location' => $this->location,
            'source' => $this->source,
        ]);

        $this->resetForm();
        $this->modal('customer-form')->close();
    }

    public function save(): void
    {
        $this->editingId ? $this->update() : $this->create();
    }

    public function delete(Customer $customer): void
    {
        $this->authorize('delete', $customer);

        $customer->delete();
    }

    public function openCreateModal(): void
    {
        $this->authorize('create', Customer::class);

        $this->resetForm();
        $this->modal('customer-form')->show();
    }

    private function resetForm(): void
    {
        $this->reset('editingId', 'surname', 'initial', 'location', 'source');
    }

    private function rules(): array
    {
        return [
            'surname' => 'required|string|max:255',
            'initial' => 'required|string|max:1',
            'location' => 'required|string|max:255',
            'source' => ['required', Rule::enum(CustomerSource::class)],
        ];
    }
}
