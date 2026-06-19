<?php

namespace Database\Seeders;

use App\Models\Transaction;
use Dipokhalder\EnvEditor\EnvEditor;
use Illuminate\Database\Seeder;

class TransactionTableSeeder extends Seeder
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
            Transaction::insert([
                [
                    'sign'           => '+',
                    'order_id'       => 2,
                    'transaction_no' => '2506021306181FMOOkKff0LFXqJ',
                    'amount'         => 53.380000,
                    'payment_method' => 'sslcommerz',
                    'type'           => 'payment',
                    'created_at'     => now()->subDays(8)->toDateTimeString(),
                    'updated_at'     => now()->subDays(8)->toDateTimeString()
                ],
                [
                    'sign'           => '-',
                    'order_id'       => 2,
                    'transaction_no' => '102904331013941',
                    'amount'         => 53.380000,
                    'payment_method' => 'credit',
                    'type'           => 'cash_back',
                    'created_at'     => now()->subDays(8)->toDateTimeString(),
                    'updated_at'     => now()->subDays(8)->toDateTimeString()
                ],
                [
                    'sign'           => '+',
                    'order_id'       => 3,
                    'transaction_no' => 'txn_3RVSp8GAN8SIuxA71e8MYdB3',
                    'amount'         => 88.380000,
                    'payment_method' => 'stripe',
                    'type'           => 'payment',
                    'created_at'     => now()->subDays(1)->toDateTimeString(),
                    'updated_at'     => now()->subDays(1)->toDateTimeString()
                ],
            ]);
        }
    }
}