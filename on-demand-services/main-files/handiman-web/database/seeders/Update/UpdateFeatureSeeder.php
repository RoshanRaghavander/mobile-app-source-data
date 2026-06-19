<?php

namespace Database\Seeders\Update;

use Exception;
use Illuminate\Database\Seeder;
use App\Models\Admin\AppSettings;
use App\Models\Admin\BasicSettings;
use Illuminate\Support\Facades\File;
use Database\Seeders\Update\SocialCredentials;
use Database\Seeders\Admin\SectionHasPageSeeder;
use Database\Seeders\Update\BasicSettingsSeeder;
use Database\Seeders\Update\PaymentGatewaySeeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class UpdateFeatureSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //version Update Seeders
        $this->call([
            AppSettingsSeeder::class,
            BasicSettingsSeeder::class,
            ExtentionSeeder::class,
        ]);

    }


    /**
     * copy direcotry public to storage folder
     */
    public function copyDirPubToStor()
    {
        File::copyDirectory(public_path('backend'), rtrim(storage_path()).'/app/public/backend');
        File::copyDirectory(public_path('frontend'), rtrim(storage_path()).'/app/public/frontend');
        File::copyDirectory(public_path('fileholder'), rtrim(storage_path()).'/app/public/fileholder');
        File::copyDirectory(public_path('error-images'), rtrim(storage_path()).'/app/public/error-images');

        try{
            // delete root index.php file
            File::delete(base_path('index.php'));
        }catch(Exception){
            //
        }
    }
}
