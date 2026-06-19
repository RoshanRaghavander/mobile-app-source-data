<?php

namespace App\Http\Resources;

use App\Models\AboutUsSetting;
use Illuminate\Http\Resources\Json\JsonResource;

class AboutUsResource extends JsonResource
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
            "details_page_id" => $this->info['about_us_details_page_id'],
            "title"           => $this->info['about_us_title'],
            "description"     => $this->info['about_us_description'],
            "image"           => $this->getAboutUsImage('about_us_image')->image,
        ];
    }

    public function getAboutUsImage($key)
    {
        return AboutUsSetting::where(['key' => $key])->first();
    }
}