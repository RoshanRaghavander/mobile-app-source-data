<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Resources\FaqResource;
use Exception;
use App\Services\FaqService;
use App\Http\Controllers\Controller;
use App\Http\Requests\PaginateRequest;

class FaqController extends Controller
{
    private FaqService $faqService;

    public function __construct(FaqService $faqService)
    {
        $this->faqService = $faqService;
    }

    public function index(PaginateRequest $request) : \Illuminate\Http\Response | \Illuminate\Http\Resources\Json\AnonymousResourceCollection | \Illuminate\Contracts\Foundation\Application | \Illuminate\Contracts\Routing\ResponseFactory
    {
        try {
            return FaqResource::collection($this->faqService->list($request));
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }
}
