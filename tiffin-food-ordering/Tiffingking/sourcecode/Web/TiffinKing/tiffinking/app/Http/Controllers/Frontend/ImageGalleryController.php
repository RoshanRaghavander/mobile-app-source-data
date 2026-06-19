<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Resources\ImageGalleryResource;
use Exception;
use App\Services\ImageGalleryService;
use App\Http\Controllers\Controller;
use App\Http\Requests\PaginateRequest;

class ImageGalleryController extends Controller
{
    private ImageGalleryService $imageGalleryService;

    public function __construct(ImageGalleryService $imageGalleryService)
    {
        $this->imageGalleryService = $imageGalleryService;
    }

    public function index(PaginateRequest $request): \Illuminate\Http\Response | \Illuminate\Http\Resources\Json\AnonymousResourceCollection | \Illuminate\Contracts\Foundation\Application | \Illuminate\Contracts\Routing\ResponseFactory
    {
        try {
            return ImageGalleryResource::collection($this->imageGalleryService->list($request));
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }
}
