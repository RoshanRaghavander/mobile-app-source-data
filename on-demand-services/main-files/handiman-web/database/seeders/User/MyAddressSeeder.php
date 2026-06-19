<?php

namespace Database\Seeders\User;

use App\Models\MyAddress;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MyAddressSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $my_addresses = array(
            array('user_id' => '1','address' => 'Clifton, Arizona, USA','landmark' => 'Flat # E1 (1th Floor), House # 1218, Avenue # 19','address_type' => 'Home','mobile' => '18143511182','google_map' => 'https://appdevs.net/','created_at' => '2024-02-22 07:26:13','updated_at' => '2024-02-23 04:11:43'),
            array('user_id' => '1','address' => 'Harrison, Arkansas, USA','landmark' => 'Road: 5, Flat: 3253','address_type' => 'Work','mobile' => '14845691983','google_map' => 'https://appdevs.net/','created_at' => '2024-02-22 10:50:13','updated_at' => '2024-02-23 04:14:39')
        );

        MyAddress::insert($my_addresses);

    }
}
