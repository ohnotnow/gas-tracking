<?php

namespace App\Livewire\Categories;

use App\Models\Category;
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
        $categories = Category::query()
            ->when($this->search, fn ($query) => $query->where('name', 'like', '%'.$this->search.'%'))
            ->withCount('products')
            ->orderBy('name')
            ->get();

        return view('livewire.categories.index', compact('categories'));
    }

    public function create(): void
    {
        $this->authorize('create', Category::class);

        $this->validate(['name' => 'required|string|max:255']);

        Category::create(['name' => $this->name]);

        $this->reset('name');
        $this->modal('category-form')->close();
    }

    public function edit(Category $category): void
    {
        $this->authorize('update', $category);

        $this->editingId = $category->id;
        $this->name = $category->name;

        $this->modal('category-form')->show();
    }

    public function update(): void
    {
        $category = Category::findOrFail($this->editingId);
        $this->authorize('update', $category);

        $this->validate(['name' => 'required|string|max:255']);

        $category->update(['name' => $this->name]);

        $this->reset('editingId', 'name');
        $this->modal('category-form')->close();
    }

    public function save(): void
    {
        $this->editingId ? $this->update() : $this->create();
    }

    public function delete(Category $category): void
    {
        $this->authorize('delete', $category);

        $category->delete();
    }

    public function openCreateModal(): void
    {
        $this->authorize('create', Category::class);

        $this->reset('editingId', 'name');
        $this->modal('category-form')->show();
    }
}
