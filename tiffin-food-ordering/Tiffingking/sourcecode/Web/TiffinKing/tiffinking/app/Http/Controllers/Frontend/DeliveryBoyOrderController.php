<?php

namespace App\Http\Controllers\Frontend;


use Exception;
use App\Models\OrderHistory;
use App\Services\OrderService;
use App\Http\Controllers\Controller;
use App\Http\Requests\PaginateRequest;
use App\Http\Requests\OrderStatusRequest;
use App\Http\Resources\DeliveryBoyOrderCountResource;
use App\Http\Resources\SimpleDeliveryBoyOrderResource;
use App\Http\Resources\DeliveryBoyDeliveredOrderDetailsResource;

class DeliveryBoyOrderController extends Controller
{
    private OrderService $orderService;

    public function __construct(OrderService $orderService)
    {
        $this->orderService = $orderService;
    }

    public function index(PaginateRequest $request): \Illuminate\Http\Response | \Illuminate\Http\Resources\Json\AnonymousResourceCollection | \Illuminate\Contracts\Foundation\Application | \Illuminate\Contracts\Routing\ResponseFactory
    {
        try {
            return SimpleDeliveryBoyOrderResource::collection($this->orderService->deliveryBoyOrder($request));
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }
    public function orderHistory(PaginateRequest $request): \Illuminate\Http\Response | \Illuminate\Http\Resources\Json\AnonymousResourceCollection | \Illuminate\Contracts\Foundation\Application | \Illuminate\Contracts\Routing\ResponseFactory
    {
        try {
            return SimpleDeliveryBoyOrderResource::collection($this->orderService->deliveryBoyOrderHistory($request));
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }

    public function show(OrderHistory $orderHistory): \Illuminate\Http\Response | DeliveryBoyDeliveredOrderDetailsResource | \Illuminate\Contracts\Foundation\Application | \Illuminate\Contracts\Routing\ResponseFactory
    {
        try {
            return new DeliveryBoyDeliveredOrderDetailsResource($this->orderService->deliveryBoyOrderDetails($orderHistory));
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }

    public function orderCount()
    {
        try {
            return new DeliveryBoyOrderCountResource($this->orderService->deliveryBoyOrderCount());
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }

    public function deliveryBoyOrderChangeStatus(OrderHistory $orderHistory, OrderStatusRequest $request): \Illuminate\Http\Response | DeliveryBoyDeliveredOrderDetailsResource | \Illuminate\Contracts\Foundation\Application | \Illuminate\Contracts\Routing\ResponseFactory
    {
        try {
            return new DeliveryBoyDeliveredOrderDetailsResource($this->orderService->deliveryBoyOrderChangeStatus($orderHistory, $request));
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }
}
