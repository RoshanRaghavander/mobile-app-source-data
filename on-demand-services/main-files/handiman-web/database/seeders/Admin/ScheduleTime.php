<?php

namespace Database\Seeders\Admin;

use App\Models\Admin\ScheduleTime as AdminScheduleTime;
use Illuminate\Database\Seeder;

class ScheduleTime extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        /* `handiman`.`schedule_times` */
        $schedule_times = array(
            array('id' => '9','start_time' => '09:00:00','end_time' => '10:00:00','admin_id' => '1','status' => '1','created_at' => '2024-02-26 10:38:50','updated_at' => '2024-02-26 10:38:50'),
            array('id' => '10','start_time' => '10:00:00','end_time' => '11:00:00','admin_id' => '1','status' => '1','created_at' => '2024-02-23 10:46:14','updated_at' => '2024-02-23 10:46:14'),
            array('id' => '11','start_time' => '11:00:00','end_time' => '12:00:00','admin_id' => '1','status' => '1','created_at' => '2024-02-23 10:50:58','updated_at' => '2024-02-23 10:50:58'),
            array('id' => '12','start_time' => '12:00:00','end_time' => '13:00:00','admin_id' => '1','status' => '1','created_at' => '2024-02-23 11:02:27','updated_at' => '2024-02-23 11:02:27'),
            array('id' => '13','start_time' => '14:00:00','end_time' => '15:00:00','admin_id' => '1','status' => '1','created_at' => '2024-02-23 11:55:51','updated_at' => '2024-02-23 11:55:51'),
            array('id' => '14','start_time' => '20:00:00','end_time' => '21:00:00','admin_id' => '1','status' => '1','created_at' => '2024-02-23 12:15:05','updated_at' => '2024-02-23 12:15:05')
          );

          AdminScheduleTime::insert($schedule_times);
    }
}
