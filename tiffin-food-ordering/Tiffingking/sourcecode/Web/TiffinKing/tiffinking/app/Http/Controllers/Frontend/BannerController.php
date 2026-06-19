<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Resources\BannerResource;
use Exception;
use App\Services\BannerService;
use App\Http\Controllers\Controller;

class BannerController extends Controller
{
    private BannerService $bannerService;

    public function __construct(BannerService $banner)
    {
        $this->bannerService = $banner;
    }

    public function index()
    {
        try {
            return new BannerResource($this->bannerService->list());
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }
}
