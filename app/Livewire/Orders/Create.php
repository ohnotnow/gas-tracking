<?php

namespace App\Livewire\Orders;

use App\Enums\OrderSource;
use App\Enums\TagStatus;
use App\Models\Budget;
use App\Models\Category;
use App\Models\Customer;
use App\Models\CylinderTag;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Validation\Rule;
use Livewire\Component;

class Create extends Component
{
    public $customer_id = '';

    public $budget_id = '';

    public string $order_date = '';

    public string $source = '';

    public array $lines = [];

    public function mount(): void
    {
        $this->authorize('create', Order::class);

        $this->order_date = now()->format('Y-m-d');
        $this->addLine();
    }

    public function render()
    {
        $gasCategoryId = Category::where('name', 'Gas Cylinders')->value('id');
        $products = Product::where('is_discontinued', false)->orderBy('name')->get();

        $cylinderLines = collect($this->lines)->map(function ($line) use ($products, $gasCategoryId) {
            if (! $line['product_id']) {
                return false;
            }
            $product = $products->firstWhere('id', $line['product_id']);

            return $product && $product->category_id == $gasCategoryId;
        })->all();

        return view('livewire.orders.create', [
            'customers' => Customer::orderBy('surname')->get(),
            'budgets' => Budget::orderBy('budget_centre')->get(),
            'products' => $products,
            'availableTags' => CylinderTag::available()->orderBy('tag_number')->get(),
            'sources' => OrderSource::cases(),
            'cylinderLines' => $cylinderLines,
        ]);
    }

    public function addLine(): void
    {
        $this->lines[] = [
            'product_id' => '',
            'quantity' => 1,
            'unit_price' => '',
            'cylinder_tag_id' => '',
        ];
    }

    public function removeLine(int $index): void
    {
        unset($this->lines[$index]);
        $this->lines = array_values($this->lines);
    }

    public function updatedLines($value, $key): void
    {
        if (str_ends_with($key, '.product_id') && $value) {
            $index = (int) explode('.', $key)[0];
            $product = Product::find($value);
            if ($product) {
                $this->lines[$index]['unit_price'] = $product->unit_price;
            }
        }
    }

    public function save(): void
    {
        $this->authorize('create', Order::class);

        $this->validate([
            'customer_id' => 'required|exists:customers,id',
            'budget_id' => 'required|exists:budgets,id',
            'order_date' => 'required|date',
            'source' => ['required', Rule::enum(OrderSource::class)],
            'lines' => 'required|array|min:1',
            'lines.*.product_id' => 'required|exists:products,id',
            'lines.*.quantity' => 'required|integer|min:1',
            'lines.*.unit_price' => 'required|numeric|min:0',
            'lines.*.cylinder_tag_id' => 'nullable|exists:cylinder_tags,id',
        ]);

        $order = Order::create([
            'customer_id' => $this->customer_id,
            'budget_id' => $this->budget_id,
            'order_date' => $this->order_date,
            'source' => $this->source,
        ]);

        foreach ($this->lines as $line) {
            $tagId = $line['cylinder_tag_id'] ?: null;

            $order->lines()->create([
                'product_id' => $line['product_id'],
                'quantity' => $line['quantity'],
                'unit_price' => $line['unit_price'],
                'cylinder_tag_id' => $tagId,
            ]);

            if ($tagId) {
                $tag = CylinderTag::findOrFail($tagId);
                $tag->update(['status' => TagStatus::InUse]);
            }
        }

        $this->redirect(route('orders.show', $order), navigate: true);
    }
}
