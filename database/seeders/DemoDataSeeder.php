<?php

namespace Database\Seeders;

use Database\Seeders\DemoData\PharmacySeeder;
use Database\Seeders\DemoData\RetailSeeder;
use Database\Seeders\DemoData\SupermarketSeeder;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Optional sample data for trying the app out: a catalogue for the company's
 * industry, customers, stock and 90 days of sales history. Not run by
 * DatabaseSeeder. Run it after the normal seed with:
 *
 *   php artisan db:seed --class=DemoDataSeeder
 *
 * Remove it again with `php artisan pos:clear-sample-data`.
 */
class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $industry = (string) (DB::table('company')->value('industry') ?: 'retail');

        $this->call([
            TaxesDemoSeeder::class,
            CustomerGroupsSeeder::class,
            match ($industry) {
                'pharmacy'    => PharmacySeeder::class,
                'supermarket' => SupermarketSeeder::class,
                default       => RetailSeeder::class,
            },
            // Shelf locations are derived from the catalogue that just ran.
            ProductLocationsDemoSeeder::class,
            CustomersDemoSeeder::class,
        ]);

        // Pharmacy and supermarket catalogues seed their own stock; retail
        // stock comes from received purchases.
        if ($industry === 'retail') {
            $this->call([
                SuppliersDemoSeeder::class,
                PurchasesDemoSeeder::class,
                StockAdjustmentsDemoSeeder::class,
                LowStockDemoSeeder::class,
            ]);
        }

        $this->call([
            HistoricalSalesDemoSeeder::class,
            ExpensesDemoSeeder::class,
        ]);
    }
}
