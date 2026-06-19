<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Exception;
use App\Models\DeliveryDays;
use App\Services\DeliveryDaysService;
use App\Http\Requests\PaginateRequest;
use App\Http\Resources\DeliveryDaysResource;

class DeliveryDaysController extends Controller
{

    public DeliveryDaysService $deliveryDaysService;

    public function __construct(DeliveryDaysService $deliveryDaysService)
    {
        $this->deliveryDaysService = $deliveryDaysService;
    }

    public function index(PaginateRequest $request): \Illuminate\Http\Response|\Illuminate\Http\Resources\Json\AnonymousResourceCollection|\Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\Routing\ResponseFactory
    {
        try {
            return DeliveryDaysResource::collection($this->deliveryDaysService->list($request));
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }

    public function show(DeliveryDays $deliveryDays): \Illuminate\Http\Response|\Illuminate\Contracts\Routing\ResponseFactory|\Illuminate\Contracts\Foundation\Application|DeliveryDaysResource
    {
        try {
            return new DeliveryDaysResource($this->deliveryDaysService->show($deliveryDays));
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }
}
