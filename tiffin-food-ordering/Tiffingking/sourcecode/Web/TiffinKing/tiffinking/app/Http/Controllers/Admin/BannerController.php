<?php

namespace App\Http\Controllers\Admin;

use Exception;
use App\Services\BannerService;
use App\Http\Requests\BannerRequest;
use App\Http\Resources\BannerResource;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Routing\Controllers\HasMiddleware;

class BannerController extends AdminController implements HasMiddleware
{
    public BannerService $bannerService;

    public function __construct(BannerService $bannerService)
    {
        parent::__construct();
        $this->bannerService = $bannerService;
    }

    public static function middleware(): array
    {
        return [
            new Middleware('permission:settings', only:['update'])
        ];
    } 

    public function index()
    {
        try {
            return new BannerResource($this->bannerService->list());
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }

    public function update(BannerRequest $request)
    {
        try {
            return new BannerResource($this->bannerService->update($request));
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }
}
