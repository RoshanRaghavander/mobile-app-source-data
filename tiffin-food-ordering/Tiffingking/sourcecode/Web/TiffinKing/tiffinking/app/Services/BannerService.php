<?php

namespace App\Services;

use App\Http\Requests\BannerRequest;
use App\Models\BannerSetting;
use Dipokhalder\EnvEditor\EnvEditor;
use Exception;
use Illuminate\Support\Facades\Log;
use Dipokhalder\Settings\Facades\Settings;

class BannerService
{
    public $envService;

    public function __construct(EnvEditor $envEditor)
    {
        $this->envService = $envEditor;
    }

    /**
     * @throws Exception
     */
    public function list()
    {
        try {
            return Settings::group('banner')->all();
        } catch (Exception $exception) {
            Log::info($exception->getMessage());
            throw new Exception($exception->getMessage(), 422);
        }
    }

    /**
     * @throws Exception
     */
    public function update(BannerRequest $request)
    {
        try {
            Settings::group('banner')->set($request->validated());
            if ($request->banner_image) {
                $setting = BannerSetting::where('key', 'banner_image')->first();
                $setting->clearMediaCollection('banner');
                $setting->addMediaFromRequest('banner_image')->toMediaCollection('banner');
            }
            return $this->list();
        } catch (Exception $exception) {
            Log::info($exception->getMessage());
            throw new Exception($exception->getMessage(), 422);
        }
    }
}