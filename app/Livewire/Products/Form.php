<?php

namespace App\Livewire\Products;

use App\Models\Category;
use App\Models\Product;
use App\Models\Supplier;
use Livewire\Component;

class Form extends Component
{
    public ?Product $product = null;

    public string $code = '';

    public string $name = '';

    public $category_id = '';

    public $supplier_id = '';

    public string $unit_size = '';

    public $unit_price = '';

    public string $account_code = '';

    public string $supplier_code = '';

    public string $supplier_size = '';

    public $stock_level = 0;

    public $reorder_level = 0;

    public bool $is_discontinued = false;

    public string $notes = '';

    public function mount(?Product $product = null): void
    {
        if ($product?->exists) {
            $this->authorize('update', $product);
            $this->product = $product;
            $this->code = $product->code;
            $this->name = $product->name;
            $this->category_id = $product->category_id;
            $this->supplier_id = $product->supplier_id;
            $this->unit_size = $product->unit_size;
            $this->unit_price = $product->unit_price;
            $this->account_code = $product->account_code;
            $this->supplier_code = $product->supplier_code;
            $this->supplier_size = $product->supplier_size;
            $this->stock_level = $product->stock_level;
            $this->reorder_level = $product->reorder_level;
            $this->is_discontinued = $product->is_discontinued;
            $this->notes = $product->notes ?? '';
        } else {
            $this->authorize('create', Product::class);
        }
    }

    public function render()
    {
        return view('livewire.products.form', [
            'categories' => Category::orderBy('name')->get(),
            'suppliers' => Supplier::orderBy('name')->get(),
        ]);
    }

    public function save(): void
    {
        $validated = $this->validate([
            'code' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'supplier_id' => 'required|exists:suppliers,id',
            'unit_size' => 'required|string|max:255',
            'unit_price' => 'required|numeric|min:0',
            'account_code' => 'required|string|max:4',
            'supplier_code' => 'nullable|string|max:255',
            'supplier_size' => 'nullable|string|max:255',
            'stock_level' => 'required|integer|min:0',
            'reorder_level' => 'required|integer|min:0',
            'is_discontinued' => 'boolean',
            'notes' => 'nullable|string',
        ]);

        if ($this->product) {
            $this->authorize('update', $this->product);
            $this->product->update($validated);
        } else {
            $this->authorize('create', Product::class);
            Product::create($validated);
        }

        $this->redirect(route('products.index'), navigate: true);
    }
}
