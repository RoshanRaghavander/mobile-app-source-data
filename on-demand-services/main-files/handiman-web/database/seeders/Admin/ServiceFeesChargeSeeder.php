<?php

namespace Database\Seeders\Admin;

use Illuminate\Database\Seeder;
use App\Models\Admin\ServiceCategory;
use App\Models\Admin\ServiceFeesCharge;

class ServiceFeesChargeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $service_fees = ServiceCategory::get();
        $data = [];
        foreach($service_fees as $item) {
            $data[] = [
                'category_id'           => $item->id,
                'vendor_fixed_charge'   => 5,
                'vendor_percent_charge' => 5,
                'user_fixed_charge'     => 5,
                'user_percent_charge'   => 5,

            ];
        }

        ServiceFeesCharge::insert($data);
    }
}
