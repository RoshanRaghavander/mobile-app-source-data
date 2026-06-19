<?php

namespace App\Http\Resources;

use App\Models\BannerSetting;
use Illuminate\Http\Resources\Json\JsonResource;

class BannerResource extends JsonResource
{
    public $info;

    public function __construct($info)
    {
        parent::__construct($info);
        $this->info = $info;
    }

    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     * @return array
     */
    public function toArray($request): array
    {
        return [
            "title"       => $this->info['banner_title'],
            "description" => $this->info['banner_description'],
            "image"       => $this->getBannerImage('banner_image')->image,
        ];
    }

    public function getBannerImage($key)
    {
        return BannerSetting::where(['key' => $key])->first();
    }
}