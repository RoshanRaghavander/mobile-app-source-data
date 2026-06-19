<?php

namespace Database\Seeders\Update;

use Exception;
use Illuminate\Database\Seeder;
use App\Models\Admin\BasicSettings;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class BasicSettingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()

    {
        $data = [
            'version'  => "2.3.0",
            'admin_prefix' => "admin",
        ];
        $basicSettings = BasicSettings::first();
        $basicSettings->update($data);

        //update language values
        try{
            update_project_localization_data();
        }catch(Exception $e) {}
    }
}
