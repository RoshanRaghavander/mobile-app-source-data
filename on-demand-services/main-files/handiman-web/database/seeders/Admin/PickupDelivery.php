<?php

namespace Database\Seeders\Admin;

use App\Models\Admin\PickupdeleveryCharge;
use Illuminate\Database\Seeder;


class PickupDelivery extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $data = [
            'pickup_fixed_charge'=> 5,
            'pickup_percent_charge'=>5,
            'delivery_fixed_charge'=>5,
            'delivery_percent_charge'=>5,
        ];

        PickupdeleveryCharge::create($data);
    }
}
