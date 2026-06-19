<?php

namespace App\Http\Controllers\Admin;

use Exception;
use App\Services\AboutUsService;
use App\Http\Requests\AboutUsRequest;
use App\Http\Resources\AboutUsResource;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Routing\Controllers\HasMiddleware;

class AboutUsController extends AdminController implements HasMiddleware
{
    public AboutUsService $aboutUsService;

    public function __construct(AboutUsService $aboutUsService)
    {
        parent::__construct();
        $this->aboutUsService = $aboutUsService;
    }

    public static function middleware(): array
    {
        return [
            new Middleware('permission:settings', only:['index', 'update'])
        ];
    } 

    public function index()
    {
        try {
            return new AboutUsResource($this->aboutUsService->list());
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }

    public function update(AboutUsRequest $request)
    {
        try {
            return new AboutUsResource($this->aboutUsService->update($request));
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }
}