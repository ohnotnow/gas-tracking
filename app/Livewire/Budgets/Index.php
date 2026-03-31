<?php

namespace App\Livewire\Budgets;

use App\Models\Budget;
use Livewire\Attributes\Url;
use Livewire\Component;

class Index extends Component
{
    #[Url]
    public $search = '';

    public ?int $editingId = null;

    public string $budget_centre = '';

    public string $dept_code = '';

    public string $budget_holder = '';

    public function render()
    {
        $budgets = Budget::query()
            ->when($this->search, fn ($query) => $query->where(function ($q) {
                $q->where('budget_centre', 'like', '%'.$this->search.'%')
                    ->orWhere('budget_holder', 'like', '%'.$this->search.'%')
                    ->orWhere('dept_code', 'like', '%'.$this->search.'%');
            }))
            ->withCount('orders')
            ->orderBy('budget_centre')
            ->get();

        return view('livewire.budgets.index', compact('budgets'));
    }

    public function create(): void
    {
        $this->authorize('create', Budget::class);

        $this->validate($this->rules());

        Budget::create([
            'budget_centre' => $this->budget_centre,
            'dept_code' => $this->dept_code,
            'budget_holder' => $this->budget_holder,
        ]);

        $this->resetForm();
        $this->modal('budget-form')->close();
    }

    public function edit(Budget $budget): void
    {
        $this->authorize('update', $budget);

        $this->editingId = $budget->id;
        $this->budget_centre = $budget->budget_centre;
        $this->dept_code = $budget->dept_code;
        $this->budget_holder = $budget->budget_holder;

        $this->modal('budget-form')->show();
    }

    public function update(): void
    {
        $budget = Budget::findOrFail($this->editingId);
        $this->authorize('update', $budget);

        $this->validate($this->rules());

        $budget->update([
            'budget_centre' => $this->budget_centre,
            'dept_code' => $this->dept_code,
            'budget_holder' => $this->budget_holder,
        ]);

        $this->resetForm();
        $this->modal('budget-form')->close();
    }

    public function save(): void
    {
        $this->editingId ? $this->update() : $this->create();
    }

    public function delete(Budget $budget): void
    {
        $this->authorize('delete', $budget);

        $budget->delete();
    }

    public function openCreateModal(): void
    {
        $this->authorize('create', Budget::class);

        $this->resetForm();
        $this->modal('budget-form')->show();
    }

    private function resetForm(): void
    {
        $this->reset('editingId', 'budget_centre', 'dept_code', 'budget_holder');
    }

    private function rules(): array
    {
        return [
            'budget_centre' => 'required|string|max:255',
            'dept_code' => 'required|string|max:3',
            'budget_holder' => 'required|string|max:255',
        ];
    }
}
