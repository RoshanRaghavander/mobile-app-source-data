<?php

namespace App\Services;

use Exception;
use App\Models\OrderHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\PaginateRequest;

class TomorrowOrderService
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
                ->whereDate('date', '=', now()->addDay())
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
}