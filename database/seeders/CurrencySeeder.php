<?php

namespace Database\Seeders;

use App\Models\Currency;
use Illuminate\Database\Seeder;

class CurrencySeeder extends Seeder
{
    public function run(): void
    {
        $currencies = [
            [
                'code'          => 'USD',
                'name'          => 'US Dollar',
                'symbol'        => '$',
                'exchange_rate' => 1.000000,
                'is_default'    => true,
                'is_active'     => true,
            ],
            [
                'code'          => 'EUR',
                'name'          => 'Euro',
                'symbol'        => '€',
                'exchange_rate' => 0.921000,
                'is_default'    => false,
                'is_active'     => true,
            ],
            [
                'code'          => 'GBP',
                'name'          => 'British Pound',
                'symbol'        => '£',
                'exchange_rate' => 0.786000,
                'is_default'    => false,
                'is_active'     => true,
            ],
            [
                'code'          => 'AED',
                'name'          => 'UAE Dirham',
                'symbol'        => 'AED',
                'exchange_rate' => 3.673000,
                'is_default'    => false,
                'is_active'     => true,
            ],
            [
                'code'          => 'CHF',
                'name'          => 'Swiss Franc',
                'symbol'        => 'CHF',
                'exchange_rate' => 0.896000,
                'is_default'    => false,
                'is_active'     => true,
            ],
            [
                'code'          => 'SGD',
                'name'          => 'Singapore Dollar',
                'symbol'        => 'S$',
                'exchange_rate' => 1.340000,
                'is_default'    => false,
                'is_active'     => true,
            ],
            [
                'code'          => 'HKD',
                'name'          => 'Hong Kong Dollar',
                'symbol'        => 'HK$',
                'exchange_rate' => 7.820000,
                'is_default'    => false,
                'is_active'     => true,
            ],
            [
                'code'          => 'THB',
                'name'          => 'Thai Baht',
                'symbol'        => '฿',
                'exchange_rate' => 35.200000,
                'is_default'    => false,
                'is_active'     => false,  // Active by admin choice
            ],
        ];

        foreach ($currencies as $data) {
            Currency::updateOrCreate(['code' => $data['code']], $data);
        }

        $this->command->info('✅  ' . count($currencies) . ' currencies seeded.');
    }
}
