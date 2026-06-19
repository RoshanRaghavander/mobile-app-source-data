<?php

namespace Database\Seeders\Admin;

use Illuminate\Database\Seeder;
use App\Models\Admin\AppSettings;

class AppSettingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $data = [
            'version'                    => '2.4.0',
            'splash_screen_image'        => 'seeder/splash_screen.png',
            'url_title'                  => 'App Urls',
            'android_url'                => 'https://play.google.com/store',
            'iso_url'                    => 'https://www.apple.com/app-store',
            'vendor_version'             => '1.2.0',
            'vendor_splash_screen_image' => 'seeder/vendor_splash_screen.png',
            'created_at'                 => date('Y-m-d H:i:s'),
            'updated_at'                 => date('Y-m-d H:i:s'),
        ];


        AppSettings::firstOrCreate($data);

    }
}
