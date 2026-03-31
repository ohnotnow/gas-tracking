<?php

namespace App\Livewire\Purchases;

use App\Models\Product;
use App\Models\Purchase;
use Livewire\Component;

class Create extends Component
{
    public string $purchase_order_number = '';

    public string $received_at = '';

    public array $lines = [];

    public function mount(): void
    {
        $this->authorize('create', Purchase::class);

        $this->received_at = now()->format('Y-m-d');
        $this->addLine();
    }

    public function render()
    {
        return view('livewire.purchases.create', [
            'products' => Product::where('is_discontinued', false)->orderBy('name')->get(),
        ]);
    }

    public function addLine(): void
    {
        $this->lines[] = [
            'product_id' => '',
            'units_received' => 1,
        ];
    }

    public function removeLine(int $index): void
    {
        unset($this->lines[$index]);
        $this->lines = array_values($this->lines);
    }

    public function save(): void
    {
        $this->authorize('create', Purchase::class);

        $this->validate([
            'purchase_order_number' => 'required|string|max:255',
            'received_at' => 'required|date',
            'lines' => 'required|array|min:1',
            'lines.*.product_id' => 'required|exists:products,id',
            'lines.*.units_received' => 'required|integer|min:1',
        ]);

        $purchase = Purchase::create([
            'purchase_order_number' => $this->purchase_order_number,
            'received_at' => $this->received_at,
        ]);

        foreach ($this->lines as $line) {
            $purchase->lines()->create([
                'product_id' => $line['product_id'],
                'units_received' => $line['units_received'],
            ]);

            $product = Product::findOrFail($line['product_id']);
            $product->increment('stock_level', $line['units_received']);
        }

        $this->redirect(route('purchases.show', $purchase), navigate: true);
    }
}
