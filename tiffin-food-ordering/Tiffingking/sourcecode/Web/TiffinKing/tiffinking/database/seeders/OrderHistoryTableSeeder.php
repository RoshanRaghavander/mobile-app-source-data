<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Enums\OrderStatus;
use App\Models\OrderHistory;
use Illuminate\Database\Seeder;
use Dipokhalder\EnvEditor\EnvEditor;

class OrderHistoryTableSeeder extends Seeder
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
            $orders = Order::with(['orderItemCategories', 'deliveryDates'])->where('id', '!=', 2)->get();

            foreach ($orders as $order) {
                foreach ($order->orderItemCategories as $category) {
                    foreach ($order->deliveryDates as $date) {
                        OrderHistory::create([
                            'order_id'               => $order->id,
                            'order_item_category_id' => $category->order_item_category_id,
                            'delivery_boy_id'        => 4,
                            'date'                   => $date->date,
                            'status'                 => $order->status === OrderStatus::DELIVERED ? OrderStatus::DELIVERED : OrderStatus::ACCEPT,
                        ]);
                    }
                }
            }
        }
    }
}