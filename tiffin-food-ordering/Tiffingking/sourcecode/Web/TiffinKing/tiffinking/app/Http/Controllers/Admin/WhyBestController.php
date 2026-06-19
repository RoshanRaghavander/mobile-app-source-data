<?php

namespace App\Http\Controllers\Admin;

use Exception;
use App\Models\WhyBest;
use Illuminate\Http\Request;
use App\Services\WhyBestService;
use App\Http\Requests\WhyBestRequest;
use App\Http\Requests\PaginateRequest;
use App\Http\Resources\WhyBestResource;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Routing\Controllers\HasMiddleware;

class WhyBestController extends AdminController implements HasMiddleware
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    private WhyBestService $whyBestService;

    public function __construct(WhyBestService $whyBest)
    {
        parent::__construct();
        $this->whyBestService = $whyBest;
    }

    public static function middleware(): array
    {
        return [
            new Middleware('permission:settings', only:['store', 'show', 'update', 'destroy'])
        ];
    }

    public function index(PaginateRequest $request)
    {
        try {
            return WhyBestResource::collection($this->whyBestService->list($request));
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(WhyBestRequest $request): \Illuminate\Http\Response | WhyBestResource | \Illuminate\Contracts\Foundation\Application | \Illuminate\Contracts\Routing\ResponseFactory
    {
        try {
            return new WhyBestResource($this->whyBestService->store($request));
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(WhyBest $whyBest): WhyBestResource | \Illuminate\Http\Response
    {
        try {
            return new WhyBestResource($this->whyBestService->show($whyBest));
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(WhyBestRequest $request, WhyBest $whyBest): WhyBestResource | \Illuminate\Http\Response
    {
        try {
            return new WhyBestResource($this->whyBestService->update($request, $whyBest));
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(WhyBest $whyBest)
    {
        try {
            $this->whyBestService->destroy($whyBest);
            return response('', 202);
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }


    public function sortWhyBest(Request $request): \Illuminate\Foundation\Application|\Illuminate\Http\Response|\Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\Routing\ResponseFactory
    {
        try {
            $this->whyBestService->sortWhyBest($request);
            return response('', 202);
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }
}