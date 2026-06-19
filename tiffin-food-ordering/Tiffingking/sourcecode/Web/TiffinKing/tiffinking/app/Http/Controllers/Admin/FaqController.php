<?php

namespace App\Http\Controllers\Admin;

use Exception;
use App\Models\Faq;
use App\Services\FaqService;
use Illuminate\Http\Request;
use App\Http\Requests\FaqRequest;
use App\Http\Resources\FaqResource;
use App\Http\Requests\PaginateRequest;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Routing\Controllers\HasMiddleware;

class FaqController extends AdminController implements HasMiddleware
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    private FaqService $faqService;

    public function __construct(FaqService $faq)
    {
        parent::__construct();
        $this->faqService = $faq;
    }

    public static function middleware(): array
    {
        return [
            new Middleware('permission:settings', only: ['store', 'show', 'update', 'destroy'])
        ];
    }

    public function index(PaginateRequest $request)
    {
        try {
            return FaqResource::collection($this->faqService->list($request));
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
    public function store(FaqRequest $request): FaqResource | \Illuminate\Http\Response
    {
        try {
            return new FaqResource($this->faqService->store($request));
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
    public function show(Faq $faq): FaqResource | \Illuminate\Http\Response
    {
        try {
            return new FaqResource($this->faqService->show($faq));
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
    public function update(FaqRequest $request, Faq $faq): FaqResource | \Illuminate\Http\Response
    {
        try {
            return new FaqResource($this->faqService->update($request, $faq));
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
    public function destroy(Faq $faq)
    {
        try {
            $this->faqService->destroy($faq);
            return response('', 202);
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }

    public function sortFaq(Request $request): \Illuminate\Foundation\Application|\Illuminate\Http\Response|\Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\Routing\ResponseFactory
    {
        try {
            $this->faqService->sortFaq($request);
            return response('', 202);
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }
}