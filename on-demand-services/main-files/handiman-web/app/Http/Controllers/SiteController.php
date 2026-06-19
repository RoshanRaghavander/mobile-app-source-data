<?php

namespace App\Http\Controllers;

use session;
use Exception;
use App\Models\Contact;
use App\Models\Admin\Blog;
use App\Models\Admin\City;
use App\Models\Subscriber;
use App\Models\UsefulLink;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\ServiceReview;
use App\Http\Helpers\Response;
use App\Models\Admin\Language;
use App\Models\Admin\SetupPage;
use App\Constants\ExtensionConst;
use App\Models\Admin\CategoryBlog;
use App\Models\Admin\ServiceState;
use App\Models\Admin\SiteSections;
use App\Constants\SiteSectionConst;
use App\Models\Admin\BasicSettings;
use App\Models\Vendor\VendorService;
use App\Models\Admin\ServiceCategory;
use Illuminate\Support\Facades\Validator;
use App\Providers\Admin\ExtensionProvider;
use App\Http\Helpers\Api\Helpers as apiResponse;

class SiteController extends Controller
{
    public function index() {
        $basic_settings = BasicSettings::first();
        $page_title = $basic_settings->site_title??__("Home");
        $state = ServiceState::where('status',1)->orderBy('id','DESC')->get();
        $categories = ServiceCategory::where('status',1)->orderBy('id','DESC')->get();
        $recommended_service = VendorService::where('status', 1)->where('recommended',1)->limit(4)->latest()->get();
        $trending_service = VendorService::where('status', 1)->where('trending',1)->limit(4)->latest()->get();
        $category_home = ServiceCategory::where('status', 1)->where('home',1)->get();
        $home_blogs = Blog::active()->orderBy('id',"DESC")->limit(3)->get();

        $testimonials_slug = Str::slug(SiteSectionConst::TESTIMONIALS_SECTION);
        $testimonials = SiteSections::getData($testimonials_slug)->first();

        $team_slug = Str::slug(SiteSectionConst::TEAM_SECTION);
        $teams = SiteSections::getData($team_slug)->first();


        $contact_slug = Str::slug(SiteSectionConst::CONTACT_SECTION);
        $contacts = SiteSections::getData($contact_slug)->first();

        $blog_slug = Str::slug(SiteSectionConst::BLOG_SECTION);
        $blogs = SiteSections::getData($blog_slug)->first();
        $page_section       = SetupPage::where('slug','home')->with(['sections' => function($q){
            $q->where('status',true);
        }])->first();

        // return $trending_service;
        return view('frontend.index',compact(
            'page_title',
            'state',
            'categories',
            'recommended_service',
            'trending_service',
            'category_home',
            'testimonials',
            'blogs',
            'home_blogs',
            'contacts',
            'page_section'
        ));
    }


    public function cityGet(Request $request) {
        if ($request->ajax()) {
            $city = City::where('state_id',$request->id)->get();
            $options= '';
            foreach ($city as $value) {
                $options .= '<option value="'.$value->id.'"> '.$value->name.' </option>';
            }
            return response()->json($options);
        }
    }


    public function search()
    {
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
            })
            ->paginate(8);

        $state = ServiceState::where('status', 1)->orderBy('id', 'DESC')->get();

        return view('frontend.pages.search', compact('services', 'state'));
    }

    public function categoryService($id)
    {
        $page_title = __("Category Services");
        $categories = ServiceCategory::where('id',$id)->where('status',1)->orderBy('id','DESC')->first();
        $services = VendorService::where('category_id',$categories->id)->where('status',1)->limit(4)->get();
        $services_all = VendorService::where('category_id',$categories->id)->where('status',1)->get();

        $state = ServiceState::where('status', 1)->orderBy('id', 'DESC')->get();
        return view('frontend.pages.category_service', compact('page_title','categories','services','services_all','state'));
    }

    public function about() {
        $page_title = __("About");
        $about_slug = Str::slug(SiteSectionConst::ABOUT_SECTION);
        $about = SiteSections::getData($about_slug)->first();

        $team_slug = Str::slug(SiteSectionConst::TEAM_SECTION);
        $teams = SiteSections::getData($team_slug)->first();

        $faq_slug = Str::slug(SiteSectionConst::FAQ_SECTION);
        $faq = SiteSections::getData($faq_slug)->first();

        $testimonials_slug = Str::slug(SiteSectionConst::TESTIMONIALS_SECTION);
        $testimonials = SiteSections::getData($testimonials_slug)->first();

        $home_blogs = Blog::active()->orderBy('id',"DESC")->limit(3)->get();

        $page_section       = SetupPage::where('slug','about')->with(['sections' => function($q){
            $q->where('status',true);
        }])->first();

        return view('frontend.pages.about',compact(
            'page_title',
            'about',
            'teams',
            'faq',
            'testimonials',
            'page_section',
            'home_blogs'
        ));
    }

    public function vendor() {
        $page_title = __("Vendor");
        return view('frontend.pages.vendor',compact('page_title'));
    }

    public function service() {
        $page_title = __("Services");
        $categories = ServiceCategory::where('status',1)->orderBy('id','DESC')->get();
        return view('frontend.pages.service',compact('categories','page_title'));
    }

    public function serviceDetails($id) {
        $service = VendorService::findOrFail($id);
        return view('frontend.pages.service-details',compact('service'));
    }

    public function serviceReview($id) {
        $service = VendorService::findOrFail($id);
        $services = VendorService::findOrFail($id);
        $service_reviews = ServiceReview::where('service_id',$id)->get();

        return view('frontend.pages.service-review',compact('service','services','service_reviews'));
    }

    public function serviceReviewSave(Request $request) {
        $validator = Validator::make($request->all(),[
            'review' => 'required|max:200',
        ]);

        $validated = $validator->safe()->all();
        $validated['service_id'] = $request->service_id;
        $validated['user_id'] = auth()->user()->id;
        $validated['date'] = now();
        try{
            ServiceReview::create($validated);
        }catch(Exception $e) {
            return back()->with(['error' => [__('Something went wrong! Please try again')]]);
        }

        return back()->with(['success' => [__('Review added successfully')]]);


    }


    public function blog() {
        $page_title = __("Blog");
        $categories = CategoryBlog::active()->latest()->get();
        $blogs = Blog::active()->orderBy('id',"DESC")->paginate(6);
        $recentPost = Blog::active()->latest()->limit(3)->get();
        return view('frontend.pages.blog',compact("page_title","categories","blogs","recentPost"));
    }

    public function blogDetails($id,$slug){
        $page_title = __("Blog Details");
        $categories = CategoryBlog::active()->latest()->get();

        $blog = Blog::where('id',$id)->where('slug',$slug)->first();
        $blogs = Blog::with('category')->where('status', 1)->paginate(6);

        $recentPost = Blog::active()->where('id',"!=",$id)->latest()->limit(3)->get();
        return view('frontend.pages.blog-details',compact('page_title','blog','blogs','recentPost','categories'));
    }

    public function contact() {
        $page_title = __("Contact");
        $contact_slug = Str::slug(SiteSectionConst::CONTACT_SECTION);
        $contacts = SiteSections::getData($contact_slug)->first();
        $page_section       = SetupPage::where('slug','contact')->with(['sections' => function($q){
            $q->where('status',true);
        }])->first();
        $home_blogs = Blog::active()->orderBy('id',"DESC")->limit(3)->get();
        return view('frontend.pages.contact',compact("page_title","contacts",'page_section','home_blogs'));
    }

    public function contactStore(Request $request){
        if ($request->ajax()) {

            $extension = ExtensionProvider::get()->where('slug', ExtensionConst::GOOGLE_RECAPTCHA_SLUG)->first();
            $captcha_rules = 'nullable';
            if ($extension && $extension->status == true) {
                $captcha_rules = 'required|string|g_recaptcha_verify';
            }

            $validator = Validator::make($request->all(), [
                'first_name' => 'required',
                'last_name'  => 'required',
                'email'      => 'required',
                'message'    => 'required',
                'g-recaptcha-response' => $captcha_rules,
            ]);
          
            if($validator->fails()){
                $error = ['error' => [$validator->errors()->all()]];
                return ApiResponse::onlyValidation($error);
            }

            $validated = $validator->safe()->all();

            try {
                Contact::create($validated);
            } catch (\Exception $th) {

                $error = ['error' => __('Something went wrong! Please try again')];
                return Response::error($error, null, 500);
            }

            $message =  ['success'=>[__('Your message submitted')]];
            return apiResponse::success($message,null,200);


        }
    }

    public function login() {
        return view('frontend.pages.contact');
    }



      /**
     * This method for store subscriber
     * @method POST
     * @return Illuminate\Http\Request Response
     * @param Illuminate\Http\Request $request
     */

    public function subscriber(Request $request){
            $extension = ExtensionProvider::get()->where('slug', ExtensionConst::GOOGLE_RECAPTCHA_SLUG)->first();
            $captcha_rules = 'nullable';
            if ($extension && $extension->status == true) {
                $captcha_rules = 'required|string|g_recaptcha_verify';
            }

            $validator = Validator::make($request->all(),[
                'name' => 'required',
                'email' => 'required|email|unique:subscribers,email',
                'g-recaptcha-response' => $captcha_rules,
            ]);

            if($validator->fails()) {
                return back()->withErrors($validator)->withInput();
            }
            $validated = $validator->safe()->all();

            try{
                Subscriber::create($validated);
            }catch(Exception $e) {
                return back()->with(['error' => [__('Something went wrong! Please try again')]]);
            }

        return back()->with(['success' => [__('Your email added to our newsletter')]]);

    }



    public function changeLanguage($lang = null)
    {
        $language = Language::where('code', $lang)->first();
        session()->put('local', $lang);
        return redirect()->back();
    }


    public function usefulPage($slug){
        $default = selectedLang();
        $default_lang = system_default_lang();

        $page = UsefulLink::where('slug', $slug)->where('status', 1)->first();

        if(empty($page)){
            abort(404);
        }
        $page_title = $page->title->language->$default->title ?? $page->title->language->$default_lang->title;

        return view('frontend.pages.usefullink',compact('page_title','page','default'));
    }


}
