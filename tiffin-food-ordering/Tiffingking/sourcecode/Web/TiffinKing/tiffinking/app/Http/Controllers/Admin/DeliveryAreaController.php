<?php

namespace App\Http\Controllers\Admin;

use Exception;
use App\Models\DeliveryArea;
use App\Services\DeliveryAreaService;
use App\Http\Requests\PaginateRequest;
use App\Http\Requests\DeliveryAreaRequest;
use App\Http\Resources\DeliveryAreaResource;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Routing\Controllers\HasMiddleware;

class DeliveryAreaController extends AdminController implements HasMiddleware
{

    public DeliveryAreaService $deliveryAreaService;

    public function __construct(DeliveryAreaService $deliveryAreaService)
    {
        parent::__construct();
        $this->deliveryAreaService = $deliveryAreaService;
    }

    public static function middleware(): array
    {
        return [
            new Middleware('permission:settings', only:['store', 'update','destroy'])
        ];
    } 

    public function index(PaginateRequest $request): \Illuminate\Http\Response|\Illuminate\Http\Resources\Json\AnonymousResourceCollection|\Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\Routing\ResponseFactory
    {
        try {
            return DeliveryAreaResource::collection($this->deliveryAreaService->list($request));
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }

    public function store(DeliveryAreaRequest $request): \Illuminate\Http\Response|\Illuminate\Contracts\Routing\ResponseFactory|\Illuminate\Contracts\Foundation\Application|DeliveryAreaResource
    {
        try {
            return new DeliveryAreaResource($this->deliveryAreaService->store($request));
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }

    public function update(DeliveryAreaRequest $request, DeliveryArea $deliveryArea): \Illuminate\Http\Response|\Illuminate\Contracts\Routing\ResponseFactory|\Illuminate\Contracts\Foundation\Application|DeliveryAreaResource
    {
        try {
            return new DeliveryAreaResource($this->deliveryAreaService->update($request, $deliveryArea));
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }

    public function destroy(DeliveryArea $deliveryArea): \Illuminate\Http\Response|\Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\Routing\ResponseFactory
    {
        try {
            $this->deliveryAreaService->destroy($deliveryArea);
            return response('', 202);
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }
}