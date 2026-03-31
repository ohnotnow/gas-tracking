<?php

namespace Database\Seeders;

use App\Enums\CustomerSource;
use App\Enums\OrderSource;
use App\Enums\TagStatus;
use App\Models\Budget;
use App\Models\Category;
use App\Models\Customer;
use App\Models\CylinderTag;
use App\Models\Order;
use App\Models\OrderLine;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\Seeder;

class TestDataSeeder extends Seeder
{
    public function run(): void
    {
        [$adminUser, $standardUser] = $this->createUsers();
        $categories = $this->createCategories();
        $suppliers = $this->createSuppliers();
        $products = $this->createProducts($categories, $suppliers);
        $customers = $this->createCustomers();
        $budgets = $this->createBudgets();
        $tags = $this->createCylinderTags();
        $this->createOrders($customers, $budgets, $products, $tags);
    }

    private function createUsers(): array
    {
        $adminUser = User::factory()->create([
            'username' => 'admin2x',
            'email' => 'admin2x@example.test',
            'password' => bcrypt('secret'),
            'is_admin' => true,
            'forenames' => 'Jenny',
            'surname' => 'MacAdmin',
        ]);

        $standardUser = User::factory()->create([
            'username' => 'user2x',
            'email' => 'user2x@example.test',
            'password' => bcrypt('secret'),
            'is_admin' => false,
            'forenames' => 'Olivia',
            'surname' => 'McUser',
        ]);

        return [$adminUser, $standardUser];
    }

    /** @return array<string, Category> */
    private function createCategories(): array
    {
        return collect(['Gas Cylinders', 'Dry Ice', 'Liquid Nitrogen', 'Waste Solvent'])
            ->mapWithKeys(fn (string $name) => [$name => Category::create(['name' => $name])])
            ->all();
    }

    /** @return array<string, Supplier> */
    private function createSuppliers(): array
    {
        return collect(['BOC', 'Air Liquide'])
            ->mapWithKeys(fn (string $name) => [$name => Supplier::create(['name' => $name])])
            ->all();
    }

    /** @return \Illuminate\Support\Collection<int, Product> */
    private function createProducts(array $categories, array $suppliers): \Illuminate\Support\Collection
    {
        $gasCylinders = $categories['Gas Cylinders'];
        $boc = $suppliers['BOC'];
        $airLiquide = $suppliers['Air Liquide'];

        $gasProducts = collect([
            ['code' => 'N2-W', 'name' => 'Nitrogen (W size)', 'unit_size' => 'W', 'unit_price' => 42.50, 'supplier' => $boc],
            ['code' => 'N2-K', 'name' => 'Nitrogen (K size)', 'unit_size' => 'K', 'unit_price' => 28.00, 'supplier' => $boc],
            ['code' => 'AR-W', 'name' => 'Argon (W size)', 'unit_size' => 'W', 'unit_price' => 55.00, 'supplier' => $boc],
            ['code' => 'AR-L', 'name' => 'Argon (L size)', 'unit_size' => 'L', 'unit_price' => 35.00, 'supplier' => $boc],
            ['code' => 'HE-W', 'name' => 'Helium (W size)', 'unit_size' => 'W', 'unit_price' => 95.00, 'supplier' => $boc],
            ['code' => 'HE-N', 'name' => 'Helium (N size)', 'unit_size' => 'N', 'unit_price' => 65.00, 'supplier' => $airLiquide],
            ['code' => 'O2-W', 'name' => 'Oxygen (W size)', 'unit_size' => 'W', 'unit_price' => 38.00, 'supplier' => $boc],
            ['code' => 'H2-K', 'name' => 'Hydrogen (K size)', 'unit_size' => 'K', 'unit_price' => 48.00, 'supplier' => $boc],
            ['code' => 'CO2-W', 'name' => 'Carbon Dioxide (W size)', 'unit_size' => 'W', 'unit_price' => 32.00, 'supplier' => $airLiquide],
        ])->map(fn (array $item) => Product::create([
            'code' => $item['code'],
            'name' => $item['name'],
            'category_id' => $gasCylinders->id,
            'supplier_id' => $item['supplier']->id,
            'unit_size' => $item['unit_size'],
            'unit_price' => $item['unit_price'],
            'account_code' => '4210',
            'supplier_code' => $item['code'],
            'supplier_size' => $item['unit_size'],
            'stock_level' => rand(2, 15),
            'reorder_level' => 3,
        ]));

        // Non-cylinder products
        Product::create([
            'code' => 'DI-5', 'name' => 'Dry Ice (5kg)', 'category_id' => $categories['Dry Ice']->id,
            'supplier_id' => $boc->id, 'unit_size' => '5kg', 'unit_price' => 12.50,
            'account_code' => '4211', 'supplier_code' => 'DI-5', 'supplier_size' => '5kg',
        ]);
        Product::create([
            'code' => 'DI-10', 'name' => 'Dry Ice (10kg)', 'category_id' => $categories['Dry Ice']->id,
            'supplier_id' => $boc->id, 'unit_size' => '10kg', 'unit_price' => 22.00,
            'account_code' => '4211', 'supplier_code' => 'DI-10', 'supplier_size' => '10kg',
        ]);
        Product::create([
            'code' => 'LN2-25', 'name' => 'Liquid Nitrogen (25L)', 'category_id' => $categories['Liquid Nitrogen']->id,
            'supplier_id' => $boc->id, 'unit_size' => '25L', 'unit_price' => 18.00,
            'account_code' => '4212', 'supplier_code' => 'LN2-25', 'supplier_size' => '25L',
        ]);
        Product::create([
            'code' => 'WS-DR', 'name' => 'Waste Solvent Drum Collection', 'category_id' => $categories['Waste Solvent']->id,
            'supplier_id' => $airLiquide->id, 'unit_size' => 'drum', 'unit_price' => 75.00,
            'account_code' => '4215', 'supplier_code' => 'WS-DR', 'supplier_size' => 'drum',
        ]);

        return $gasProducts;
    }

    /** @return \Illuminate\Support\Collection<int, Customer> */
    private function createCustomers(): \Illuminate\Support\Collection
    {
        return collect([
            ['surname' => 'Campbell', 'initial' => 'A', 'location' => 'Joseph Black Building, Lab 204', 'source' => CustomerSource::Chemistry],
            ['surname' => 'Robertson', 'initial' => 'M', 'location' => 'Joseph Black Building, Lab 310', 'source' => CustomerSource::Chemistry],
            ['surname' => 'MacGregor', 'initial' => 'J', 'location' => 'Henderson Building, Lab 102', 'source' => CustomerSource::Chemistry],
            ['surname' => 'Stewart', 'initial' => 'R', 'location' => 'Joseph Black Building, Lab 115', 'source' => CustomerSource::Chemistry],
            ['surname' => 'Thomson', 'initial' => 'K', 'location' => 'Rankine Building, Lab 401', 'source' => CustomerSource::Chemistry],
            ['surname' => 'Wallace', 'initial' => 'D', 'location' => 'Boyd Orr Building, Lab 512', 'source' => CustomerSource::Chemistry],
            ['surname' => 'Murray', 'initial' => 'S', 'location' => 'Kelvin Building, Lab 207', 'source' => CustomerSource::External],
            ['surname' => 'Fraser', 'initial' => 'L', 'location' => 'James Watt Building, Lab 303', 'source' => CustomerSource::External],
            ['surname' => 'Hamilton', 'initial' => 'P', 'location' => 'Wolfson Medical Building, Lab 105', 'source' => CustomerSource::External],
            ['surname' => 'Douglas', 'initial' => 'C', 'location' => 'Sir Alwyn Williams Building, Lab 220', 'source' => CustomerSource::External],
        ])->map(fn (array $data) => Customer::create($data));
    }

    /** @return \Illuminate\Support\Collection<int, Budget> */
    private function createBudgets(): \Illuminate\Support\Collection
    {
        return collect([
            ['budget_centre' => 'BC50210', 'dept_code' => 'CHM', 'budget_holder' => 'Prof. Campbell'],
            ['budget_centre' => 'BC50215', 'dept_code' => 'CHM', 'budget_holder' => 'Prof. Robertson'],
            ['budget_centre' => 'BC50220', 'dept_code' => 'CHM', 'budget_holder' => 'Dr. MacGregor'],
            ['budget_centre' => 'BC61105', 'dept_code' => 'ENG', 'budget_holder' => 'Prof. Murray'],
            ['budget_centre' => 'BC72310', 'dept_code' => 'MED', 'budget_holder' => 'Dr. Hamilton'],
        ])->map(fn (array $data) => Budget::create($data));
    }

    /** @return \Illuminate\Support\Collection<int, CylinderTag> */
    private function createCylinderTags(): \Illuminate\Support\Collection
    {
        return collect(range(1, 200))->map(fn (int $n) => CylinderTag::create([
            'tag_number' => $n,
            'status' => TagStatus::Available,
        ]));
    }

    private function createOrders(
        \Illuminate\Support\Collection $customers,
        \Illuminate\Support\Collection $budgets,
        \Illuminate\Support\Collection $gasProducts,
        \Illuminate\Support\Collection $tags,
    ): void {
        $tagIndex = 0;

        for ($i = 0; $i < 20; $i++) {
            $customer = $customers->random();
            $budget = $budgets->random();
            $isExternal = $customer->source === CustomerSource::External;

            $order = Order::create([
                'customer_id' => $customer->id,
                'budget_id' => $budget->id,
                'order_date' => now()->subDays(rand(1, 180)),
                'source' => $isExternal ? OrderSource::External : OrderSource::Internal,
            ]);

            $lineCount = rand(1, 4);
            for ($j = 0; $j < $lineCount; $j++) {
                $product = $gasProducts->random();
                $tag = $tags[$tagIndex] ?? null;

                if ($tag) {
                    $returned = rand(0, 3) === 0; // ~25% returned
                    $tag->update(['status' => $returned ? TagStatus::Available : TagStatus::InUse]);

                    OrderLine::create([
                        'order_id' => $order->id,
                        'product_id' => $product->id,
                        'cylinder_tag_id' => $tag->id,
                        'unit_price' => $product->unit_price,
                        'quantity' => 1,
                        'returned_at' => $returned ? now()->subDays(rand(1, 30)) : null,
                    ]);

                    $tagIndex++;
                }
            }
        }
    }
}
