<?php

namespace Database\Seeders\Admin;

use App\Models\Admin\ServiceState as AdminServiceState;
use Illuminate\Database\Seeder;

class ServiceState extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        /* `handiman`.`service_states` */
        $service_states = array(
            array('id' => '1','admin_id' => '1','name' => 'Alabama','slug' => 'alabama','status' => '1','created_at' => '2023-11-02 05:12:20','updated_at' => '2023-11-02 05:12:20'),
            array('id' => '2','admin_id' => '1','name' => 'Alaska','slug' => 'alaska','status' => '1','created_at' => '2023-11-02 05:12:36','updated_at' => '2023-11-02 05:12:36'),
            array('id' => '3','admin_id' => '1','name' => 'California','slug' => 'california','status' => '1','created_at' => '2023-12-26 09:32:38','updated_at' => '2023-12-26 09:32:38'),
            array('id' => '4','admin_id' => '1','name' => 'Dothan','slug' => 'dothan','status' => '1','created_at' => '2024-01-25 10:04:07','updated_at' => '2024-01-25 10:04:07'),
            array('id' => '5','admin_id' => '1','name' => 'Florence','slug' => 'florence','status' => '1','created_at' => '2024-01-25 10:04:17','updated_at' => '2024-01-25 10:04:17'),
            array('id' => '6','admin_id' => '1','name' => 'Jasper','slug' => 'jasper','status' => '1','created_at' => '2024-01-25 10:04:27','updated_at' => '2024-01-25 10:04:27'),
            array('id' => '7','admin_id' => '1','name' => 'Ozark','slug' => 'ozark','status' => '1','created_at' => '2024-01-25 10:04:53','updated_at' => '2024-01-25 10:04:53'),
            array('id' => '8','admin_id' => '1','name' => 'Troy','slug' => 'troy','status' => '1','created_at' => '2024-01-25 10:05:04','updated_at' => '2024-01-25 10:05:04')
          );

          AdminServiceState::insert($service_states);
    }
}
