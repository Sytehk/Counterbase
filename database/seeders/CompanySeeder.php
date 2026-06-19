<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Creates the company row and its first (default) store. Skips if a company
 * already exists.
 *
 * Set the values below before the first `php artisan migrate --seed`. Name,
 * address, country and timezone can be changed later in Settings, but the
 * currency is also stamped on the chart of accounts, so pick it now.
 */
class CompanySeeder extends Seeder
{
    private const COMPANY_NAME = 'Counterbase';
    private const COUNTRY      = 'US';
    private const CURRENCY     = 'USD';
    private const TIMEZONE     = 'UTC';
    private const INDUSTRY     = 'retail'; // retail, pharmacy or supermarket

    private const STORE_NAME   = 'Main Store';
    private const STORE_CODE   = 'MAIN';

    public function run(): void
    {
        if (DB::table('company')->exists()) {
            return;
        }

        $now = now();

        DB::table('company')->insert([
            'name'                       => self::COMPANY_NAME,
            'country_code'               => self::COUNTRY,
            'timezone'                   => self::TIMEZONE,
            'base_currency_code'         => self::CURRENCY,
            'industry'                   => self::INDUSTRY,
            'industries_enabled'         => json_encode([self::INDUSTRY]),
            'fiscal_year_start_month'    => 4,
            'tax_registered'             => true,
            'composition_scheme_enabled' => false,
            'created_at'                 => $now,
            'updated_at'                 => $now,
        ]);

        DB::table('stores')->insert([
            'code'                    => self::STORE_CODE,
            'name'                    => self::STORE_NAME,
            'country_code'            => self::COUNTRY,
            'timezone'                => self::TIMEZONE,
            'currency_code'           => self::CURRENCY,
            'locale'                  => 'en',
            'rounding_mode'           => 'half_up',
            'enforce_shifts'          => true,
            'tax_inclusive_pricing'   => false,
            'cash_variance_tolerance' => 0,
            'pay_out_threshold'       => 0,
            'is_active'               => true,
            'is_default'              => true,
            'created_at'              => $now,
            'updated_at'              => $now,
        ]);
    }
}
