<?php

namespace App\Http\Controllers\Api\V1;

use Exception;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\ServiceReview;
use App\Models\Admin\ServiceState;
use App\Models\Admin\SiteSections;
use App\Constants\SiteSectionConst;
use App\Http\Controllers\Controller;
use App\Models\Vendor\VendorService;
use App\Models\Admin\ServiceCategory;
use Illuminate\Support\Facades\Validator;
use App\Http\Helpers\Api\Helpers as ApiResponse;

class GlobalController extends Controller
{

    public function index()
    {
        $section_slug = Str::slug(SiteSectionConst::BANNER_SECTION);
        $banner_section = SiteSections::getData($section_slug)->first();

        $team_slug = Str::slug(SiteSectionConst::TEAM_SECTION);
        $teams = SiteSections::getData($team_slug)->first();

        $categories = ServiceCategory::where('status',1)->orderBy('id','DESC')->get();
        $recommended_service = VendorService::where('status', 1)->where('recommended',1)->limit(4)->latest()->get();
        $trending_service = VendorService::where('status', 1)->where('trending',1)->limit(4)->latest()->get();
        $lang = request()->lang;
        $default = 'en';

        $itemsData = [];
        foreach ($teams->value->items as $value) {
            $itemsData[] = [
                'name'       => $value->language->$lang->name ?? $value->language->$default->name,
                'team_title' => $value->language->$lang->team_title ?? $value->language->$default->team_title,
                'image' => $value->image,
            ];
        }

        $home =[
            'site-section' => files_asset_path_basename('site-section'),
            'service_image_path' => files_asset_path_basename('service'),
            'category_image_path' => files_asset_path_basename('category'),
            'default_image' => files_asset_path_basename('default'),
            'banner_section' =>$banner_section,
            'categories' =>$categories,
            'recommended_service' =>$recommended_service,
            'trending_service' =>$trending_service,
            'teams' =>$teams,
            'itemsData' =>$itemsData,
            'currency_code' =>get_default_currency_code(),

        ];

        $message = ['success' =>  [__('Data fetch Successfully')]];
        return ApiResponse::success($message, $home);
    }

    public function searchGet(){
        $state = ServiceState::with('city')->where('status',1)->orderBy('id','DESC')->get();

        $data = [
            'state' => $state,
        ];

        $message = ['success' =>  [__('Data fetch Successfully')]];
        return ApiResponse::success($message, $data);
    }

    public function search(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'state' => 'nullable',
            'city' => 'nullable',
            'search' => 'nullable',
        ]);

        if($validator->fails()) {
            return ApiResponse::error($validator->errors()->all(), []);
        }

        $search = request()->search;
        $services = VendorService::latest('id')->where('status',1)
            ->when(request()->state, function ($query) {
                return $query->where('state_id', request()->state);
            })
            ->when(request()->city, function ($query) {
                return $query->orWhere('city_id', request()->city);
            })
            ->when(request()->search, function ($query) use ($search) {
                return $query->where('service_name', 'like', '%' . $search . '%');
            })->get();

        $data = [
            'services' => $services,
            'service_image_path' => files_asset_path_basename('service'),
            'default_image' => files_asset_path_basename('default'),
        ];
        $message = ['success' =>  [__('Data fetch Successfully')]];
        return ApiResponse::success($message, $data);
    }

    public function serviceReviewSave(Request $request) {

        $validator = Validator::make($request->all(),[
            'review' => 'required|max:200',
        ]);
        if($validator->fails()){
            $error = ['error' => [$validator->errors()->all()]];
            return ApiResponse::onlyValidation($error);
        }

        $service = VendorService::where('id',$request->service_id)->first();
        if (!$service) {
            $error = ['error'=>[__('Service Id Is Not Valid')]];
            return ApiResponse::error($error);
        }

        $validated = $validator->safe()->all();
        $validated['service_id'] = $request->service_id;
        $validated['user_id'] = auth()->user()->id;
        $validated['date'] = now();

        try{
            ServiceReview::create($validated);
        }catch(Exception $e) {
            $error = ['error'=>[__('Something went wrong! Please try again')]];
            return ApiResponse::error($error);
        }

        $message =  ['success'=>[__('Review added successfully')]];
        return ApiResponse::onlySuccess($message);

    }





}
