<?php

namespace App\Services;

use Exception;
use App\Models\Order;
use App\Enums\OrderStatus;
use App\Models\OrderHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\PaginateRequest;
use App\Events\SendOrderDeliveryBoySms;
use App\Events\SendOrderDeliveryBoyMail;
use App\Events\SendOrderDeliveryBoyPush;
use App\Http\Requests\OrderStatusRequest;

class TodayOrderService
{
    public object $order;
    protected array $orderFilter = [
        'order_serial_no',
        'user_id',
        'status',
        'source',
    ];
    /**
     * @throws Exception
     */
    public function list(PaginateRequest $request)
    {
        try {
            $requests = $request->all();
            $method = $request->get('paginate', 0) == 1 ? 'paginate' : 'get';
            $methodValue = $request->get('paginate', 0) == 1 ? $request->get('per_page', 10) : '*';
            $orderColumn = $request->get('order_column') ?? 'id';
            $orderType = $request->get('order_by') ?? 'desc';
            $categoryId = (int)$request->get('category_id');

            if (!$categoryId) {
                return [];
            }

            return OrderHistory::with([
                'order',
                'order.orderItems',
                'order.orderItemCategories.orderItemCategory',
            ])->where('order_item_category_id', $categoryId)
                ->whereDate('date', '=', now())
                ->where(function ($query) use ($requests) {
                    foreach ($requests as $key => $request) {
                        if (in_array($key, $this->orderFilter)) {
                            if ($key === 'status') {
                                $query->where($key, $request);
                            } elseif ($key == "user_id" || $key == "source") {
                                $query->whereHas('order', function ($q) use ($key, $request) {
                                    $q->where($key, $request);
                                });
                            } elseif ($key == 'order_serial_no') {
                                $query->whereHas('order', function ($q) use ($key, $request) {
                                    $q->where($key, 'like', '%' . $request . '%');
                                });
                            }
                        }
                    }
                })
                ->orderBy($orderColumn, $orderType)->$method(
                    $methodValue
                );
        } catch (Exception $exception) {
            Log::info($exception->getMessage());
            throw new Exception($exception->getMessage(), 422);
        }
    }

    public function show(OrderHistory $orderHistory, Request $request, $auth = false): OrderHistory|array
    {
        try {
            if ($auth && $orderHistory?->order->user_id !== Auth::id()) {
                return [];
            }

            return $orderHistory->load([
                'order.user',
                'order.address',
                'order.deliveryBoy',
                'order.transaction',
                'order.orderItems',
                'order.orderItemCategories.orderItemCategory',
                'order.deliveryDates',
            ]);
        } catch (Exception $exception) {
            Log::info($exception->getMessage());
            throw new Exception($exception->getMessage(), 422);
        }
    }


    /**
     * @throws Exception
     */
    public function changeStatus(OrderStatusRequest $request, OrderHistory $orderHistory): OrderHistory|array
    {
        try {
            $orderHistory->status = $request->status;
            $orderHistory->save();

            $latestHistory = OrderHistory::where('order_id', $orderHistory->order_id)->orderByDesc('id')->first();
            $order =  Order::findOrFail($orderHistory->order_id);
            if ($latestHistory && $latestHistory->id === $orderHistory->id && $orderHistory->status > OrderStatus::OUT_FOR_DELIVERY) {
                $order->status = OrderStatus::DELIVERED;
                $order->save();
            }
            return $orderHistory->load([
                'order.user',
                'order.address',
                'order.deliveryBoy',
                'order.transaction',
                'order.orderItems',
                'order.orderItemCategories.orderItemCategory',
                'order.deliveryDates',
            ]);
        } catch (Exception $exception) {
            Log::info($exception->getMessage());
            throw new Exception($exception->getMessage(), 422);
        }
    }

    /**
     * @throws Exception
     */
    public function selectDeliveryBoy(Request $request, OrderHistory $orderHistory, $auth = false): OrderHistory|array
    {
        try {
            if ($auth) {
                if ($orderHistory?->order->user_id == Auth::user()->id) {
                    $orderHistory->delivery_boy_id = $request->delivery_boy_id;
                    $orderHistory->save();
                    SendOrderDeliveryBoyMail::dispatch(['order_id' => $orderHistory->order_id, 'status' => 101]);
                    SendOrderDeliveryBoySms::dispatch(['order_id' => $orderHistory->order_id, 'status' => 101]);
                    SendOrderDeliveryBoyPush::dispatch(['order_id' => $orderHistory->order_id, 'status' => 101]);
                    return $orderHistory->load([
                        'order.user',
                        'order.address',
                        'order.deliveryBoy',
                        'order.transaction',
                        'order.orderItems',
                        'order.orderItemCategories.orderItemCategory',
                        'order.deliveryDates',
                    ]);
                } else {
                    return [];
                }
            } else {
                $orderHistory->delivery_boy_id = $request->delivery_boy_id;
                $orderHistory->save();
                SendOrderDeliveryBoyMail::dispatch(['order_id' => $orderHistory->order_id, 'status' => 101]);
                SendOrderDeliveryBoySms::dispatch(['order_id' => $orderHistory->order_id, 'status' => 101]);
                SendOrderDeliveryBoyPush::dispatch(['order_id' => $orderHistory->order_id, 'status' => 101]);
                return $orderHistory->load([
                    'order.user',
                    'order.address',
                    'order.deliveryBoy',
                    'order.transaction',
                    'order.orderItems',
                    'order.orderItemCategories.orderItemCategory',
                    'order.deliveryDates',
                ]);
            }
        } catch (Exception $exception) {
            Log::info($exception->getMessage());
            throw new Exception($exception->getMessage(), 422);
        }
    }
}