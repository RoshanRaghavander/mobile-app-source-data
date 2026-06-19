<?php

namespace Database\Seeders\Admin;

use App\Models\Admin\AppOnboardScreens;
use Illuminate\Database\Seeder;

class OnboardScreenSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        /* `check_handiman`.`app_onboard_screens` */
        $app_onboard_screens = array(
            array('id' => '1','title' => 'Qualityful Service','sub_title' => 'The easy, reliable way to take care of your home. The quality you expect, the service you deserve! Get the best handiman service anytime anywher','image' => 'c06b29ed-9e6d-4b21-b914-cafd7afb7754.webp','status' => '1','last_edit_by' => '1','created_at' => '2023-11-11 15:31:45','updated_at' => '2024-02-28 16:43:33','type' => 'USER'),
            array('id' => '2','title' => 'Take Care Your Home','sub_title' => 'The easy, reliable way to take care of your home. The quality you expect, the service you deserve! Get the best handiman service anytime anywhere.','image' => 'e79b073d-78ab-4db1-b1c8-451ef431ddfa.webp','status' => '1','last_edit_by' => '1','created_at' => '2023-11-11 15:32:22','updated_at' => '2024-02-28 16:43:15','type' => 'USER'),
            array('id' => '3','title' => 'Get Handiman Service','sub_title' => 'The easy, reliable way to take care of your home. The quality you expect, the service you deserve! Get the best handiman service anytime anywhere.','image' => '9d8bdc80-c74c-42a4-bb8b-1be6eda3c764.webp','status' => '1','last_edit_by' => '1','created_at' => '2024-01-13 05:17:27','updated_at' => '2024-02-28 16:42:58','type' => 'USER'),
            array('id' => '4','title' => 'Earn money by providing Service','sub_title' => 'Earn money by offering your professional services, solving problems, and meeting client needs efficiently. Build your income through exceptional service delivery and client satisfaction.','image' => 'b8d7274e-f0fa-4a31-8b0e-5a250e483119.webp','status' => '1','last_edit_by' => '1','created_at' => '2024-06-14 16:35:00','updated_at' => '2024-06-14 16:35:00','type' => 'VENDOR')

        );

        AppOnboardScreens::insert($app_onboard_screens);
    }
}
