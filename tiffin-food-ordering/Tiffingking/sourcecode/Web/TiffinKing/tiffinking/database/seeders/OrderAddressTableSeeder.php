<?php

namespace Database\Seeders;

use App\Models\OrderAddress;
use Dipokhalder\EnvEditor\EnvEditor;
use Illuminate\Database\Seeder;

class OrderAddressTableSeeder extends Seeder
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
            OrderAddress::insert([
                [
                    'order_id'     => 1,
                    'user_id'      => 3,
                    'name'         => "INILABS",
                    'address'      => "Mirpur 2, Dhaka Bangladesh",
                    'area'         => "Mirpur",
                    'country_code' => "+880",
                    'phone'        => "1254875856",
                    'created_at'   => now()->subDays(8)->toDateTimeString(),
                    'updated_at'   => now()->subDays(8)->toDateTimeString(),
                ],
                [
                    'order_id'     => 2,
                    'user_id'      => 3,
                    'name'         => "INILABS",
                    'address'      => "Mirpur 2, Dhaka Bangladesh",
                    'area'         => "Mirpur",
                    'country_code' => "+880",
                    'phone'        => "1254875856",
                    'created_at'   => now()->subDays(8)->toDateTimeString(),
                    'updated_at'   => now()->subDays(8)->toDateTimeString(),
                ],
                [
                    'order_id'     => 3,
                    'user_id'      => 3,
                    'name'         => "INILABS",
                    'address'      => "Mirpur 2, Dhaka Bangladesh",
                    'area'         => "Mirpur",
                    'country_code' => "+880",
                    'phone'        => "1254875856",
                    'created_at'   => now()->subDays(1)->toDateTimeString(),
                    'updated_at'   => now()->subDays(1)->toDateTimeString(),
                ],
                [
                    'order_id'     => 4,
                    'user_id'      => 1,
                    'name'         => "INILABS",
                    'address'      => "Mirpur 2, Dhaka Bangladesh",
                    'area'         => "Mirpur",
                    'country_code' => "+880",
                    'phone'        => "1254875855",
                    'created_at'   => now()->subDays(8)->toDateTimeString(),
                    'updated_at'   => now()->subDays(8)->toDateTimeString(),
                ],
                [
                    'order_id'     => 5,
                    'user_id'      => 1,
                    'name'         => "INILABS",
                    'address'      => "Mirpur 2, Dhaka Bangladesh",
                    'area'         => "Mirpur",
                    'country_code' => "+880",
                    'phone'        => "1254875855",
                    'created_at'   => now()->subDays(1)->toDateTimeString(),
                    'updated_at'   => now()->subDays(1)->toDateTimeString(),
                ],
                [
                    'order_id'     => 6,
                    'user_id'      => 2,
                    'name'         => "INILABS",
                    'address'      => "Mirpur 2, Dhaka Bangladesh",
                    'area'         => "Mirpur",
                    'country_code' => "+880",
                    'phone'        => "1254875857",
                    'created_at'   => now()->subDays(1)->toDateTimeString(),
                    'updated_at'   => now()->subDays(1)->toDateTimeString(),
                ],
            ]);
        }
    }
}