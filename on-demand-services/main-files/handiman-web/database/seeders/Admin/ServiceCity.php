<?php

namespace Database\Seeders\Admin;

use App\Models\Admin\City;
use Illuminate\Database\Seeder;

class ServiceCity extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        /* `handiman`.`cities` */
        $cities = array(
            array('id' => '1','admin_id' => '1','state_id' => '1','name' => 'Clanton','slug' => 'clanton','status' => '1','created_at' => '2023-11-02 05:13:32','updated_at' => '2023-11-02 05:13:32'),
            array('id' => '2','admin_id' => '2','state_id' => '2','name' => 'Seward','slug' => 'seward','status' => '1','created_at' => '2023-11-02 05:14:22','updated_at' => '2023-11-02 05:14:22'),
            array('id' => '3','admin_id' => '1','state_id' => '3','name' => 'Babylon','slug' => 'babylon','status' => '1','created_at' => '2023-12-26 09:39:07','updated_at' => '2023-12-26 09:39:07'),
            array('id' => '4','admin_id' => '1','state_id' => '8','name' => 'Nome','slug' => 'nome','status' => '1','created_at' => '2024-01-25 10:07:39','updated_at' => '2024-01-25 10:07:39'),
            array('id' => '5','admin_id' => '1','state_id' => '4','name' => 'Sitka','slug' => 'sitka','status' => '1','created_at' => '2024-01-25 10:07:52','updated_at' => '2024-01-25 10:07:52'),
            array('id' => '6','admin_id' => '1','state_id' => '5','name' => 'Valdez','slug' => 'valdez','status' => '1','created_at' => '2024-01-25 10:08:19','updated_at' => '2024-01-25 10:08:19'),
            array('id' => '7','admin_id' => '1','state_id' => '6','name' => 'Clifton','slug' => 'clifton','status' => '1','created_at' => '2024-01-25 10:08:39','updated_at' => '2024-01-25 10:08:39'),
            array('id' => '8','admin_id' => '1','state_id' => '5','name' => 'Globe','slug' => 'globe','status' => '1','created_at' => '2024-01-25 10:08:56','updated_at' => '2024-01-25 10:08:56'),
            array('id' => '9','admin_id' => '1','state_id' => '4','name' => 'Kingman','slug' => 'kingman','status' => '1','created_at' => '2024-01-25 10:09:11','updated_at' => '2024-01-25 10:09:11'),
            array('id' => '10','admin_id' => '1','state_id' => '3','name' => 'Oraibi','slug' => 'oraibi','status' => '1','created_at' => '2024-01-25 10:09:24','updated_at' => '2024-01-25 10:09:24'),
            array('id' => '11','admin_id' => '1','state_id' => '6','name' => 'Yuma','slug' => 'yuma','status' => '1','created_at' => '2024-01-25 10:10:20','updated_at' => '2024-01-25 10:10:20')
          );

          City::insert($cities);
    }
}
