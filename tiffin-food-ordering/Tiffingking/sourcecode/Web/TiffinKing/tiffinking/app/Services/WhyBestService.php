<?php

namespace App\Services;

use Exception;
use App\Models\WhyBest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Requests\WhyBestRequest;
use App\Http\Requests\PaginateRequest;

class WhyBestService
{
    protected $whyBestFilter = [
        'title',
        'description',
        'status'
    ];

    protected $exceptFilter = [
        'excepts'
    ];

    /**
     * @throws Exception
     */
    public function list(PaginateRequest $request)
    {
        try {
            $requests    = $request->all();
            $method      = $request->get('paginate', 0) == 1 ? 'paginate' : 'get';
            $methodValue = $request->get('paginate', 0) == 1 ? $request->get('per_page', 10) : '*';
            $orderColumn = $request->get('order_column') ?? 'id';
            $orderType   = $request->get('order_type') ?? 'desc';

            return WhyBest::with('media')->where(function ($query) use ($requests) {
                foreach ($requests as $key => $request) {
                    if (in_array($key, $this->whyBestFilter)) {
                        $query->where($key, 'like', '%' . $request . '%');
                    }
                    if (in_array($key, $this->exceptFilter)) {
                        $explodes = explode('|', $request);
                        if (is_array($explodes)) {
                            foreach ($explodes as $explode) {
                                $query->where('id', '!=', $explode);
                            }
                        }
                    }
                }
            })->orderBy($orderColumn, $orderType)->$method(
                $methodValue
            );
        } catch (Exception $exception) {
            Log::info($exception->getMessage());
            throw new Exception($exception->getMessage(), 422);
        }
    }

    /**
     * @throws Exception
     */
    public function store(WhyBestRequest $request): WhyBest
    {
        try {
            $sort    = 1;
            $sortWhyBest = WhyBest::orderBy('sort', 'desc')->first();
            if ($sortWhyBest) {
                $sort = $sortWhyBest->sort + 1;
            }
            $whyBest = WhyBest::create($request->validated() + ['sort' => $sort]);
            if ($request->image) {
                $whyBest->addMediaFromRequest('image')->toMediaCollection('why-best');
            }
            return $whyBest;
        } catch (Exception $exception) {
            Log::info($exception->getMessage());
            throw new Exception($exception->getMessage(), 422);
        }
    }

    /**
     * @throws Exception
     */
    public function update(WhyBestRequest $request, WhyBest $whyBest): WhyBest
    {
        try {
            $whyBest->update($request->validated());
            if ($request->image) {
                $whyBest->clearMediaCollection('why-best');
                $whyBest->addMediaFromRequest('image')->toMediaCollection('why-best');
            }
            return $whyBest;
        } catch (Exception $exception) {
            Log::info($exception->getMessage());
            throw new Exception($exception->getMessage(), 422);
        }
    }

    /**
     * @throws Exception
     */
    public function destroy(WhyBest $whyBest)
    {
        try {
            $whyBest->clearMediaCollection('image');
            $whyBest->delete();
        } catch (Exception $exception) {
            Log::info($exception->getMessage());
            throw new Exception($exception->getMessage(), 422);
        }
    }

    /**
     * @throws Exception
     */
    public function show(WhyBest $whyBest): WhyBest
    {
        try {
            return $whyBest;
        } catch (Exception $exception) {
            Log::info($exception->getMessage());
            throw new Exception($exception->getMessage(), 422);
        }
    }


    /**
     * @throws Exception
     */
    public function sortWhyBest(Request $request): void
    {
        try {
            DB::transaction(function () use ($request) {
                foreach ($request->whyBestId as $index => $id) {
                    WhyBest::where('id', $id)->update(['sort' => $index + 1]);
                }
            });
        } catch (Exception $exception) {
            Log::info($exception->getMessage());
            DB::rollBack();
            throw new Exception($exception->getMessage(), 422);
        }
    }
}
