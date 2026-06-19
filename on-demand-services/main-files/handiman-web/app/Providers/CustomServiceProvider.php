<?php

namespace App\Providers;

use Exception;
use App\Models\User;
use App\Constants\GlobalConst;
use App\Models\Admin\Currency;
use App\Models\Admin\Language;
use App\Models\Admin\Extension;
use App\Models\UserSupportTicket;
use App\Models\Admin\BasicSettings;
use Illuminate\Support\ServiceProvider;
use App\Models\Admin\SystemMaintenances;
use App\Providers\Admin\CurrencyProvider;
use App\Providers\Admin\BasicSettingsProvider;
use App\Providers\Admin\ExtensionProvider;

class CustomServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        try{
            // $default_language = Language::where('status',GlobalConst::ACTIVE)->first();
            $basic_settings = BasicSettings::first();
            $view_share = [];
            $view_share['basic_settings']               = BasicSettings::first();
            $view_share['default_currency']             = Currency::default();
            $view_share['__languages']                  = Language::get();
            $view_share['all_user_count']               = User::count();
            $view_share['email_verified_user_count']    = User::where('email_verified', 1)->count();
            $view_share['kyc_verified_user_count']      = User::where('kyc_verified', 1)->count();
            $view_share['default_currency']             = Currency::default();
            $view_share['__extensions']                 = Extension::get();
            $view_share['pending_ticket_count']         = UserSupportTicket::pending()->get()->count();
            $view_share['system_maintenance']           = SystemMaintenances::first();
            view()->share($view_share);


            $this->app->bind(BasicSettingsProvider::class, function () use ($view_share) {
                return new BasicSettingsProvider($view_share['basic_settings']);
            });
            $this->app->bind(CurrencyProvider::class, function () use ($view_share) {
                return new CurrencyProvider($view_share['default_currency']);
            });
            $this->app->bind(ExtensionProvider::class, function () use ($view_share) {
                return new ExtensionProvider($view_share['__extensions']);
            });

            if($this->app->environment('production') || $basic_settings->force_ssl == 1) {
                \URL::forceScheme('https');
            }
        }catch(Exception $e) {
            //
        }
    }
}
