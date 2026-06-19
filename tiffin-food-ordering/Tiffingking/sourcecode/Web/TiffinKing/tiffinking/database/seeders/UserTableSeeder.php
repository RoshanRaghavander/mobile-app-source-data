<?php

namespace Database\Seeders;

use App\Enums\Ask;
use App\Models\Address;
use App\Enums\Role as EnumRole;
use Dipokhalder\EnvEditor\EnvEditor;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Enums\Status;


class UserTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $envService = new EnvEditor();
        $admin      = User::create([
            'name'              => 'John Doe',
            'email'             => 'admin@example.com',
            'phone'             => '1254875855',
            'username'          => 'admin',
            'email_verified_at' => now(),
            'password'          => bcrypt('123456'),
            'status'            => Status::ACTIVE,
            'balance'            => 0.000000,
            'country_code'      => '+880',
            'is_guest'          => Ask::NO
        ]);
        $admin->assignRole(EnumRole::ADMIN);

        if ($envService->getValue('DEMO')) {
            Address::create([
                'name'         => 'INILABS',
                'address'      => 'Mirpur 2, Dhaka Bangladesh',
                'country_code' => '+880',
                'phone'        => '1254875855',
                'area_id'      => 1,
                'user_id'      => $admin->id,
            ]);
        }

        $customer = User::create([
            'name'              => 'Walking Customer',
            'email'             => 'walkingcustomer@example.com',
            'phone'             => '1254875857',
            'username'          => 'default-customer',
            'email_verified_at' => now(),
            'password'          => bcrypt('123456'),
            'status'            => Status::ACTIVE,
            'balance'            => 0.000000,
            'country_code'      => '+880',
            'is_guest'          => Ask::NO
        ]);
        $customer->assignRole(EnumRole::CUSTOMER);

        if ($envService->getValue('DEMO')) {
            Address::create([
                'name'         => 'INILABS',
                'address'      => 'Mirpur 2, Dhaka Bangladesh',
                'country_code' => '+880',
                'phone'        => '1254875857',
                'area_id'      => 1,
                'user_id'      => $customer->id,
            ]);
        }

        if ($envService->getValue('DEMO')) {
            $customerOne = User::create([
                'name'              => 'Will Smith',
                'email'             => 'customer@example.com',
                'phone'             => '1254875856',
                'username'          => 'will-smith',
                'email_verified_at' => now(),
                'password'          => bcrypt('123456'),
                'status'            => Status::ACTIVE,
                'balance'            => 53.380000,
                'country_code'      => '+880',
                'is_guest'          => Ask::NO
            ]);
            $customerOne->assignRole(EnumRole::CUSTOMER);
            Address::create([
                'name'         => 'INILABS',
                'address'      => 'Mirpur 2, Dhaka Bangladesh',
                'country_code' => '+880',
                'phone'        => '1254875856',
                'area_id'      => 1,
                'user_id'      => $customerOne->id,
            ]);

            $DeliveryBoyOne = User::create([
                'name'              => 'Kawsar Uddin',
                'email'             => 'deliveryboy@example.com',
                'phone'             => '1244444333',
                'username'          => 'kawsar-uddin131',
                'email_verified_at' => now(),
                'password'          => bcrypt('123456'),
                'status'            => Status::ACTIVE,
                'balance'           => 0.000000,
                'country_code'      => '+880',
                'is_guest'          => Ask::NO
            ]);
            $DeliveryBoyOne->assignRole(EnumRole::DELIVERY_BOY);
            Address::create([
                'name'         => 'INILABS',
                'address'      => 'Mirpur 2, Dhaka Bangladesh',
                'country_code' => '+880',
                'phone'        => '1254875855',
                'area_id'      => 1,
                'user_id'      => $DeliveryBoyOne->id,
            ]);

            $DeliveryBoyTwo = User::create([
                'name'              => 'Heron Khan',
                'email'             => 'heron@example.com',
                'phone'             => '1256444322',
                'username'          => 'heron-khan131',
                'email_verified_at' => now(),
                'password'          => bcrypt('123456'),
                'status'            => Status::ACTIVE,
                'balance'           => 0.000000,
                'country_code'      => '+880',
                'is_guest'          => Ask::NO
            ]);
            $DeliveryBoyTwo->assignRole(EnumRole::DELIVERY_BOY);
            Address::create([
                'name'         => 'INILABS',
                'address'      => 'Mirpur 2, Dhaka Bangladesh',
                'country_code' => '+880',
                'phone'        => '1256444322',
                'area_id'      => 1,
                'user_id'      => $DeliveryBoyTwo->id,
            ]);

            $DeliveryBoyThree = User::create([
                'name'              => 'Nur Mahmud',
                'email'             => 'nurmahmud@example.com',
                'phone'             => '12555555311',
                'username'          => 'nur-mahmud123',
                'email_verified_at' => now(),
                'password'          => bcrypt('123456'),
                'status'            => Status::ACTIVE,
                'balance'           => 0.000000,
                'country_code'      => '+880',
                'is_guest'          => Ask::NO
            ]);
            $DeliveryBoyThree->assignRole(EnumRole::DELIVERY_BOY);
            Address::create([
                'name'         => 'INILABS',
                'address'      => 'Mirpur 2, Dhaka Bangladesh',
                'country_code' => '+880',
                'phone'        => '12555555311',
                'area_id'      => 1,
                'user_id'      => $DeliveryBoyThree->id,
            ]);

            $employeeOne = User::create([
                'name'              => 'Kiron Khan',
                'email'             => 'manager@example.com',
                'phone'             => '1275113453',
                'username'          => 'kiron-khan1313',
                'email_verified_at' => now(),
                'password'          => bcrypt('123456'),
                'status'            => Status::ACTIVE,
                'balance'            => 0.000000,
                'country_code'      => '+880',
                'is_guest'          => Ask::NO
            ]);
            $employeeOne->assignRole(EnumRole::MANAGER);
            Address::create([
                'name'         => 'INILABS',
                'address'      => 'Mirpur 2, Dhaka Bangladesh',
                'country_code' => '+880',
                'phone'        => '1275113453',
                'area_id'      => 1,
                'user_id'      => $employeeOne->id,
            ]);

            $employeeTwo = User::create([
                'name'              => 'Shohag Ali',
                'email'             => 'shohag@example.com',
                'phone'             => '1257651433',
                'username'          => 'shohag-ali3324',
                'email_verified_at' => now(),
                'password'          => bcrypt('123456'),
                'status'            => Status::ACTIVE,
                'balance'            => 0.000000,
                'country_code'      => '+880',
                'is_guest'          => Ask::NO
            ]);
            $employeeTwo->assignRole(EnumRole::MANAGER);
            Address::create([
                'name'         => 'INILABS',
                'address'      => 'Mirpur 2, Dhaka Bangladesh',
                'country_code' => '+880',
                'phone'        => '1257651433',
                'area_id'      => 1,
                'user_id'      => $employeeTwo->id,
            ]);

            $posOperatorOne = User::create([
                'name'              => 'Farha Israt ',
                'email'             => 'posoperator@example.com',
                'phone'             => '156823641',
                'username'          => 'farha-istat343',
                'email_verified_at' => now(),
                'password'          => bcrypt('123456'),
                'status'            => Status::ACTIVE,
                'balance'            => 0.000000,
                'country_code'      => '+880',
                'is_guest'          => Ask::NO
            ]);
            $posOperatorOne->assignRole(EnumRole::POS_OPERATOR);
            Address::create([
                'name'         => 'INILABS',
                'address'      => 'Mirpur 2, Dhaka Bangladesh',
                'country_code' => '+880',
                'phone'        => '156823641',
                'area_id'      => 1,
                'user_id'      => $posOperatorOne->id,
            ]);

            $posOperatorTwo = User::create([
                'name'              => 'Sahataz Afnan',
                'email'             => 'sahataz@example.com',
                'phone'             => '1249955570',
                'username'          => 'sahataz-afnan232',
                'email_verified_at' => now(),
                'password'          => bcrypt('123456'),
                'status'            => Status::ACTIVE,
                'balance'            => 0.000000,
                'country_code'      => '+880',
                'is_guest'          => Ask::NO
            ]);
            $posOperatorTwo->assignRole(EnumRole::POS_OPERATOR);
            Address::create([
                'name'         => 'INILABS',
                'address'      => 'Mirpur 2, Dhaka Bangladesh',
                'country_code' => '+880',
                'phone'        => '1249955570',
                'area_id'      => 1,
                'user_id'      => $posOperatorTwo->id,
            ]);

            $stuffOne = User::create([
                'name'              => 'Rohim Miya',
                'email'             => 'stuff@example.com',
                'phone'             => '1222234443',
                'username'          => 'rohim-miya768',
                'email_verified_at' => now(),
                'password'          => bcrypt('123456'),
                'status'            => Status::ACTIVE,
                'balance'            => 0.000000,
                'country_code'      => '+880',
                'is_guest'          => Ask::NO
            ]);
            $stuffOne->assignRole(EnumRole::STUFF);
            Address::create([
                'name'         => 'INILABS',
                'address'      => 'Mirpur 2, Dhaka Bangladesh',
                'country_code' => '+880',
                'phone'        => '1222234443',
                'area_id'      => 1,
                'user_id'      => $stuffOne->id,
            ]);

            $stuffTwo = User::create([
                'name'              => 'Kala Chan',
                'email'             => 'kala@example.com',
                'phone'             => '1238326043',
                'username'          => 'kala-chan890',
                'email_verified_at' => now(),
                'password'          => bcrypt('123456'),
                'status'            => Status::ACTIVE,
                'balance'            => 0.000000,
                'country_code'      => '+880',
                'is_guest'          => Ask::NO
            ]);
            $stuffTwo->assignRole(EnumRole::STUFF);
            Address::create([
                'name'         => 'INILABS',
                'address'      => 'Mirpur 2, Dhaka Bangladesh',
                'country_code' => '+880',
                'phone'        => '1238326043',
                'area_id'      => 1,
                'user_id'      => $stuffTwo->id,
            ]);
        }
    }
}