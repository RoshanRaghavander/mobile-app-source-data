<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\OrderTax;
use Dipokhalder\EnvEditor\EnvEditor;

class OrderTaxTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $envService = new EnvEditor();
        if ($envService->getValue('DEMO')) {
            OrderTax::insert([
                [
                    'order_id'               => 1,
                    'item_id'                => 1,
                    'tax_id'                 => 1,
                    'name'                   => "VAT-5",
                    'code'                   => "VAT-5%",
                    'tax_rate'               => 5.000000,
                    'tax_amount'             => 0.125000,
                    'created_at'             => now()->subDays(8)->toDateTimeString(),
                    'updated_at'             => now()->subDays(8)->toDateTimeString()
                ],
                [
                    'order_id'               => 2,
                    'item_id'                => 1,
                    'tax_id'                 => 1,
                    'name'                   => "VAT-5",
                    'code'                   => "VAT-5%",
                    'tax_rate'               => 5.000000,
                    'tax_amount'             => 0.125000,
                    'created_at'             => now()->subDays(8)->toDateTimeString(),
                    'updated_at'             => now()->subDays(8)->toDateTimeString()
                ],
                [
                    'order_id'               => 3,
                    'item_id'                => 1,
                    'tax_id'                 => 1,
                    'name'                   => "VAT-5",
                    'code'                   => "VAT-5%",
                    'tax_rate'               => 5.000000,
                    'tax_amount'             => 0.125000,
                    'created_at'             => now()->subDays(1)->toDateTimeString(),
                    'updated_at'             => now()->subDays(1)->toDateTimeString()
                ],
                [
                    'order_id'               => 4,
                    'item_id'                => 1,
                    'tax_id'                 => 1,
                    'name'                   => "VAT-5",
                    'code'                   => "VAT-5%",
                    'tax_rate'               => 5.000000,
                    'tax_amount'             => 0.125000,
                    'created_at'             => now()->subDays(8)->toDateTimeString(),
                    'updated_at'             => now()->subDays(8)->toDateTimeString()
                ],
                [
                    'order_id'               => 5,
                    'item_id'                => 1,
                    'tax_id'                 => 1,
                    'name'                   => "VAT-5",
                    'code'                   => "VAT-5%",
                    'tax_rate'               => 5.000000,
                    'tax_amount'             => 0.125000,
                    'created_at'             => now()->subDays(1)->toDateTimeString(),
                    'updated_at'             => now()->subDays(1)->toDateTimeString()
                ],
                [
                    'order_id'               => 6,
                    'item_id'                => 1,
                    'tax_id'                 => 1,
                    'name'                   => "VAT-5",
                    'code'                   => "VAT-5%",
                    'tax_rate'               => 5.000000,
                    'tax_amount'             => 0.125000,
                    'created_at'             => now()->subDays(1)->toDateTimeString(),
                    'updated_at'             => now()->subDays(1)->toDateTimeString()
                ],
            ]);
        }
    }
}