<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Database\Seeders\User\UserSeeder;
use Database\Seeders\Admin\BlogSeeder;
use Database\Seeders\Admin\RoleSeeder;
use Database\Seeders\Admin\AdminSeeder;
use Database\Seeders\Admin\ServiceCity;
use Database\Seeders\Admin\ScheduleTime;
use Database\Seeders\Admin\ServiceState;
use Database\Seeders\Admin\VendorService;
use Database\Seeders\Vendor\VendorSeeder;
use Database\Seeders\Admin\CurrencySeeder;
use Database\Seeders\Admin\LanguageSeeder;
use Database\Seeders\Admin\PickupDelivery;
use Database\Seeders\Admin\SetupKycSeeder;
use Database\Seeders\Admin\SetupSeoSeeder;
use Database\Seeders\User\MyAddressSeeder;
use Database\Seeders\Admin\ExtensionSeeder;
use Database\Seeders\Admin\ServiceCategory;
use Database\Seeders\Admin\SetupPageSeeder;
use Database\Seeders\User\UserWalletSeeder;
use Database\Seeders\Admin\UsefulLinkSeeder;
use Database\Seeders\Admin\AppSettingsSeeder;
use Database\Seeders\Admin\AdminHasRoleSeeder;
use Database\Seeders\Admin\SiteSectionsSeeder;
use Database\Seeders\Admin\BasicSettingsSeeder;
use Database\Seeders\Admin\OnboardScreenSeeder;
use Database\Seeders\Vendor\VendorWalletSeeder;
use Database\Seeders\Admin\PaymentGatewaySeeder;
use Database\Seeders\Admin\SectionHasPageSeeder;
use Database\Seeders\Admin\ServiceFeesChargeSeeder;
use Database\Seeders\Admin\SystemMaintenanceSeeder;
use Database\Seeders\Admin\TransactionSettingSeeder;
use Database\Seeders\Vendor\ServiceDateTimeschedule;
use Database\Seeders\Admin\Fresh\FreshSiteSectionSeeder;
use Database\Seeders\Admin\Fresh\ExtensionSeeder as FreshExtensionSeeder;
use Database\Seeders\Admin\Fresh\BasicSettingsSeeder as FreshBasicSettingsSeeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {


        // Fresh Seeder

        $this->call([
            AdminSeeder::class,
            RoleSeeder::class,
            CurrencySeeder::class,
            FreshBasicSettingsSeeder::class,
            SetupSeoSeeder::class,
            AppSettingsSeeder::class,
            FreshSiteSectionSeeder::class,
            SetupKycSeeder::class,
            FreshExtensionSeeder::class,
            AdminHasRoleSeeder::class,
            SetupPageSeeder::class,
            PaymentGatewaySeeder::class,
            PickupDelivery::class,
            LanguageSeeder::class,
            UsefulLinkSeeder::class,
            SystemMaintenanceSeeder::class,
            OnboardScreenSeeder::class,
            SectionHasPageSeeder::class,
        ]);


        // Demo Seeder

        // $this->call([
        //     AdminSeeder::class,
        //     RoleSeeder::class,
        //     CurrencySeeder::class,
        //     BasicSettingsSeeder::class,
        //     SetupSeoSeeder::class,
        //     AppSettingsSeeder::class,
        //     SiteSectionsSeeder::class,
        //     SetupKycSeeder::class,
        //     ExtensionSeeder::class,
        //     AdminHasRoleSeeder::class,
        //     UserSeeder::class,
        //     UserWalletSeeder::class,
        //     MyAddressSeeder::class,
        //     SetupPageSeeder::class,
        //     VendorSeeder::class,
        //     VendorWalletSeeder::class,
        //     PaymentGatewaySeeder::class,
        //     PickupDelivery::class,
        //     LanguageSeeder::class,
        //     ScheduleTime::class,
        //     ServiceState::class,
        //     ServiceCity::class,
        //     ServiceCategory::class,
        //     ServiceFeesChargeSeeder::class,
        //     VendorService::class,
        //     ServiceDateTimeschedule::class,
        //     BlogSeeder::class,
        //     UsefulLinkSeeder::class,
        //     OnboardScreenSeeder::class,
        //     SystemMaintenanceSeeder::class,
        //     SectionHasPageSeeder::class,
        // ]);


    }
}
