<?php

namespace App\Http\Controllers\Admin;

use Exception;
use App\Models\DeliveryDays;
use App\Services\DeliveryDaysService;
use App\Http\Requests\PaginateRequest;
use App\Http\Requests\DeliveryDaysRequest;
use App\Http\Resources\DeliveryDaysResource;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Routing\Controllers\HasMiddleware;

class DeliveryDaysController extends AdminController implements HasMiddleware
{

    public DeliveryDaysService $deliveryDaysService;

    public function __construct(DeliveryDaysService $deliveryDaysService)
    {
        parent::__construct();
        $this->deliveryDaysService = $deliveryDaysService;
    }

    public static function middleware(): array
    {
        return [
            new Middleware('permission:settings', only:['store', 'update', 'destroy', 'show'])
        ];
    } 

    public function index(PaginateRequest $request): \Illuminate\Http\Response|\Illuminate\Http\Resources\Json\AnonymousResourceCollection|\Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\Routing\ResponseFactory
    {
        try {
            return DeliveryDaysResource::collection($this->deliveryDaysService->list($request));
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }

    public function store(DeliveryDaysRequest $request): \Illuminate\Http\Response|\Illuminate\Contracts\Routing\ResponseFactory|\Illuminate\Contracts\Foundation\Application|DeliveryDaysResource
    {
        try {
            return new DeliveryDaysResource($this->deliveryDaysService->store($request));
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }

    public function update(DeliveryDaysRequest $request, DeliveryDays $deliveryDays): \Illuminate\Http\Response|\Illuminate\Contracts\Routing\ResponseFactory|\Illuminate\Contracts\Foundation\Application|DeliveryDaysResource
    {
        try {
            return new DeliveryDaysResource($this->deliveryDaysService->update($request, $deliveryDays));
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }

    public function destroy(DeliveryDays $deliveryDays): \Illuminate\Http\Response|\Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\Routing\ResponseFactory
    {
        try {
            $this->deliveryDaysService->destroy($deliveryDays);
            return response('', 202);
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
