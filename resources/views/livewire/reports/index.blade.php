<div>
    <flux:heading size="xl" class="mb-6">Reports</flux:heading>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div>
            <flux:heading size="lg" class="mb-3">Recharging Reports</flux:heading>
            <div class="space-y-3">
                <flux:link :href="route('reports.recharge-summary')" wire:navigate class="block">
                    <div class="rounded-lg border border-zinc-200 dark:border-zinc-700 p-4">
                        <flux:text class="font-medium">Recharge Summary</flux:text>
                        <flux:text class="text-sm">Totals per budget centre for a period</flux:text>
                    </div>
                </flux:link>
                <flux:link :href="route('reports.recharge-detail')" wire:navigate class="block">
                    <div class="rounded-lg border border-zinc-200 dark:border-zinc-700 p-4">
                        <flux:text class="font-medium">Recharge Detail</flux:text>
                        <flux:text class="text-sm">Line-by-line breakdown of charges</flux:text>
                    </div>
                </flux:link>
            </div>
        </div>

        <div>
            <flux:heading size="lg" class="mb-3">Cylinder Rental Reports</flux:heading>
            <div class="space-y-3">
                <flux:link :href="route('reports.rental-outstanding')" wire:navigate class="block">
                    <div class="rounded-lg border border-zinc-200 dark:border-zinc-700 p-4">
                        <flux:text class="font-medium">Outstanding Cylinders</flux:text>
                        <flux:text class="text-sm">All cylinders currently out with rental charges</flux:text>
                    </div>
                </flux:link>
                <flux:link :href="route('reports.rental-returned')" wire:navigate class="block">
                    <div class="rounded-lg border border-zinc-200 dark:border-zinc-700 p-4">
                        <flux:text class="font-medium">Returned Cylinders</flux:text>
                        <flux:text class="text-sm">Cylinders returned in a given period</flux:text>
                    </div>
                </flux:link>
            </div>
        </div>

        <div>
            <flux:heading size="lg" class="mb-3">Budget Holder Reports</flux:heading>
            <div class="space-y-3">
                <flux:link :href="route('reports.budget-orders')" wire:navigate class="block">
                    <div class="rounded-lg border border-zinc-200 dark:border-zinc-700 p-4">
                        <flux:text class="font-medium">Orders by Budget Centre</flux:text>
                        <flux:text class="text-sm">All orders for a budget centre in a period</flux:text>
                    </div>
                </flux:link>
                <flux:link :href="route('reports.budget-gas-orders')" wire:navigate class="block">
                    <div class="rounded-lg border border-zinc-200 dark:border-zinc-700 p-4">
                        <flux:text class="font-medium">Gas Orders by Budget Centre</flux:text>
                        <flux:text class="text-sm">Gas cylinder orders with tag numbers</flux:text>
                    </div>
                </flux:link>
                <flux:link :href="route('reports.budget-rental')" wire:navigate class="block">
                    <div class="rounded-lg border border-zinc-200 dark:border-zinc-700 p-4">
                        <flux:text class="font-medium">Cylinder Rental by Budget Centre</flux:text>
                        <flux:text class="text-sm">Outstanding and returned cylinders for a budget</flux:text>
                    </div>
                </flux:link>
            </div>
        </div>
    </div>
</div>
