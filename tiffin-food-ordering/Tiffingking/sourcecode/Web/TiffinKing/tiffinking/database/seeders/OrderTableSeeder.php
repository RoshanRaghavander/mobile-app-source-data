<?php

namespace Database\Seeders;

use App\Enums\Source;
use App\Models\Order;
use App\Enums\OrderType;
use App\Enums\Status;
use App\Enums\OrderStatus;
use Illuminate\Database\Seeder;
use Dipokhalder\EnvEditor\EnvEditor;

class OrderTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $envService = new EnvEditor();
        if ($envService->getValue('DEMO')) {
            Order::insert([
                [
                    'order_serial_no'     => date('dmy') . '1',
                    'token'               => null,
                    'user_id'             => 3,
                    'order_area_id'       => 1,
                    'order_type'          => OrderType::DELIVERY,
                    'order_datetime'      => now()->subDays(8)->toDateTimeString(),
                    'payment_method'      => 1,
                    'payment_status'      => 5,
                    'status'              => OrderStatus::DELIVERED,
                    'active'              => Status::ACTIVE,
                    'pos_payment_method'  => null,
                    'pos_payment_note'    => null,
                    'pos_received_amount' => null,
                    'delivery_boy_id'     => 4,
                    'source'              => Source::WEB,
                    'number_of_days'      => 7,
                    'cart_total'          => 9.500000,
                    'subtotal'            => 66.500000,
                    'discount'            => 0.000000,
                    'total_tax'           => 0.875000,
                    'delivery_charge'     => 21.000000,
                    'total'               => 88.380000,
                    'start_date'          => now()->subDays(7)->toDateTimeString(),
                    'end_date'            => now()->subDays(1)->toDateTimeString(),
                    'created_at'          => now()->subDays(8)->toDateTimeString(),
                    'updated_at'          => now()->subDays(8)->toDateTimeString()

                ],
                [
                    'order_serial_no'     => date('dmy') . '2',
                    'token'               => null,
                    'user_id'             => 3,
                    'order_area_id'       => 1,
                    'order_type'          => OrderType::DELIVERY,
                    'order_datetime'      => now()->subDays(8)->toDateTimeString(),
                    'payment_method'      => 1,
                    'payment_status'      => 5,
                    'status'              => OrderStatus::CANCELED,
                    'active'              => Status::ACTIVE,
                    'pos_payment_method'  => null,
                    'pos_payment_note'    => null,
                    'pos_received_amount' => null,
                    'delivery_boy_id'     => null,
                    'source'              => Source::WEB,
                    'number_of_days'      => 7,
                    'cart_total'          => 5.500000,
                    'subtotal'            => 38.500000,
                    'discount'            => 0.000000,
                    'total_tax'           => 0.875000,
                    'delivery_charge'     => 14.000000,
                    'total'               => 53.380000,
                    'start_date'          => now()->subDays(7)->toDateTimeString(),
                    'end_date'            => now()->subDays(1)->toDateTimeString(),
                    'created_at'          => now()->subDays(8)->toDateTimeString(),
                    'updated_at'          => now()->subDays(8)->toDateTimeString()
                ],
                [
                    'order_serial_no'     => date('dmy') . '3',
                    'token'               => null,
                    'user_id'             => 3,
                    'order_area_id'       => 1,
                    'order_type'          => OrderType::DELIVERY,
                    'order_datetime'      => now()->subDays(1)->toDateTimeString(),
                    'payment_method'      => 1,
                    'payment_status'      => 5,
                    'status'              => OrderStatus::ACCEPT,
                    'active'              => Status::ACTIVE,
                    'pos_payment_method'  => null,
                    'pos_payment_note'    => null,
                    'pos_received_amount' => null,
                    'delivery_boy_id'     => 4,
                    'source'              => Source::WEB,
                    'number_of_days'      => 7,
                    'cart_total'          => 9.500000,
                    'subtotal'            => 66.500000,
                    'discount'            => 0.000000,
                    'total_tax'           => 0.875000,
                    'delivery_charge'     => 21.000000,
                    'total'               => 88.380000,
                    'start_date'          => now(),
                    'end_date'            => now()->addDays(6)->toDateTimeString(),
                    'created_at'          => now()->subDays(1)->toDateTimeString(),
                    'updated_at'          => now()->subDays(1)->toDateTimeString()
                ],
                [
                    'order_serial_no'     => date('dmy') . '4',
                    'token'               => null,
                    'user_id'             => 1,
                    'order_area_id'       => 1,
                    'order_type'          => OrderType::DELIVERY,
                    'order_datetime'      => now()->subDays(8)->toDateTimeString(),
                    'payment_method'      => 1,
                    'payment_status'      => 5,
                    'status'              => OrderStatus::DELIVERED,
                    'active'              => Status::ACTIVE,
                    'pos_payment_method'  => null,
                    'pos_payment_note'    => null,
                    'pos_received_amount' => null,
                    'delivery_boy_id'     => 4,
                    'source'              => Source::WEB,
                    'number_of_days'      => 7,
                    'cart_total'          => 9.500000,
                    'subtotal'            => 66.500000,
                    'discount'            => 0.000000,
                    'total_tax'           => 0.875000,
                    'delivery_charge'     => 21.000000,
                    'total'               => 88.380000,
                    'start_date'          => now()->subDays(7)->toDateTimeString(),
                    'end_date'            => now()->subDays(1)->toDateTimeString(),
                    'created_at'          => now()->subDays(8)->toDateTimeString(),
                    'updated_at'          => now()->subDays(8)->toDateTimeString()

                ],
                [
                    'order_serial_no'     => date('dmy') . '5',
                    'token'               => null,
                    'user_id'             => 1,
                    'order_area_id'       => 1,
                    'order_type'          => OrderType::DELIVERY,
                    'order_datetime'      => now()->subDays(1)->toDateTimeString(),
                    'payment_method'      => 1,
                    'payment_status'      => 5,
                    'status'              => OrderStatus::ACCEPT,
                    'active'              => Status::ACTIVE,
                    'pos_payment_method'  => null,
                    'pos_payment_note'    => null,
                    'pos_received_amount' => null,
                    'delivery_boy_id'     => 4,
                    'source'              => Source::WEB,
                    'number_of_days'      => 7,
                    'cart_total'          => 9.500000,
                    'subtotal'            => 66.500000,
                    'discount'            => 0.000000,
                    'total_tax'           => 0.875000,
                    'delivery_charge'     => 21.000000,
                    'total'               => 88.380000,
                    'start_date'          => now(),
                    'end_date'            => now()->addDays(6)->toDateTimeString(),
                    'created_at'          => now()->subDays(1)->toDateTimeString(),
                    'updated_at'          => now()->subDays(1)->toDateTimeString()
                ],
                [
                    'order_serial_no'     => date('dmy') . '6',
                    'token'               => null,
                    'user_id'             => 2,
                    'order_area_id'       => 1,
                    'order_type'          => OrderType::DELIVERY,
                    'order_datetime'      => now()->subDays(1)->toDateTimeString(),
                    'payment_method'      => 1,
                    'payment_status'      => 5,
                    'status'              => OrderStatus::ACCEPT,
                    'active'              => Status::ACTIVE,
                    'pos_payment_method'  => 1,
                    'pos_payment_note'    => null,
                    'pos_received_amount' => 90.000000,
                    'delivery_boy_id'     => 4,
                    'source'              => Source::POS,
                    'number_of_days'      => 7,
                    'cart_total'          => 9.500000,
                    'subtotal'            => 66.500000,
                    'discount'            => 0.000000,
                    'total_tax'           => 0.875000,
                    'delivery_charge'     => 21.000000,
                    'total'               => 88.380000,
                    'start_date'          => now(),
                    'end_date'            => now()->addDays(6)->toDateTimeString(),
                    'created_at'          => now()->subDays(1)->toDateTimeString(),
                    'updated_at'          => now()->subDays(1)->toDateTimeString()
                ],
            ]);
        }
    }
}