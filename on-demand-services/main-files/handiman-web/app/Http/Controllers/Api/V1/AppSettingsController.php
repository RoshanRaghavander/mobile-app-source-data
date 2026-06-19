<?php

namespace App\Http\Controllers\Api\V1;

use Exception;
use App\Constants\GlobalConst;
use App\Models\Admin\Language;
use App\Models\Admin\AppSettings;
use App\Models\Admin\BasicSettings;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Route;
use App\Models\Admin\AppOnboardScreens;
use App\Http\Resources\SplashScreenResource;
use App\Http\Resources\OnboardScreenResource;
use App\Http\Helpers\Api\Helpers as ApiResponse;

class AppSettingsController extends Controller
{

    /**
     * Basic Settings Data Fetch
     *
     * @method GET
     * @return \Illuminate\Http\Response
    */

    public function basicSettings()
    {


        $app_url = AppSettings::get()->map(function($url){
            return[
                'id' => $url->id,
                'android_url' => $url->android_url,
                'iso_url' => $url->iso_url,
                'created_at' => $url->created_at,
                'updated_at' => $url->updated_at,
            ];
        })->first();

        $splash_screen_user = AppSettings::get()->map(function($splash_screen){
            return[
                'id' => $splash_screen->id,
                'splash_screen_image' => $splash_screen->splash_screen_image,
                'version' => $splash_screen->version,
                'created_at' => $splash_screen->created_at,
                'updated_at' => $splash_screen->updated_at,
            ];
        })->first();

        $splash_screen_vendor = AppSettings::get()->map(function($splash_screen){
            return[
                'id' => $splash_screen->id,
                'splash_screen_image' => $splash_screen->vendor_splash_screen_image,
                'version' => $splash_screen->vendor_version,
                'created_at' => $splash_screen->created_at,
                'updated_at' => $splash_screen->updated_at,
            ];
        })->first();


        $onboard_screen_user = AppOnboardScreens::where('type',GlobalConst::USER)->orderByDesc('id')->where('status',1)->get()->map(function($data){
            return[
                'id' => $data->id,
                'title' => $data->title,
                'sub_title' => $data->sub_title,
                'image' => $data->image,
                'status' => $data->status,
                'created_at' => $data->created_at,
                'updated_at' => $data->updated_at,
            ];

        });
        $onboard_screen_vendor = AppOnboardScreens::where('type',GlobalConst::VENDOR)->orderByDesc('id')->where('status',1)->get()->map(function($data){
            return[
                'id' => $data->id,
                'title' => $data->title,
                'sub_title' => $data->sub_title,
                'image' => $data->image,
                'status' => $data->status,
                'created_at' => $data->created_at,
                'updated_at' => $data->updated_at,
            ];

        });

        $user_app_settings = [
            'splash_screen'     => $splash_screen_user,
            'onboard_screen'    => $onboard_screen_user,
        ];
        $vendor_app_settings = [
            'splash_screen'     => $splash_screen_vendor,
            'onboard_screen'    => $onboard_screen_vendor,
        ];

        $app_settings = [
            'user'          => (object) $user_app_settings,
            'vendor'         => (object) $vendor_app_settings,
            // 'merchant'      => (object) $merchant_app_settings,
        ];

        $all_logo = BasicSettings::select('site_logo_dark', 'site_logo', 'site_fav_dark', 'site_fav')->first();

        $data =[
            'base_url'          => get_asset_url('/'),
            'image_path'        => files_asset_path_basename('app-images'),
            'logo_image_path'   => files_asset_path_basename('image-assets'),
            'default_logo_path' => files_asset_path_basename('default'),
            'all_logo'          => $all_logo,
            'app_url'           => (object)$app_url,
            'app_settings'      => (object)$app_settings,
        ];

        $message = ['success' =>  [__('Data fetch successfully')]];
        return ApiResponse::success($message, $data);

    }




    public function language()
    {
        try{
            $api_languages = get_api_languages();
        }catch(Exception $e) {
            $error = ['error'=>[$e->getMessage()]];
            return ApiResponse::error($error);
        }
        $data =[
            'languages' => $api_languages,
        ];
        $message =  ['success'=>[__('Language Data Fetch Successfully')]];
        return ApiResponse::success($message, $data);
    }

}
