<?php

namespace App\Http\Controllers\Admin;

use Exception;
use App\Models\User;
use Illuminate\Http\Request;
use App\Services\OrderService;
use App\Http\Resources\DeliveryBoyDeliveredOrderResource;
use App\Http\Requests\PaginateRequest;
use App\Http\Resources\DeliveryBoyDeliveredOrderDetailsResource;
use App\Models\OrderHistory;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Routing\Controllers\HasMiddleware;

class DeliveryBoyOrderController extends AdminController implements HasMiddleware
{
    private OrderService $orderService;

    public function __construct(OrderService $order)
    {
        parent::__construct();
        $this->orderService = $order;
    }

    public static function middleware(): array
    {
        return [
            new Middleware('permission:delivery-boys_show', only: ['deliveredOrder', 'deliveredOrderDetails'])
        ];
    }

    public function deliveredOrder(PaginateRequest $request, User $deliveryBoy): \Illuminate\Http\Response | \Illuminate\Http\Resources\Json\AnonymousResourceCollection | \Illuminate\Contracts\Foundation\Application | \Illuminate\Contracts\Routing\ResponseFactory
    {
        try {
            return DeliveryBoyDeliveredOrderResource::collection($this->orderService->deliveredOrder($request, $deliveryBoy));
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }

    public function deliveredOrderDetails(User $deliveryBoy, OrderHistory $orderHistory): \Illuminate\Http\Response | DeliveryBoyDeliveredOrderDetailsResource | \Illuminate\Contracts\Foundation\Application | \Illuminate\Contracts\Routing\ResponseFactory
    {
        try {
            return new DeliveryBoyDeliveredOrderDetailsResource($this->orderService->deliveryBoyDeliveredOrderDetails($deliveryBoy, $orderHistory));
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }
}