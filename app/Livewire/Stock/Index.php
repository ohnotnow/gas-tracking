<?php

namespace App\Livewire\Stock;

use App\Models\Category;
use App\Models\Product;
use App\Models\Supplier;
use Livewire\Attributes\Url;
use Livewire\Component;

class Index extends Component
{
    #[Url]
    public $categoryFilter = '';

    #[Url]
    public $supplierFilter = '';

    #[Url]
    public $lowStockOnly = '';

    public function render()
    {
        $products = Product::query()
            ->with(['category', 'supplier'])
            ->where('is_discontinued', false)
            ->when($this->categoryFilter, fn ($q) => $q->where('category_id', $this->categoryFilter))
            ->when($this->supplierFilter, fn ($q) => $q->where('supplier_id', $this->supplierFilter))
            ->when($this->lowStockOnly, fn ($q) => $q->whereColumn('stock_level', '<=', 'reorder_level'))
            ->orderByRaw('stock_level <= reorder_level DESC, stock_level ASC')
            ->get();

        $lowStockCount = Product::where('is_discontinued', false)
            ->whereColumn('stock_level', '<=', 'reorder_level')
            ->count();

        return view('livewire.stock.index', [
            'products' => $products,
            'lowStockCount' => $lowStockCount,
            'categories' => Category::orderBy('name')->get(),
            'suppliers' => Supplier::orderBy('name')->get(),
        ]);
    }
}
