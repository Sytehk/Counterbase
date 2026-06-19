<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed lookup data, the company and its first store, and the first admin
     * account. Every seeder here is safe to re-run.
     *
     * Demo data is NOT seeded here; run DemoDataSeeder separately if wanted.
     */
    public function run(): void
    {
        $this->call([
            PermissionsSeeder::class,
            RolesSeeder::class,
            CurrenciesSeeder::class,
            LanguagesSeeder::class,
            UnitsSeeder::class,
            PaymentMethodsSeeder::class,
            ReturnReasonsSeeder::class,
            StockAdjustmentReasonsSeeder::class,
            CompanySeeder::class,
            AdminUserSeeder::class,
            ChartOfAccountsSeeder::class,
            ExpenseCategoriesSeeder::class,
        ]);
    }
}
