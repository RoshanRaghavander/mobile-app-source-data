<?php

namespace App\Services;

use Exception;
use App\Models\ImageGallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Requests\ImageGalleryRequest;
use App\Http\Requests\PaginateRequest;

class ImageGalleryService
{
    protected $imageGalleryFilter = [
        'title',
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

            return ImageGallery::with('media')->where(function ($query) use ($requests) {
                foreach ($requests as $key => $request) {
                    if (in_array($key, $this->imageGalleryFilter)) {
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
    public function store(ImageGalleryRequest $request): ImageGallery
    {
        try {
            $sort    = 1;
            $sortImageGallery = ImageGallery::orderBy('sort', 'desc')->first();
            if ($sortImageGallery) {
                $sort = $sortImageGallery->sort + 1;
            }
            $imageGallery = ImageGallery::create($request->validated() + ['sort' => $sort]);
            if ($request->image) {
                $imageGallery->addMediaFromRequest('image')->toMediaCollection('image-gallery');
            }
            return $imageGallery;
        } catch (Exception $exception) {
            Log::info($exception->getMessage());
            throw new Exception($exception->getMessage(), 422);
        }
    }

    /**
     * @throws Exception
     */
    public function update(ImageGalleryRequest $request, ImageGallery $imageGallery): ImageGallery
    {
        try {
            $imageGallery->update($request->validated());
            if ($request->image) {
                $imageGallery->clearMediaCollection('image-gallery');
                $imageGallery->addMediaFromRequest('image')->toMediaCollection('image-gallery');
            }
            return $imageGallery;
        } catch (Exception $exception) {
            Log::info($exception->getMessage());
            throw new Exception($exception->getMessage(), 422);
        }
    }

    /**
     * @throws Exception
     */
    public function destroy(ImageGallery $imageGallery)
    {
        try {
            $imageGallery->clearMediaCollection('image');
            $imageGallery->delete();
        } catch (Exception $exception) {
            Log::info($exception->getMessage());
            throw new Exception($exception->getMessage(), 422);
        }
    }

    /**
     * @throws Exception
     */
    public function show(ImageGallery $imageGallery): ImageGallery
    {
        try {
            return $imageGallery;
        } catch (Exception $exception) {
            Log::info($exception->getMessage());
            throw new Exception($exception->getMessage(), 422);
        }
    }


    /**
     * @throws Exception
     */
    public function sortImageGallery(Request $request): void
    {
        try {
            DB::transaction(function () use ($request) {
                foreach ($request->imageGalleryId as $index => $id) {
                    ImageGallery::where('id', $id)->update(['sort' => $index + 1]);
                }
            });
        } catch (Exception $exception) {
            Log::info($exception->getMessage());
            DB::rollBack();
            throw new Exception($exception->getMessage(), 422);
        }
    }
}