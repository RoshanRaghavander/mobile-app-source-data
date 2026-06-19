<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\OrderItemCategory;
use Dipokhalder\EnvEditor\EnvEditor;

class OrderItemCategoryTableSeeder extends Seeder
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
            OrderItemCategory::insert([
                [
                    'order_id'               => 1,
                    'order_item_category_id' => 1,
                    'created_at'             => now()->subDays(8)->toDateTimeString(),
                    'updated_at'             => now()->subDays(8)->toDateTimeString()
                ],
                [
                    'order_id'               => 1,
                    'order_item_category_id' => 3,
                    'created_at'             => now()->subDays(8)->toDateTimeString(),
                    'updated_at'             => now()->subDays(8)->toDateTimeString()
                ],
                [
                    'order_id'               => 1,
                    'order_item_category_id' => 5,
                    'created_at'             => now()->subDays(8)->toDateTimeString(),
                    'updated_at'             => now()->subDays(8)->toDateTimeString()
                ],
                [
                    'order_id'               => 2,
                    'order_item_category_id' => 1,
                    'created_at'             => now()->subDays(8)->toDateTimeString(),
                    'updated_at'             => now()->subDays(8)->toDateTimeString()
                ],
                [
                    'order_id'               => 2,
                    'order_item_category_id' => 3,
                    'created_at'             => now()->subDays(8)->toDateTimeString(),
                    'updated_at'             => now()->subDays(8)->toDateTimeString()
                ],
                [
                    'order_id'               => 3,
                    'order_item_category_id' => 1,
                    'created_at'             => now()->subDays(1)->toDateTimeString(),
                    'updated_at'             => now()->subDays(1)->toDateTimeString()
                ],
                [
                    'order_id'               => 3,
                    'order_item_category_id' => 3,
                    'created_at'             => now()->subDays(1)->toDateTimeString(),
                    'updated_at'             => now()->subDays(1)->toDateTimeString()
                ],
                [
                    'order_id'               => 3,
                    'order_item_category_id' => 5,
                    'created_at'             => now()->subDays(1)->toDateTimeString(),
                    'updated_at'             => now()->subDays(1)->toDateTimeString()
                ],
                [
                    'order_id'               => 4,
                    'order_item_category_id' => 1,
                    'created_at'             => now()->subDays(8)->toDateTimeString(),
                    'updated_at'             => now()->subDays(8)->toDateTimeString()
                ],
                [
                    'order_id'               => 4,
                    'order_item_category_id' => 3,
                    'created_at'             => now()->subDays(8)->toDateTimeString(),
                    'updated_at'             => now()->subDays(8)->toDateTimeString()
                ],
                [
                    'order_id'               => 4,
                    'order_item_category_id' => 5,
                    'created_at'             => now()->subDays(8)->toDateTimeString(),
                    'updated_at'             => now()->subDays(8)->toDateTimeString()
                ],
                [
                    'order_id'               => 5,
                    'order_item_category_id' => 1,
                    'created_at'             => now()->subDays(1)->toDateTimeString(),
                    'updated_at'             => now()->subDays(1)->toDateTimeString()
                ],
                [
                    'order_id'               => 5,
                    'order_item_category_id' => 3,
                    'created_at'             => now()->subDays(1)->toDateTimeString(),
                    'updated_at'             => now()->subDays(1)->toDateTimeString()
                ],
                [
                    'order_id'               => 5,
                    'order_item_category_id' => 5,
                    'created_at'             => now()->subDays(1)->toDateTimeString(),
                    'updated_at'             => now()->subDays(1)->toDateTimeString()
                ],
                [
                    'order_id'               => 6,
                    'order_item_category_id' => 1,
                    'created_at'             => now()->subDays(1)->toDateTimeString(),
                    'updated_at'             => now()->subDays(1)->toDateTimeString()
                ],
                [
                    'order_id'               => 6,
                    'order_item_category_id' => 3,
                    'created_at'             => now()->subDays(1)->toDateTimeString(),
                    'updated_at'             => now()->subDays(1)->toDateTimeString()
                ],
                [
                    'order_id'               => 6,
                    'order_item_category_id' => 5,
                    'created_at'             => now()->subDays(1)->toDateTimeString(),
                    'updated_at'             => now()->subDays(1)->toDateTimeString()
                ],

            ]);
        }
    }
}