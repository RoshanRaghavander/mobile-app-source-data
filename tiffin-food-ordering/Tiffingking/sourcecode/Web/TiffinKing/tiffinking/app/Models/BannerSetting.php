<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class BannerSetting extends Model implements HasMedia
{
    use InteractsWithMedia;

    protected $table = "settings";

    public function getImageAttribute(): string
    {
        if (!empty($this->getFirstMediaUrl('banner'))) {
            return asset($this->getFirstMediaUrl('banner'));
        }
        return asset('images/seeder/banner/banner.png');
    }
}