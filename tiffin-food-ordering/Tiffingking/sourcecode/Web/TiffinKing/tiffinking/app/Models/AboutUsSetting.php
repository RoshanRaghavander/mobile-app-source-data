<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class AboutUsSetting extends Model implements HasMedia
{
    use InteractsWithMedia;

    protected $table = "settings";

    public function getImageAttribute(): string
    {
        if (!empty($this->getFirstMediaUrl('about-us'))) {
            return asset($this->getFirstMediaUrl('about-us'));
        }
        return asset('images/seeder/about-us/about-us.png');
    }
}