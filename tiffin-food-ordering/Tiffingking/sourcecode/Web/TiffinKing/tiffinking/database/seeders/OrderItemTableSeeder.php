<?php

namespace Database\Seeders;

use Dipokhalder\EnvEditor\EnvEditor;
use Illuminate\Database\Seeder;
use App\Models\OrderItem;

class OrderItemTableSeeder extends Seeder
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
            OrderItem::insert([
                [
                    'order_id'             => 1,
                    'item_id'              => 1,
                    'item_category_id'     => 1,
                    'quantity'             => 1,
                    'discount'             => 0.000000,
                    'price'                => 2.500000,
                    'item_variations'      => '[{"id":1,"item_id":1,"item_attribute_id":"1","variation_name":"Size","name":"Single"}]',
                    'item_variation_total' => 0.000000,
                    'total_price'          => 2.500000,
                    'instruction'          => '',
                    'created_at'           => now()->subDays(8)->toDateTimeString(),
                    'updated_at'           => now()->subDays(8)->toDateTimeString()
                ],
                [
                    'order_id'             => 1,
                    'item_id'              => 14,
                    'item_category_id'     => 3,
                    'quantity'             => 1,
                    'discount'             => 0.000000,
                    'price'                => 3.000000,
                    'item_variations'      => '[{"id":27,"item_id":14,"item_attribute_id":"1","variation_name":"Size","name":"Regular"}]',
                    'item_variation_total' => 0.000000,
                    'total_price'          => 3.000000,
                    'instruction'          => '',
                    'created_at'           => now()->subDays(8)->toDateTimeString(),
                    'updated_at'           => now()->subDays(8)->toDateTimeString()
                ],
                [
                    'order_id'             => 1,
                    'item_id'              => 27,
                    'item_category_id'     => 5,
                    'quantity'             => 1,
                    'discount'             => 0.000000,
                    'price'                => 4.000000,
                    'item_variations'      => '[{"id":53,"item_id":27,"item_attribute_id":"1","variation_name":"Size","name":"Regular"}]',
                    'item_variation_total' => 0.000000,
                    'total_price'          => 4.000000,
                    'instruction'          => '',
                    'created_at'           => now()->subDays(8)->toDateTimeString(),
                    'updated_at'           => now()->subDays(8)->toDateTimeString()
                ],
                [
                    'order_id'             => 2,
                    'item_id'              => 1,
                    'item_category_id'     => 1,
                    'quantity'             => 1,
                    'discount'             => 0.000000,
                    'price'                => 2.500000,
                    'item_variations'      => '[{"id":1,"item_id":1,"item_attribute_id":"1","variation_name":"Size","name":"Single"}]',
                    'item_variation_total' => 0.000000,
                    'total_price'          => 2.500000,
                    'instruction'          => '',
                    'created_at'           => now()->subDays(8)->toDateTimeString(),
                    'updated_at'           => now()->subDays(8)->toDateTimeString()
                ],
                [
                    'order_id'             => 2,
                    'item_id'              => 18,
                    'item_category_id'     => 3,
                    'quantity'             => 1,
                    'discount'             => 0.000000,
                    'price'                => 3.000000,
                    'item_variations'      => '[{"id":35,"item_id":18,"item_attribute_id":"1","variation_name":"Size","name":"2 pcs"}]',
                    'item_variation_total' => 0.000000,
                    'total_price'          => 3.000000,
                    'instruction'          => '',
                    'created_at'           => now()->subDays(8)->toDateTimeString(),
                    'updated_at'           => now()->subDays(8)->toDateTimeString()
                ],
                [
                    'order_id'             => 3,
                    'item_id'              => 1,
                    'item_category_id'     => 1,
                    'quantity'             => 1,
                    'discount'             => 0.000000,
                    'price'                => 2.500000,
                    'item_variations'      => '[{"id":1,"item_id":1,"item_attribute_id":"1","variation_name":"Size","name":"Single"}]',
                    'item_variation_total' => 0.000000,
                    'total_price'          => 2.500000,
                    'instruction'          => '',
                    'created_at'           => now()->subDays(1)->toDateTimeString(),
                    'updated_at'           => now()->subDays(1)->toDateTimeString()
                ],
                [
                    'order_id'             => 3,
                    'item_id'              => 18,
                    'item_category_id'     => 3,
                    'quantity'             => 1,
                    'discount'             => 0.000000,
                    'price'                => 3.000000,
                    'item_variations'      => '[{"id":35,"item_id":18,"item_attribute_id":"1","variation_name":"Size","name":"2 pcs"}]',
                    'item_variation_total' => 0.000000,
                    'total_price'          => 3.000000,
                    'instruction'          => '',
                    'created_at'           => now()->subDays(1)->toDateTimeString(),
                    'updated_at'           => now()->subDays(1)->toDateTimeString()
                ],
                [
                    'order_id'             => 3,
                    'item_id'              => 27,
                    'item_category_id'     => 5,
                    'quantity'             => 1,
                    'discount'             => 0.000000,
                    'price'                => 4.000000,
                    'item_variations'      => '[{"id":53,"item_id":27,"item_attribute_id":"1","variation_name":"Size","name":"Regular"}]',
                    'item_variation_total' => 0.000000,
                    'total_price'          => 4.000000,
                    'instruction'          => '',
                    'created_at'           => now()->subDays(1)->toDateTimeString(),
                    'updated_at'           => now()->subDays(1)->toDateTimeString()
                ],
                [
                    'order_id'             => 4,
                    'item_id'              => 1,
                    'item_category_id'     => 1,
                    'quantity'             => 1,
                    'discount'             => 0.000000,
                    'price'                => 2.500000,
                    'item_variations'      => '[{"id":1,"item_id":1,"item_attribute_id":"1","variation_name":"Size","name":"Single"}]',
                    'item_variation_total' => 0.000000,
                    'total_price'          => 2.500000,
                    'instruction'          => '',
                    'created_at'           => now()->subDays(8)->toDateTimeString(),
                    'updated_at'           => now()->subDays(8)->toDateTimeString()
                ],
                [
                    'order_id'             => 4,
                    'item_id'              => 14,
                    'item_category_id'     => 3,
                    'quantity'             => 1,
                    'discount'             => 0.000000,
                    'price'                => 3.000000,
                    'item_variations'      => '[{"id":27,"item_id":14,"item_attribute_id":"1","variation_name":"Size","name":"Regular"}]',
                    'item_variation_total' => 0.000000,
                    'total_price'          => 3.000000,
                    'instruction'          => '',
                    'created_at'           => now()->subDays(8)->toDateTimeString(),
                    'updated_at'           => now()->subDays(8)->toDateTimeString()
                ],
                [
                    'order_id'             => 4,
                    'item_id'              => 27,
                    'item_category_id'     => 5,
                    'quantity'             => 1,
                    'discount'             => 0.000000,
                    'price'                => 4.000000,
                    'item_variations'      => '[{"id":53,"item_id":27,"item_attribute_id":"1","variation_name":"Size","name":"Regular"}]',
                    'item_variation_total' => 0.000000,
                    'total_price'          => 4.000000,
                    'instruction'          => '',
                    'created_at'           => now()->subDays(8)->toDateTimeString(),
                    'updated_at'           => now()->subDays(8)->toDateTimeString()
                ],
                [
                    'order_id'             => 5,
                    'item_id'              => 1,
                    'item_category_id'     => 1,
                    'quantity'             => 1,
                    'discount'             => 0.000000,
                    'price'                => 2.500000,
                    'item_variations'      => '[{"id":1,"item_id":1,"item_attribute_id":"1","variation_name":"Size","name":"Single"}]',
                    'item_variation_total' => 0.000000,
                    'total_price'          => 2.500000,
                    'instruction'          => '',
                    'created_at'           => now()->subDays(1)->toDateTimeString(),
                    'updated_at'           => now()->subDays(1)->toDateTimeString()
                ],
                [
                    'order_id'             => 5,
                    'item_id'              => 14,
                    'item_category_id'     => 3,
                    'quantity'             => 1,
                    'discount'             => 0.000000,
                    'price'                => 3.000000,
                    'item_variations'      => '[{"id":27,"item_id":14,"item_attribute_id":"1","variation_name":"Size","name":"Regular"}]',
                    'item_variation_total' => 0.000000,
                    'total_price'          => 3.000000,
                    'instruction'          => '',
                    'created_at'           => now()->subDays(1)->toDateTimeString(),
                    'updated_at'           => now()->subDays(1)->toDateTimeString()
                ],
                [
                    'order_id'             => 5,
                    'item_id'              => 27,
                    'item_category_id'     => 5,
                    'quantity'             => 1,
                    'discount'             => 0.000000,
                    'price'                => 4.000000,
                    'item_variations'      => '[{"id":53,"item_id":27,"item_attribute_id":"1","variation_name":"Size","name":"Regular"}]',
                    'item_variation_total' => 0.000000,
                    'total_price'          => 4.000000,
                    'instruction'          => '',
                    'created_at'           => now()->subDays(1)->toDateTimeString(),
                    'updated_at'           => now()->subDays(1)->toDateTimeString()
                ],
                [
                    'order_id'             => 6,
                    'item_id'              => 1,
                    'item_category_id'     => 1,
                    'quantity'             => 1,
                    'discount'             => 0.000000,
                    'price'                => 2.500000,
                    'item_variations'      => '[{"id":1,"item_id":1,"item_attribute_id":"1","variation_name":"Size","name":"Single"}]',
                    'item_variation_total' => 0.000000,
                    'total_price'          => 2.500000,
                    'instruction'          => '',
                    'created_at'           => now()->subDays(1)->toDateTimeString(),
                    'updated_at'           => now()->subDays(1)->toDateTimeString()
                ],
                [
                    'order_id'             => 6,
                    'item_id'              => 14,
                    'item_category_id'     => 3,
                    'quantity'             => 1,
                    'discount'             => 0.000000,
                    'price'                => 3.000000,
                    'item_variations'      => '[{"id":27,"item_id":14,"item_attribute_id":"1","variation_name":"Size","name":"Regular"}]',
                    'item_variation_total' => 0.000000,
                    'total_price'          => 3.000000,
                    'instruction'          => '',
                    'created_at'           => now()->subDays(1)->toDateTimeString(),
                    'updated_at'           => now()->subDays(1)->toDateTimeString()
                ],
                [
                    'order_id'             => 6,
                    'item_id'              => 27,
                    'item_category_id'     => 5,
                    'quantity'             => 1,
                    'discount'             => 0.000000,
                    'price'                => 4.000000,
                    'item_variations'      => '[{"id":53,"item_id":27,"item_attribute_id":"1","variation_name":"Size","name":"Regular"}]',
                    'item_variation_total' => 0.000000,
                    'total_price'          => 4.000000,
                    'instruction'          => '',
                    'created_at'           => now()->subDays(1)->toDateTimeString(),
                    'updated_at'           => now()->subDays(1)->toDateTimeString()
                ],
            ]);
        }
    }
}